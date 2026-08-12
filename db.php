<?php
$conn = mysqli_connect("localhost", "root", "","it2d");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>