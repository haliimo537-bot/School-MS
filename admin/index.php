<?php
session_start();
include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | School System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <?php include("inc/header.php"); ?>
    <div class="container">
        <?php include("inc/nav.php"); ?>

       <main class="main-content">
    <h2>Welcome, <?= $_SESSION['username'] ?? 'User' ?></h2>

    <div class="dashboard-boxes">
        <div class="box students">
            <i class="fas fa-user-graduate icon"></i>
            <h3>
                <?php
                $res = $conn->query("SELECT COUNT(*) AS total FROM students");
                echo $res->fetch_assoc()['total'];
                ?>
            </h3>
            <p>Total Students</p>
        </div>

        <div class="box teachers">
            <i class="fas fa-chalkboard-teacher icon"></i>
            <h3>
                <?php
                $res = $conn->query("SELECT COUNT(*) AS total FROM teachers");
                echo $res->fetch_assoc()['total'];
                ?>
            </h3>
            <p>Total Teachers</p>
        </div>

        <div class="box classes">
            <i class="fas fa-school icon"></i>
            <h3>
                <?php
                $res = $conn->query("SELECT COUNT(*) AS total FROM classes");
                echo $res->fetch_assoc()['total'];
                ?>
            </h3>
            <p>Total Classes</p>
        </div>
         
       

          
    </div>
</main>
    </div>
</body>
</html>
