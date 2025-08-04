



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devine Wedding Shoes</title>
    <style>
        body {
            font-family:cursive, sans-serif;
            margin: 0;
            padding: 0;
            background-color: papayawhip;
        }
        header  {
            background-color: bisque;
            color:indianred ;
            padding: 1rem;
            text-align: center;
	
	
        }
        nav {
            display: flex;
            justify-content: center;
            background-color:floralwhite ;
	    
        }
        nav a {
            color: black;
            padding: 1rem;
            text-decoration: none;
        }
        nav a:hover {
            background-color:antiquewhite;
        }
        .hero {
            background-image: url('https://png.pngtree.com/thumb_back/fw800/background/20231227/pngtree-elegant-wedding-shoes-for-the-beautiful-bride-resting-on-a-rustic-image_13868007.png');
            background-size: cover;
            background-position: center;
            height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .hero h1 {
            font-size: 5rem;
        }
        .content {
            padding: 2rem;
            text-align: center;
        }
        .products {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }
        .product {
            background-color: white;
            padding: 1rem;
            margin: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 200px;
        }
        .product img {
            max-width: 100%;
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
    </style>
</head>
<body>
    <header>
        <h1>Devine Wedding Shoes</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
	<a href="register.php">Login</a>
  	<a href="admin_login.php">Admin</a>
        <a href="products.php">Products</a>
        <a href="about.php">About Us</a>
	<a href="order.php">order</a>
	
    </nav>
    <div class="hero">
        <h1>Enjoy Your Day...!!!!</h1>
   

    </div>  
    <footer>
        <p>&copy; 2024 Wedding Shoes. All rights reserved.</p>
    </footer>
</body>
</html>
