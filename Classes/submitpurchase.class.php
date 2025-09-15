<?php

    class Purchase extends Dbh
    {
        protected function InsertPurchase($userID,$pricing)
        {
            $stmt = $this->connect()->prepare("insert ignore into purchases (userID,pricingID) values(?,?)");

            if (!$stmt->execute(array($userID,$pricing))) {
                $stmt = null;
                header("location: ../views/home.php?error=stmtfailed");
                exit();
            }
            $stmt = null;
            $_SESSION['AcitveAbo'] = "1";
        }
    }