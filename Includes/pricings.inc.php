<?php

        include "../Database/dbh.class.php";
        include "../Classes/pricings.class.php";
        include "../Classes/pricing-contr.class.php";

        $pricing = new Pricings("1");

        $OfferList = $pricing->GetOffers();


