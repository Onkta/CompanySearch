<?php

        include "../Database/dbh.class.php";
        include "../Classes/Locality.class.php";
        include "../Classes/Localities-contr.class.php";

        $loadLocalities = new LocalitiesContr();
        $localities = $loadLocalities->GetAllLocalities();