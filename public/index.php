<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$msg_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $message])) {
            $msg_status = "Message sent successfully!";
        } else {
            $msg_status = "Failed to send message.";
        }
    } else {
        $msg_status = "All fields are required.";
    }
}

$settings = getSettings($pdo);

$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['hero_title']); ?> | Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- GSAP & Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<body>
    <canvas id="bg-canvas"></canvas>
    
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Navigation -->
    <nav class="navbar glass-effect">
        <div class="container">
            <a href="#" class="logo">PORTFOLIO<span class="dot">.</span></a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#projects">Work</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="burger">
                <div class="line1"></div>
                <div class="line2"></div>
                <div class="line3"></div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container hero-content">
            <h1 class="glitch-text" data-text="<?php echo htmlspecialchars($settings['hero_title']); ?>"><?php echo htmlspecialchars($settings['hero_title']); ?></h1>
            <p><?php echo htmlspecialchars($settings['hero_subtitle']); ?></p>
            <div class="hero-btns">
                <a href="#projects" class="btn btn-primary glow-effect">View Work</a>
                <a href="#contact" class="btn btn-outline">Contact Me</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <div class="arrow">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title" data-text="About Me">About Me</h2>
            <div class="about-content glass-card tilt-card">
                <div class="about-text">
                    <p><?php echo nl2br(htmlspecialchars($settings['about_text'])); ?></p>
                    <div class="skills-tags">
                        <span>PHP</span>
                        <span>JavaScript</span>
                        <span>WebGL</span>
                        <span>MySQL</span>
                        <span>React</span>
                        <span>Three.js</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects">
        <div class="container">
            <h2 class="section-title" data-text="My Work">My Work</h2>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                <div class="project-card glass-card tilt-card">
                    <div class="project-image">
                        <?php if ($project['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        <?php else: ?>
                            <div class="placeholder-img">No Image</div>
                        <?php endif; ?>
                        <div class="overlay">
                            <div class="links">
                                <?php if ($project['project_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" title="Live"><i class="fas fa-external-link-alt"></i></a>
                                <?php endif; ?>
                                <?php if ($project['repo_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['repo_url']); ?>" target="_blank" title="Code"><i class="fab fa-github"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p><?php echo htmlspecialchars($project['description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title" data-text="Get In Touch">Get In Touch</h2>
            <?php if ($msg_status): ?>
                <div class="alert glass-card"><?php echo $msg_status; ?></div>
            <?php endif; ?>
            <form method="POST" class="contact-form glass-card tilt-card">
                <div class="input-group">
                    <input type="text" name="name" required>
                    <label>Your Name</label>
                </div>
                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>Your Email</label>
                </div>
                <div class="input-group">
                    <textarea name="message" rows="5" required></textarea>
                    <label>Your Message</label>
                </div>
                <button type="submit" name="send_message" class="btn btn-primary glow-effect">Send Message <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Portfolio.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
