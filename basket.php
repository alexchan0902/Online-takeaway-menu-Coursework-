 <!DOCTYPE html>
<html>
    <head>
        <title>Basket</title>
    <head>
        
    <body>
          <?php
            //connect to the database
            session_start();
            include_once('navbar.php');
            include_once("connection.php");

            //check if the user is logged in
            if (!isset($_SESSION["loggedinuser"])){
                header('location: login.php');
            }
            // assigns the userid to a variable so it could be used easily
            $UserID =$_SESSION["loggedinuser"];
            
            //SQL statement to get the food name of the FoodID the user has ordered
            $stmt1 =$conn->prepare("
            SELECT tblmenu.Name, tblbasket.Quantity, tblbasket.FoodID
            FROM tblbasket
            INNER JOIN tblmenu
            ON tblbasket.FoodID = tblmenu.FoodID
            WHERE tblbasket.UserID = :UserID
            ");
            $stmt1->bindParam(":UserID",$UserID);
            $stmt1->execute();

            //print out the orders and the quantity of the order.
            while($row = $stmt1->fetch(PDO::FETCH_ASSOC)){
                echo "Dish: ".$row["Name"]."<br>";
                echo "Quantity: ".$row["Quantity"]."<br><br>";
            }

        ?>
    </body>
</html>

