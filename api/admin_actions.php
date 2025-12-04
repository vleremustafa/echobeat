<?php
require_once '../includes/auth.php';
require_once '../classes/User.php';
require_once '../classes/Music.php';

header('Content-Type: text/plain');

// Require admin access
if (!isLoggedIn() || !isAdmin()) {
    echo 'error:Access denied';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action'])) {
    echo 'error:Invalid request';
    exit();
}

$action = $_POST['action'];

switch ($action) {
    case 'delete_user':
        if (!isset($_POST['user_id'])) {
            echo 'error:User ID required';
            exit();
        }
        
        $userId = intval($_POST['user_id']);
        $userClass = new User();
        $result = $userClass->deleteUser($userId);
        
        if ($result['success']) {
            echo 'success:' . $result['message'];
        } else {
            echo 'error:' . $result['message'];
        }
        break;
        
    case 'delete_music':
        if (!isset($_POST['music_id'])) {
            echo 'error:Music ID required';
            exit();
        }
        
        $musicId = intval($_POST['music_id']);
        $music = new Music();
        $result = $music->adminDeleteMusic($musicId);
        
        if ($result['success']) {
            echo 'success:' . $result['message'];
        } else {
            echo 'error:' . $result['message'];
        }
        break;
        
    default:
        echo 'error:Invalid action';
        break;
}
?>
