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
    //echo("before SQL");
    //SQL statement to add the order details into the database
    $stmt1= $conn->prepare("INSERT INTO tblbasket
    (orderID,UserID,FoodID,requests,Quantity)
    VALUES
    (NULL,:UserID,:FoodID,:requests,:Quantity)
    ");
    $stmt1->bindParam(":UserID",$UserID);
    $stmt1->bindParam(":FoodID",$FoodID);
    $stmt1->bindParam(":requests",$Requests);
    $stmt1->bindParam(":Quantity",$Quantity);
    $stmt1->execute();
    //echo("After SQL");
    unset($_POST["Order"]);
    header('location: mainpage.php');
}
else{
    header('location: mainpage.php');
}
?>