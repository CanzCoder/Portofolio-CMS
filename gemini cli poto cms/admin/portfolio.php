<?php
require_once '../config/db.php';
require_once 'includes/header.php';

// Handle Add/Edit
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Image Upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $new_name);
            $image = $new_name;
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $sql = "UPDATE portfolio SET title=?, description=?";
        $params = [$title, $description];
        if ($image) {
            $sql .= ", image=?";
            $params[] = $image;
        }
        $sql .= " WHERE id=?";
        $params[] = $id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $message = "Project updated!";
    } else {
        // Insert
        if ($image) {
            $stmt = $pdo->prepare("INSERT INTO portfolio (title, description, image) VALUES (?, ?, ?)");
            $stmt->execute([$title, $description, $image]);
            $message = "Project added!";
        } else {
            $message = "Image is required for new projects.";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: portfolio.php");
    exit();
}

// Search & Pagination
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM portfolio
        WHERE title LIKE ? OR description LIKE ?
        ORDER BY id DESC
        LIMIT ? OFFSET ?";
$count_sql = "SELECT COUNT(*) FROM portfolio WHERE title LIKE ? OR description LIKE ?";

$search_param = "%$search%";

// Get Total Records
$stmt = $pdo->prepare($count_sql);
$stmt->execute([$search_param, $search_param]);
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Get Data
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $search_param, PDO::PARAM_STR);
$stmt->bindValue(2, $search_param, PDO::PARAM_STR);
$stmt->bindValue(3, $limit, PDO::PARAM_INT);
$stmt->bindValue(4, $offset, PDO::PARAM_INT);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Edit Mode
$edit_project = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_project = $stmt->fetch();
}
?>

<h2 class="section-title" style="text-align: left;">Manage Portfolio</h2>

<?php if($message): ?>
    <script>Swal.fire('Notification', '<?= $message ?>', 'success');</script>
<?php endif; ?>

<div class="login-card" style="max-width: 100%; margin-bottom: 40px;">
    <h3><?= $edit_project ? 'Edit Project' : 'Add New Project' ?></h3>
    <form method="POST" enctype="multipart/form-data">
        <?php if($edit_project): ?>
            <input type="hidden" name="id" value="<?= $edit_project['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required value="<?= $edit_project['title'] ?? '' ?>">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= $edit_project['description'] ?? '' ?></textarea>
        </div>
        <div class="form-group">
            <label>Project Image</label>
            <input type="file" name="image" class="form-control" <?= $edit_project ? '' : 'required' ?>>
            <?php if($edit_project && $edit_project['image']): ?>
                <img src="../uploads/<?= $edit_project['image'] ?>" width="100" style="margin-top:10px; border-radius:4px;">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn"><?= $edit_project ? 'Update' : 'Add Project' ?></button>
        <?php if($edit_project): ?>
            <a href="portfolio.php" class="btn" style="background:#555;">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<!-- Search Form -->
<form method="GET" style="margin-bottom: 20px; display:flex; gap:10px;">
    <input type="text" name="search" class="form-control" placeholder="Search projects..." value="<?= htmlspecialchars($search) ?>" style="max-width: 300px;">
    <button type="submit" class="btn"><i class="fas fa-search"></i> Search</button>
    <?php if($search): ?>
        <a href="portfolio.php" class="btn" style="background: #555;">Clear</a>
    <?php endif; ?>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($projects) > 0): ?>
                <?php foreach($projects as $p): ?>
                <tr>
                    <td><img src="../uploads/<?= $p['image'] ?>" width="60" style="border-radius:4px;"></td>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...</td>
                    <td>
                        <a href="portfolio.php?edit=<?= $p['id'] ?>" style="color:var(--accent); margin-right:10px;"><i class="fas fa-edit"></i></a>
                        <a href="portfolio.php?delete=<?= $p['id'] ?>" style="color:#ef4444;" onclick="return confirm('Delete this project?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No projects found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if($total_pages > 1): ?>
<div style="margin-top: 20px; text-align: center;">
    <?php for($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="btn" style="<?= $page == $i ? 'background:var(--accent-hover);' : 'background:#333;' ?> padding: 5px 15px; margin: 0 2px;">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
