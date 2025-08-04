
<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['fname'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM login WHERE fname='$fname' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fname'] = $fname;
        header('Location: index.php');
    } else {
        echo "Invalid login credentials";
    }
}
?>





<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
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
        .login-container {
            background-color:papayawhip;
            padding: 5rem;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.1);
            border-radius: 14px;
            width: 300px;
            text-align: center;
        }
        .login-container h1 {
            margin-bottom: 3rem;
	    color:lightcoral;
	   
        }
        .login-container input {
            width: 100%;
            padding: 0.5rem;
            margin: 1rem 0;
            border: 3px solid #ccc;
            border-radius: 6px;
        }
        .login-container button {
            width: 100%;
            padding: 0.5rem;
            background-color:  darksalmon;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login-container button:hover {
            background-color: #555;
        }

    </style>
</head>
<body>

    
   
    <div class="login-container">
        <h1>Login</h1>
        <form action="" method="POST">
            
        <input type="text" name="fname" placeholder="FirstName" required>
            <input type="password" name="password" placeholder="Password" required>
           
	    <button type="submit" name="login" value="Login">Login</button><br><br>
	    <a href="index.php"><button type="reset" name="reset">Cancel</button></a>
        </form>
    </div>
</body>
</html>
