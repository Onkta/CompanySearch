<?php
    include_once "Header.php";

    include "../Includes/localitiesload.inc.php";
?>

<div class="container mt-5">
    <h5 class="mb-3 text-warning" style="text-decoration: underline;"><?= __('Localities')?></h5>

    <input type="text" class="border-0 mb-1 py-1 px-2" style="border-radius: 5%; width: 15rem;" id="searchBox" placeholder="<?= __("Search");?> ...">

    <table class="table table-hover tablespecialview" id="LocalitiesTable">
        <thead class="stickyheadertable">
            <tr>
                <th class="bg-primary text-light sorttableheader" data-index="0"><?= __('Localities')?></th>
                <th class="bg-primary text-light sorttableheader" data-index="1"><?= __('Political Community')?></th>
                <th class="bg-primary text-light sorttableheader" data-index="2"><?= __('Canton')?></th>
                <th class="bg-primary text-light sorttableheader" data-index="3"><?= __('Register Office')?></th>
                <th class="bg-primary text-light sorttableheader"></th>
            </tr>
        </thead>
        <tbody>
        <?php
            foreach ($localities as $locality) {
        ?>
        <tr>
            <td><?= $locality->Name ?></td>
            <td><?= $locality->Political_Community ?></td>
            <td><?= $locality->Canton ?></td>
            <td><?= $locality->Commercial_Register_Office ?></td>
            <td>
                <div class="text-center">
                    <a class="btn btn-sm btn-warning me-4 ms-1" target="_blank" style="font-size: small;" href="<?= $locality->MainLink;?>"><?= __("Visit Site")?>
                    <a class="btn btn-sm me-0" href="https://www.google.com/maps/place/<?= $locality->Name ?><,+<?= $locality->Political_Community;?>,+Schweiz" target="_blank"><img width="20" height="20" src="../Images/googlemap.png"></a>
                </div>
            </td>
        </tr>
        <?php
            }
        ?>
        </tbody>
    </table>

    <div class="text-center row">
        <div class="col-md-4"></div>
        <div class="pagination col-md-5" id="pagination"></div>
        <div class="col-md-2"></div>
        <div class="col-md-1">
            <select onchange="ChangeRowPerPage(this)" class="border-0 bg-primary text-light text-center" style="width: 5rem; height:2rem; border-radius: 10%;">
                <option onclick="">10</option>
                <option onclick="">25</option>
                <option onclick="">50</option>
                <option onclick="">100</option>
            </select>
        </div>
    </div>
</div>

<script src="../Javascript/TableLogic.js"></script>

<?php
    include_once "Footer.php";
?>