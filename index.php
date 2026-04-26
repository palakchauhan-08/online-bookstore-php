<?php
session_start();
include 'config.php';

if(isset($_POST['add_to_cart'])){
    $id = $_POST['book_id'];
    $_SESSION['cart'][] = $id;
    echo "<script>alert('Book Added to Cart');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Book Store</title>
    <style>
body{
    font-family: Arial;
    background-color: #f3f3f3;
}

h2{
    text-align: center;
}

.container{
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.card{
    background: white;
    width: 220px;
    margin: 15px;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 10px gray;
    text-align: center;
}

.card img{
    width: 150px;
    height: 200px;
    object-fit: cover;
}

button{
    background-color: #ff9900;
    border: none;
    padding: 8px 15px;
    cursor: pointer;
    margin-top: 10px;
    border-radius: 5px;
}

button:hover{
    background-color: #e68a00;
}
</style>
</head>
<body>

<h2>Online Book Store</h2>
<a href="cart.php">🛒 View Cart</a>
<hr>


<?php
$result = mysqli_query($conn, "SELECT * FROM books");

while($row = mysqli_fetch_assoc($result)) {
?>
   <div class="container">
<?php
$result = mysqli_query($conn, "SELECT * FROM books");
while($row = mysqli_fetch_assoc($result)) {
?>
    <div class="card">
        <img src="<?php echo $row['image']; ?>">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['author']; ?></p>
        <p><b>₹<?php echo $row['price']; ?></b></p>

        <form method="post">
            <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>
<?php } ?>
</div>
<?php } ?>

</body>
</html>