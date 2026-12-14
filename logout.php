<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /PROYEK_RBPL/login.php');
exit;
