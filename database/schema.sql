-- =====================================================
-- EchoBeat Music Platform Database Schema
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS echobeat_modern;
USE echobeat_modern;

-- =====================================================
-- Users Table
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes for performance
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
);

-- =====================================================
-- Music Files Table
-- =====================================================
CREATE TABLE music_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    artist VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT DEFAULT 0,
    duration INT DEFAULT 0,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_uploaded_at (uploaded_at),
    INDEX idx_title (title),
    INDEX idx_artist (artist)
);

-- =====================================================
-- Recent Plays Table
-- =====================================================
CREATE TABLE recent_plays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    music_id INT NOT NULL,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign key constraints
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (music_id) REFERENCES music_files(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_user_played (user_id, played_at),
    INDEX idx_music_id (music_id),
    INDEX idx_played_at (played_at)
);

-- =====================================================
-- Playlists Table (Future Enhancement)
-- =====================================================
CREATE TABLE playlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_is_public (is_public),
    INDEX idx_created_at (created_at)
);

-- =====================================================
-- Playlist Items Table (Future Enhancement)
-- =====================================================
CREATE TABLE playlist_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    playlist_id INT NOT NULL,
    music_id INT NOT NULL,
    position INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign key constraints
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
    FOREIGN KEY (music_id) REFERENCES music_files(id) ON DELETE CASCADE,
    
    -- Unique constraint to prevent duplicate songs in same playlist
    UNIQUE KEY unique_playlist_music (playlist_id, music_id),
    
    -- Indexes for performance
    INDEX idx_playlist_position (playlist_id, position),
    INDEX idx_music_id (music_id)
);

-- =====================================================
-- User Sessions Table (Optional - for advanced session management)
-- =====================================================
CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    
    -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_session_token (session_token),
    INDEX idx_expires_at (expires_at),
    INDEX idx_is_active (is_active)
);

-- =====================================================
-- User Preferences Table (Future Enhancement)
-- =====================================================
CREATE TABLE user_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    theme VARCHAR(20) DEFAULT 'default',
    volume_level INT DEFAULT 50,
    auto_play BOOLEAN DEFAULT TRUE,
    shuffle_mode BOOLEAN DEFAULT FALSE,
    repeat_mode ENUM('none', 'one', 'all') DEFAULT 'none',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Unique constraint - one preference record per user
    UNIQUE KEY unique_user_preferences (user_id)
);

-- =====================================================
-- Insert Default Admin Account
-- =====================================================
INSERT INTO users (username, email, password, role) VALUES 
('DevAdmin', 'halimiblin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- Insert Sample Regular User (Optional)
-- =====================================================
INSERT INTO users (username, email, password, role) VALUES 
('demo_user', 'demo@echobeat.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- =====================================================
-- Create Views for Common Queries
-- =====================================================

-- View for user statistics
CREATE VIEW user_stats AS
SELECT 
    u.id,
    u.username,
    u.email,
    u.role,
    u.created_at,
    COUNT(DISTINCT mf.id) as total_tracks,
    COUNT(DISTINCT rp.id) as total_plays,
    SUM(mf.file_size) as total_storage_used,
    MAX(mf.uploaded_at) as last_upload,
    MAX(rp.played_at) as last_activity
FROM users u
LEFT JOIN music_files mf ON u.id = mf.user_id
LEFT JOIN recent_plays rp ON u.id = rp.user_id
GROUP BY u.id, u.username, u.email, u.role, u.created_at;

-- View for popular tracks
CREATE VIEW popular_tracks AS
SELECT 
    mf.id,
    mf.title,
    mf.artist,
    mf.uploaded_at,
    u.username as uploaded_by,
    COUNT(rp.id) as play_count,
    MAX(rp.played_at) as last_played
FROM music_files mf
JOIN users u ON mf.user_id = u.id
LEFT JOIN recent_plays rp ON mf.id = rp.music_id
GROUP BY mf.id, mf.title, mf.artist, mf.uploaded_at, u.username
ORDER BY play_count DESC;

-- =====================================================
-- Create Stored Procedures for Common Operations
-- =====================================================

DELIMITER //

-- Procedure to clean up old session data
CREATE PROCEDURE CleanupExpiredSessions()
BEGIN
    DELETE FROM user_sessions 
    WHERE expires_at < NOW() OR is_active = FALSE;
END //

-- Procedure to get user dashboard data
CREATE PROCEDURE GetUserDashboard(IN user_id INT)
BEGIN
    -- Get user info
    SELECT * FROM users WHERE id = user_id;
    
    -- Get user's music
    SELECT * FROM music_files WHERE user_id = user_id ORDER BY uploaded_at DESC;
    
    -- Get recent plays
    SELECT mf.*, rp.played_at 
    FROM recent_plays rp 
    JOIN music_files mf ON rp.music_id = mf.id 
    WHERE rp.user_id = user_id 
    ORDER BY rp.played_at DESC 
    LIMIT 10;
END //

-- Procedure to get admin dashboard data
CREATE PROCEDURE GetAdminDashboard()
BEGIN
    -- Get all users with stats
    SELECT * FROM user_stats ORDER BY created_at DESC;
    
    -- Get all music files
    SELECT mf.*, u.username, u.email 
    FROM music_files mf 
    JOIN users u ON mf.user_id = u.id 
    ORDER BY mf.uploaded_at DESC;
    
    -- Get recent activity
    SELECT mf.*, rp.played_at, u.username, u.email
    FROM recent_plays rp 
    JOIN music_files mf ON rp.music_id = mf.id 
    JOIN users u ON rp.user_id = u.id
    ORDER BY rp.played_at DESC 
    LIMIT 50;
END //

DELIMITER ;

-- =====================================================
-- Create Triggers for Data Integrity
-- =====================================================

DELIMITER //

-- Trigger to update user preferences when user is created
CREATE TRIGGER after_user_insert
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO user_preferences (user_id) VALUES (NEW.id);
END //

-- Trigger to clean up user data when user is deleted
CREATE TRIGGER before_user_delete
BEFORE DELETE ON users
FOR EACH ROW
BEGIN
    -- Delete user's uploaded files from filesystem would be handled by PHP
    -- This trigger ensures database cleanup
    DELETE FROM user_sessions WHERE user_id = OLD.id;
    DELETE FROM user_preferences WHERE user_id = OLD.id;
END //

DELIMITER ;

-- =====================================================
-- Grant Permissions (Adjust as needed for your setup)
-- =====================================================

-- Create a dedicated database user for the application
-- CREATE USER 'echobeat_user'@'localhost' IDENTIFIED BY 'your_secure_password_here';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON echobeat_modern.* TO 'echobeat_user'@'localhost';
-- FLUSH PRIVILEGES;

-- =====================================================
-- Database Configuration Settings
-- =====================================================

-- Set charset and collation for better Unicode support
ALTER DATABASE echobeat_modern CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- =====================================================
-- Sample Data for Testing (Optional)
-- =====================================================

-- Uncomment the following lines if you want sample data for testing

/*
-- Insert sample music files
INSERT INTO music_files (user_id, title, artist, file_name, file_path, file_size) VALUES
(2, 'Sample Song 1', 'Demo Artist', 'sample1.mp3', 'uploads/2/sample1.mp3', 3500000),
(2, 'Sample Song 2', 'Demo Artist', 'sample2.mp3', 'uploads/2/sample2.mp3', 4200000);

-- Insert sample recent plays
INSERT INTO recent_plays (user_id, music_id) VALUES
(2, 1),
(2, 2),
(2, 1);

-- Insert sample playlist
INSERT INTO playlists (user_id, name, description) VALUES
(2, 'My Favorites', 'Collection of my favorite tracks');

-- Insert sample playlist items
INSERT INTO playlist_items (playlist_id, music_id, position) VALUES
(1, 1, 1),
(1, 2, 2);
*/

-- =====================================================
-- End of EchoBeat Database Schema
-- =====================================================

-- Show tables created
SHOW TABLES;

-- Show database info
SELECT 
    'EchoBeat Database Created Successfully!' as Status,
    COUNT(*) as Tables_Created 
FROM information_schema.tables 
WHERE table_schema = 'echobeat_modern';
