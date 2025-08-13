<?php
$password="admin123";
$hashedpassword = password_hash($password ,PASSWORD_DEFAULT);
echo "$hashedpassword";

?>