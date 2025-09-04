<nav class="side-bar">
    <div class="user-p">
        <img src="img/user.png" alt="user">
        <h4>@<?= $_SESSION['username'] ?? 'guest' ?></h4>
    </div>
    <ul>
        <li><a href="index.php"><i class="fa fa-tachometer"></i> Dashboard</a></li>
             <li class="dropdown">
         <a href="#"><i class="fa fa-users"></i> Students</a>
    <ul class="submenu">
        <li><a href="add_student.php"><i class="fa fa-plus-circle"></i> Add Student</a></li>
        <li><a href="view_student.php"><i class="fa fa-eye"></i> View Student</a></li>
    </ul>
</li>
        <li><a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
        <li><a href="classes.php"><i class="fa fa-book"></i> Classes</a></li>
         <li><a href="subjects.php"><i class="fa fa fa-book-open"></i> Subjects</a></li>
        <li><a href="attendance.php"><i class="fa fa fa-check-circle"></i> Attendance</a></li>
        <li class="dropdown">
    <a href="#"><i class="fa fa-file-alt"></i> Examination <i class="fa fa-caret-down"></i></a>
    <ul class="submenu">
        <li><a href="exam_add.php"><i class="fa fa-plus-circle"></i> Add Exam </a></li>
        <li><a href="exam_view.php"><i class="fa fa-eye"></i> View Exam</a></li>
    </ul>
</li>

       <li class="dropdown">
    <a href="#"><i class="fa fa-wallet"></i> Financial <i class="fa fa-caret-down"></i></a>
    <ul class="submenu">
        <li><a href="add_fees.php"><i class="fa fa-plus-circle"></i> Add Fees</a></li>
        <li><a href="view_fees.php"><i class="fa fa-eye"></i> View Fees</a></li>
    </ul>
</li>
        <li><a href="register.php"><i class="fa fa-user-edit"></i> Register</a></li>
       
        <li><a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
    </ul>
</nav>
