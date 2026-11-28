<?php
session_start();
// Unset customer-specific session variables
unset($_SESSION['customer_loggedin']);
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);
// We keep the cart and language
// session_destroy(); 
header("Location: index.php");
exit();
