<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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

    <header class="navbar">

        <div class="brand">HazaraTech</div>

    </header>


    <?php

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

    if (isset($_GET['query'])) {
        $searchquery = $_GET['query'];


        $sqlstatement = "SELECT * from cases where name LIKE ?  union all
                    SELECT * from powerbanks where name LIKE ?  union all 
                    SELECT * from smartwatches where name LIKE ?  union all
                    SELECT * from earbuds where name LIKE ?  union all
                    SELECT * from speakers where name LIKE ? ";

        $preparesql = $conn->prepare($sqlstatement);
        $searchitem = "%" . $searchquery . "%";
        $preparesql->bind_param("sssss", $searchitem, $searchitem, $searchitem, $searchitem, $searchitem);
        $preparesql->execute();
        $result = $preparesql->get_result();

    ?>

        <div class="cardscontainer">


    <?php
        if ($result->num_rows > 0) {
            // Output data for each row
            while ($row = $result->fetch_assoc()) {
                // echo '<div id="strip1" class="stripcontainer no-scroll-bar">'; do not place inside loop beacuse ut wil create many containers
                echo "<a href='productpage.php?type=cases&id=" . $row['id'] . "'>";
                echo "<div id='stripelem1' class='strip_element '>";
                // echo "<div><img src='" . $row["caseimage"] . "' alt='" . $row["name"] . "' /></div>";   previously for image
                echo "<div><img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' /></div>";
                echo "<div class='product-card-details'>";
                echo "<p>" . $row["name"] . "</p>";
                echo "<br />";
                echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
                echo "</div>";
                echo "</div>";
                echo "</a>";

                // echo '</div>';
            }
        } else {
            echo "No products found.";
        }
    } else {
        echo "No search query provided.";
    }
   
    $conn->close();


    ?>

    </div>

</body>

</html>