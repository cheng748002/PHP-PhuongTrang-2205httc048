
<?php
	session_start();
	if(!isset ($_SESSION['logged']) || $_SESSION['logged'] !== "admin")
	{
		header("location: login.php");
		exit;
	}
	

?>


<!DOCTYPE html>
<html lang = "vi">
	<head>
		<title>Upload file</title>
	<head>

	<body>
		<h1>Upload file to server</h1>
		<form action = "Upload.php" method="POST" enctype="multipart/form-data">
			<input type="file" name="fileUpload" id="fileUpload">
			<input type="submit" name ="Upload" value="Upload">
		</form>
	<body>
<html>

	

	


