<?php

    class LoginContr extends Login
    {
        private $email;
        private $pw;

        public function __construct($email, $pw) {
            $this->email = $email;
            $this->pw = $pw;
        }

        public function LogIn()
        {
            if (!$this->emptyInput()) {
                header("location: ../Views/login.php?error=empty");
                exit();
            }

            $result = $this->CheckLogin($this->email,$this->pw);

            return $result;
        }

        public function emptyInput()
        {
            $result = true;;

            if (empty($this->pw) || empty($this->email)) {
                $result = false;
            }

            return $result;
        }

    }