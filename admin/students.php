<?php
include 'db.php';

// Handle add or update
if (isset($_POST['submit'])) {
    $id           = $_POST['id'];
    $name         = $_POST['name'];
    $email        = $_POST['email'];
    $phone        = $_POST['phone'];
    $class        = $_POST['class'];
    $section      = $_POST['section'];
    $name_parent  = $_POST['name_parent'];
    $email_parent = $_POST['email_parent'];
    $phone_parent = $_POST['phone_parent'];

    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, class=?, section=?, name_parent=?, email_parent=?, phone_parent=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $name, $email, $phone, $class, $section, $name_parent, $email_parent, $phone_parent, $id);
        $stmt->execute();
        $msg = "Student updated!";
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO students (name, email, phone, class, section, name_parent, email_parent, phone_parent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $email, $phone, $class, $section, $name_parent, $email_parent, $phone_parent);
        $stmt->execute();
        $msg = "Student added!";
    }
    header("Location: students.php?msg=" . urlencode($msg));
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: students.php?msg=Student+deleted");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
}

// Search
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM students";
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $query .= " WHERE name LIKE '%$search%' OR class LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$students = $conn->query($query);
?>
<?php
include 'db.php';

if (isset($_GET['class_name'])) {
    $class = $conn->real_escape_string($_GET['class_name']);
    $sections = $conn->query("SELECT DISTINCT section_class FROM classes WHERE class_name = '$class'");

    echo "<option value=''>-- Select Section --</option>";
    while ($s = $sections->fetch_assoc()) {
        echo "<option value='{$s['section_class']}'>{$s['section_class']}</option>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">
<h2><?= $edit ? "Edit Student" : "Add Student" ?></h2>
<?php if (isset($_GET['msg'])) echo "<p style='color:green'>" . htmlspecialchars($_GET['msg']) . "</p>"; ?>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $edit['name'] ?? '' ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $edit['email'] ?? '' ?>" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="<?= $edit['phone'] ?? '' ?>"><br><br>

    <label>Class:</label><br>
    <select name="class" id="class" onchange="fetchSections(this.value)" required>
        <option value="">-- Select Class --</option>
        <?php
        $classes = $conn->query("SELECT DISTINCT class_name FROM classes");
        while ($c = $classes->fetch_assoc()) {
            $selected = ($edit && $edit['class'] == $c['class_name']) ? "selected" : "";
            echo "<option value='{$c['class_name']}' $selected>{$c['class_name']}</option>";
        }
        ?>
    </select><br><br>

    <label>Section:</label><br>
    <select name="section" id="section" required>
        <option value="<?= $edit['section'] ?? '' ?>"><?= $edit['section'] ?? '-- Select Section --' ?></option>
    </select><br><br>

    <label>Parent Name:</label><br>
    <input type="text" name="name_parent" value="<?= $edit['name_parent'] ?? '' ?>" required><br><br>

    <label>Parent Email:</label><br>
    <input type="email" name="email_parent" value="<?= $edit['email_parent'] ?? '' ?>" required><br><br>

    <label>Parent Phone:</label><br>
    <input type="text" name="phone_parent" value="<?= $edit['phone_parent'] ?? '' ?>"><br><br>

    <button type="submit" name="submit"><?= $edit ? "Update" : "Add" ?></button>
</form>

<hr>

<h2>Search Students</h2>
<form method="get">
    <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Search by name/class">
    <button type="submit">Search</button>
</form>

<h2>Student List</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Class</th><th>Section</th>
        <th>Parent Name</th><th>Parent Email</th><th>Parent Phone</th>
        <th>Actions</th>
    </tr>
    <?php while ($s = $students->fetch_assoc()): ?>
    <tr>
        <td><?= $s['name'] ?></td>
        <td><?= $s['email'] ?></td>
        <td><?= $s['phone'] ?></td>
        <td><?= $s['class'] ?></td>
        <td><?= $s['section'] ?></td>
        <td><?= $s['name_parent'] ?></td>
        <td><?= $s['email_parent'] ?></td>
        <td><?= $s['phone_parent'] ?></td>
        <td>
            <a href="?edit=<?= $s['id'] ?>">Edit</a> |
            <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function fetchSections(className) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "get_sections.php?class_name=" + encodeURIComponent(className), true);
    xhr.onload = function () {
        document.getElementById("section").innerHTML = this.responseText;
    };
    xhr.send();
}
</script>


</main>
</div>
</body>
</html>
