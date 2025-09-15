<?php

    class User extends Dbh
    {
        private $userID;
        public $email;
        public $firstname;
        public $lastname;
        public $address;
        public $city;
        public $zip;

        public function __construct($userID) {
            $this->userID = $userID;

            $stmt = $this->connect()->prepare("select * from users where userID = ?;");

            if (!$stmt->execute(array($userID))) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            $list = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->email = $list[0]["eMail"];
            $this->firstname = $list[0]["FirstName"];
            $this->lastname = $list[0]["LastName"];
        }
    }