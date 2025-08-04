<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        body {
            font-family: cursive, sans-serif;
            background-color: floralwhite;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: bisque;
            color:lightcoral;
            padding: 1rem;
            text-align: center;
        }
        nav {
            display: flex;
            justify-content: center;
            background-color: #444;
        }
        
        .content {
            padding: 2rem;
            text-align: center;
        }
        .contact-form {
            background-color: papayawhip;
            padding: 2rem;
            margin: 2rem auto;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.1);
            max-width: 600px;
	    color:salmon;
        }
        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 0.5rem;
            margin: 1rem 0;
            border: 3px solid #ccc;
            border-radius: 6px;
        }
        .contact-form button {
            padding: 0.5rem 1rem;
            background-color: darksalmon;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .contact-form button:hover {
            background-color: #555;
        }
        footer {
            background-color: mistyrose;
            color: black;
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
        <h1>Contact Us</h1>
    </header>
    <div class="content">
        <div class="contact-form">
            <h2>Get in Touch</h2>
            <form action="submit_contact.php" method="post">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 Wedding Shoes. All rights reserved.</p>
    </footer>
</body>
</html>
