<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$settings = getSettings($pdo);

// Handle Contact Form
$msg_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $message])) {
            $msg_status = "Message sent successfully!";
            // Send Email Logic here if needed
        } else {
            $msg_status = "Failed to send message.";
        }
    } else {
        $msg_status = "All fields are required.";
    }
}

// Fetch Content
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
$experience_items = $pdo->query("SELECT * FROM experience ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Parse Skills for Grid
$skills_raw = $settings['skills_list'] ?? 'React, Django, Python, MySQL, JavaScript, Git';
$skills = array_filter(array_map('trim', explode(',', $skills_raw)));

// Icon Mapping
function getSkillIcon($skill)
{
    $s = strtolower($skill);
    if (strpos($s, 'react') !== false) return 'fab fa-react';
    if (strpos($s, 'python') !== false) return 'fab fa-python';
    if (strpos($s, 'php') !== false) return 'fab fa-php';
    if (strpos($s, 'js') !== false || strpos($s, 'javascript') !== false) return 'fab fa-js';
    if (strpos($s, 'git') !== false) return 'fab fa-git-alt';
    if (strpos($s, 'css') !== false) return 'fab fa-css3-alt';
    if (strpos($s, 'html') !== false) return 'fab fa-html5';
    if (strpos($s, 'node') !== false) return 'fab fa-node';
    if (strpos($s, 'db') !== false || strpos($s, 'sql') !== false) return 'fas fa-database';
    return 'fas fa-code'; // Default
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?php echo htmlspecialchars($settings['theme'] ?? 'default'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['hero_title']); ?> | Full-Stack Developer</title>

    <!-- Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link id="theme-stylesheet" rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Theme Loader -->
    <script src="js/theme-loader.js"></script>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>

<body>
    <canvas id="bg-canvas"></canvas>
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <nav class="navbar glass-effect">
        <div class="container">
            <a href="#" class="logo">PORTFOLIO<span>.</span></a>
            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#blog">Blog</a></li>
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
        <div class="container" style="display:flex; align-items:center; gap:3rem; flex-wrap:wrap;">
            <!-- Profile Photo -->
            <div class="profile-photo" style="flex-shrink:0;">
                <?php if (!empty($settings['profile_image'])): ?>
                    <img src="<?php echo htmlspecialchars($settings['profile_image']); ?>" alt="Profile" style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:3px solid var(--primary-color); box-shadow:0 0 30px rgba(45, 225, 252, 0.3); transition:transform 0.3s ease;">
                <?php else: ?>
                    <div style="width:150px; height:150px; border-radius:50%; background:linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display:flex; align-items:center; justify-content:center; font-size:3rem; font-weight:700; color:#000; border:3px solid var(--primary-color); box-shadow:0 0 30px rgba(45, 225, 252, 0.3);">
                        <?php echo strtoupper(substr($settings['hero_title'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Hero Content -->
            <div class="hero-content" style="flex:1; min-width:300px;">
                <h1 class="hero-title">
                    Hi, I'm <span style="color:var(--primary-color);"><?php echo htmlspecialchars($settings['hero_title']); ?></span>
                </h1>
                <h2 style="font-size:2rem; margin-bottom:1rem; color:var(--text-color);">Full-Stack Developer</h2>
                <p><?php echo htmlspecialchars($settings['hero_subtitle'] ?? 'I build scalable web apps using React & Django.'); ?></p>

                <div class="hero-btns">
                    <a href="#projects" class="btn btn-primary">View Projects</a>
                    <?php if (!empty($settings['resume_url'])): ?>
                        <a href="<?php echo htmlspecialchars($settings['resume_url']); ?>" target="_blank" class="btn btn-outline">Download Resume <i class="fas fa-download"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="glass-card">
                <p style="font-size:1.1rem; margin-bottom:1.5rem;">
                    <?php echo nl2br(htmlspecialchars($settings['about_text'])); ?>
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:1rem;">
                    <span style="background:rgba(255,255,255,0.1); padding:5px 15px; border-radius:20px; font-weight:600;"><i class="fas fa-check" style="color:var(--secondary-color);"></i> MCA Student</span>
                    <span style="background:rgba(255,255,255,0.1); padding:5px 15px; border-radius:20px; font-weight:600;"><i class="fas fa-check" style="color:var(--secondary-color);"></i> React & Django Dev</span>
                    <span style="background:rgba(255,255,255,0.1); padding:5px 15px; border-radius:20px; font-weight:600;"><i class="fas fa-check" style="color:var(--secondary-color);"></i> AI Enthusiast</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="container">
            <h2 class="section-title">Technical Skills</h2>
            <div class="skills-grid-icons">
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-item">
                        <i class="<?php echo getSkillIcon($skill); ?>"></i>
                        <span><?php echo htmlspecialchars($skill); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2 class="section-title">Featured Projects</h2>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card glass-card">
                        <div class="project-image">
                            <?php if ($project['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                            <?php else: ?>
                                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#222; color:#555;">No Preview</div>
                            <?php endif; ?>
                        </div>
                        <div class="project-content">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p style="font-size:0.9rem; opacity:0.8; margin:0.5rem 0 1rem; height:40px; overflow:hidden;">
                                <?php echo htmlspecialchars(substr($project['description'], 0, 80)) . '...'; ?>
                            </p>

                            <!-- Dummy Badges (In real app, add a 'tags' column to projects table) -->
                            <div class="project-badges">
                                <span class="project-badge">Full Stack</span>
                                <span class="project-badge">Web</span>
                            </div>

                            <div style="margin-top:1rem; display:flex; gap:0.5rem;">
                                <?php if ($project['repo_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['repo_url']); ?>" target="_blank" class="btn btn-outline" style="padding:0.4rem 1rem; font-size:0.8rem;"><i class="fab fa-github"></i> GitHub</a>
                                <?php endif; ?>
                                <?php if ($project['project_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="btn btn-primary" style="padding:0.4rem 1rem; font-size:0.8rem;">Live Demo</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="experience">
        <div class="container">
            <h2 class="section-title">Experience & Education</h2>
            <div class="timeline">
                <?php if (empty($experience_items)): ?>
                    <p>No experience added yet.</p>
                <?php else: ?>
                    <?php foreach ($experience_items as $item): ?>
                        <div class="timeline-item">
                            <span class="timeline-date"><?php echo htmlspecialchars($item['duration']); ?></span>
                            <h3 class="timeline-role"><?php echo htmlspecialchars($item['role']); ?></h3>
                            <div class="timeline-company"><?php echo htmlspecialchars($item['company']); ?></div>
                            <?php if ($item['description']): ?>
                                <p style="font-size:0.95rem; opacity:0.8;"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Dynamic Blog Section -->
    <section id="blog">
        <div class="container">
            <h2 class="section-title">Latest Articles</h2>
            <div class="projects-grid"> <!-- Reusing grid layout -->
                <?php
                // Fetch Blog Posts
                $stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 3");
                $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($posts)): ?>
                    <p class="glass-card" style="grid-column: 1 / -1; text-align:Center;">No articles posted yet.</p>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="glass-card" style="padding: 1.5rem; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <h3 style="margin-bottom:0.5rem; color:var(--primary-color);"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p style="opacity:0.6; font-size:0.8rem; margin-bottom:1rem;"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></p>
                                <p style="font-size:0.9rem; opacity:0.9; margin-bottom:1rem;">
                                    <?php echo htmlspecialchars(substr($post['content'], 0, 120)) . '...'; ?>
                                </p>
                            </div>
                            <!-- If you had a single post page, you'd link it here. For now, we can maybe show a 'Read More' modal or just expand it. Keeping it simple as requested. -->
                            <!-- <a href="post.php?id=<?php echo $post['id']; ?>" class="btn-outline" style="align-self:start; padding:0.4rem 1rem; font-size:0.8rem;">Read More</a> -->
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <?php if ($msg_status): ?>
                <div class="alert glass-card"><?php echo $msg_status; ?></div>
            <?php endif; ?>
            <div class="contact-grid">
                <div class="glass-card" style="display:flex; flex-direction:column; justify-content:center;">
                    <h3 style="margin-bottom:1rem;">Let's Connect</h3>
                    <p style="margin-bottom:2rem; opacity:0.8;">I'm currently looking for new opportunities. Whether you have a question or just want to say hi, I'll try my best to get back to you!</p>

                    <div style="display:flex; gap:1rem; font-size:1.5rem;">
                        <a href="https://github.com/santhoshkumarvk018" target="_blank"><i class="fab fa-github"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <a href="mailto:admin@example.com"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>

                <form method="POST" class="glass-card">
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <textarea name="message" rows="4" placeholder="Message" required></textarea>
                    <button type="submit" name="send_message" class="btn btn-primary" style="width:100%;">Send Message</button>
                    <!-- Map can go here if desired, or kept simpler as requested -->
                </form>
            </div>
        </div>
    </section>

    <footer style="padding:2rem 0; text-align:center; opacity:0.6; font-size:0.9rem; border-top:1px solid rgba(255,255,255,0.05);">
        <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['hero_title']); ?>. Built with PHP & MySQL.</p>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/switcher.js"></script>
</body>

</html>