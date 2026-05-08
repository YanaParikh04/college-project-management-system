<?php session_start(); include '../config/db.php'; $error='';
if(isset($_POST['login'])){
 $email=mysqli_real_escape_string($conn,$_POST['email']); $pass=mysqli_real_escape_string($conn,$_POST['password']);
 $res=mysqli_query($conn,"SELECT * FROM admins WHERE email='$email' AND password='$pass'");
 if(mysqli_num_rows($res)==1){ $_SESSION['admin']=$email; header('location:dashboard.php'); exit; } else $error='<div class="alert error">Invalid email or password.</div>';
}
?>
<!DOCTYPE html><html><head><title>Faculty Login</title><link rel="stylesheet" href="../assets/css/style.css"></head><body><div class="navbar"><h2>Faculty Login</h2><a href="../index.php">Home</a></div><div class="container"><div class="card" style="max-width:450px;margin:auto"><h2>Admin Login</h2><br><?php echo $error; ?><form method="POST"><div class="form-group"><label>Email</label><input type="email" name="email" required></div><div class="form-group"><label>Password</label><input type="password" name="password" required></div><button class="btn" name="login">Login</button></form><br><p>Demo: admin@college.com / admin123</p></div></div></body></html>
