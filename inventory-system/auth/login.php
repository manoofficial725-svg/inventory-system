<?php 
session_start();
include '../config/db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet"href="../assets/css/style.css">
</head>
<body class="auth-box">

<div class="auth-card">
  <h2>Admin Login</h2>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
    <p>Create New Admin Account? <a href="register.php">Register</a></p>
  </form>

<?php 
if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  $q = $conn->query("SELECT * FROM users WHERE username='$u'");
  if($q->num_rows > 0){
    $row = $q->fetch_assoc();
    if(password_verify($p, $row['password'])){
      $_SESSION['admin'] = $u;
      header("Location: ../dashboard.php");
      exit;
    }else{
      echo "<script>alert('Wrong Password');</script>";
    }
  }else{
    echo "<script>alert('User not found');</script>";
  }
}
?>

</div>

</body>
</html>
