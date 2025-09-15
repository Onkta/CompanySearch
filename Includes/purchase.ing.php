<?php

    include "../Database/dbh.class.php";
    include "../Classes/user.class.php";
    include "../Classes/pricings.class.php";
    include "../Classes/pricing-contr.class.php";

    $user = new User($_SESSION['ID']);
    $prinings = new Pricings('1');

    $offer = $prinings->GetOfferByID($pricingID);

