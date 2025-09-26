<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit Student</h2>
<form action="" method="POST" class="w-50">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= $row['name']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control" value="<?= $row['course']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Year Level</label>
        <select name="year_level" class="form-control" required>
            <option <?= $row['year_level']=='1st Year'?'selected':''; ?>>1st Year</option>
            <option <?= $row['year_level']=='2nd Year'?'selected':''; ?>>2nd Year</option>
            <option <?= $row['year_level']=='3rd Year'?'selected':''; ?>>3rd Year</option>
            <option <?= $row['year_level']=='4th Year'?'selected':''; ?>>4th Year</option>
        </select>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="select.php" class="btn btn-secondary">Back</a>
</form>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course', year_level='$year_level' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success mt-3'>Student Updated Successfully</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
