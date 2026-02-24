<?php
require_once '../config/db.php';
require_once 'includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: messages.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<h2 class="section-title" style="text-align: left;">Messages</h2>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($messages as $m): ?>
            <tr>
                <td><?= date('M d, Y', strtotime($m['created_at'])) ?></td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>" style="color:var(--accent);"><?= htmlspecialchars($m['email']) ?></a></td>
                <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                <td>
                    <a href="messages.php?delete=<?= $m['id'] ?>" style="color:#ef4444;" onclick="return confirm('Delete message?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
