<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$settings = getSettings($pdo);

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND published_at IS NOT NULL");
$stmt->execute([$slug]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header("Location: blog.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo htmlspecialchars($settings['theme'] ?? 'default'); ?>">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title']); ?> | Blog</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .post-content {
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            font-size: 1.1rem;
        }

        .post-content img {
            max-width: 100%;
            border-radius: 8px;
            margin: 2rem 0;
        }

        .post-content h2,
        .post-content h3 {
            margin-top: 2rem;
            color: var(--primary-color);
        }

        .post-header {
            text-align: center;
            padding: 4rem 0 2rem;
        }

        .post-meta {
            color: var(--light-text);
            font-size: 0.9rem;
            margin-top: 1rem;
        }
    </style>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('user-theme');
            if (savedTheme) document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>

<body>
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <nav class="navbar glass-effect">
        <div class="container">
            <a href="index.php" class="logo">PORTFOLIO<span class="dot">.</span></a>
            <ul class="nav-links">
                <li><a href="index.php#home">Home</a></li>
                <li><a href="blog.php">Blog</a></li>
            </ul>
        </div>
    </nav>

    <article style="padding-top: 80px; padding-bottom: 4rem;">
        <div class="container">
            <div class="post-header">
                <h1 class="hero-title" style="font-size: 3rem; margin-bottom: 0;" data-text="<?php echo htmlspecialchars($post['title']); ?>"><?php echo htmlspecialchars($post['title']); ?></h1>
                <div class="post-meta">Published on <?php echo date('F d, Y', strtotime($post['published_at'])); ?></div>
            </div>

            <?php if ($post['image_url']): ?>
                <div style="max-width: 900px; margin: 0 auto 3rem;">
                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" style="width:100%; border-radius:15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);" alt="Featured">
                </div>
            <?php endif; ?>

            <div class="glass-card post-content">
                <?php echo nl2br($post['content']); // Allow basic line breaks. In a real app we'd use a parser. 
                ?>
            </div>

            <div style="text-align:center; margin-top: 3rem;">
                <a href="blog.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Blog</a>
            </div>
        </div>
    </article>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['hero_title']); ?>.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>