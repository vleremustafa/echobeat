<?php
require_once '../includes/auth.php';
require_once '../classes/Music.php';

header('Content-Type: text/plain');

if (!isLoggedIn()) {
    echo 'error:Not logged in';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['music_id'])) {
    echo 'error:Invalid request';
    exit();
}

$user = getCurrentUser();
$musicId = intval($_POST['music_id']);

$music = new Music();
$result = $music->deleteMusic($musicId, $user['id']);

if ($result['success']) {
    echo 'success:' . $result['message'];
} else {
    echo 'error:' . $result['message'];
}
?>
