<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="styling.css">
    <link rel="stylesheet" href="productpagestylesheet.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Pacifico&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet" />
</head>

<body>
     
    <a href="index.php ">
    <div style="  font-family:'pacifico',cursive;
    display: flex;
    justify-content: center;
    color:rgb(40, 75, 99);
    font-size: 4ch;">HazaraTech</div>
    </a>

    <?php
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hazaratech";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }


    $product_type = $_GET['type'];

if ($product_type == 'cases') {
    // Get the product ID for cases
    $product_id = $_GET['id'];

    // Fetch the product details for cases
    $sql = "SELECT * FROM cases WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
} 


elseif ($product_type =='powerbanks') 

  {
    // Get the product ID for powerbanks
    $product_id = $_GET['id'];

    // Fetch the product details for powerbanks
    $sql = "SELECT * FROM powerbanks WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
}

elseif ($product_type == 'smartwatches') 

  {
      // Get the product ID for powerbanks
      $product_id = $_GET['id'];

    // Fetch the product details for powerbanks
    $sql = "SELECT * FROM smartwatches WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
}
elseif ($product_type == 'earbuds') 

  {
    // Get the product ID for powerbanks
    $product_id = $_GET['id'];

    // Fetch the product details for powerbanks
    $sql = "SELECT * FROM earbuds WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
}
elseif ($product_type == 'speakers') 

  {
    // Get the product ID for powerbanks
    $product_id = $_GET['id'];

    // Fetch the product details for powerbanks
    $sql = "SELECT * FROM speakers WHERE id= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
}
else {
    die("Invalid product type.");
}
$stmt->execute();
$result = $stmt->get_result();


     if ($result->num_rows > 0) {
         
         $row = $result->fetch_assoc();
         echo "<div class='maincontainer'>";
         echo "<div id='prod-image' class='left'>";
         echo "<img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' />";
         echo "</div>";
 
         echo "<div id='prod-details' class='right'>";
         echo "<div id='prod-name' class='prod-name'>" . $row["name"] . "</div>";
         echo "<br>";
         echo "<span id='price' class='price'> Rs " . $row["price"] . "</span><br>";
         echo "<div id='detail' class='detail'>" . $row["disc"] . "</div>";
         
         echo "<a href='buy.php?product_id=" . $row["id"] . "&prodname=" . urlencode($row["name"]) . "' class='button-link'>";

         echo "<button class='button' id='cartbutton'>Buy Now</button>";

         echo "</a>";


         echo "</div>";
         echo "</div>";

     } 
     else {
         echo "Product not found.";
     }

     $conn->close();
    ?>
</body>

</html>