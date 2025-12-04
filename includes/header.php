<?php
$user = getCurrentUser();
?>

<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="dashboard.php">
                    <h2>EchoBeat</h2>
                </a>
            </div>
            
            <nav class="nav">
                <a href="dashboard.php" class="nav-link">
                    <?php echo isAdmin() ? 'Admin Panel' : 'Dashboard'; ?>
                </a>
                <?php if (!isAdmin()): ?>
                    <a href="upload.php" class="nav-link">Upload</a>
                    <a href="recent.php" class="nav-link">Recent</a>
                <?php endif; ?>
            </nav>
            
            <div class="user-menu">
                <span class="username">
                    <?php echo htmlspecialchars($user['username']); ?>
                    <?php if (isAdmin()): ?>
                        <span class="admin-badge" style="margin-left: 10px; background: linear-gradient(45deg, #ff6b6b, #ee5a24); color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.7rem; font-weight: 600;">ADMIN</span>
                    <?php endif; ?>
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </div>
</header>
