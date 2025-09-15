<?php

    class SignUp extends Dbh 
    {
        protected function setUser($email,$pw,$address,$city,$zip,$firstName,$lastName)
        {
            $stmt = $this->connect()->prepare("insert ignore into Users (eMail,Password,Address,City,PostalCode,FirstName,LastName) values(?,?,?,?,?,?,?)");

            $hashpw = password_hash($pw,PASSWORD_DEFAULT);

            if (!$stmt->execute(array($email,$hashpw,$address,$city,$zip,$firstName,$lastName))) {
                $stmt = null;
                header("location: ../index.php?error=stmtfailed");
                exit();
            }
            $stmt = null;
        }

        protected function CheckUser($email)
        {
            $stmt = $this->connect()->prepare("Select userid from users where email = ?");

            if (!$stmt->execute(array($email))) {
                $stmt = null;
                header("location: ../signup.php?error=stmtfailed");
                exit();
            }

            $resultcheck = true;

            if ($stmt->rowCount() > 0) {
                 $resultcheck = false;
            }

            return $resultcheck;
        }
    }