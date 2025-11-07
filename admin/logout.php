<?php
session_start();
session_unset();
session_destroy();

header("Location: /praktikum/projectweb/user/login.php");
exit;
?>