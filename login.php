<?php
session_start();
require 'config.php';
$msg = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST['username']; $p = $_POST['password'];
    $s = $conn->prepare("SELECT id,username,password FROM users WHERE username=? OR email=?");
    $s->bind_param('ss',$u,$u); $s->execute(); $s->store_result();
    if($s->num_rows) {
        $s->bind_result($id,$user,$hash); $s->fetch();
        if(password_verify($p,$hash)) { $_SESSION['user_id']=$id; $_SESSION['username']=$user; header('Location: dashboard.php'); exit; }
        else $msg = "Wrong password!";
    } else $msg = "No user found!";
    $s->close();
}
?>
<form method="post">
<h2>Login</h2>
<p style="color:red;"><?= $msg ?></p>
<input name="username" placeholder="Username or Email"><br>
<input name="password" type="password" placeholder="Password"><br>
<button>Login</button>
<p><a href="signup.php">Signup</a></p>
</form>
<link rel="stylesheet" href="style.css">
