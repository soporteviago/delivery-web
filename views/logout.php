<?php
if (!isset($_SESSION)) {
    session_start();
}
$_SESSION["state"] = false;
$_SESSION["user"] = null;
$_SESSION["idUser"] = null;
$_SESSION["token"] = null;
$_SESSION["dataUser"] = null;
header("location: ../");
?>