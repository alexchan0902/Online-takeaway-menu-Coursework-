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

            echo("<h1>Your orders:</h1>");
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
                echo("<form action='updatebasket.php' method='POST'");
                echo("<input type='hidden' name='FoodID' value='".$row["FoodID"]."'>");
                echo( "<br> Dish: ".$row["Name"]."<br>");
                echo( "Quantity: ");
                echo("<input type = 'number' name=Quantity min ='1'max ='99'value='".$row['Quantity']."' step='1'size='1'>");
                echo("<br><input type='text' name='Requests'>");
                echo("<button type='submit' name='change'>sumbit request</button>");
                echo("<br><br>");
            }
        ?>

    </body>
</html>

