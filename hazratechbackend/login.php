
<?php

$user = 'root';
$password = "";
$server = 'localhost';
$db = 'hazaratechusers';

$connection = mysqli_connect($server, $user, $password, $db);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$failure=false;
$loginsuccesss=false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST["username"];
    $password = $_POST["password"]; 
    
    $userfindquery = "SELECT * FROM users where username='$username' AND password='$password' ";
    $runquery = mysqli_query($connection, $userfindquery);
    
    $found = mysqli_num_rows($runquery);
    
    if ($found == 1) {
        
        // echo "LOGIN Succesfull";
        $loginsuccesss=true;
        session_start();
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("location:index.php");
        exit();
    } else {
        // echo "LOGIN FAILED";
        $failure=true;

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
<header class="navbar">
    <div class="brand">HazaraTech</div>
    </header>
    <?php if($failure){
        echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Login Failed Username or Password incorrect!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div> ';
        }
        
        if($loginsuccesss){
            echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> Your account is now created and you can login
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div> ';
        }

        ?>
    <br>
    <br>
    <!-- <div class="bigheading headingalign">Sign Up to HazaraTech!</div> -->
    <div>
        <div>
            <div class="center">
                <h1 class="bigheading headingalign">LOG IN to HazaraTech !</h1>
                <form method="POST" action="login.php">
                    <div class="txt_field">
                        <input type="text" name="username" required>
                        <span></span>
                        <label>username</label>
                    </div>

                    <div class="txt_field">
                        <input type="password" name="password" required>
                        <span></span>
                        <label>Password</label>
                    </div>

                    <input name="submit" type="Submit" value="LOG IN">
                    <div class="signup_link">
                        Dont Have an Account ? <a href="signup.php">Sign Up Here!</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>