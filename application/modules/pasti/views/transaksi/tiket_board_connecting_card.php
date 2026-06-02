<?php
if ($board_card_checklist) {
    ?>
    <table class="table table-sm mb-0 table-hover mt-2">
        <?php
        $boardId = '';
        foreach ($board_card_checklist as $row) {
            if ($row->board_card_id != $boardId) {
                ?>
                <tr style="background: #3F51B5;color: white;">
                    <td width="1%" align="center"><b class="ffSystemUi"><i class="ml-1 fa fa-desktop"></i></b></td>
                    <td><b class="ffSystemUi"><?=$row->title_card?></b></td>
                </tr>
                <?php
            }
            ?>
            <tr onclick="selectRadio(this)">
                <td width="1%" align="center" class="cpointer"><input type="radio" name="checklist_id" value="<?=$row->board_id?>:<?=$row->board_card_id?>:<?=$row->id?>" /></td>
                <td class="cpointer"><?=$row->title?></td>
            </tr>
            <?php
            $boardId = $row->board_card_id;
        }
        ?>
    </table>
    <?php
} else {
    ?>
    <h5 class="mb-0 p-2 text-center fs14 bg-danger rounded"><i class="fa fa-warning mr-2"></i>Card checklist not found</h5>
    <?php
}
?>