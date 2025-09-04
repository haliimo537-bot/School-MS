<?php
include 'db.php';

// Save or Update
if (isset($_POST['submit'])) {
    $id            = $_POST['id'];
    $name          = $_POST['name'];
    $email         = $_POST['email'];
    $phone         = $_POST['phone'];
    $subject       = $_POST['subject'];
    $class_assigned = $_POST['class_assigned'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE teachers SET name=?, email=?, phone=?, subject=?, class_assigned=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $email, $phone, $subject, $class_assigned, $id);
        $stmt->execute();
        $msg = "Teacher updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO teachers (name, email, phone, subject, class_assigned) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $class_assigned);
        $stmt->execute();
        $msg = "Teacher added.";
    }
    header("Location: teachers.php?msg=" . urlencode($msg));
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM teachers WHERE id=" . intval($_GET['delete']));
    header("Location: teachers.php?msg=Teacher+deleted");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM teachers WHERE id=" . intval($_GET['edit']))->fetch_assoc();
}

// Search
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM teachers";
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $query .= " WHERE name LIKE '%$search%' OR subject LIKE '%$search%' OR class_assigned LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$teachers = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">

<h2><?= $edit ? "Edit Teacher" : "Add Teacher" ?></h2>
<?php if (isset($_GET['msg'])) echo "<p style='color:green;'>" . htmlspecialchars($_GET['msg']) . "</p>"; ?>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $edit['name'] ?? '' ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $edit['email'] ?? '' ?>" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="<?= $edit['phone'] ?? '' ?>"><br><br>
<label>Subject:</label><br>
<select name="subject" required>
    <option value="">-- Select Subject --</option>
    <?php
    $subjects = $conn->query("SELECT subject_name FROM subjects");
    while ($subj = $subjects->fetch_assoc()) {
        $selected = ($edit && $edit['subject'] == $subj['subject_name']) ? 'selected' : '';
        echo "<option value='{$subj['subject_name']}' $selected>{$subj['subject_name']}</option>";
    }
    ?>
</select><br><br>

    <label>Class Assigned:</label><br>
    <select name="class_assigned" required>
        <option value="">-- Select Class --</option>
        <?php
        $classes = $conn->query("SELECT class_name, section_class FROM classes");
        while ($row = $classes->fetch_assoc()) {
            $full_class = $row['class_name'] . " - " . $row['section_class'];
            $selected = ($edit && $edit['class_assigned'] == $full_class) ? "selected" : "";
            echo "<option value='$full_class' $selected>$full_class</option>";
        }
        ?>
    </select><br><br>

    <button type="submit" name="submit"><?= $edit ? "Update" : "Add" ?></button>
</form>

<hr>

<h2>Search Teachers</h2>
<form method="get">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, class, or subject">
    <button type="submit">Search</button>
</form>

<h2>Teacher List</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Class Assigned</th><th>Actions</th>
    </tr>
    <?php while ($t = $teachers->fetch_assoc()): ?>
    <tr>
        <td><?= $t['name'] ?></td>
        <td><?= $t['email'] ?></td>
        <td><?= $t['phone'] ?></td>
        <td><?= $t['subject'] ?></td>
        <td><?= $t['class_assigned'] ?></td>
        <td>
            <a href="?edit=<?= $t['id'] ?>">Edit</a> |
            <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Delete this teacher?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>


</main>
</div>
</body>
</html>