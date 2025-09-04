<?php
include("db.php");
$msg = "";

// Handle batch fees insert
if (isset($_POST['submit_all_fees'])) {
    $class_name = $_POST['class'];
    $section_class = $_POST['section'];

    $student_ids = $_POST['student_id'] ?? [];
    $amounts = $_POST['amount'] ?? [];
    $statuses = $_POST['status'] ?? [];
    $due_dates = $_POST['due_date'] ?? [];

    $stmt = $conn->prepare("INSERT INTO fees (student_id, class_name, section_class, amount, status, due_date, payment_date) VALUES (?, ?, ?, ?, ?, ?, ?)");

    $count = 0;
    foreach ($student_ids as $sid) {
        $amount = $amounts[$sid] ?? null;
        $status = $statuses[$sid] ?? null;
        $due_date = $due_dates[$sid] ?? null;

        if (!$amount || !$status || !$due_date) continue;

        $payment_date = ($status == 'Paid') ? date('Y-m-d') : null;

        $stmt->bind_param("issdsss", $sid, $class_name, $section_class, $amount, $status, $due_date, $payment_date);
        $stmt->execute();
        $count++;
    }

    $msg = "$count fees recorded successfully.";
}

// Get classes
$classes = $conn->query("SELECT DISTINCT class_name FROM classes");

// Selected class & section
$selected_class = $_POST['class'] ?? '';
$selected_section = $_POST['section'] ?? '';

// Get sections for selected class
$sections = [];
if ($selected_class) {
    $sec_result = $conn->query("SELECT DISTINCT section_class FROM classes WHERE class_name='" . $conn->real_escape_string($selected_class) . "'");
    while ($row = $sec_result->fetch_assoc()) {
        $sections[] = $row['section_class'];
    }
}

// Get students for selected class and section
$students = [];
if ($selected_class && $selected_section) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE class = ? AND section = ?");
    $stmt->bind_param("ss", $selected_class, $selected_section);
    $stmt->execute();
    $students = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fees Management</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="style.css">
    
 <?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">
    <h2>Fees Page</h2>
    <?php if ($msg): ?>
        <p class="success"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="post" id="filterForm">
        <label>Class:</label>
        <select name="class" onchange="document.getElementById('filterForm').submit()" required>
            <option value="">Select Class</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= htmlspecialchars($class['class_name']) ?>" <?= ($class['class_name'] == $selected_class) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($class['class_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($selected_class): ?>
            <label>Section:</label>
            <select name="section" onchange="document.getElementById('filterForm').submit()" required>
                <option value="">Select Section</option>
                <?php foreach ($sections as $sec): ?>
                    <option value="<?= htmlspecialchars($sec) ?>" <?= ($sec == $selected_section) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sec) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </form>

    <?php if ($selected_class && $selected_section && $students->num_rows > 0): ?>
        <form method="post">
            <input type="hidden" name="class" value="<?= htmlspecialchars($selected_class) ?>">
            <input type="hidden" name="section" value="<?= htmlspecialchars($selected_section) ?>">

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = $students->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><input type="number" name="amount[<?= $student['id'] ?>]" step="0.01" min="0" required></td>
                            <td>
                                <select name="status[<?= $student['id'] ?>]" required>
                                    <option value="Paid">Paid</option>
                                    <option value="Not Paid">Not Paid</option>
                                </select>
                            </td>
                            <td><input type="date" name="due_date[<?= $student['id'] ?>]" required></td>

                            <input type="hidden" name="student_id[]" value="<?= $student['id'] ?>">
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" name="submit_all_fees">Submit All Fees</button>
        </form>
    <?php elseif ($selected_class && $selected_section): ?>
        <p>No students found in this class and section.</p>
    <?php endif; ?>
</main>
</div>
</body>
</html>