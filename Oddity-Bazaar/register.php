<?php

include "config.php";


if(isset($_POST['register'])){


$username=$_POST['username'];

$email=$_POST['email'];

$password = $_POST['password'];

/*
Hash password (SECURE)
*/
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


mysqli_query(
$conn,
"INSERT INTO users (username,email,password)
VALUES ('$username','$email','$hashedPassword')"
);



mysqli_query(
$conn,

"INSERT INTO users
(username,email,password)
VALUES
('$username','$email','$password')"

);



echo "Account created";

}


?>
<link rel="stylesheet" href="style.css">

<form method="POST">


<input name="username"
placeholder="Username">


<input name="email"
placeholder="Email">


<input name="password"
placeholder="Password">



<button name="register">

Register

</button>


</form>