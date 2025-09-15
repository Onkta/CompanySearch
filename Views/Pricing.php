<?php
    include_once "Header.php";
?>

<div class="container mt-5">
    <h5 class="mb-3 text-warning" style="text-decoration: underline;"><?= __('Pricing')?></h5>

    <div class="d-flex row mt-5">
        <?php

            include "../Includes/pricings.inc.php";

            for ($i=0; $i < count($OfferList); $i++) { 
        ?>
            <div class="col m-1">
                <div class="card text-light mb-3 HomeCards d-inline-flex text-center" style="width: 23rem;">
                    <div class="card-header bg-primary text-light">
                        <?php
                            echo __($OfferList[$i]->name);
                        ?>
                    </div>
                    <div class="card-body text-dark">
                        <p><?= __('Price')?>: <?php
                            echo $OfferList[$i]->price;
                        ?>€</p>
                        <p><?= __('Durations')?>: <?php
                            echo $OfferList[$i]->duration;
                        ?> Days</p>
                    </div>
                    <div class="card-footer">
                        <?php
                            if (isset($_SESSION["ID"])) {
                                if ($_SESSION['AcitveAbo'] == 0) {
                        ?>
                            <a class="btn btn-warning" href="Purchase.php?pricing=<?php echo $OfferList[$i]->pricingID; ?>"><?= __("Purchase");?></a>
                        <?php
                                }else{
                        ?>
                            <a class="text-danger"><?= __("You have an active Abo");?>!</a>
                        <?php
                                }
                            }else {
                        ?>
                            <a class="btn btn-warning px-3" href="Login.php">Log In</a>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        <?php
            }
        ?>
    </div>
</div>

<script src="../Javascript/Pricing.js"></script>

<?php
    include_once "Footer.php";
?>