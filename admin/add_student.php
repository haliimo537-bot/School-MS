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
    header("Location: add_student.php?msg=" . urlencode($msg));
    exit;
}

// Edit (if needed)
$edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $edit ? "Edit Student" : "Add Student" ?></title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
