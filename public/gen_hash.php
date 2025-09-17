<?php
// public/gen_hash.php
$pwd = 'admin123';
$hash = password_hash($pwd, PASSWORD_DEFAULT);
echo "<pre>password = {$pwd}\nhash = {$hash}\nverify = ";
var_dump(password_verify($pwd, $hash));
echo "</pre>";
