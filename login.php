<?php
session_start();
include("db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM Register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $name;
            $_SESSION['role'] = $role;

            header("Location: admin/index.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - Y School</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<style>

.form-label {
  font-weight: 600;
  color: #333;
  font-size: 16px;
}

.mb-3 {
  margin-bottom: 18px;
  display: flex;
  flex-direction: column;
}

input[type="email"],
input[type="password"],
select {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid #ced4da;
  border-radius: 8px;
  font-size: 15px;
  transition: 0.3s ease;
  margin-top: 6px;
}

input:focus,
select:focus {
  border-color: #4b8ce8;
  box-shadow: 0 0 5px rgba(75, 140, 232, 0.3);
  outline: none;
}

.btn-primary {
  background: linear-gradient(to right, #4b6cb7, #182848);
  border: none;
  padding: 12px;
  font-size: 17px;
  font-weight: 600;
  border-radius: 8px;
  transition: 0.3s ease;
  width: 100%;
}

.btn-primary:hover {
  background: linear-gradient(to right, #182848, #4b6cb7);
}

.text-center {
  margin-top: 15px;
}

.text-center a {
  color: #333;
  font-weight: 500;
  transition: color 0.3s ease;
  text-decoration: none;
}

.text-center a:hover {
  color: #182848;
  text-decoration: underline;
}
</style>

	<link rel="icon" href="logo.png">
</head>
<body class="body-login">
    <div class="black-fill"><br><br>
    	<div class="d-flex justify-content-center align-items-center flex-column">
    	<form class="login" method="post" action="">

    		<div class="text-center">
    			<img src="logo.png" width="100">
    		</div>
    		<h3>LOGIN</h3>

    		<?php if ($error): ?>
    		<div class="alert alert-danger" role="alert">
			  <?= $error ?>
			</div>
			<?php endif; ?>

		  <div class="mb-3">
		    <label class="form-label">Email</label>
			<input type="email" name="email" placeholder="Email" required>
		  </div>

		  <div class="mb-3">
		    <label class="form-label">Password</label>
		    <input type="password" name="password" placeholder="Password" required>
		  </div>
		  <div class="mb-3">
				    <label class="form-label">Role</label>
				    <select name="role" class="form-select" required>
				        <option value="">-- Select Role --</option>
				        <option value="admin">Admin</option>
				        <option value="teacher">Teacher</option>
				        <option value="student">Student</option>
				    </select>
				</div>
		  <button type="submit" class="btn btn-primary w-100">Login</button>
		  <div class="mt-2 text-center">
		    <a href="index.php" class="text-decoration-none">Home</a>
		  </div>
		</form>

        <br><br>
        <div class="text-center text-light">
        	&copy; 2022 Y School. All rights reserved.
        </div>
    	</div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
</body>
</html>
