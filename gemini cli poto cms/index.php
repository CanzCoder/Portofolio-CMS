<?php
require_once 'config/db.php';

// Fetch Data
$about = $pdo->query("SELECT * FROM about LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$skills = $pdo->query("SELECT * FROM skills ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$portfolio = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Handle Contact Form
$msg_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    if($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $msg_sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $about['fullname'] ?? 'Portfolio' ?> - Developer Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="#" class="logo"><?= explode(' ', $about['fullname'] ?? 'My Portfolio')[0] ?>.</a>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#contact" class="btn">Contact Me</a>
                <a href="admin/login.php" style="margin-left: 15px; color: var(--text-muted); font-size: 0.9rem; border: 1px solid var(--border); padding: 8px 15px; border-radius: 8px;"><i class="fas fa-user-shield"></i> Admin</a>
            </div>
        </nav>
    </div>
</header>

<!-- Hero -->
<section id="home" class="hero">
    <div class="hero-content">
        <h1>Hello, I'm <span style="color:var(--accent);"><?= $about['fullname'] ?? 'Developer' ?></span></h1>
        <p>
        <?= !empty($about['bio']) 
            ? substr($about['bio'], 0, 100) . '...' 
            : 'Building digital experiences.'; ?>
        </p>
        <a href="#portfolio" class="btn">View My Work</a>
    </div>
</section>

<!-- About -->
<section id="about" class="about">
    <div class="container">
        <h2 class="section-title">About Me</h2>
        <div class="about-grid">
            <div class="about-img">
                <?php if(!empty($about['image'])): ?>
                    <img src="uploads/<?= $about['image'] ?>" alt="Profile">
                <?php else: ?>
                    <div style="width:100%; height:400px; background:#222; display:flex; align-items:center; justify-content:center;">No Image</div>
                <?php endif; ?>
            </div>
            <div class="about-text">
                <h3>Who am I?</h3>
                <p style="margin:20px 0; color:var(--text-muted);">
                    <?= nl2br($about['bio'] ?? '') ?>
                </p>
                <div class="info-item">
                    <i class="fas fa-envelope" style="color:var(--accent); margin-right:10px;"></i> 
                    <?= $about['email'] ?? 'email@example.com' ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills -->
<section id="skills" class="skills">
    <div class="container">
        <h2 class="section-title">My Skills</h2>
        <div class="skills-grid">
            <?php foreach($skills as $s): ?>
            <div class="skill-card">
                <div style="display:flex; justify-content:space-between;">
                    <h4><?= htmlspecialchars($s['skill_name']) ?></h4>
                    <span><?= $s['percentage'] ?>%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress" style="width: <?= $s['percentage'] ?>%;"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Portfolio -->
<section id="portfolio" class="portfolio">
    <div class="container">
        <h2 class="section-title">Recent Work</h2>
        <div class="portfolio-grid">
            <?php foreach($portfolio as $p): ?>
            <div class="portfolio-item">
                <div class="portfolio-img">
                    <img src="uploads/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['title']) ?>">
                </div>
                <div class="portfolio-info">
                    <h3><?= htmlspecialchars($p['title']) ?></h3>
                    <p><?= htmlspecialchars($p['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="contact">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-form">
            <form method="POST" action="#contact">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" name="send_message" class="btn" style="width:100%; padding: 16px; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<footer>
    <p>&copy; <?= date('Y') ?> <?= $about['fullname'] ?? 'Portfolio' ?>. All rights reserved.</p>
    <p style="font-size:0.8rem;margin-top:10px;">
        <a href="admin/login.php">Admin Login</a>
    </p>
</footer>

<?php if($msg_sent): ?>
<script>
Swal.fire({
    title: 'Message Sent!',
    text: 'Thank you for contacting me.',
    icon: 'success',
    background: '#1e1e1e',
    color: '#fff'
});
</script>
<?php endif; ?>

</body>
</html>