<?php
    include_once "Header.php";
?>

<div class="card  bg-light container mt-5 p-3 border-0" style="max-width: 40rem;">
    <h5 class="mb-3 text-warning" style="text-decoration: underline;">Sign Up</h5>
        <form class="row g-3" method="post" action="../Includes/signup.inc.php">

            <div class="col-12">
                <label for="inputEmail4" class="form-label"><?= __("Firstname");?></label>
                <input type="text" class="form-control" name="firstName" placeholder="Firstname...." required>
            </div>

            <div class="col-12">
                <label for="inputEmail4" class="form-label"><?= __("Lastname");?></label>
                <input type="text" class="form-control" name="lastName" placeholder="Lastname..." required>
            </div>

            <div class="col-12">
                <label for="inputEmail4" class="form-label"><?= __("Email");?></label>
                <input type="email" class="form-control" name="inputEmail4" placeholder="mustermann@email.com" required>
            </div>

            <div class="col-12">
                <label for="inputPassword4" class="form-label"><?= __("Password");?></label>
                <input type="password" class="form-control" name="inputPassword4" placeholder="Password..." required>
            </div>

            <div class="col-12">
                <label for="inputPassword4" class="form-label"><?= __("Repeat Password");?></label>
                <input type="password" class="form-control" name="inputPasswordRepeat" placeholder="Password..." required>
            </div>

            <div class="col-12">
                <label for="inputAddress" class="form-label"><?= __("Address");?></label>
                <input type="text" class="form-control" name="inputAddress" placeholder="Musterstraße 10">
            </div>

            <div class="col-md-8">
                <label for="inputCity" class="form-label"><?= __("City");?></label>
                <input type="text" class="form-control" name="inputCity" placeholder="Zürich">
            </div>
            
            <div class="col-md-4">
                <label for="inputZip" class="form-label"><?= __("Zip");?></label>
                <input type="text" class="form-control" name="inputZip" placeholder="8027">
            </div>
            <div class="col-12 text-center">
                <button type="submit" name="submit" class="btn btn-warning px-5 mt-3">Sign Up</button>
            </div>
        </form>
</div>

<script src=""></script>

<?php
    include_once "Footer.php";
?>