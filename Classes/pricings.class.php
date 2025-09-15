<?php

    class Pricings extends Dbh
    {
        private $value;

        public function __construct($value) {
            $this->value = $value;
        }

        public function GetOffers()
        {
           $stmt = $this->connect()->prepare("select * from Pricing where active = 1 order by price;");

            if (!$stmt->execute()) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            $result = array();
            $counter = 0;

            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $result[$counter] = new Offer($row["pricingID"],$row["name"],$row["price"],$row["duration"]);
                $counter = $counter +1;
            }

            return $result;
        }

        public function GetOfferByID($ID)
        {
            $stmt = $this->connect()->prepare("select * from Pricing where pricingID = ? order by price;");

            if (!$stmt->execute(array($ID))) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            $list = $stmt->fetchAll(PDO::FETCH_ASSOC) ;

            $offer = new Offer($list[0]['pricingID'], $list[0]['name'], $list[0]['price'], $list[0]['duration']);

            return $offer;
        }
    }