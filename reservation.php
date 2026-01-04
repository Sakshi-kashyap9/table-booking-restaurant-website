 <?php  
$insert = false;
if(isset($_POST['name'])){
    // Set connection variables
    // $server = "localhost";
    // $username = "root";
    // $password = "";

    // Create a database connection
    $con = mysqli_connect("localhost", "root", "", "table_booking");

    // Check for connection success
    if(!$con){
        die("connection to this database failed due to" . mysqli_connect_error());
    }
    // echo "Success connecting to the db";

    // Collect post variables
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guest = $_POST['guest'];
    $sql = "INSERT INTO `table_booking`.`booking` (`name`, `email`, `phone`, `date`, `time`, `guest`) VALUES ('$name', '$email', '$phone', '$date', '$time', '$guest');";
    // echo $sql;

    // Execute the query
    if($con->query($sql) == true){
        // echo "Successfully inserted";

        // Flag for successful insertion
        $insert = true;
    }
    else{
        echo "ERROR: $sql <br> $con->error";
    }

    // Close the database connection
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> RESTAURANT WEBSITE </title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <h1 class="header_title">Food<span>Orbit</span></h1>
        <ul class="header_menus">
            <li><a href="file:///C:/xampp/htdocs/mini_project/index.html#home">Home</a></li>
            <li><a href="file:///C:/xampp/htdocs/mini_project/index.html#menu">Menu</a></li>
            <li><a href="file:///C:/xampp/htdocs/mini_project/index.html#about">About</a></li>
            <li><a href="file:///C:/xampp/htdocs/mini_project/index.html#gallery">Gallery</a></li>
            <li><a href="file:///C:/xampp/htdocs/mini_project/index.html#contact">Contact</a></li>
        </ul>

        <div class="header-menu_toggle">
            <img class="toggle-menu" src="image/menu.png" alt="">
            <img class="toggle-cross" src="image/cross.png" alt="">
        </div>
    </header>

    <section id="reservation" class="section-reservation section-menu">
    <div class="reservation-form-container">
    <h1 class="section-title">Table <span>Reservation</span></h1>
    <?php
        if($insert == true){
        echo "<p class='submitMsg'>Your table has been reserved successfully! Thank you </p>";
        }
    ?>
    <form action="reservation.php" method="POST" class="reservation-form">
        <div class="form-group">
            <label class="form-group_label" for="name">Full Name:</label>
            <input class="form-group_input" type="text" id="name" name="name" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
            <label class="form-group_label" for="email">Email:</label>
            <input class="form-group_input" type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label class="form-group_label" for="phone">Phone Number:</label>
            <input class="form-group_input" type="tel" id="phone" name="phone" placeholder="Enter your number" required>
        </div>
        <div class="form-group">
            <label class="form-group_label" for="date">Date:</label>
            <input class="form-group_input" type="date" id="date" name="date" required>
        </div>
        <div class="form-group">
            <label class="form-group_label"  for="time">Time:</label>
            <input class="form-group_input" type="time" id="time" name="time" required>
        </div>
        <div class="form-group">
            <label class="form-group_label" for="guest">Number of Guests:</label>
            <input class="form-group_input" type="number" id="guest" name="guest" min="1" required>
        </div>
        <!-- <div class="form-group">
            <label for="requests">Special Requests:</label>
            <textarea id="requests" name="requests" rows="4"></textarea>
        </div> -->
        <button class="reservation-form_button" type="submit">Reserve Table</button>
    </form>
</div>
</section>
 <!-- FOOTER -->
    <footer class="footer">
        <h1 class="footer_title">Food<span>Orbit</span></h1>
        <ul class="footer_menus">
            <li class="footer_menus-menu"><a href="#home">Home</a></li>
            <li class="footer_menus-menu"><a href="#menu">Menu</a></li>
            <li class="footer_menus-menu"><a href="#about">About</a></li>
            <li class="footer_menus-menu"><a href="#gallery">Gallery</a></li>
            <li class="footer_menus-menu"><a href="#contact">Contact</a></li>
        </ul>
        <div class="footer_divider"></div>
        <p class="footer_copyright">
            &copy; 2022 FoodOrbit. All right reserved. 
        </p>
    </footer>
    <!-- END FOOTER -->
</body>