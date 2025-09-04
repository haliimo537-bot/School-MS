<?php
include 'db.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: view_students.php?msg=Student+deleted");
    exit;
}

// Filters
$search = $_GET['search'] ?? '';
$filter_class = $_GET['filter_class'] ?? '';
$filter_section = $_GET['filter_section'] ?? '';

// Conditions
$conditions = [];

if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $conditions[] = "(name LIKE '%$search%' OR class LIKE '%$search%')";
}

if ($filter_class !== '') {
    $filter_class = $conn->real_escape_string($filter_class);
    $conditions[] = "class = '$filter_class'";
}

if ($filter_section !== '') {
    $filter_section = $conn->real_escape_string($filter_section);
    $conditions[] = "section = '$filter_section'";
}

$query = "SELECT * FROM students";
if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}
$query .= " ORDER BY id DESC";
$students = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="view_student">
<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">

<h2>Search & Filter Students</h2>

<?php if (isset($_GET['msg'])): ?>
    <p style='color:green'><?= htmlspecialchars($_GET['msg']) ?></p>
<?php endif; ?>

<form method="get" style="margin-bottom: 20px;">
    <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Search by name/class">

    <select name="filter_class" onchange="this.form.submit()">
        <option value="">-- Filter by Class --</option>
        <?php
        $class_result = $conn->query("SELECT DISTINCT class FROM students");
        while ($c = $class_result->fetch_assoc()) {
            $selected = ($filter_class == $c['class']) ? "selected" : "";
            echo "<option value='{$c['class']}' $selected>{$c['class']}</option>";
        }
        ?>
    </select>

    <select name="filter_section" onchange="this.form.submit()">
        <option value="">-- Filter by Section --</option>
        <?php
        $section_result = $conn->query("SELECT DISTINCT section FROM students");
        while ($s = $section_result->fetch_assoc()) {
            $selected = ($filter_section == $s['section']) ? "selected" : "";
            echo "<option value='{$s['section']}' $selected>{$s['section']}</option>";
        }
        ?>
    </select>

    <button type="submit">Search</button>
</form>

<h2>Student List</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Class</th><th>Section</th>
        <th>Parent Name</th><th>Parent Email</th><th>Parent Phone</th>
        <th>Actions</th>
    </tr>
    <?php if ($students->num_rows > 0): ?>
        <?php while ($s = $students->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td><?= htmlspecialchars($s['phone']) ?></td>
            <td><?= htmlspecialchars($s['class']) ?></td>
            <td><?= htmlspecialchars($s['section']) ?></td>
            <td><?= htmlspecialchars($s['name_parent']) ?></td>
            <td><?= htmlspecialchars($s['email_parent']) ?></td>
            <td><?= htmlspecialchars($s['phone_parent']) ?></td>
            <td>
                <a href="add_student.php?edit=<?= $s['id'] ?>">Edit</a> |
                <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="9">No students found.</td></tr>
    <?php endif; ?>
</table>

</main>
</div>
</body>
</html>