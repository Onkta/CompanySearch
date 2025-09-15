<?php

    if (isset($_POST["submit"])) {
        $email = $_POST["inputEmail3"];
        $pw = $_POST["inputPassword3"];

        include "../Database/dbh.class.php";
        include "../Classes/login.class.php";
        include "../Classes/login-contr.class.php";

        $login = new LoginContr($email, $pw);
        $login->LogIn();

        header("location: ../Views/Home.php");
    }