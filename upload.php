<?php
require_once 'includes/auth.php';
require_once 'classes/Music.php';

requireLogin();
$user = getCurrentUser();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    
    if (empty($title) || empty($artist)) {
        $error = 'Title and artist are required';
    } elseif (!isset($_FILES['music_file']) || $_FILES['music_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a valid music file';
    } else {
        $music = new Music();
        $result = $music->uploadMusic($user['id'], $title, $artist, $_FILES['music_file']);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Music - EchoBeat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="upload-container">
                <h1>Upload Your Music</h1>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                        <a href="dashboard.php">Go to Dashboard</a>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" class="upload-form">
                    <div class="form-group">
                        <label for="title">Song Title</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="artist">Artist</label>
                        <input type="text" id="artist" name="artist" required 
                               value="<?php echo htmlspecialchars($_POST['artist'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="music_file">Music File</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <input type="file" id="music_file" name="music_file" accept="audio/*" required>
                            <div class="file-upload-text">
                                <p>Drag and drop your music file here or click to browse</p>
                                <small>Supported formats: MP3, WAV, OGG, M4A</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Upload Music</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <script src="assets/js/upload.js"></script>
</body>
</html>
