<?php
include 'connection.php';
            
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: cursive, sans-serif;
            background-image: url(https://st3.depositphotos.com/1007615/18232/i/450/depositphotos_182327562-stock-photo-wedding-shoes-and-wedding-bouquet.jpg);
	    background-size: cover;
            background-position: right;
            background-color:PapayaWhip ;
	    height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
        }
        header {
    background-color: #333;
    color: white;
    padding: 1rem;
    text-align: center;
}

nav {
    display: flex;
    justify-content: center;
    background-color: #444;
}

nav a {
    color: white;
    padding: 1rem;
    text-decoration: none;
}

nav a:hover {
    background-color: #555;
}
        .container {
            width: 300px;
            margin: 0 auto;
            padding: 5rem;
            background-color: papayawhip;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.1);
	    border-radius: 14px;
	    text-align: center;
        }
        h2 {
            text-align: center;
	     margin-bottom: 3rem;
	    color:lightcoral;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input {
	    width: 100%;
            margin: 1rem 0;
            padding: 0.5rem;
            border: 3px solid #ccc;
            border-radius: 6px;
        }
        button {
	    width: 100%;
            padding: 0.5rem;
            background-color:darksalmon;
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

    <div class="container">
        <h2>Register</h2>
        <form action="" method="POST">
            <input type="text" name="fname" placeholder="FirstName" required>
	    <input type="text" name="lname" placeholder="LastName" required>
	    <input type="text" name="gender" placeholder="Gender" required>
	    <input type="tel" name="number" placeholder="Tele No" required>
	    <input type="text" name="address" placeholder="Address" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
	     
	   
            <button type="submit" name="register">Register</button>
	     <p>already have an account?</p><a href="login.php">login now</a>
        </form>
    </div>
</body>
</html>
