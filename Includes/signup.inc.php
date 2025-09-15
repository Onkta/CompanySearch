<?php

    if (isset($_POST["submit"])) {
        $email = $_POST["inputEmail4"];
        $pw = $_POST["inputPassword4"];
        $pwrepeat = $_POST["inputPasswordRepeat"];
        $address = $_POST["inputAddress"];
        $city = $_POST["inputCity"];
        $zip = $_POST["inputZip"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];

        include "../Database/dbh.class.php";
        include "../Classes/signup.class.php";
        include "../Classes/signup-contr.class.php";

        $signup = new SignUpContr($email,$pw,$pwrepeat,$address,$city ,$zip,$firstName ,$lastName);
        $signup->SignUpUser();

        header("location: ../Views/SignUpConfirmationSend.php");

    }