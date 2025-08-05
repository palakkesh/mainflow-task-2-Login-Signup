<?php
$conn = new mysqli('localhost', 'root', '', 'user_auth');
if ($conn->connect_error) die('DB Error: '.$conn->connect_error);
?>
