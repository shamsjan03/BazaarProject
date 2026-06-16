<?php

include "config.php";

?>





<h1>
Oddity Bazaar
</h1>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>


/* =========================
   INDEX PAGE DESIGN
========================= */


body {

    margin: 0;

    padding: 0;

    font-family: Arial, Helvetica, sans-serif;

    background: linear-gradient(
        135deg,
        #111,
        #333
    );

    height: 100vh;

    color: white;

}



/* Main title */

h1 {

    text-align: center;

    padding-top: 80px;

    font-size: 50px;

    letter-spacing: 3px;

    color: #d4af37;

}



/* Welcome text */

body {

    text-align: center;

}



p {

    font-size: 20px;

}



/* Links */

a {

    display: inline-block;

    margin: 15px;

    padding: 12px 30px;

    background: #d4af37;

    color: black;

    text-decoration: none;

    border-radius: 25px;

    font-size: 18px;

    font-weight: bold;

}



a:hover {

    background: white;

    color: black;

    transition: 0.3s;

}



/* Container effect */

.container {


    background: rgba(255,255,255,0.1);

    width: 500px;

    margin: 40px auto;

    padding: 40px;

    border-radius: 20px;

    backdrop-filter: blur(10px);

}
    </style>
</head>
<body>
    
</body>
</html>
<?php


if(isset($_SESSION['username'])){


echo "Welcome ".$_SESSION['username']."!";


echo "<br>";

echo "<a href='cart.php'>Cart</a>";

echo "<br>";

echo "<a href='logout.php'>Logout</a>";



}

else{


echo "<a href='login.php'>Login</a>";

echo "<br>";

echo "<a href='register.php'>Register</a>";

}


?>


<br>

<a href="products.php">
Products
</a>