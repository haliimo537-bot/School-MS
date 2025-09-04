<?php
include("db.php");

// Fetch classes for dropdown
$classes = $conn->query("SELECT * FROM classes");

// Add subject
if (isset($_POST['add'])) {
    $subject_name = $_POST['subject_name'];
    $class_name = $_POST['class_name'];

    $conn->query("INSERT INTO subjects (subject_name, class_name) VALUES ('$subject_name', '$class_name')");
}

// Update subject
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $subject_name = $_POST['subject_name'];
    $class_name = $_POST['class_name'];

    $conn->query("UPDATE subjects SET subject_name='$subject_name', class_name='$class_name' WHERE id=$id");
}

// Delete subject
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM subjects WHERE id=$id");
}

// Edit mode
$edit_mode = false;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $edit_row = $conn->query("SELECT * FROM subjects WHERE id=$edit_id")->fetch_assoc();
}

$subjects = $conn->query("SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects Management</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">

<h2>Subjects Management</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit_mode ? $edit_row['id'] : '' ?>">

    <label>Subject Name:</label>
    <input type="text" name="subject_name" value="<?= $edit_mode ? $edit_row['subject_name'] : '' ?>" required>

    <label>Class:</label>
    <select name="class_name" required>
        <option value="">-- Select Class --</option>
        <?php while ($class = $classes->fetch_assoc()) { ?>
            <option value="<?= $class['class_name'] ?>" <?= ($edit_mode && $edit_row['class_name'] == $class['class_name']) ? 'selected' : '' ?>>
                <?= $class['class_name'] ?> (<?= $class['section_class'] ?>)
            </option>
        <?php } ?>
    </select>

    <button type="submit" name="<?= $edit_mode ? 'update' : 'add' ?>">
        <?= $edit_mode ? 'Update Subject' : 'Add Subject' ?>
    </button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Class</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $subjects->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['subject_name'] ?></td>
                <td><?= $row['class_name'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>"><button>Edit</button></a>
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this subject?')"><button>Delete</button></a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</main>
</div>
</body>
</html>