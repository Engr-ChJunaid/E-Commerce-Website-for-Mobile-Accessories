
<?php

$user='root';
$password="";
$server='localhost';
$db='orders';
$orderplaced=false;

$connection= mysqli_connect( $server, $user, $password, $db);

if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
      }
      
      if($_SERVER["REQUEST_METHOD"]=="POST")
      {
          
          // $prodname=$_POST["prodname"];
        $quantity=$_POST["quantity"];
        $address =$_POST["adress"];
        $phone=$_POST["phone"];
        $payment_type=$_POST["paymentmode"];
        

        $prodname = isset($_GET['prodname']) ? $_GET['prodname'] : '';
        
        $sql = "INSERT INTO orders (prodname, quantity, phone, adress,paymenttype) VALUES ( ?, ?, ?,?,?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("sisss", $prodname, $quantity, $phone, $address,$payment_type);
        
        
        if ($stmt->execute()) {
        // echo "Order placed successfully!";
        $orderplaced=true;} 
        
        else {
        echo "Error: " . $sql . "<br>" . $connection->error;
        
        
        
        
        
        
        // $contains=false;
        
        
        // $userfindquery= "SELECT * FROM users where username='$username' AND password='$password' ";
        // $runquery= mysqli_query($connection, $userfindquery);

        // $found=mysqli_num_rows($runquery);

            // if($found==1){
            
            //     // echo "LOGIN Succesfull";
            //     session_start();
            //     $_SESSION['loggedin']=true;
            //     $_SESSION['username']=$username;
            //     header("location:index1.php"); 
            
            // }
            // else{ 
                //     echo "LOGIN FAILED";
            // }
            

            
            
            
            
            
        }
}
$connection->close();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="styling.css">
    <link rel="stylesheet" href="signup.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Pacifico&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body>
<div><header class="navbar">
    <div class="brand">HazaraTech</div>
</header> </div>
<?php
if($orderplaced){
    echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your Order is Placed Succesfully Thank You!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div> ';} 
 ?>
<br>

<!-- <div class="bigheading headingalign">Sign Up to HazaraTech!</div> -->

<div >
    <div>
      <div class="center">
          <h1  class="bigheading headingalign">Enter Details For Buying the Product!</h1>
          <form method="POST" action="">
              <!-- <div class="txt_field">
                  <input type="text" name="prodname" required>
                  <span></span>
                  <label> product name</label>
              </div> -->
              
              <div class="txt_field">
                  <input type="text" name="quantity" required>
                  <span></span>
                  <label>quantity</label>
              </div>
              <div class="txt_field">
                  <input type="text" name="phone" required>
                  <span></span>
                  <label>Phone</label>
              </div>
              <div class="txt_field">
                  <input type="text" name="adress" required>
                  <span></span>
                  <label>address</label>
              </div>
              <div class="txt_field">
                  <input type="text" name="paymentmode" required>
                  <span></span>
                  <label>Payment Type (Select Cash on deliver for Now)</label>
              </div>
              
              <input name="submit" type="Submit" value="Submit ">
              <br>
              <br>

              
          </form>
      </div>
  </div>
    </div>

</body>

</html>