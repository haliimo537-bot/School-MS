<?php
include("db.php");

$success_msg = "";  // fariinta guusha

// Get sections for selected class
$sections = [];
if (isset($_POST['class'])) {
    $class = $_POST['class'];
    $result = $conn->query("SELECT DISTINCT section_class FROM classes WHERE class_name='$class'");
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row['section_class'];
    }
}

// Insert Marks
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_marks'])) {
    $class = $_POST['class'];
    $section = $_POST['section'];
    $exam_date = $_POST['exam_date'];

    foreach ($_POST['marks'] as $student_id => $subjects) {
        foreach ($subjects as $subject => $mark) {
            $stmt = $conn->prepare("INSERT INTO exam_marks (student_id, class_name, section_name, subject_name, marks, exam_date) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssis", $student_id, $class, $section, $subject, $mark, $exam_date);
            $stmt->execute();
        }
    }
    $success_msg = "Marks submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Exam Marks</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
   
</head>
<body>

<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>

<main class="main-content">

<h2>Add Exam Marks</h2>

<?php if (!empty($success_msg)): ?>
    <div class="success-message"><?= htmlspecialchars($success_msg) ?></div>
<?php endif; ?>

<form method="POST">

    <!-- Class Dropdown -->
    <label>Class:</label>
    <select name="class" onchange="this.form.submit()" required>
        <option value="">Select Class</option>
        <?php
        $res = $conn->query("SELECT DISTINCT class_name FROM classes");
        while ($row = $res->fetch_assoc()) {
            $selected = (isset($_POST['class']) && $_POST['class'] == $row['class_name']) ? "selected" : "";
            echo "<option value='{$row['class_name']}' $selected>{$row['class_name']}</option>";
        }
        ?>
    </select>

    <!-- Section Dropdown -->
    <?php if (!empty($sections)): ?>
        <label>Section:</label>
        <select name="section" onchange="this.form.submit()" required>
            <option value="">Select Section</option>
            <?php foreach ($sections as $sec): ?>
                <option value="<?= htmlspecialchars($sec) ?>" <?= isset($_POST['section']) && $_POST['section'] == $sec ? "selected" : "" ?>><?= htmlspecialchars($sec) ?></option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <!-- Exam Date -->
    <?php if (isset($_POST['section']) && !empty($_POST['section'])): ?>
        <label>Exam Date:</label>
        <input type="date" name="exam_date" required value="<?= isset($_POST['exam_date']) ? htmlspecialchars($_POST['exam_date']) : '' ?>"><br><br>
    <?php endif; ?>

    <!-- Students & Subjects Table -->
    <?php
    if (isset($_POST['class']) && !empty($_POST['class']) && isset($_POST['section']) && !empty($_POST['section'])) {
        $class = $_POST['class'];
        $section = $_POST['section'];

        // Get students in that class and section
        $students = $conn->query("SELECT * FROM students WHERE class='$class' AND section='$section'");
        // Get subjects for that class
        $subjects = $conn->query("SELECT subject_name FROM subjects WHERE class_name='$class'");

        $subject_list = [];
        while ($sub = $subjects->fetch_assoc()) {
            $subject_list[] = $sub['subject_name'];
        }

        if ($students->num_rows > 0 && count($subject_list) > 0): ?>
            <table>
                <tr>
                    <th>Student Name</th>
                    <?php foreach ($subject_list as $subject): ?>
                        <th><?= htmlspecialchars($subject) ?></th>
                    <?php endforeach; ?>
                </tr>
                <?php while ($stu = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($stu['name']) ?></td>
                        <?php foreach ($subject_list as $subject): ?>
                            <td>
                                <input type="number" name="marks[<?= $stu['id'] ?>][<?= htmlspecialchars($subject) ?>]" min="0" max="100" required>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endwhile; ?>
            </table>
            <br>
            <input type="submit" name="submit_marks" value="Submit Marks">
        <?php else: ?>
            <p>No students or subjects found for selected class and section.</p>
        <?php endif;
    }
    ?>
</form>

</main>
</div>
</body>
</html>
