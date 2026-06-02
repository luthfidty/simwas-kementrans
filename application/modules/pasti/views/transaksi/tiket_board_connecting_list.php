<style type="text/css">
.item-list:hover {
	background: #dee2e6;
	cursor: pointer;
}
.close-item {
	width: 18px;
	height: 18px;
	cursor: pointer;
	margin-top: 4px;
}
.item-description {
	text-decoration: line-through;
}
.item-description-text {
	font-family: 'Roboto';
	font-size: 14px;
	color: #172b4d;
}
.item-assign {
	padding: 2px 8px;
	background: #dee2e6;
	border-radius: 10px;
	font-size: 12px;
}
.item-assign-from {
	padding: 2px 8px;
	background: antiquewhite;
	border-radius: 10px;
	font-size: 12px;
}
</style>
<div class="row">
    <?php
    if ($result) {
        $board_id = '';
        foreach ($result as $row) {
            if ($board_id != $row->board_id) {
                ?>
                <div class="col-sm-12 item item-list">
                    <div class="row fcwhite py-1" style="background:<?=$row->background?>;">
                        <div class="col-sm-1 text-center pr-0">
                            <i class="fa fa-trello" style="font-size:20px;"></i> 
                        </div>
                        <div class="col-sm-11 pl-0">
                            <span class="item-description-text" style="color:white !important;"><?=$row->title?></span>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
            <div class="col-sm-12 item item-list" style="border-bottom: 1px solid #ccc;padding: 5px 8px;">
                <div class="row">
                    <div class="col-sm-1 text-center pr-0">
                        <input type="checkbox" name="checklist" class="close-item close-item-tasks" id="<?=$row->id?>" <?php if ($row->close == 1) { echo 'checked'; } ?> <?php if ($akses_admin || $akses_supervisor || $akses_assignment) { } else { echo 'disabled'; } ?>>
                    </div>
                    <div class="col-sm-11 pl-0">
                        <span class="item-description-text <?php if ($row->close == 1) { echo 'item-description'; } ?>" id="item-description-tasks-<?=$row->id?>"><?=$row->description?></span>
                        <?php
                        if ($row->due_date != null) {
                            $item_due_date = '';
                        } else {
                            $item_due_date = 'style="display: none"';
                        }
                        ?>
                        <span class="item-assign" <?=$item_due_date?>><i class="far fa-clock mr-2"></i><?=date('M d', strtotime($row->due_date))?> at <?=date('H:i A', strtotime($row->due_date))?></span>
                    </div>
                </div>
            </div>
            <?php
            $board_id = $row->board_id;
        }
    }
    ?>
</div>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});
        
		$('.close-item-tasks').on('change', function() {
			var id = $(this).attr('id');
			if(this.checked) {
				$.ajax({
					url: '<?php echo site_url(); ?>board/manajemen/board_card_item_close/'+btoa(id),
					dataType: 'json',
					success: function(dt) {
                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });
						if (dt.status == 'success') {
							document.getElementById("item-description-tasks-"+id).classList.add('item-description');
						}
					}
				});
			} else {
				$.ajax({
					url: '<?php echo site_url(); ?>board/manajemen/board_card_item_unclose/'+btoa(id),
					dataType: 'json',
					success: function(dt) {
                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });
						if (dt.status == 'success') {
							document.getElementById("item-description-tasks-"+id).classList.remove('item-description');
						}
					}
				});
			}
		});
	});
</script>