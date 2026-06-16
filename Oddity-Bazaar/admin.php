<?php

include "config.php";


if($_SESSION['role']!="admin"){


die("No access");


}



/*
ADD PRODUCT
*/

if(isset($_POST['add'])){


mysqli_query(

$conn,

"INSERT INTO products

(name,category,price,quantity)

VALUES

(
'$_POST[name]',
'$_POST[category]',
'$_POST[price]',
'$_POST[quantity]'
)"

);


}




/*
DELETE PRODUCT
*/


if(isset($_GET['delete'])){


mysqli_query(

$conn,

"DELETE FROM products
WHERE id=$_GET[delete]"

);


}



?>


<h1>
Admin Panel
</h1>



<form method="POST">


<input name="name"
placeholder="Name">


<input name="category"
placeholder="Category">


<input name="price"
placeholder="Price">


<input name="quantity"
placeholder="Quantity">


<button name="add">

Add

</button>


</form>



<?php


$result=mysqli_query(
$conn,
"SELECT * FROM products"
);


while($p=mysqli_fetch_assoc($result)){


echo

$p['name'];


echo "

<a href='admin.php?delete=".$p['id']."'>
Delete
</a>
<br>";

}


?>