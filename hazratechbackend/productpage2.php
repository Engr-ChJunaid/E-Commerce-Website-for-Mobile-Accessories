<!-- <?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hazaratech";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET['id']; // Assuming the product ID is passed via the URL as a GET parameter

$sql = "SELECT * FROM cases WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "Product not found.";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <div class="maincontainer">
        <div id="prod-image" class="left">
            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['caseimage']); ?>" alt="<?php echo htmlspecialchars($row['prodname'], ENT_QUOTES, 'UTF-8'); ?>" />
        </div>

        <div id="prod-details" class="right">
            <div id="prod-name" class="prod-name"><?php echo htmlspecialchars($row['prodname'], ENT_QUOTES, 'UTF-8'); ?></div>
            <br>
            <span id="price" class="price"> Rs <?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?></span><br>
            <div id="detail" class="detail">
                <?php echo nl2br(htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8')); ?>
            </div>
            <button class="cartbutton" id="cartbutton">
                Add To Cart
            </button>
        </div>
    </div>
</body>
</html> -->
