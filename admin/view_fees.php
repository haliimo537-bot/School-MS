<?php
include("db.php");
$msg = "";

// Handle delete
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM fees WHERE id = $del_id");
    $msg = "Fee record deleted successfully.";
}

// Handle edit form submit
if (isset($_POST['edit_fee'])) {
    $fee_id = intval($_POST['fee_id']);
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $payment_date = ($status == 'Paid') ? date('Y-m-d') : null;

    $stmt = $conn->prepare("UPDATE fees SET amount=?, status=?, payment_date=? WHERE id=?");
    $stmt->bind_param("sssi", $amount, $status, $payment_date, $fee_id);
    $stmt->execute();
    $msg = "Fee record updated successfully.";
}

// Get classes for dropdown
$classes = $conn->query("SELECT DISTINCT class_name FROM classes");

// Get sections based on selected class
$selected_class = $_GET['class'] ?? '';
$selected_section = $_GET['section'] ?? '';
$search = $_GET['search'] ?? '';

// Get sections for selected class
$sections = [];
if ($selected_class) {
    $sec_result = $conn->query("SELECT DISTINCT section_class FROM classes WHERE class_name='" . $conn->real_escape_string($selected_class) . "'");
    while ($row = $sec_result->fetch_assoc()) {
        $sections[] = $row['section_class'];
    }
}

$search_sql = "";
if ($search) {
    $search_esc = $conn->real_escape_string($search);
    $search_sql = " AND s.name LIKE '%$search_esc%'";
}

// Only fetch fees if class and section selected
$fees = [];
if ($selected_class && $selected_section) {
    $sql = "SELECT f.*, s.name AS student_name, s.class, s.section
            FROM fees f
            JOIN students s ON f.student_id = s.id
            WHERE f.class_name = ? AND f.section_class = ? $search_sql
            ORDER BY f.id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $selected_class, $selected_section);
    $stmt->execute();
    $fees = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Fees with Filter & Search</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="style.css">
    
    <?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">
    <h2>View Fees Records</h2>
    <?php if ($msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <!-- Filter Form -->
    <form method="get" id="filterForm">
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

        <?php if ($selected_class && $selected_section): ?>
            <input type="text" name="search" placeholder="Search student name" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <a href="view_fees.php" style="margin-left:10px;">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($selected_class && $selected_section): ?>
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($fees && $fees->num_rows > 0): ?>
                    <?php while ($row = $fees->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_name']) ?></td>
                            <td><?= htmlspecialchars($row['class']) ?></td>
                            <td><?= htmlspecialchars($row['section']) ?></td>
                            <td><?= htmlspecialchars($row['amount']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= htmlspecialchars($row['payment_date']) ?></td>
                            <td>
                                <button onclick="showEdit(<?= $row['id'] ?>)">Edit</button>
                                <a href="?delete_id=<?= $row['id'] ?>&class=<?= urlencode($selected_class) ?>&section=<?= urlencode($selected_section) ?>&search=<?= urlencode($search) ?>" onclick="return confirm('Delete this fee record?');" class="btn btn-delete">Delete</a>
                            </td>
                        </tr>
                        <tr id="edit-row-<?= $row['id'] ?>" style="display:none;">
                            <form method="post" class="inline">
                                <td colspan="7">
                                    <input type="hidden" name="fee_id" value="<?= $row['id'] ?>">
                                    Amount: <input type="number" step="0.01" name="amount" value="<?= $row['amount'] ?>" required>
                                    Status:
                                    <select name="status" required>
                                        <option value="Paid" <?= ($row['status'] == 'Paid') ? 'selected' : '' ?>>Paid</option>
                                        <option value="Not Paid" <?= ($row['status'] == 'Not Paid') ? 'selected' : '' ?>>Not Paid</option>
                                    </select>
                                    <button type="submit" name="edit_fee">Save</button>
                                    <button type="button" onclick="hideEdit(<?= $row['id'] ?>)">Cancel</button>
                                </td>
                            </form>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Please select Class and Section to view fees.</p>
    <?php endif; ?>

<script>
function showEdit(id) {
    document.getElementById('edit-row-' + id).style.display = '';
}
function hideEdit(id) {
    document.getElementById('edit-row-' + id).style.display = 'none';
}
</script>
</main>
</div>
</body>
</html>