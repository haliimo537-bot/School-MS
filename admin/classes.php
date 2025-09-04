<?php
include 'db.php';

// Add class
if (isset($_POST['submit'])) {
    $class_name = $_POST['class_name'];
    $section_class = $_POST['section_class'];

    // Check if class with same class_name and section exists
    $check = $conn->prepare("SELECT * FROM classes WHERE class_name = ? AND section_class = ?");
    $check->bind_param("ss", $class_name, $section_class);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $msg = "This class and section already exist.";
    } else {
        $stmt = $conn->prepare("INSERT INTO classes (class_name, section_class) VALUES (?, ?)");
        $stmt->bind_param("ss", $class_name, $section_class);
        if ($stmt->execute()) {
            $msg = "Class added successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}

// Delete class
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM classes WHERE id = $delete_id");
    header("Location: classes.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Classes Page</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<body>
<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">


<h2>Add Class</h2>
<?php
if (isset($msg)) echo "<p style='color:green;'>$msg</p>";
if (isset($error)) echo "<p style='color:red;'>$error</p>";
?>

<form method="post">
    <label>Class Name:</label><br>
    <input type="text" name="class_name" required><br><br>

    <label>Section:</label><br>
    <input type="text" name="section_class" required><br><br>

    <button type="submit" name="submit">Add Class</button>
</form>

<hr>

<h2>All Classes</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Class Name</th>
        <th>Section</th>
        <th>Action</th>
    </tr>
    <?php
    $classes = $conn->query("SELECT * FROM classes ORDER BY id DESC");
    while ($c = $classes->fetch_assoc()) {
        echo "<tr>
                <td>{$c['id']}</td>
                <td>" . htmlspecialchars($c['class_name']) . "</td>
                <td>" . htmlspecialchars($c['section_class']) . "</td>
                <td>
                    <a href='classes.php?delete_id={$c['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

</main>
</div>
</body>
</html>