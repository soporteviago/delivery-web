<?php
if (!isset($_SESSION)) {
    session_start();
}
unset($_SESSION["adminState"]);
unset($_SESSION["adminRol"]);
unset($_SESSION["adminData"]);
unset($_SESSION["adminToken"]);
session_destroy();
header("location: sign.php");
?>