<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shoe";

 //Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

//Check connection
 if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);

}

//registraion

if(isset($_POST['register'])){
    $fname = $_POST['fname']; 
    $lname = $_POST['lname']; 
    $gender = $_POST['gender']; 
    
    $number = $_POST['number']; 
    $address = $_POST['address']; 
    $email = $_POST['email']; 
    $password = $_POST['password']; 
    // Hash the password for security 
   // $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
    $sql = "INSERT INTO register (fname, lname, gender, number, address, email, password) 
    VALUES ('$fname', '$lname', '$gender', '$number', '$address', '$email', '$password')"; 
    if ($conn->query($sql) === TRUE) { 
        echo "<script>alert('Successfully registered!');</script>";
        echo '<script>window.location.href="login.php";</script>';
    } 
    else {
         echo "Error: " . $sql . "<br>" . $conn->error;
         } 
        }

//login




?>
        
        
        
       

        

       



       










