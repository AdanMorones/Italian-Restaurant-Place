<?php

if(isset($_POST["order"])){
    $orderNum = $_POST["orderNum"];

    require_once 'db.inc.php';
    require_once 'functions.inc.php';

    if(loggedIn() !== true){
        header ("location: ../src/login.php?error=notloggedin");
        exit();
    }
    if(isset($_SESSION["admin"]) !== true){
        header ("location: ../src/login.php?error=notadmin");
        exit();
    }

    updateOrderStatus($conn, $orderNum);
}
else {
    header("location: ../src/menu.php");
}