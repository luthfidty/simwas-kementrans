<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-perencaan-setting"'); ?>
<div class="modal fade" id="form-perencanaan-setting-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-12 fw200 col-form-label border-bottom"><b>Periode Revisi</b></label>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="table-responsive" id="form-setting-revisi">
						<table class="table table-striped table-bordered table-sm" width="100%">
							<tr>
								<td align="center" width="4%">No</td>
								<td align="center" width="25%">Tanggal Awal</td>
								<td align="center" width="25%">Tanggal Akhir</td>
								<td align="center">Keterangan</td>
								<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
							</tr>
							<?php
							$no = 1;
							if ($result_setting) 
							{
								foreach ($result_setting as $row) 
								{
									?>
									<tr>
										<td align="center" width="1%">
											<?=$no++?>
											<input name="id[]" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/></td>
											<input name="kategori[]" class="form-control form-control-sm" type="hidden" value="<?=$row->kategori?>"/>
										</td>
										<td>
											<div class="input-group date" id="tanggal-awal-<?=$row->id?>" data-target-input="nearest">
												<input type="text" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>" placeholder="Tanggal Awal" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal-awal-<?=$row->id?>" required/>
												<div class="input-group-append" data-target="#tanggal-awal-<?=$row->id?>" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
												</div>
											</div>
										</td>
										<td>
											<div class="input-group date" id="tanggal-akhir-<?=$row->id?>" data-target-input="nearest">
												<input type="text" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>" placeholder="Tanggal Akhir" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal-akhir-<?=$row->id?>" required/>
												<div class="input-group-append" data-target="#tanggal-akhir-<?=$row->id?>" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
												</div>
											</div>
										</td>
										<td>
											<input name="keterangan[]" type="text" class="form-control form-control-sm" value="<?=$row->keterangan?>" placeholder="Keterangan"/>
										</td>
										<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function(){
											$('#tanggal-awal-<?=$row->id?>').datetimepicker({
												format: 'Y-MM-DD'
											});

											$('#tanggal-akhir-<?=$row->id?>').datetimepicker({
												format: 'Y-MM-DD'
											});
										});
									</script>
									<?php
								}
							}
							?>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-default btn-block fs14" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-perencaan-setting-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-perencaan-setting-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form-perencanaan-setting-modal").modal({
			show:true,
			backdrop:'static'
		});

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-setting-revisi table').append("<tr><td class='countrow' align='center'>#</td><td><input name='id[]' class='form-control form-control-sm' type='hidden' value=''/><input name='kategori[]' class='form-control form-control-sm' type='hidden' value='REVISI'/><div class='input-group date' id='tanggal-awal-"+bcount+"' data-target-input='nearest'><input type='text' name='tanggal_awal[]' value='' placeholder='Tanggal Awal' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-awal-"+bcount+"' required/><div class='input-group-append' data-target='#tanggal-awal-"+bcount+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><div class='input-group date' id='tanggal-akhir-"+bcount+"' data-target-input='nearest'><input type='text' name='tanggal_akhir[]' value='' placeholder='Tanggal Akhir' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-akhir-"+bcount+"' required/><div class='input-group-append' data-target='#tanggal-akhir-"+bcount+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input name='keterangan[]' type='text' class='form-control form-control-sm' value='' placeholder='Keterangan'/></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#tanggal-awal-'+bcount).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#tanggal-akhir-'+bcount).datetimepicker({
				format: 'Y-MM-DD'
			});
			nomorCounter();
		});	

		$("#form-setting-revisi").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-setting-revisi table tr').length>1){
				trdel.closest("tr").remove();
				nomorCounter();
			}
		});	

		function nomorCounter(){
			$('#form-setting-revisi table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-setting-revisi table tr');
				$(this).html(rowIndex);
			});
		}

		nomorCounter();

		$("#form-perencaan-setting").on("submit", function(e) {
			var form     = $('#form-perencaan-setting')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pepka/manajemen/program_kerja_setting_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-perencaan-setting-loading').show(); 
					$('.form-perencaan-setting-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadListProker();
							$('.btn-periode-revisi').removeClass('bg-danger');
							$('#ALL').addClass('bg-danger');
							$('#periode_revisi').val('ALL');

							$('#form-perencanaan-setting-modal').modal('hide');
							$('.form-perencaan-setting-loading').hide(); 
							$('.form-perencaan-setting-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-perencaan-setting-loading').hide(); 
							$('.form-perencaan-setting-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
