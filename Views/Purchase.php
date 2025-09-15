<?php
    include "Header.php";

    $pricingID = $_GET['pricing'];

    include ("../Includes/purchase.ing.php");
?>

<div class="container mt-5">
    <h5 class="mb-3 text-warning" style="text-decoration: underline;"><?= __("Purchase");?></h5>
    <form class="row" method="post" action="../Includes/submitpurchase.inc.php">
        <div class="card col-12 p-3 mb-3">
            <h6 class="mb-3 text-primary" style="text-decoration: underline;">User</h6>
            <div>
                <div class="row mb-2">
                    <label id="userMailslabel" class="form-label mb-0 col-1">Email:</label>
                    <input name="userMails"  class="form-control border-0 bg-white p-0 col" disabled type="text" value="<?php echo $user->email; ?>"/>
                </div>

                <div class="row">
                    <label id="" class="form-label mb-0 col-1">Name:</label>
                    <input name=""  class="form-control border-0 bg-white p-0 col" disabled type="text" value="<?php echo $user->firstname . " " . $user->lastname; ?>"/>
                </div>
            </div>
        </div>

        <div class="card col-12 p-3 mb-3">
            <h6 class="mb-3 text-primary" style="text-decoration: underline;"><?= __("Offer");?></h6>

            <input type="text" name="pricingID" style="display: none;" value="<?php echo $offer->pricingID ?>"/>

            <div class="row mb-2">
                <label id="" class="form-label mb-0 col-1"><?= __("Type");?>:</label>
                <input name="offername"  class="form-control border-0 bg-white p-0 col" disabled type="text" value="<?php echo $offer->name; ?>"/>
            </div>

            <div class="row mb-2">
                <label id="" class="form-label mb-0 col-1"><?= __("Price");?>:</label>
                <input name=""  class="form-control border-0 bg-white p-0 col" disabled type="text" value="<?php echo $offer->price; ?>€"/>
            </div>

            <div class="row mb-2">
                <label id="" class="form-label mb-0 col-1"><?= __("Duration");?>:</label>
                <input name=""  class="form-control border-0 bg-white p-0 col" disabled type="text" value="<?php echo $offer->duration; ?>"/>
            </div>
        </div>

        <div class="card col-12 p-3 mb-3">
            <h6 class="mb-3 text-primary" style="text-decoration: underline;"><?= __("Payment");?></h6>
            <select class="form-select" aria-label="Default select example" name="paymenttype">
                <option>Paypal</option>
                <option>Apple Pay</option>
                <option>Google Pay</option>
            </select>
        </div>

        <div class="card col-12 p-3 bg-light text-center border-0">
            <div>
                <button type="submit" name="submit" class="btn btn-warning px-3"><?= __("Purchase");?></button>
            </div>
        </div>
    </div>

</form>

<?php
    include "Footer.php";
?>