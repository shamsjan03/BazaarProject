<?php

include "config.php";


if(isset($_POST['login'])){


$email=$_POST['email'];

$password=$_POST['password'];



$result=mysqli_query(

$conn,

"SELECT * FROM users

WHERE email='$email'

AND password='$password'"

);



$user=mysqli_fetch_assoc($result);



if($user){



$_SESSION['username']
=
$user['username'];



$_SESSION['role']
=
$user['role'];



header("Location:index.php");


}

else{

echo "Wrong login";

}


}


?>


<form method="POST">


<input name="email"
placeholder="Email">


<input name="password"
placeholder="Password">



<button name="login">

Login

</button>


</form>