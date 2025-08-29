<?php

header('Access-Control-Allow-Origin:*');
header('Access-Control-Allow-Methods:POST ,GET, DELETE, PUT, PATCH, OPTIONS');
header('Access-Control-Allow-Headers:token, Content-Type');
header('Content-Length:0');
header('Content-type:text/plain');


// $conn = new mysqli("localhost", "root", "","ioniccrud");
$con = mysqli_connect("localhost","root","","ioniccrud") or die("Erreur de connexion")

?>