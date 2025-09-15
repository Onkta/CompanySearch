<?php

    class Register_OfficesContrl extends Dbh
    {
        public function GetAllRegisterOffices()
        {
            $stmt = $this->connect()->prepare("select * from commercial_register_office order by canton;");

            if (!$stmt->execute()) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            $reslut = array();
            $counter = 0;

            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                
                $reslut[$counter] = new Register_Office($row["commercial_register_officeID"],$row["commercial_register_office_name"], $row["address"], $row["contactphone"], $row["contactemail"], $row["linkmainpaige"],$row["linksearch"],$row["canton"],$row["city"]);
                $counter = $counter +1;
            }

            return $reslut;
        }
    }