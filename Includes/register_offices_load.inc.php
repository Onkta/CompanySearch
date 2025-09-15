<?php

    include "../Database/dbh.class.php";
    include "../Classes/register_office.class.php";
    include "../Classes/register_offices-contr.class.php";

    $Getregister_offices = new Register_OfficesContrl();
    $register_offices = $Getregister_offices->GetAllRegisterOffices();

