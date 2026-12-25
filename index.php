<?php
require_once "auth_check.php";

if ($_SESSION["role"] != "admin") {
    header("Location: student.php");
    exit();
}

