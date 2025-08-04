<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shoe_name = $_POST['shoe_name'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO orders (user_id, shoe_name, size, quantity) VALUES ('$user_id', '$shoe_name', '$size', '$quantity')";
    if ($conn->query($sql) === TRUE) {
        echo "Order placed successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Shoes</title>
    <style>
	body {
        font-family:cursive, sans-serif;
            margin: 0;
            padding: 0;
            background-color: papayawhip;
}

header {
    background-color: bisque;
            color:indianred ;
            padding: 1rem;
            text-align: center;
}

nav {
    display: flex;
    justify-content: center;
    background-color: floralwhite;
}

nav a {
    color: black;
            padding: 1rem;
            text-decoration: none;
}

nav a:hover {
    background-color:antiquewhite;
}

main {
    padding: 2rem;
    text-align: center;
    color:lightcoral;
}

footer {
    background-color:MistyRose;
            color:black;
            text-align: center;
            padding: 0.3rem;
            position: fixed;
            width: 100%;
            bottom: 0;
}

form {
    display: flex;
    flex-direction: column;
    align-items: center;
}

input {
    margin: 0.5rem 0;
    padding: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 80%;
}

button {
    padding: 0.5rem 1rem;
    background-color: darksalmon;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #555;
}

    </style>
</head>
<body>
    <header>
        <h1>Order Shoes</h1>
        <nav>
        <a href="index.php">Home</a>
	<a href="register.php">Login</a>
  	<a href="admin_login.php">Admin</a>
        <a href="products.php">Products</a>
        <a href="about.php">About Us</a>
	<a href="order.php">order</a>
        </nav>
    </header>
    <main>
        <h2>Place Your Order</h2>
        <form action="order.php" method="post">
            <input type="text" name="shoe_name" placeholder="Shoe Name" required>
            <input type="text" name="size" placeholder="Size" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <button type="submit" name="submit">Place Order</button><br>
        </form>
    </main>
    <footer>
        <p>&copy; 2024 Wedding Shoes. All rights reserved.</p>
    </footer>
</body>
</html>
