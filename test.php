<?php

$server = "localhost";
$user = "james";
$password = "root";
$schema = "web_app";

$conn = mysqli_connect($server, $user, $password, $schema);

if(!$conn){
    die("Error connecting");
}

echo "connected";
