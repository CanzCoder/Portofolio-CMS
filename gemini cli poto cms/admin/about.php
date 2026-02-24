<?php
require_once '../config/db.php';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM about LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullname = trim($_POST['fullname']);
    $bio      = trim($_POST['bio']);
    $email    = trim($_POST['email']);

    // Upload Image
    $image = $about['image'] ?? '';

    if (!empty($_FILES['image']['name'])) {

        $allowed = ['jpg','jpeg','png','webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        $fileName = $_FILES['image']['name'];
        $fileTmp  = $_FILES['image']['tmp_name'];
        $fileSize = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            echo "<script>Swal.fire('Error','Format file harus JPG/PNG/WEBP','error');</script>";
            exit;
        }

        if ($fileSize > $maxSize) {
            echo "<script>Swal.fire('Error','Ukuran file maksimal 2MB','error');</script>";
            exit;
        }

        $new_name = 'profile_' . time() . '.' . $ext;

        // Hapus foto lama
        if (!empty($about['image']) && file_exists('../uploads/'.$about['image'])) {
            unlink('../uploads/'.$about['image']);
        }

        move_uploaded_file($fileTmp, '../uploads/' . $new_name);
        $image = $new_name;
    }

    if ($about) {
        $stmt = $pdo->prepare(
            "UPDATE about SET fullname=?, bio=?, email=?, image=? WHERE id=?"
        );
        $stmt->execute([$fullname, $bio, $email, $image, $about['id']]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO about (fullname, bio, email, image) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$fullname, $bio, $email, $image]);
    }

    echo "<script>
        Swal.fire('Success','Profile updated!','success')
        .then(()=>window.location='about.php');
    </script>";
}
?>

<h2 class="section-title">Edit About Me</h2>

<div class="login-card" style="max-width:800px;">
<form method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullname" class="form-control"
               value="<?= $about['fullname'] ?? '' ?>" required>
    </div>

    <div class="form-group">
        <label>Bio</label>
        <textarea name="bio" class="form-control" rows="6" required><?= $about['bio'] ?? '' ?></textarea>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= $about['email'] ?? '' ?>" required>
    </div>

    <div class="form-group">
        <label>Photo</label>
        <input type="file" name="image" class="form-control">

        <?php if (!empty($about['image'])): ?>
            <img src="../uploads/<?= $about['image'] ?>" width="150" style="margin-top:10px;border-radius:10px;">
        <?php endif; ?>
    </div>

    <button type="submit" class="btn">Save Changes</button>

</form>
</div>

<?php require_once 'includes/footer.php'; ?>