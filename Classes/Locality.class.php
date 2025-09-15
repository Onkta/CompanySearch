<?php

    class Localitiy 
    {
        public $LocalityID;
        public $Name;
        public $Political_Community;
        public $Canton;
        public $Commercial_Register_Office;
        public $MainLink;

        public function __construct($localityID,$name,$political_Community,$canton,$commercial_Register_Office,$mainLink) {
            $this->LocalityID = $localityID;
            $this->Name = $name;
            $this->Political_Community = $political_Community;
            $this->Canton = $canton;
            $this->Commercial_Register_Office = $commercial_Register_Office;
            $this->MainLink = $mainLink;
        }
    }