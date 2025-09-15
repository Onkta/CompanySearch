<?php
    class Login extends Dbh
    {
        protected function CheckLogin($email,$pw)
        {
            $stmt = $this->connect()->prepare("select password,firstname,lastname,userid,if(DATE_ADD(purchasedate, INTERVAL duration DAY) > now(),'1','0') 'AcitveAbo' from users left join purchases using(userID) left join pricing using (pricingid) where email = ?;");

            if (!$stmt->execute(array($email))) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            if ($stmt->rowCount() != 1) {
                $stmt = null;
                header("location: ../Views/login.php?error=userNotFound");
                exit();   
            }

  
            $pwhashed = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $checkPw = password_verify($pw,$pwhashed[0]["password"]);

            if ($checkPw == false) {
                $stmt = null;
                header("location: ../Views/login.php?error=wrongpassword");
                exit();   
            }

            session_start();
            $_SESSION["ID"] = $pwhashed[0]['userid'];
            $_SESSION["userName"] = $pwhashed[0]['firstname'] . " " . $pwhashed[0]['lastname'];
            $_SESSION['AcitveAbo'] = $pwhashed[0]['AcitveAbo'];
        }

    }