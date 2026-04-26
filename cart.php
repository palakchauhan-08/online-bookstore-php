<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <style>
        body{
            font-family: Arial;
            background:#f3f3f3;
            text-align:center;
        }
        .cart-box{
            background:white;
            width:60%;
            margin:20px auto;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px gray;
        }
        img{
            width:80px;
            height:100px;
        }
    </style>
</head>
<body>

<h2>Your Shopping Cart</h2>

<div class="cart-box">

<?php
$total = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

    foreach($_SESSION['cart'] as $id){

        $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
        $row = mysqli_fetch_assoc($result);

        echo "<div>";
        echo "<img src='".$row['image']."'><br>";
        echo "<b>".$row['title']."</b><br>";
        echo "₹".$row['price']."<br><br>";
        echo "</div>";

        $total += $row['price'];
    }

    echo "<h3>Total: ₹".$total."</h3>";

}else{
    echo "<p>Your cart is empty.</p>";
}
?>

<br>
<a href="index.php">⬅ Continue Shopping</a>

</div>

</body>
</html>