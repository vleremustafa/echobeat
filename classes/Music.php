<?php
require_once 'config/database.php';

class Music {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function uploadMusic($userId, $songTitle, $artist, $file) {
        $uploadDir = "uploads/" . $userId . "/";
        
        // Create user directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowedTypes = ['mp3', 'wav', 'ogg', 'm4a'];
        
        if (!in_array(strtolower($fileExtension), $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Please upload audio files only.'];
        }
        
        $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileSize = filesize($filePath);
            $stmt = $this->conn->prepare("INSERT INTO music_files (user_id, title, artist, file_name, file_path, file_size, uploaded_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("issssi", $userId, $songTitle, $artist, $fileName, $filePath, $fileSize);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Music uploaded successfully'];
            } else {
                unlink($filePath); // Delete file if database insert fails
                return ['success' => false, 'message' => 'Database error occurred'];
            }
        } else {
            return ['success' => false, 'message' => 'File upload failed'];
        }
    }
    
    public function getUserMusic($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM music_files WHERE user_id = ? ORDER BY uploaded_at DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $music = [];
        while ($row = $result->fetch_assoc()) {
            $music[] = $row;
        }
        
        return $music;
    }
    
    public function getAllMusic() {
        $stmt = $this->conn->prepare("
            SELECT mf.*, u.username, u.email 
            FROM music_files mf 
            JOIN users u ON mf.user_id = u.id 
            ORDER BY mf.uploaded_at DESC
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        
        $music = [];
        while ($row = $result->fetch_assoc()) {
            $music[] = $row;
        }
        
        return $music;
    }
    
    public function deleteMusic($musicId, $userId) {
        // Get file path first
        $stmt = $this->conn->prepare("SELECT file_path FROM music_files WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $musicId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $music = $result->fetch_assoc();
            
            // Delete from database
            $stmt = $this->conn->prepare("DELETE FROM music_files WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $musicId, $userId);
            
            if ($stmt->execute()) {
                // Delete file from filesystem
                if (file_exists($music['file_path'])) {
                    unlink($music['file_path']);
                }
                return ['success' => true, 'message' => 'Music deleted successfully'];
            }
        }
        
        return ['success' => false, 'message' => 'Failed to delete music'];
    }
    
    public function adminDeleteMusic($musicId) {
        // Admin can delete any music
        $stmt = $this->conn->prepare("SELECT file_path FROM music_files WHERE id = ?");
        $stmt->bind_param("i", $musicId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $music = $result->fetch_assoc();
            
            // Delete from database
            $stmt = $this->conn->prepare("DELETE FROM music_files WHERE id = ?");
            $stmt->bind_param("i", $musicId);
            
            if ($stmt->execute()) {
                // Delete file from filesystem
                if (file_exists($music['file_path'])) {
                    unlink($music['file_path']);
                }
                return ['success' => true, 'message' => 'Music deleted successfully'];
            }
        }
        
        return ['success' => false, 'message' => 'Failed to delete music'];
    }
    
    public function addToRecentPlays($userId, $musicId) {
        $stmt = $this->conn->prepare("INSERT INTO recent_plays (user_id, music_id, played_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $userId, $musicId);
        $stmt->execute();
    }
    
    public function getRecentPlays($userId, $limit = 10) {
        $stmt = $this->conn->prepare("
            SELECT mf.*, rp.played_at 
            FROM recent_plays rp 
            JOIN music_files mf ON rp.music_id = mf.id 
            WHERE rp.user_id = ? 
            ORDER BY rp.played_at DESC 
            LIMIT ?
        ");
        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $recentPlays = [];
        while ($row = $result->fetch_assoc()) {
            $recentPlays[] = $row;
        }
        
        return $recentPlays;
    }
    
    public function getAllRecentPlays($limit = 50) {
        $stmt = $this->conn->prepare("
            SELECT mf.*, rp.played_at, u.username, u.email
            FROM recent_plays rp 
            JOIN music_files mf ON rp.music_id = mf.id 
            JOIN users u ON rp.user_id = u.id
            ORDER BY rp.played_at DESC 
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $recentPlays = [];
        while ($row = $result->fetch_assoc()) {
            $recentPlays[] = $row;
        }
        
        return $recentPlays;
    }
}
?>
