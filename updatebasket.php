<?php    
    //header("location: index.php")
    session_start();#start session if you want to use session variables
    include_once("connection.php");
    print_r($_POST);
    $UserID = $_SESSION["loggedinuser"];
    $FoodID = $_POST["FoodID"];
    $Quantity = $_POST["Quantity"];
    echo($_POST["plus"]);
    echo($_POST["minus"]);
    echo($_POST["request"]);
    echo("2");
    //check if the user pressed the plus button
    if(isset($_POST["Quantity"])){
        echo("1");
        //SQL statement to update the table by adding 1 to the quantity
        $stmt1 = $conn->prepare("UPDATE tblbasket SET Quantity = :Quantity WHERE UserID = :UserID AND FoodID = :FoodID");
        $stmt1->bindParam(":Quantity",$Quantity);
        $stmt1->bindParam(":UserID",$UserID);
        $stmt1->bindParam(":FoodID",$FoodID);
        $stmt1->execute();
        header("Location: basket.php");
    }
    //check if the user pressed the requests button
    elseif(isset($_POST["request"])){
        //SQL statement to update the requests field
        $Requests = $_POST["Requests"];
        $stmt2 = $conn->prepare(" UPDATE tblbasket SET Requests = :Requuests WHERE UserID = :UserID AND FoodID = :FoodID");
        $stmt2->bindParam(":UserID",$UserID);
        $stmt2->bindParam(":FoodID",$FoodID);
        $stmt2->bindParam(":requests",$Requests);
        $stmt2->execute();
        header("Location: basket.php");
    }
?>
