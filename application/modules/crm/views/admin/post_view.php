<div class="modal fade" id="form_view">
	<div class="modal-dialog modal-md">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body p-3">
                <table class="table table-sm table-bordered" id="datatable-views">
                    <thead>
                        <tr>
                            <td align="center" width="1%">No</td>
                            <td align="center">Nama</td>
                            <td align="center" width="20%">Jumlah View</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($views as $row) {
                            ?>
                            <tr>
                                <td align="center"><?=$no++?>.</td>
                                <td><img src="<?php if ($row->foto == '' || $row->foto == '0') { echo base_url().'assets/simwas-assets/dist/img/user_blank.png'; } else { echo $row->foto; } ?>" class="img-circle-sm mr-1"> <?=$row->seen_name?></td>
                                <td align="center"><?=$row->seen_count?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
			</div>
            <div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_view").modal({
			show:true
		});
        
        $("#datatable-views").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": true,
			"paging": false,
			"info": false,
			"buttons": [
				'colvis',
				// 'excelHtml5',
				],
			"iDisplayLength": -1
		});
	});
</script>