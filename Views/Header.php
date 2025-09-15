<?php
    require "../lang.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeterSOFT</title>
    <link rel="stylesheet" href="../Bootstrap/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Epunda+Slab:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-primary fixed-top" data-bs-theme="dark">
        <div class="container-fluid">
            <span class="text-warning fs-4 me-3 companylogo">PeterSOFT</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor02" aria-controls="navbarColor02" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarColor02">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                <a id="NaveHomeLink" class="nav-link" href="../index.php"><?= __('Home')?>
                    <span class="visually-hidden">(current)</span>
                </a>
                </li>
                <?php
                    if (isset($_SESSION["ID"]))
                        {
                ?>
                            <li class="nav-item">
                            <a class="nav-link" href="#"><?= __('Company Search')?></a>
                            </li>
                            <li class="nav-item">
                            <li class="nav-item">
                            <a class="nav-link" href="../Views/Register_Offices.php"><?= __('Register Offices')?></a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="Localities.php"><?= __('Localities')?></a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" id="NavePricingLink" href="Pricing.php"><?= __('Pricing')?></a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="#"><?= __('About Us')?></a>
                            </li>
                            <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Dropdown</a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#">Action</a>
                                <a class="dropdown-item" href="#">Another action</a>
                                <a class="dropdown-item" href="#">Something else here</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">Separated link</a>
                            </div>
                            </ul>
                            <ul class="d-flex m0">
                            <li class="nav-item dropdown d-flex">
                            <a class="nav-link dropdown-toggle text-white" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                <span class="text-light ms-2 text-center"><?php echo $_SESSION["userName"] ;?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="white" class="bi bi-people-fill ms-4 me-3" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                                </svg>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#">Abos</a>
                                <a class="dropdown-item" href="#">User Informations</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../Includes/logout.inc.php">Log Out</a>
                            </div>
                            </li>
                            </ul>
            <?php
                     }else
                     {
            ?>
                            <li class="nav-item">
                            <a class="nav-link" id="NavePricingLink" href="Pricing.php"><?= __('Pricing')?></a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="#"><?= __('About Us')?></a>
                            </li>
                            </ul>
                            <a class="btn btn-warning px-4 my-2 my-sm-0" href="Login.php">Log in</a>
            <?php
                     }
            ?>
            </div>
        </div>
    </nav>

    <div class="pt-5">

    </div>