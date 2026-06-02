<style>
    .products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
            <div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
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
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');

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