<?php

    class LocalitiesContr extends Dbh{
        
        public function GetAllLocalities()
        {
            $stmt = $this->connect()->prepare("select * from localities l left join commercial_register_office c using(commercial_register_officeID);");

            if (!$stmt->execute()) 
            {
                $stmt = null;
                header("location: ../Views/login.php?error=stmtfailed");
                exit();   
            }

            $result = array();
            $counter = 0;

            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $result[$counter] = new Localitiy($row["localityID"],$row["localityname"],$row["political_community"],$row["canton"],$row["commercial_register_office_name"],$row["linkmainpaige"]);
                $counter = $counter +1;
            }

            return $result;
        }

    }