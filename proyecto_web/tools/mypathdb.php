<?php
if ($_SERVER["SERVER_NAME"] == "localhost") {
    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "ventas";
}
//crear la conexion 
$conn = mysqli_connect($serverName, $userName, $password, $dbName);
mysqli_set_charset($conn, "utf8");
//chequear la conexion
if(!$conn) {
    $data = array("error" => "3");
    die(json_encode($data));
}