<?php

    class Offer
    {
        public $pricingID;
        public $name;
        public $price;
        public $duration;

        public function __construct($pricingID,$name,$price,$duration) {
            $this->pricingID = $pricingID;
            $this->name = $name;
            $this->price = $price;
            $this->duration = $duration;
        }
    }