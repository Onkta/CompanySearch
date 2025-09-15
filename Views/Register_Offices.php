<?php
    include_once "Header.php";

    include "../Includes/register_offices_load.inc.php"
?>

<div class="container mt-5">
    <h5 class="mb-3 text-warning" style="text-decoration: underline;"><?= __('Register Offices')?></h5>

    <div class="d-flex row mt-5">
        <?php
            foreach ($register_offices as $office) 
                {
        ?>
        <div class="col m-1">
            <div class="card" style="width: 23rem;">
                <div class="card-header bg-primary text-light">
                        <a><img src="../Images/Canton_Flags/<?= $office->canton;?>.svg" width="23rem" height="23rem" class="me-3"><?= $office->canton;?> - <?= $office->city;?></a>
                </div>
                <div class="card-body" style="font-size: small;">
                    <div class="mb-3">
                        <a target="_blank" href="<?= $office->linksearch;?>" class="mb-2 text-dark ps-2" style="text-decoration: none;">
                            <?= __("Search in cantonal Database");?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-box-arrow-up-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5"/>
                            <path fill-rule="evenodd" d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0z"/>
                            </svg>
                        </a>
                        <br>
                        <a target="_blank" href="<?= $office->MainLink;?>" class="mb-2 text-dark ps-2" style="text-decoration: none;">
                            <?= $office->commercial_register_office_name?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-box-arrow-up-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5"/>
                            <path fill-rule="evenodd" d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0z"/>
                            </svg>
                        </a>
                    </div>
                    <div class="mb-3">
                        <a class="mb-2 text-dark ps-2" style="text-decoration: none;" target="_blank" href="https://www.google.com/maps/search/<?= $office->address;?>,+schweiz">
                            <?= $office->address;?>
                            <img src="../Images/googlemap.png" width="17" height="17">
                        </a>
                    </div>
                    <div>
                        <a class="mb-2 text-dark" style="text-decoration: none;">
                            <svg class="pe-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-telephone-outbound" viewBox="0 0 16 16">
                            <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877zM11 .5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V1.707l-4.146 4.147a.5.5 0 0 1-.708-.708L14.293 1H11.5a.5.5 0 0 1-.5-.5"/>
                            </svg>
                            <?= $office->contactphone;?>
                        </a>
                        <br>
                        <a href="mailto:<?= $office->contactemail;?>" class="mb-2 text-dark" style="text-decoration: none;">
                            <svg class="pe-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                            </svg>
                            <?= $office->contactemail;?>
                        </a>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a class="btn btn-sm btn-warning" href="../Views/Localities.php?cID=<?= $office->Commercial_Register_OfficeID;?>"><?= __("Localities");?></a>
                </div>
            </div>
        </div>

        <?php
            }
        ?>
    </div>
</div>

<?php
    include_once "Footer.php";
?>