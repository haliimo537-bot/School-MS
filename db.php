<?php
// Xogta isku xirka MySQL
$host     = "localhost";
$username = "root";
$password = "";
$database = "school_db";

// Isku xir database-ka
$conn = new mysqli($host, $username, $password, $database);

// Hubi haddii uu khalad jiro
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
if (isset($_POST['action']) && $_POST['action'] == 'get_sections') {
    include 'db.php';
    $class = $_POST['class'];
    $res = $conn->query("SELECT DISTINCT section_class FROM classes WHERE class_name='$class'");
    echo "<option value=''>--Select Section--</option>";
    while ($row = $res->fetch_assoc()) {
        echo "<option value='" . $row['section_class'] . "'>" . $row['section_class'] . "</option>";
    }
    exit;
}
?>