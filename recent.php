<?php
require_once 'includes/auth.php';
require_once 'classes/Music.php';

requireLogin();
$user = getCurrentUser();
$music = new Music();
$recentPlays = $music->getRecentPlays($user['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Plays - EchoBeat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <h1>Recent Plays</h1>
            
            <div class="recent-plays">
                <?php if (empty($recentPlays)): ?>
                    <div class="empty-state">
                        <h3>No recent plays</h3>
                        <p>Start listening to music to see your recent plays here!</p>
                        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    </div>
                <?php else: ?>
                    <div class="recent-list">
                        <?php foreach ($recentPlays as $play): ?>
                            <div class="recent-item">
                                <div class="recent-info">
                                    <h4><?php echo htmlspecialchars($play['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($play['artist']); ?></p>
                                    <small>Played: <?php echo date('M j, Y g:i A', strtotime($play['played_at'])); ?></small>
                                </div>
                                
                                <div class="recent-actions">
                                    <button class="btn-play" onclick="playTrack('<?php echo $play['file_path']; ?>', '<?php echo htmlspecialchars($play['title']); ?>', '<?php echo htmlspecialchars($play['artist']); ?>', <?php echo $play['id']; ?>)">
                                        <span class="play-icon">▶</span>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include 'includes/player.php'; ?>
    
    <script src="assets/js/player.js"></script>
</body>
</html>
