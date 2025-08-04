<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <style>
        body {
            font-family: cursive, sans-serif;
            background-color:floralwhite;
            margin: 0;
            padding: 0;
        }
        header {
            background-color:bisque ;
            color: lightcoral;
            padding: 1rem;
            text-align: center;
       
       
        }
 nav {
            display: flex;
            justify-content: center;
            background-color:papayawhip ;
	    
        }
        nav a {
            color: black;
            padding: 1rem;
            text-decoration: none;
        }
        nav a:hover {
            background-color:antiquewhite;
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
            background-color: MistyRose;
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
        <h1>Our Products</h1>
    </header>
      <nav>
        <a href="index.php">Home</a>
	<a href="register.php">Login</a>
	<a href="admin.php">Admin</a>
        <a href="products.php">Products</a>
        <a href="about.php">About Us</a>
	<a href="order.php">order</a>
	
    </nav>
  
        <div class="products">
            <div class="product">
                <img src="https://m.media-amazon.com/images/I/71t9S0GjppL.jpg" alt="product 1">
                <h3>elegant White Heels</h3>
                <p>LKR7550</p>
                
            </div>
            <div class="product">
                <img src="https://m.media-amazon.com/images/I/71Yr4BCOntL._AC_SY395_.jpg" alt="product 2">
                <h3>Classical Bridal Flats</h3>
                <p>LKR5500</p>
               
            </div>
            <div class="product">
                <img src="https://img.veaul.com/catalog/product/1/_/1_2643/simg/modern-fashion-silver-casual-womens-sandals-2019-leather-ankle-strap-10-cm-stiletto-heels-open-peep-toe-sandals.jpg@600w.jpg" alt="product 3">
                <h3>Stylish Silver Sandals</h3>
                <p>LKR3500</p>
              
            </div>
	    <div class="product">
                <img src="https://i.etsystatic.com/54052021/r/il/e52c67/6300624417/il_300x300.6300624417_4xoy.jpg" alt="product 4">
                <h3>Block Heels</h3>
                <p>LKR10500</p>
                
            </div>
	   <div class="product">
                <img src="https://i.etsystatic.com/6691067/r/il/23e86b/5175296565/il_fullxfull.5175296565_ohj1.jpg" alt="product 5">
                <h3>Low Heel</h3>
                <p>LKR4500</p>
          
            </div> 
	   <div class="product">
                <img src="https://i.etsystatic.com/5982867/r/il/e9ec82/5523530716/il_1080xN.5523530716_aqy0.jpg" alt="product 6">
                <h3>Kitten Heel</h3>
                <p>LKR3850</p>
                
            </div> 
	    <div class="product">
                <img src="https://onefabday.com/wp-content/uploads/2018/09/Jimmy-Choo-bridal-2018-Jimmy-Choo-at-Brown-Thomas-Designer-Rooms-Jimmy-Choo-Made-to-Order-Service-1-Copy.jpg" alt="product 7">
                <h3>Court Shoes</h3>
                <p>LKR6550</p>
                
            </div> 
            <div class="product">
                <img src="https://ae01.alicdn.com/kf/Sd2362364cc4a4a1191b1620e04ecdce7R.jpg_960x960.jpg" alt="product 8">
                <h3>Simple Heel</h3>
                <p>LKR2800</p>
             
            </div> 
	    <div class="product">
                <img src="https://savvybridalboutique.com/wp-content/uploads/2022/12/wedding-shoe-mistakes-to-avoid.jpg" alt="product 9">
                <h3>Flat Bridal Shoe</h3>
                <p>LKR2500</p>
              
            </div> 
 	    <div class="product">
                <img src="https://i.etsystatic.com/5165099/r/il/da722b/6185744174/il_fullxfull.6185744174_fiev.jpg" alt="product 10">
                <h3>Normal Lace Shoe</h3>
                <p>LKR2200</p>
               
            </div> 
        </div>
   
    <footer>
        <p>&copy; 2024 Wedding Shoes. All rights reserved.</p>
    </footer>
</body>
</html>
