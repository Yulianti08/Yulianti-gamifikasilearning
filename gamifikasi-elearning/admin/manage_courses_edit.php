<?php 
require '../config.php';
if (!is_admin()) {
    header("Location: ../login.php");
    exit;
}

$course_id = $_GET['id'];

// --- Ambil data course dari database ---
$query = mysqli_query($conn, "SELECT * FROM courses WHERE id = '$course_id'");
$course = mysqli_fetch_assoc($query);

if (!$course) {
    die("Course tidak ditemukan.");
}

// --- Proses update data ---
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $update = mysqli_query($conn, 
        "UPDATE courses SET 
            title = '$title', 
            description = '$description'
        WHERE id = '$course_id'"
    );

    if ($update) {
        echo "<script>alert('Course berhasil diperbarui'); window.location='manage_courses.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui course');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; }
        .container { width: 500px; margin: 50px auto; background: white; padding: 25px; border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 12px; }
        button { padding: 10px 18px; background: #007bff; border: none; color: white; cursor: pointer; }
        button:hover { background: #0062cc; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Course</h2>

    <form method="POST">
        <label>Judul Course</label>
        <input type="text" name="title" value="<?= $course['title']; ?>" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="5" required><?= $course['description']; ?></textarea>

        <button type="submit" name="update">Update Course</button>
    </form>
</div>

</body>
</html>
