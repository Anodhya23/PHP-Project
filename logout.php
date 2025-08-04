


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        body {
            font-family: cursive, sans-serif;
	    background-image: url(https://img.freepik.com/premium-photo/wedding-rings-near-bridal-shoes-high-heels-wedding-bouquet_222709-92.jpg);
	    background-size: cover;
            background-position: left;
            background-color: papayawhip;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .logout-container {
            background-color: wheat;
            padding: 5rem;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.1);
            border-radius: 14px;
	    width: 300x;
            text-align: center;
        }
        .logout-container h2 {
            margin-bottom: 2rem;
	    color:salmon;
        }
        .logout-container button {
	    width: 100%;
            padding: 0.5rem 1rem;
            background-color: darksalmon;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .logout-container button:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <h2>You have been logged out</h2>
        <p>Thank you for visiting our website.</p>
        <button onclick="location.href='index.php'">Logout</button>
    </div>
</body>
</html>
