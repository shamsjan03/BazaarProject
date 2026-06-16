<?php

session_start();


$conn=mysqli_connect(
"localhost",
"root",
"",
"oddity"
);


if(!$conn){

die("Database error");

}

?>