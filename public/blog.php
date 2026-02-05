<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$settings = getSettings($pdo);

// Fetch Published Posts
$stmt = $pdo->query("SELECT * FROM blog_posts WHERE published_at IS NOT NULL ORDER BY published_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo htmlspecialchars($settings['theme'] ?? 'default'); ?>">

<head>
    <meta charset="UTF-8">
    <title>Blog | <?php echo htmlspecialchars($settings['hero_title']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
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
                <li><a href="index.php#projects">Work</a></li>
                <li><a href="blog.php" class="active">Blog</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero" style="height: 50vh; min-height: 400px;">
        <div class="container hero-content">
            <h1 class="hero-title" data-text="Blog">Blog</h1>
            <p>Thoughts, tutorials, and updates.</p>
        </div>
    </section>

    <section class="blog-grid-section" style="padding: 4rem 0;">
        <div class="container">
            <div class="projects-grid">
                <?php if (empty($posts)): ?>
                    <p style="text-align:center; width:100%;">No posts found yet.</p>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="project-card glass-card tilt-card">
                            <div class="project-image">
                                <?php if ($post['image_url']): ?>
                                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-img">Read Article</div>
                                <?php endif; ?>
                                <div class="overlay">
                                    <div class="links">
                                        <a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" title="Read More"><i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="project-info">
                                <span style="font-size:0.8rem; color:var(--primary-color);"><?php echo date('M d, Y', strtotime($post['published_at'])); ?></span>
                                <h3 style="margin-top:0.5rem;"><a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" style="text-decoration:none; color:inherit;"><?php echo htmlspecialchars($post['title']); ?></a></h3>
                                <p><?php echo htmlspecialchars(substr($post['excerpt'], 0, 100)) . '...'; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['hero_title']); ?>.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>