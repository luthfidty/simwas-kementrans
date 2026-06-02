<table class="table table-sm table-hover mb-0">
    <?php
    if ($result) {
        foreach ($result as $row) {
            ?>
            <tr class="cpointer">
                <td align="center" width="1%">
                    <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mx-2">
                </td>
                <td>
                    <b class="ffSystemUi"><?=$row->nama?></b>
                    <br>
                    <i class="ffSystemUi fw200"><?php if (trim($row->satker) != '') { echo $row->satker; } else { echo '-'; } ?></i>
                    <br>
                    <span class="ffSystemUi"><?=$row->jabatan?></span>
                </td>
                <td width="1%">
                    <button type="button" class="btn btn-sm edit-master" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                    <button type="button" class="btn btn-sm open-pegawai" id="<?=$row->id?>"><i class="fa fa-search"></i></button>
                </td>
            </tr>
            <?php
        }
    } else {
        ?>
        <?php
    }
    ?>
</table>