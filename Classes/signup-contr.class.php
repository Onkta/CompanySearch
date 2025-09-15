<?php

    class SignUpContr extends SignUp{

        private $pw;
        private $pwrepeat;
        private $email;
        private $address;
        private $city;
        private $zip;
        private $firstName;
        private $lastName;

        public function __construct($email,$pw,$pwrepeat,$address,$city,$zip,$firstName,$lastName) {
            $this->pw = $pw;
            $this->pwrepeat = $pwrepeat;
            $this->email = $email;
            $this->address = $address;
            $this->city = $city;
            $this->zip = $zip;
            $this->firstName = $firstName;
            $this->lastName = $lastName;
        }

        public function emptyInput()
        {
            $result = true;

            if (empty($this->firstName) || empty($this->lastName) || empty($this->pw) || empty($this->email) || empty($this->pwrepeat)) {
                $result = false;
            }

            return $result;
        }

        public function checkEmail()
        {
            $result = true;

            if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
                $result = false;
            }

            return $result;
        }

        public function passwordMatch(){
            $result = true;

            if ($this->pw != $this->pwrepeat) {
                $result = false;
            }

            return $result;
        }

        public function checkUserExists(){
            $result = false;

            if ($this->CheckUser($this->email)) {
               $result = true;
            }

            return $result;
        }

        public function SignUpUser(){
            if ($this->emptyInput() == false) {
                header("location: ../Views/Home.php?error=empty");
                exit();
            }

            if ($this->checkEmail() == false) {
                header("location: ../Views/Home.php?error=emailerror");
                exit();
            }

            if ($this->passwordMatch() == false) {
                header("location: ../Views/Home.php?error=pwrepfalse");
                exit();
            }

            if ($this->checkUserExists() == false) {
                header("location: ../Views/Home.php?error=useralreadyexists");
                exit();
            }

           $this->setUser($this->email,$this->pw, $this->address , $this->city , $this->zip, $this->firstName, $this->lastName);

        }
    }