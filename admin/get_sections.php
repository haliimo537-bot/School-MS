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

