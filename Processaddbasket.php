<?php
//start the session and connect the program to the databse
session_start();
include_once("connection.php");
if (!isset($_SESSION["loggedinuser"])){
    header('location: login.php');
}

//print_r($_POST["Order"]);
//echo("<br>");

// define the sesison variables to use for SQL statement later
$UserID = $_SESSION["loggedinuser"];
$FoodID = $_POST["Order"][0];
$Requests = $_POST["Order"][1];
$Quantity = $_POST["Order"][2];

// check if there is actually an order
if(isset($_POST["Order"])){
    $stmt1 = $conn->prepare("SELECT * FROM tblbasket WHERE UserID =:UserID AND FoodID=:FoodID");
    $stmt1->bindParam(":UserID",$UserID);
    $stmt1->bindParam(":FoodID",$FoodID);
    $stmt1->execute();
    $row = $stmt1->fetch(PDO::FETCH_ASSOC);
        if ($row){
            //selects the correct foodid for the user to add the quantity
            $stmt2 = $conn->prepare("UPDATE tblbasket SET Quantity = Quantity + :Quantity WHERE UserID = :UserID AND FoodID =:FoodID");
            $stmt2->bindParam(":Quantity",$Quantity);
            $stmt2->bindParam(":UserID",$UserID);
            $stmt2->bindParam("FoodID",$FoodID);
            $stmt2->execute();
            unset($_POST["Order"]);
            echo("1");
            header('location: mainpage.php');
        }
        else{
            //echo("before SQL");
            //SQL statement to add the order details into the database
            $stmt3= $conn->prepare("INSERT INTO tblbasket
            (orderID,UserID,FoodID,requests,Quantity)
            VALUES
            (NULL,:UserID,:FoodID,:requests,:Quantity)
            ");
            $stmt3->bindParam(":UserID",$UserID);
            $stmt3->bindParam(":FoodID",$FoodID);
            $stmt3->bindParam(":requests",$Requests);
            $stmt3->bindParam(":Quantity",$Quantity);
            $stmt3->execute();
            //echo("After SQL");
            unset($_POST["Order"]);
            echo("2");
            header('location: mainpage.php');
        }
    }
    
    header('location: mainpage.php')
?>
