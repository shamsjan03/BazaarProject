<?php

include "config.php";


if(!isset($_SESSION['cart'])){


$_SESSION['cart']=[];

}



if(isset($_GET['id'])){


$_SESSION['cart'][]=$_GET['id'];


}



echo "<h1>Cart</h1>";



foreach($_SESSION['cart'] as $id){


$result=mysqli_query(

$conn,

"SELECT * FROM products WHERE id=$id"

);


$p=mysqli_fetch_assoc($result);



echo $p['name'];

echo "<br>";

}


?>