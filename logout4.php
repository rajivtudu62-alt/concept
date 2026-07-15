<?php
session_start();

session_unset();     // sab session variables remove
session_destroy();   // session destroy

header("Location: teacherlogin.php");
exit();
?>