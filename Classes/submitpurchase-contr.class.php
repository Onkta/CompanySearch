<?php
    class PurchaseContr extends Purchase
    {
        private $userID;
        private $pricingID;

        public function __construct($userID,$pricingID) {
            $this->userID = $userID;
            $this->pricingID = $pricingID;
        }

        public function AddPurchase()
        {
            $this->InsertPurchase($this->userID,$this->pricingID);
        }
    }