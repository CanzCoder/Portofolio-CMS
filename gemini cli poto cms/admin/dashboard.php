<?php
require_once '../config/db.php';
require_once 'includes/header.php';

// Stats
$projects_count = $pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();
$skills_count = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$messages_count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
?>

<h2 class="section-title" style="text-align: left; margin-bottom: 20px;">Dashboard</h2>

<div class="skills-grid">
    <div class="skill-card" style="text-align:center;">
        <h3>Portfolio Projects</h3>
        <p style="font-size: 3rem; color: var(--accent); font-weight: bold;"><?= $projects_count ?></p>
        <a href="portfolio.php" class="btn" style="margin-top:10px;">Manage</a>
    </div>
    <div class="skill-card" style="text-align:center;">
        <h3>Skills Listed</h3>
        <p style="font-size: 3rem; color: var(--accent); font-weight: bold;"><?= $skills_count ?></p>
        <a href="skills.php" class="btn" style="margin-top:10px;">Manage</a>
    </div>
    <div class="skill-card" style="text-align:center;">
        <h3>New Messages</h3>
        <p style="font-size: 3rem; color: var(--accent); font-weight: bold;"><?= $messages_count ?></p>
        <a href="messages.php" class="btn" style="margin-top:10px;">Read</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
