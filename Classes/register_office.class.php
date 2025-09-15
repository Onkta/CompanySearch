<?php

    class Register_Office
    {
        public $Commercial_Register_OfficeID;
        public $commercial_register_office_name;
        public $address;
        public $contactphone;
        public $contactemail;
        public $MainLink;
        public $linksearch;
        public $canton;
        public $city;

        public function __construct($Commercial_Register_OfficeID,$commercial_register_office_name,$address,$contactphone,$contactemail,$MainLink,$linksearch,$canton,$city) {
            $this->Commercial_Register_OfficeID = $Commercial_Register_OfficeID;
            $this->commercial_register_office_name = $commercial_register_office_name;
            $this->address = $address;
            $this->contactphone = $contactphone;
            $this->contactemail = $contactemail;
            $this->MainLink = $MainLink;
            $this->linksearch = $linksearch;
            $this->canton = $canton;
            $this->city = $city;
        }
    }