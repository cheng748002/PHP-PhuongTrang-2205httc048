<?php
	session_start();
	$message = '';
	
	if ($_SERVER['REQUEST_METHOD'] === "POST")
	{
		$username = "admin";
		$password = "123";
		//check tính hợp lệ bằng cách viết code để so sánh thông tin lấy được với csdl
		if(isset ($_POST['username'])&& $_POST['username'] === $username && isset ($_POST['password'])&& $_POST['password'] === $password)
		
		{
			$_SESSION['logged'] = $username;
			header("location: index.php");
			exit;
	}
		else
		{
			$message = "Sai tên đăng nhập hoặc mật khẩu!";
		}
	}
?>
<!DOCTYPE HTML>
<html lang ="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>LOGIN</title>
		<link rel="stylesheet" type="text/css" href="/bootstrap.min.css">
		<style>
		</style>
	</head>
	<body>
		<?php 	if ($message) : ?>		
			<p style="color: red"><?=$message; ?></p>
		<?php 	endif; ?>	
		
		<h2>LOGIN FORM</h2>
		<form method = "POST" action = "login.php">
		<label for="username">Username</label>
		<input type="text" name="username" id="username" required /><br>
		<label for="password">Password</label>
		<input type="password" name="password" id="password" required /><br>
		<button type="submit" name="login">Login</button>
		</form>
		
	<script src=""></script>
	</body>
</html>