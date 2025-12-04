<?php
require_once 'includes/auth.php';
require_once 'classes/Music.php';
require_once 'classes/User.php';

requireLogin();
$user = getCurrentUser();
$music = new Music();
$userClass = new User();

if (isAdmin()) {
    // Admin view - show all users and their music
    $allUsers = $userClass->getAllUsers();
    $allMusic = $music->getAllMusic();
    $allRecentPlays = $music->getAllRecentPlays();
} else {
    // Regular user view
    $userMusic = $music->getUserMusic($user['id']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isAdmin() ? 'Admin Dashboard' : 'Dashboard'; ?> - EchoBeat</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .admin-badge {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .admin-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        
        .admin-tab {
            padding: 15px 25px;
            background: rgba(255,255,255,0.1);
            border: none;
            border-radius: 10px 10px 0 0;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .admin-tab.active {
            background: rgba(255,255,255,0.95);
            color: #333;
        }
        
        .admin-tab:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .admin-tab.active:hover {
            background: rgba(255,255,255,0.95);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .user-card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
        }
        
        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .user-info h4 {
            margin-bottom: 5px;
            color: #333;
        }
        
        .user-info p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .user-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .stat-number {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #666;
            text-transform: uppercase;
        }
        
        .admin-music-list {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
        }
        
        .music-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .music-item:last-child {
            border-bottom: none;
        }
        
        .music-details h5 {
            margin-bottom: 5px;
            color: #333;
        }
        
        .music-details p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 3px;
        }
        
        .music-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-small {
            padding: 8px 15px;
            font-size: 0.8rem;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="dashboard-header">
                <h1>
                    <?php if (isAdmin()): ?>
                        Admin Dashboard
                        <span class="admin-badge">Admin</span>
                    <?php else: ?>
                        Welcome back, <?php echo htmlspecialchars($user['username']); ?>!
                    <?php endif; ?>
                </h1>
                <p>
                    <?php if (isAdmin()): ?>
                        System overview and user management
                    <?php else: ?>
                        Your music library
                    <?php endif; ?>
                </p>
            </div>
            
            <?php if (isAdmin()): ?>
                <!-- Admin Panel -->
                <div class="admin-tabs">
                    <button class="admin-tab active" onclick="showTab('users')">Users (<?php echo count($allUsers); ?>)</button>
                    <button class="admin-tab" onclick="showTab('music')">All Music (<?php echo count($allMusic); ?>)</button>
                    <button class="admin-tab" onclick="showTab('activity')">Recent Activity</button>
                </div>
                
                <!-- Users Tab -->
                <div id="users-tab" class="tab-content active">
                    <div class="users-grid">
                        <?php foreach ($allUsers as $userData): ?>
                            <div class="user-card">
                                <div class="user-header">
                                    <div class="user-info">
                                        <h4><?php echo htmlspecialchars($userData['username']); ?>
                                            <?php if ($userData['role'] === 'admin'): ?>
                                                <span class="admin-badge">Admin</span>
                                            <?php endif; ?>
                                        </h4>
                                        <p><?php echo htmlspecialchars($userData['email']); ?></p>
                                        <small>Joined: <?php echo date('M j, Y', strtotime($userData['created_at'])); ?></small>
                                    </div>
                                    <?php if ($userData['role'] !== 'admin'): ?>
                                        <button class="btn-delete btn-small" onclick="deleteUser(<?php echo $userData['id']; ?>)">
                                            Delete
                                        </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="user-stats">
                                    <div class="stat-item">
                                        <div class="stat-number"><?php echo $userData['music_count']; ?></div>
                                        <div class="stat-label">Tracks</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">
                                            <?php echo $userData['last_upload'] ? date('M j', strtotime($userData['last_upload'])) : 'None'; ?>
                                        </div>
                                        <div class="stat-label">Last Upload</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">
                                            <?php echo $userData['role'] === 'admin' ? 'Admin' : 'User'; ?>
                                        </div>
                                        <div class="stat-label">Role</div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Music Tab -->
                <div id="music-tab" class="tab-content">
                    <div class="admin-music-list">
                        <h3>All Music Files</h3>
                        <?php if (empty($allMusic)): ?>
                            <p>No music files uploaded yet.</p>
                        <?php else: ?>
                            <?php foreach ($allMusic as $track): ?>
                                <div class="music-item">
                                    <div class="music-details">
                                        <h5><?php echo htmlspecialchars($track['title']); ?></h5>
                                        <p>by <?php echo htmlspecialchars($track['artist']); ?></p>
                                        <p>Uploaded by: <strong><?php echo htmlspecialchars($track['username']); ?></strong></p>
                                        <small>Uploaded: <?php echo date('M j, Y g:i A', strtotime($track['uploaded_at'])); ?></small>
                                    </div>
                                    <div class="music-actions">
                                        <button class="btn-play btn-small" onclick="playTrack('<?php echo $track['file_path']; ?>', '<?php echo htmlspecialchars($track['title']); ?>', '<?php echo htmlspecialchars($track['artist']); ?>', <?php echo $track['id']; ?>)">
                                            Play
                                        </button>
                                        <button class="btn-delete btn-small" onclick="adminDeleteTrack(<?php echo $track['id']; ?>)">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Activity Tab -->
                <div id="activity-tab" class="tab-content">
                    <div class="admin-music-list">
                        <h3>Recent Activity</h3>
                        <?php if (empty($allRecentPlays)): ?>
                            <p>No recent activity.</p>
                        <?php else: ?>
                            <?php foreach ($allRecentPlays as $play): ?>
                                <div class="music-item">
                                    <div class="music-details">
                                        <h5><?php echo htmlspecialchars($play['title']); ?></h5>
                                        <p>by <?php echo htmlspecialchars($play['artist']); ?></p>
                                        <p>Played by: <strong><?php echo htmlspecialchars($play['username']); ?></strong></p>
                                        <small><?php echo date('M j, Y g:i A', strtotime($play['played_at'])); ?></small>
                                    </div>
                                    <div class="music-actions">
                                        <button class="btn-play btn-small" onclick="playTrack('<?php echo $play['file_path']; ?>', '<?php echo htmlspecialchars($play['title']); ?>', '<?php echo htmlspecialchars($play['artist']); ?>', <?php echo $play['id']; ?>)">
                                            Play
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Regular User Dashboard -->
                <div class="dashboard-actions">
                    <a href="upload.php" class="btn btn-primary">Upload Music</a>
                    <a href="recent.php" class="btn btn-secondary">Recent Plays</a>
                </div>
                
                <div class="music-grid" id="musicGrid">
                    <?php if (empty($userMusic)): ?>
                        <div class="empty-state">
                            <h3>No music uploaded yet</h3>
                            <p>Start building your library by uploading your first track!</p>
                            <a href="upload.php" class="btn btn-primary">Upload Now</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($userMusic as $track): ?>
                            <div class="music-card" data-id="<?php echo $track['id']; ?>">
                                <div class="music-card-header">
                                    <h3><?php echo htmlspecialchars($track['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($track['artist']); ?></p>
                                </div>
                                
                                <div class="music-card-controls">
                                    <button class="btn-play" onclick="playTrack('<?php echo $track['file_path']; ?>', '<?php echo htmlspecialchars($track['title']); ?>', '<?php echo htmlspecialchars($track['artist']); ?>', <?php echo $track['id']; ?>)">
                                        <span class="play-icon">▶</span>
                                    </button>
                                    
                                    <button class="btn-delete" onclick="deleteTrack(<?php echo $track['id']; ?>)">
                                        <span class="delete-icon">🗑</span>
                                    </button>
                                </div>
                                
                                <div class="music-card-info">
                                    <small>Uploaded: <?php echo date('M j, Y', strtotime($track['uploaded_at'])); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/player.php'; ?>
    
    <script src="assets/js/player.js"></script>
    <script src="assets/js/dashboard.js"></script>
    
    <?php if (isAdmin()): ?>
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.admin-tab').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        function deleteUser(userId) {
            if (!confirm('Are you sure you want to delete this user? This will also delete all their music.')) {
                return;
            }
            
            fetch('api/admin_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=delete_user&user_id=' + encodeURIComponent(userId)
            })
            .then(response => response.text())
            .then(data => {
                const [status, message] = data.split(':', 2);
                
                if (status === 'success') {
                    showNotification('User deleted successfully', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification(message || 'Failed to delete user', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred', 'error');
            });
        }
        
        function adminDeleteTrack(musicId) {
            if (!confirm('Are you sure you want to delete this track?')) {
                return;
            }
            
            fetch('api/admin_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=delete_music&music_id=' + encodeURIComponent(musicId)
            })
            .then(response => response.text())
            .then(data => {
                const [status, message] = data.split(':', 2);
                
                if (status === 'success') {
                    showNotification('Track deleted successfully', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification(message || 'Failed to delete track', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred', 'error');
            });
        }
    </script>
    <?php endif; ?>
</body>
</html>
