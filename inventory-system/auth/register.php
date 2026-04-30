<?php include '../config/db.php'; ?> 
<!DOCTYPE html> 
<html> 
<head> 
<title>Register</title> 
<link rel="stylesheet" href="../assets/css/style.css"> 
</head> 
<body class="auth-box"> 
<div class="auth-card"> 
<h2>Create Account</h2> 
<form method="post"> 
<input type="text" name="username" placeholder="Username" required> 
<input type="password" name="password" placeholder="Password" required> 
<button name="register">Register</button> 
<p>Already have account? <a href="login.php">Login</a></p> 
</form> 
<?php 
if(isset($_POST['register'])){
$u = $_POST['username'];
$p = password_hash($_POST['password'], PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(username,password) VALUES('$u','$p')");
echo "<script>alert('Account Created');window.location='login.php'</script>";
}
?> 
</div> 
</body> 
</html>