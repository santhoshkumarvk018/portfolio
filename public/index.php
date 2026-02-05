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
            // Send Email
            $to = "admin@example.com"; // Replace with your email or settings email
            $subject = "New Portfolio Message from $name";
            $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "From: noreply@portfolio.com";

            // mail($to, $subject, $body, $headers); // Uncomment if server is configured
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
<html lang="en" data-theme="<?php echo htmlspecialchars($settings['theme'] ?? 'default'); ?>">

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
    <script>
        // Immediate Theme Loader to prevent FOUC
        (function() {
            const savedTheme = localStorage.getItem('user-theme');
            if (savedTheme) {
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        })();
    </script>
</head>

<body>
    <canvas id="bg-canvas"></canvas>

    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Navigation -->
    <nav class="navbar glass-effect">
        <div class="container">
            <a href="#" class="logo">PORTFOLIO<span class="dot">.</span></a>
            <div style="flex:1; text-align:right;">
                <div id="live-clock" class="nav-clock"></div>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#projects">Work</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
                <!-- Theme Toggle -->
                <li style="margin-left: 2rem;">
                    <label class="theme-switch" for="theme-toggle-btn">
                        <input type="checkbox" id="theme-toggle-btn" />
                        <div class="slider round">
                            <i class="fas fa-sun sun-icon"></i>
                            <i class="fas fa-moon moon-icon"></i>
                        </div>
                    </label>
                </li>
            </ul>
            <div class="burger">
                <div class="line1"></div>
                <div class="line2"></div>
                <div class="line3"></div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero" style="<?php echo !empty($settings['hero_image']) ? 'background-image: url(' . htmlspecialchars($settings['hero_image']) . '); background-size: cover; background-position: center;' : ''; ?>">
        <div class="container hero-content">
            <?php if (!empty($settings['profile_image'])): ?>
                <div class="profile-img-container" style="margin-bottom: 2rem;">
                    <img src="<?php echo htmlspecialchars($settings['profile_image']); ?>" alt="Profile" class="profile-img">
                </div>
            <?php endif; ?>
            <h1 class="hero-title" data-text="<?php echo htmlspecialchars($settings['hero_title']); ?>"><?php echo htmlspecialchars($settings['hero_title']); ?></h1>
            <?php if ($settings['hero_subtitle']): ?>
                <p><?php echo htmlspecialchars($settings['hero_subtitle']); ?></p>
            <?php endif; ?>
            <div class="hero-btns">
                <a href="#projects" class="btn btn-primary glow-effect">View Work</a>
                <?php if (!empty($settings['resume_url'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['resume_url']); ?>" target="_blank" class="btn btn-outline" style="margin-left: 10px; margin-right: 10px;">Resume <i class="fas fa-file-alt"></i></a>
                <?php endif; ?>
                <a href="#about" class="btn btn-outline">My Skills</a>
                <a href="#contact" class="btn btn-outline" style="margin-left: 10px;">Contact Me</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <!-- ... -->
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title" data-text="About Me">About Me</h2>
            <div class="about-content glass-card tilt-card">
                <div class="about-text">
                    <p><?php echo nl2br(htmlspecialchars($settings['about_text'])); ?></p>

                    <?php
                    $skills_raw = $settings['skills_list'] ?? 'PHP, JavaScript, MySQL, HTML, CSS';
                    $skills = array_filter(array_map('trim', explode(',', $skills_raw)));
                    $skill_template = $settings['skills_template'] ?? 'tags';
                    ?>

                    <?php if ($skill_template === 'cards'): ?>
                        <div class="skills-grid">
                            <?php foreach ($skills as $skill): ?>
                                <div class="skill-card"><?php echo htmlspecialchars($skill); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($skill_template === 'minimal'): ?>
                        <div class="skills-minimal">
                            <?php $last_key = array_key_last($skills);
                            foreach ($skills as $key => $skill): ?>
                                <span><?php echo htmlspecialchars($skill); ?></span>
                                <?php if ($key !== $last_key): ?><span class="separator">/</span><?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($skill_template === 'neon'): ?>
                        <div class="skills-neon">
                            <?php foreach ($skills as $skill): ?>
                                <span><?php echo htmlspecialchars($skill); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($skill_template === 'orb'): ?>
                        <div class="skills-orb">
                            <?php foreach ($skills as $skill): ?>
                                <div class="skill-orb"><?php echo htmlspecialchars($skill); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <!-- Default Tags -->
                        <div class="skills-tags">
                            <?php foreach ($skills as $skill): ?>
                                <span><?php echo htmlspecialchars($skill); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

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
            <div class="contact-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: center;">
                <form method="POST" class="contact-form glass-card tilt-card" style="margin:0; width:100%;">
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

                <div class="map-container glass-card tilt-card" style="height: 400px; padding:0; overflow:hidden;">
                    <!-- Placeholder Map - Replace src with your API Key embedded URL -->
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537353153167!3d-37.81720997975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x4045675218ccd90!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2sus!4v1633075678901!5m2!1sen!2sus"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            </div>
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

    <button id="backToTop" class="btn btn-primary" style="display:none; position:fixed; bottom:30px; right:30px; z-index:100; padding:0.8rem 1rem;"><i class="fas fa-arrow-up"></i></button>
    <script src="js/script.js"></script>
</body>

</html>