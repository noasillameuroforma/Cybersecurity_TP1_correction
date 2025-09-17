<?php
// public/test_hash.php
$hash = '$2y$10$feMhD.4MPITQvm6fw1pR0epTO.nDpUzF3ngWkPhKfPJrzw1zOTsoq'; // admin123
var_dump(password_verify('admin123', $hash));
