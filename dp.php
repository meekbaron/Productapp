<?php

$host ='localhost';
$dbname ='productapp';
$username = 'root';
$password ='';

//databasde connection
$conn = new mysqli($host,$username,$password,$dbname);

// checking if connection fails
if ($conn->connect_error){
    die('connection failed:'. $conn->connect_error);
}