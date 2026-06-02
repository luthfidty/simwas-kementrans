<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="table-responsive" id="form-instruksi">
							<table class="table table-striped table-bordered" width="100%">
								<tr>
									<td align="center" width="4%">#</td>
									<td align="center">Auditor</td>
									<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
								</tr>
								<?php
								$no = 1;
								if ($kksar_instruksi) 
								{
									foreach ($kksar_instruksi as $row) 
									{
										?>
										<tr>
											<td align="center" width="1%"><?=$no++?></td>
											<td><input name="id[]" id="id" class="form-control binput1" type="hidden" value="<?=$row->id?>"/><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,$row->auditor_id,'', "class='form-control select2' style='width:100%;' required"))?></td>
											<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
										</tr>
										<?php
									}
								}
								?>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="kategori" value="<?=$kategori?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Instruksi <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		$(".select2").select2();
		$("#binput1").select2();

		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-instruksi table').append("<tr><td class='countrow'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control binput1' style='width:100%;' required"))?></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-instruksi table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$("#binput1-"+bcount).select2();
			nomorCounter();
		});	
		$("#form-instruksi").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-instruksi table tr').length>2){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} 
				else 
				{
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});	
		function nomorCounter(){
			$('#form-instruksi table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-instruksi table tr');
				$(this).html(rowIndex);
			});
		}
		nomorCounter();
	});
</script>