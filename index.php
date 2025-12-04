<?php
require_once 'includes/auth.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoBeat - Feel the Music</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .landing-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            color: white;
        }
        
        .landing-content {
            max-width: 800px;
            padding: 40px;
        }
        
        .landing-content h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .landing-content p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .landing-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .landing-actions .btn {
            font-size: 1.2rem;
            padding: 18px 35px;
        }
        
        .features {
            margin-top: 60px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .feature {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        
        .feature h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .feature p {
            font-size: 1rem;
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .landing-content h1 {
                font-size: 2.5rem;
            }
            
            .landing-content p {
                font-size: 1.2rem;
            }
            
            .landing-actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="landing-page">
        <div class="landing-content">
            <h1>EchoBeat</h1>
            <p>Your personal music platform. Upload, organize, and enjoy your music collection with a beautiful, modern interface.</p>
            
            <div class="landing-actions">
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="login.php" class="btn btn-outline">Login</a>
            </div>
            
            <div class="features">
                <div class="feature">
                    <h3>🎵 Upload Music</h3>
                    <p>Upload your favorite tracks in various formats including MP3, WAV, and OGG.</p>
                </div>
                
                <div class="feature">
                    <h3>🎧 Advanced Player</h3>
                    <p>Enjoy your music with our feature-rich player including playlist support and keyboard shortcuts.</p>
                </div>
                
                <div class="feature">
                    <h3>📱 Responsive Design</h3>
                    <p>Access your music library from any device with our mobile-friendly interface.</p>
                </div>
                
                <div class="feature">
                    <h3>🔒 Secure & Private</h3>
                    <p>Your music and data are protected with modern security practices and encryption.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
