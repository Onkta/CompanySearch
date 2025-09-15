<?php
    include "Header.php";
?>

<div class="container">
    <div class="card bg-light mx-auto p-2 border-0" style="max-width: 40rem; margin-top:5rem;">
        <div class="card-body">
            <h5 class="mb-3 text-warning" style="text-decoration: underline;">Log In</h5>

            <form class="mt-3 p-3 text-primary" action="../Includes/login.inc.php" method="post">
                <div class="row mb-3">
                    <label for="inputEmail3" class="col-sm-2 col-form-label"><?= __("Email");?></label>
                    <div class="col-sm-10">
                    <input type="email" class="form-control" name="inputEmail3">
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="inputPassword3" class="col-sm-2 col-form-label"><?= __("Password");?></label>
                    <div class="col-sm-10">
                    <input type="password" class="form-control" name="inputPassword3">
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn btn-warning px-5 mt-3">Log in</button>
                    <p class="mt-3"><?= __('No account')?>?   <a href="Signup.php" class="text-info"><?= __("Sign up here");?>!</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
    include "Footer.php";
?>