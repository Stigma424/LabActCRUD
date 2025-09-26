<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Student Records</h2>

    <form method="GET" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name, email, course, or year" 
               value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="select.php" class="btn btn-secondary ms-2">Reset</a>
    </form>

    <a href="insert.php" class="btn btn-success mb-3">Add Student</a>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Year Level</th><th>Actions</th>
        </tr>
        <?php
        $where = "";
        if (isset($_GET['search']) && $_GET['search'] != "") {
            $search = $conn->real_escape_string($_GET['search']);
            $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR course LIKE '%$search%' OR year_level LIKE '%$search%'";
        }

        $result = $conn->query("SELECT * FROM students $where ORDER BY id DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course']}</td>
                <td>{$row['year_level']}</td>
                <td>
                    <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
