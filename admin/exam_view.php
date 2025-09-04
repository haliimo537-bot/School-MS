<?php
include("db.php");

function calculate_grade($total, $count) {
    if ($count == 0) return "N/A";
    $avg = $total / $count;
    if ($avg >= 90) return "A+";
    if ($avg >= 80) return "A";
    if ($avg >= 70) return "B";
    if ($avg >= 60) return "C";
    if ($avg >= 50) return "D";
    return "F";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Exam Results</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
   
</head>
<body>
<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">

<h2>View Exam Results</h2>

<form method="POST">
    <label>Class:</label>
    <select name="class" required>
        <option value="">Select Class</option>
        <?php
        $classes = $conn->query("SELECT DISTINCT class_name FROM classes");
        while ($row = $classes->fetch_assoc()) {
            $selected = (isset($_POST['class']) && $_POST['class'] == $row['class_name']) ? 'selected' : '';
            echo "<option value='{$row['class_name']}' $selected>{$row['class_name']}</option>";
        }
        ?>
    </select>

    <label>Section:</label>
    <select name="section" required>
        <option value="">Select Section</option>
        <?php
        $sections = $conn->query("SELECT DISTINCT section_class FROM classes");
        while ($row = $sections->fetch_assoc()) {
            $selected = (isset($_POST['section']) && $_POST['section'] == $row['section_class']) ? 'selected' : '';
            echo "<option value='{$row['section_class']}' $selected>{$row['section_class']}</option>";
        }
        ?>
    </select>

    <label>Student Name:</label>
    <input type="text" name="student_name" placeholder="Search by name"
        value="<?= isset($_POST['student_name']) ? htmlspecialchars($_POST['student_name']) : '' ?>">

    <input type="submit" name="view_results" value="View Results">
</form>

<?php
if (isset($_POST['view_results'])) {
    $class = $_POST['class'];
    $section = $_POST['section'];
    $student_name = isset($_POST['student_name']) ? trim($_POST['student_name']) : '';

    // Build query: select all students by class & section
    $query = "SELECT * FROM students WHERE class='$class' AND section='$section'";

    // Optional filter: if student name is given
    if (!empty($student_name)) {
        $student_name_safe = $conn->real_escape_string($student_name);
        $query .= " AND name LIKE '%$student_name_safe%'";
    }

    $students = $conn->query($query);
    $subjects = $conn->query("SELECT DISTINCT subject_name FROM subjects WHERE class_name='$class'");

    $subject_list = [];
    while ($sub = $subjects->fetch_assoc()) {
        $subject_list[] = $sub['subject_name'];
    }

    if ($students->num_rows > 0): ?>
        <table>
            <tr>
                <th>Student Name</th>
                <?php foreach ($subject_list as $subject): ?>
                    <th><?= htmlspecialchars($subject) ?></th>
                <?php endforeach; ?>
                <th>Total</th>
                <th>Grade</th>
            </tr>

            <?php while ($stu = $students->fetch_assoc()):
                $student_id = $stu['id'];
                $name = $stu['name'];

                // Get student marks for the class & section
                $marks_q = $conn->query("SELECT subject_name, marks FROM exam_marks WHERE student_id='$student_id' AND class_name='$class' AND section_name='$section'");
                $marks_arr = [];
                while ($m = $marks_q->fetch_assoc()) {
                    $marks_arr[$m['subject_name']] = $m['marks'];
                }

                $total = 0;
                $count = 0;
            ?>
            <tr>
                <td><?= htmlspecialchars($name) ?></td>
                <?php foreach ($subject_list as $subject):
                    $mark = isset($marks_arr[$subject]) ? $marks_arr[$subject] : "-";
                    echo "<td>$mark</td>";
                    if (is_numeric($mark)) {
                        $total += $mark;
                        $count++;
                    }
                endforeach; ?>
                <td><?= $total ?></td>
                <td><?= calculate_grade($total, $count) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No students found for selected class and section<?php if (!empty($student_name)) echo " matching '$student_name'"; ?>.</p>
    <?php endif;
}
?>

</main>
</div>
</body>
</html>
