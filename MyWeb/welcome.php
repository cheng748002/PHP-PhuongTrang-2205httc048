
<!DOCTYPE html>
<html lang = "vi">
<head>
	<meta charset="utf-8">
	<title>Chào mừng đến với trang web!</title>
	<style>
	.error{
	color:red;
	}
	b{
	color:blue;
	}
	</style>
<head>
<body>
<?php
	$username = $email = "";
	$nameerr = $emailerr = "";
	if ($_SERVER['REQUEST_METHOD']=="POST"){
		if(empty($_POST['username'])){
		$nameerr="*Name is required";
		}else{ 
		$username=$_POST['username'];}
		
		if(empty($_POST['email'])){
		$emailerr ="*Email is required";
		}else{
		$email = $_POST['email'];}
	}
	

?>
<form method = "POST" action = "<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">
	Username<br>
	<input type = "text" name = 'username' value = "<?php echo htmlspecialchars($username); ?>">
	<span class = "error"><?php echo $nameerr; ?></span>
	<br><br>
	Email<br>
	<input type = "text" name = 'email' value = "<?php echo htmlspecialchars($email); ?>">
	<span class = "error"><?php echo $emailerr; ?></span>
	<br><br>
	<input type = 'submit' value = 'Submit'>
</form>
<br>
<hr>
<?php
	echo "Your name: <b>".htmlspecialchars($username). "</b><br>";
	echo "Your email: <b>".htmlspecialchars($email). "</b><br>";
?>
