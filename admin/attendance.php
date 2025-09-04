<?php
include("db.php");

// Handle AJAX
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Fetch sections for a selected class
    if ($action == 'fetch_sections') {
        $class = $_POST['class'];
        $stmt = $conn->prepare("SELECT DISTINCT section_class FROM classes WHERE class_name = ?");
        $stmt->bind_param("s", $class);
        $stmt->execute();
        $res = $stmt->get_result();
        $sections = [];
        while ($row = $res->fetch_assoc()) {
            $sections[] = $row['section_class'];
        }
        echo json_encode($sections);
        exit;
    }

    // Fetch students for selected class & section
    if ($action == 'fetch_students') {
        $class = $_POST['class'];
        $section = $_POST['section'];
        $stmt = $conn->prepare("SELECT id, name FROM students WHERE class = ? AND section = ?");
        $stmt->bind_param("ss", $class, $section);
        $stmt->execute();
        $res = $stmt->get_result();
        $students = [];
        while ($row = $res->fetch_assoc()) {
            $students[] = $row;
        }
        echo json_encode($students);
        exit;
    }

    // Submit attendance with student_name
    if ($action == 'submit_attendance') {
        $class = $_POST['class'];
        $section = $_POST['section'];
        $date = $_POST['date'];
        $statusList = $_POST['status'];

        // Delete old attendance for same class + section + date
        $stmtDel = $conn->prepare("
            DELETE attendance FROM attendance
            JOIN students ON attendance.student_id = students.id
            WHERE attendance.class = ? AND attendance.date = ? AND students.section = ?
        ");
        $stmtDel->bind_param("sss", $class, $date, $section);
        $stmtDel->execute();

        $stmtInsert = $conn->prepare("INSERT INTO attendance (student_id, student_name, class, date, status) VALUES (?, ?, ?, ?, ?)");

        $present = 0; $absent = 0; $total = 0;

        foreach ($statusList as $student_id => $status) {
            // Get student name from DB
            $stmtName = $conn->prepare("SELECT name FROM students WHERE id = ?");
            $stmtName->bind_param("i", $student_id);
            $stmtName->execute();
            $res = $stmtName->get_result();
            $name = $res->fetch_assoc()['name'];
            $stmtName->close();

            $stmtInsert->bind_param("issss", $student_id, $name, $class, $date, $status);
            $stmtInsert->execute();

            $total++;
            if ($status === "Present") $present++;
            else $absent++;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Attendance submitted successfully.',
            'total' => $total,
            'present' => $present,
            'absent' => $absent
        ]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance System (with Student Name)</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

<?php include("inc/header.php"); ?>
<div class="container">
<?php include("inc/nav.php"); ?>
<main class="main-content">

<h2>Attendance Entry</h2>

<form id="load-form">
    <label>Class:</label>
    <select id="class-dropdown" name="class" required>
        <option value="">-- Select Class --</option>
        <?php
        $classes = $conn->query("SELECT DISTINCT class_name FROM classes");
        while ($row = $classes->fetch_assoc()) {
            echo "<option value=\"{$row['class_name']}\">{$row['class_name']}</option>";
        }
        ?>
    </select>

    <label>Section:</label>
    <select id="section-dropdown" name="section" required disabled>
        <option value="">-- Select Section --</option>
    </select>

    <label>Date:</label>
    <input type="date" id="attendance-date" value="<?= date('Y-m-d') ?>" required>

    <button type="submit">Load Students</button>
</form>

<form id="attendance-form" style="display:none;">
    <input type="hidden" name="class" id="selected-class">
    <input type="hidden" name="section" id="selected-section">
    <input type="hidden" name="date" id="selected-date">

    <table id="students-table">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Present</th><th>Absent</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <button type="submit">Submit Attendance</button>
</form>

<div id="message" style="display:none;"></div>

<script>
$(document).ready(function() {
    $('#class-dropdown').change(function() {
        let className = $(this).val();
        $('#section-dropdown').html('<option value="">-- Select Section --</option>').prop('disabled', true);
        if (className) {
            $.post('attendance.php', { action: 'fetch_sections', class: className }, function(data) {
                let sections = JSON.parse(data);
                sections.forEach(function(sec) {
                    $('#section-dropdown').append('<option value="' + sec + '">' + sec + '</option>');
                });
                $('#section-dropdown').prop('disabled', false);
            });
        }
    });

    $('#load-form').submit(function(e) {
        e.preventDefault();
        let className = $('#class-dropdown').val();
        let section = $('#section-dropdown').val();
        let date = $('#attendance-date').val();

        $('#selected-class').val(className);
        $('#selected-section').val(section);
        $('#selected-date').val(date);

        $.post('attendance.php', {
            action: 'fetch_students',
            class: className,
            section: section
        }, function(data) {
            let students = JSON.parse(data);
            if (students.length === 0) {
                $('#message').removeClass().addClass('error').text("No students found.").show();
                $('#attendance-form').hide();
                return;
            }

            let rows = '';
            students.forEach(s => {
                rows += `<tr>
                    <td>${s.id}</td>
                    <td>${s.name}</td>
                    <td><input type="radio" name="status[${s.id}]" value="Present" checked></td>
                    <td><input type="radio" name="status[${s.id}]" value="Absent"></td>
                </tr>`;
            });
            $('#students-table tbody').html(rows);
            $('#attendance-form').show();
            $('#message').hide();
        });
    });

    $('#attendance-form').submit(function(e) {
        e.preventDefault();
        $.post('attendance.php', $(this).serialize() + '&action=submit_attendance', function(response) {
            let res = JSON.parse(response);
            if (res.success) {
                $('#message').removeClass().addClass('success').html(`✔️ Attendance submitted. Total: ${res.total}, Present: ${res.present}, Absent: ${res.absent}`).show();
                $('#attendance-form').hide();
            } else {
                $('#message').removeClass().addClass('error').text("❌ Failed to submit attendance").show();
            }
        });
    });
});
</script>

</main>
</div>
</body>
</html>