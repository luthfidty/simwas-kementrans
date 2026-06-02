
<table class="table table-sm mb-0 table-hover mt-2">
    <tr style="background: #3F51B5;color: white;">
        <td width="1%" align="center"><b class="ffSystemUi"><i class="ml-1 fa fa-desktop"></i></b></td>
        <td><b class="ffSystemUi"><?=$card->title?></b></td>
    </tr>
    <tr style="background:beige;">
        <td width="1%" align="center" onclick="backToChecklist()" class="cpointer" title="Kembali"><b class="ffSystemUi"><i class="ml-1 fa fa-angle-left" style="font-size: 20px;"></i></b></td>
        <td><b class="ffSystemUi"><?=$checklist->title?></b></td>
    </tr>
</table>
<table class="table table-sm mb-0 table-hover mt-2">
    <?php
    if ($tasks) {
        foreach ($tasks as $row) {
            ?>
            <tr onclick="selectCheckbox(this)">
                <td width="1%" align="center" class="cpointer pr-0">
                    <div class="icheck-primary my-0 ml-3">
                        <input type="checkbox" name="item_id[]" value="<?=$row->id?>" id="cb-item-<?=$row->id?>" <?php if ($row->pasti_reference == $pasti_reference) { echo 'checked'; } ?>>
                        <label for="cb-item-<?=$row->id?>"></label>
                    </div>
                </td>
                <td class="cpointer pl-0">
                    <?=$row->description?>
                    <input type="hidden" name="item_id_all[]" value="<?=$row->id?>">
                </td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="2"><h5 class="mb-0 p-2 text-center fs14 bg-danger rounded"><i class="fa fa-warning mr-2"></i>Tasks not found</h5></td>
        </tr>
        <?php
    }
    ?>
</table>
    