<?php

// $passwordToHash = 'supperadmin@123'; 
$passwordToHash = 'admin@123';
$hashedPassword = password_hash($passwordToHash, PASSWORD_DEFAULT);

echo "Password: " . $passwordToHash . "<br>";
echo "Hashed Password (copy this): <br>";
echo "<textarea rows='3' cols='80'>" . $hashedPassword . "</textarea>";
?>