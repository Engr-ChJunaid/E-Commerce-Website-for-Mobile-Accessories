  <?php
  

  // if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true)
  // {
  //   echo 'Session is Not Set';
  //   header('Location: login.php');
  //   exit();
  // }

  // else
  // {
  //   header('Location:index.php');
  // }


  ?>
 <!DOCTYPE html>
 <html lang="en">

 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Hazaratech.com</title>
   <link rel="stylesheet" href="styling.css">
   <link rel="stylesheet" href="searchbar.css">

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

     <div class="brand">iTECH</div>


     <nav>
       <ul class="list">
         <!-- <li class="listitem"><a href="index.html"></a> Home</li> -->
         <li class="listitem"><a href="allproductslist.php?type=cases">Phone Cases</a></li>
         <li class="listitem"><a href="allproductslist.php?type=powerbanks">Power Banks</a></li>
         <li class="listitem"><a href="allproductslist.php?type=smartwatches">Smart Watches</a></li>
         <li class="listitem"><a href="allproductslist.php?type=speakers">Speakers</a></li>
         <li class="listitem"><a href="allproductslist.php?type=earbuds">Earbuds</a></li>
         <li class="listitem"><a href="">Contact Us</a></li>
         <li class="listitem"><a href="login.php">Login</a></li>
       </ul>
     </nav>
   </header>

   <main>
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

      ?>
     <br>

     <div class="wrap">
       <form action="searchresult.php" method="GET">
         <div class="search">
           <input type="text" name='query' class="searchTerm" placeholder="What are you looking for?">
           <button type="submit" class="searchButton">
             <img src="icon\Screenshot 2024-07-29 103937-fotor-20240729104514.png" alt="">
           </button>
         </div>
       </form>
     </div>


     <div class="strip-heading-font">Phone Cases</div>
     <!-- it's a heading keep outside main container because of scrolling issue -->
     <div id="cases" class="stripcontainer no-scroll-bar">
       <!-- strip container 1 -->

       <?php

        // Fetch products from the database
        // changed sql query
        // $sql = "SELECT prodname , price, CASE WHEN caseimage IS NOT NULL THEN caseimage ELSE 'default_image.jpg' END AS caseimage FROM cases";
        $sql = "SELECT  * from cases";
        $result = $conn->query($sql);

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

        // Close the database connection
        // $conn->close();
        ?>
     </div>
     <!-- _________________________________________________________________________ -->

     <div class="strip-heading-font">Power Banks</div>
     <div id="powerbank" class="stripcontainer no-scroll-bar">
       <?php

        $pbquery = "SELECT * from powerbanks";
        $pbresult = $conn->query($pbquery);

        if ($pbresult->num_rows > 0) {
          while ($row = $pbresult->fetch_assoc()) {
            echo "<a href='productpage.php?type=powerbanks&id=" . $row['id'] . "'>";
            echo "<div id='stripelem1' class='strip_element '>";
            echo "<div><img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' /></div>";
            echo "<div class='product-card-details'>";
            echo "<p>" . $row["name"] . "</p>";
            echo "<br />";
            echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
            echo "</div>";
            echo "</div>";
            echo "</a>";
          }
        } else {
          echo "No products found.";
        }
        ?>
     </div>

     <!-- _________________________________________________________________________ -->


     <div class="strip-heading-font">Smart Watches</div>
     <div id="cases" class="stripcontainer no-scroll-bar">
       <?php

        $swquery = "SELECT * from smartwatches";
        $swresult = $conn->query($swquery);

        if ($swresult->num_rows > 0) {
          while ($row = $swresult->fetch_assoc()) {
            echo "<a href='productpage.php?type=smartwatches&id=" . $row['id'] . "'>";
            echo "<div id='stripelem1' class='strip_element '>";
            echo "<div><img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' /></div>";
            echo "<div class='product-card-details'>";
            echo "<p>" . $row["name"] . "</p>";
            echo "<br />";
            echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
            echo "</div>";
            echo "</div>";
            echo "</a>";
          }
        } else {
          echo "No products found.";
        }
        ?>
     </div>

     <!-- _________________________________________________________________________ -->


     <div class="box-display">

       <div id="box1" class="box-container">
         <div class="strip-heading-font">EarBuds</div>
         <div class="box-product-cards">

           <?php

            $ebquery = "SELECT * from earbuds";
            $ebresult = $conn->query($ebquery);

            if ($ebresult->num_rows > 0) {

              while ($row = $ebresult->fetch_assoc()) {
                // echo "<div class=box product-cards> ";
                echo "<a href='productpage.php?type=earbuds&id=" . $row['id'] . "'>";
                echo " <div class=box-element>";

                echo "<div><img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' /></div>";

                echo "<div class='product-card-details'>";
                echo "<p>" . $row["name"] . "</p>";
                echo "<br />";
                echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
                echo "</div>";
                echo "</div>";
                echo "</a>";


                // echo "</div>";
              }
            }

            ?>

         </div>




       </div>



       <div id="box2" class="box-container">
         <div class="strip-heading-font">Speakers</div>
         <div class="box-product-cards">

           <?php

            $spquery = "SELECT * from speakers";
            $spresult = $conn->query($spquery);

            if ($spresult->num_rows > 0) {

              while ($row = $spresult->fetch_assoc()) {
                // echo "<div class=box product-cards> ";
                echo "<a href='productpage.php?type=speakers&id=" . $row['id'] . "'>";
                echo " <div class=box-element>";

                echo "<div><img src='data:image/jpeg;base64," . base64_encode($row["image"]) . "' alt='" . $row["name"] . "' /></div>";

                echo "<div class='product-card-details'>";
                echo "<p>" . $row["name"] . "</p>";
                echo "<br />";
                echo "<p style='font-weight: 400'>Rs. " . $row["price"] . "/-</p>";
                echo "</div>";
                echo "</div>";
                echo "</a>";


                // echo "</div>";
              }
            }
            $conn->close();


            ?>

         </div>
       </div>
     </div>
   </main>
 </body>

 </html>