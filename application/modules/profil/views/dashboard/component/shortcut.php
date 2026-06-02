<div class="row">
    <?php
    foreach ($submenu as $row) {
        ?>
        <div class="col-lg-4">
            <a href="<?=$row['uri']?>" class="btn btn-sm btn-block btn-default mb-3" target="_blank"><i class="fa fa-star text-yellow mr-2"></i><?=$row['caption']?></a>
        </div>
        <?php
    }
    ?>
    <div class="col-lg-4">
        <a href="#" class="btn btn-sm btn-block btn-primary mb-3 manage-shortcut"><i class="fas fa-gear mr-2"></i>Manage Shortcut</a>
    </div>
</div>