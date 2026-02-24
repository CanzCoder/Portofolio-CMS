<?php
require_once '../config/db.php';
require_once 'includes/header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $skill_name = trim($_POST['skill_name']);
    $percentage = (int) $_POST['percentage'];
    $category   = trim($_POST['category']);

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE skills SET skill_name=?, percentage=?, category=? WHERE id=?");
        $stmt->execute([$skill_name, $percentage, $category, $_POST['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO skills (skill_name, percentage, category) VALUES (?, ?, ?)");
        $stmt->execute([$skill_name, $percentage, $category]);
    }

    header("Location: skills.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: skills.php");
    exit();
}

// Fetch All
$stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="section-title" style="text-align: left;">Manage Skills</h2>

<div class="skills-grid">
    <div class="skill-card">
        <h3>Add New Skill</h3>
        <form method="POST">
            <div class="form-group">
                <label>Skill Name</label>
                <input type="text" name="skill_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Proficiency (%)</label>
                <input type="number" name="percentage" class="form-control" min="1" max="100" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="Frontend / Backend / Design">
            </div>

            <button type="submit" class="btn">Add Skill</button>
        </form>
    </div>
    
    <div class="table-container" style="grid-column: span 2;">
        <table>
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Level</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($skills as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['skill_name']) ?></td>
                    <td>
                        <div class="progress-bar" style="width: 100px;">
                            <div class="progress" style="width: <?= $s['percentage'] ?>%;"></div>
                        </div>
                        <?= $s['percentage'] ?>%
                    </td>
                    <td><?= htmlspecialchars($s['category']) ?></td>
                    <td>
                        <a href="skills.php?delete=<?= $s['id'] ?>" style="color:#ef4444;" onclick="return confirm('Delete?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>