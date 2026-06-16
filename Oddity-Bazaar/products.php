<?php

include "config.php";


$result=mysqli_query(

$conn,

"SELECT * FROM products"

);


?>


<h1>
Products
</h1>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
  /* =========================
   PRODUCTS PAGE STYLE
========================= */

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f4f4;
}

/* Page title */

h1 {
    text-align: center;
    margin-top: 30px;
    color: #111;
}

/* =========================
   PRODUCT GRID
========================= */

.product {
    background: white;
    width: 260px;
    display: inline-block;
    margin: 15px;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    vertical-align: top;
    transition: 0.3s;
}

/* Hover effect */

.product:hover {
    transform: translateY(-5px);
}

/* Product title */

.product h2 {
    font-size: 18px;
    color: #111;
}

/* Text inside card */

.product p {
    margin: 5px 0;
    color: #444;
}

/* Add to cart button */

.product a {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 12px;
    background: #111;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

/* Hover button */

.product a:hover {
    background: #d4af37;
    color: black;
}

/* =========================
   RESPONSIVE (optional)
========================= */

@media (max-width: 768px) {
    .product {
        width: 90%;
        display: block;
        margin: 15px auto;
    }
}
</style>


</head>
<body>
    
</body>
</html>



<?php


while($p=mysqli_fetch_assoc($result)){


echo "

<h2>
".$p['name']."
</h2>


Category:
".$p['category']."

<br>


Price:
".$p['price']."

<br>


<a href='cart.php?id=".$p['id']."'>
Add Cart
</a>

<hr>

";


}


?>