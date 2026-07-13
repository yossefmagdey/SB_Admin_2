<?php

$server = "localhost";
$user = "root";
$password = "";
$db_name = "sb_admin_2";

$connect = new mysqli($server, $user, $password, $db_name);

if ($connect->connect_error) {
    die("Connection Failed");
} else {
    echo "Connected Successfully";
}

?>