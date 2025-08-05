<?php
require 'config.php';
$msg = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST['username']; $e = $_POST['email']; $p = $_POST['password']; $cp = $_POST['cpassword'];
    if(!$u || !$e || !$p || !$cp) $msg = "Fill all fields!";
    elseif($p !== $cp) $msg = "Passwords not match!";
    else {
        $s = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $s->bind_param('ss',$u, $e); $s->execute(); $s->store_result();
        if($s->num_rows) $msg = "User/Email exists!";
        else {
            $hp = password_hash($p, PASSWORD_DEFAULT);
            $i = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
            $i->bind_param('sss',$u,$e,$hp); $i->execute();
            $msg = "Signup successful! <a href='login.php'>Login</a>";
        }
        $s->close();
    }
}
?>
<form method="post">
<h2>Signup</h2>
<p style="color:red;"><?= $msg ?></p>
<input name="username" placeholder="Username"><br>
<input name="email" type="email" placeholder="Email"><br>
<input name="password" type="password" placeholder="Password"><br>
<input name="cpassword" type="password" placeholder="Confirm Password"><br>
<button>Signup</button>
<p><a href="login.php">Login</a></p>
</form>
<link rel="stylesheet" href="style.css">
