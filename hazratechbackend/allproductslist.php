<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ALL products</title>

  <link rel="stylesheet" href="styling.css">
  <link rel="stylesheet" href="singlecategorypage.css">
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

  ?>


  <header class="navbar">
    <div class="brand">HazaraTech</div>

    <nav>
      <ul class="list">
        <!-- <li class="listitem"><a href="index.html"></a> Home</li> -->
        <li class="listitem"><a href="index.php">Home</a></li>
        <li class="listitem"><a href="">Contact Us</a></li>
      </ul>
    </nav>

  </header>

  <div class="cardscontainer">
    <?php

    switch ($product_type) {
      case 'cases':
        $table = 'cases';
        $imageColumn = 'image';
        break;
      case 'powerbanks':
        $table = 'powerbanks';
        $imageColumn = 'image';
        break;
      case 'smartwatches':
        $table = 'smartwatches';
        $imageColumn = 'image';
        break;
      case 'speakers':
        $table = 'speakers';
        $imageColumn = 'image';
        break;
      case 'earbuds':
        $table = 'earbuds';
        $imageColumn = 'image';
        break;

      default:
        die("Invalid product type.");
    }

    // Fetch all products in the category from the database
    $sql = "SELECT * FROM $table";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<a href='productpage.php?type=$product_type&id=" . $row['id'] . "'>";
        echo "<div id='stripelem1' class='strip_element'>";
        echo "<div><img src='data:image/jpeg;base64," . base64_encode($row[$imageColumn]) . "' alt='" . $row["name"] . "' /></div>";
        echo "<div class='product-card-details'>";
        echo "<p>" . $row["name"] . "</p>";
        echo "<br />";
        echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
        echo "</div>";
        echo "</div>";
        echo "</a>";
      }
    } else {
      echo "No products found in this category.";
    }

    ?>




  </div>
</body>

</html>