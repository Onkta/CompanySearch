<?php

    if (isset($_POST["submit"])) {

        session_start(); 

        $userID = $_SESSION['ID'];
        $pricingID = $_POST["pricingID"];

        include "../Database/dbh.class.php";
        include "../Classes/submitpurchase.class.php";
        include "../Classes/submitpurchase-contr.class.php";

        $purchase = new PurchaseContr($userID,$pricingID);
        $purchase->AddPurchase();

        header("location: ../Views/PurchaseConfirmation.php");
    }