<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<?php
if ($start_date == $end_date) 
{
	$tanggal = tanggal2($start_date);
}
else
{
	$tanggal = tanggal2($start_date).' sd '.tanggal2($end_date);
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-12">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Anggota</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" value="Semua Anggota" readonly>
							</div>
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Golongan : <span id="gol" style="color: orange;">Semua Golongan</span></label>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Posisi</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" value="Semua Posisi" readonly>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Tanggal</label>
							<div class="col-sm-3">
								<div class="input-group date" id="start_date" data-target-input="nearest">
									<input type="text" value="<?=$start_date?>" name="start_date" class="form-control datetimepicker-input" data-target="#start_date" />
									<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-3">
								<div class="input-group date" id="end_date" data-target-input="nearest">
									<input type="text" value="<?=$end_date?>" name="end_date" class="form-control datetimepicker-input" data-target="#end_date" />
									<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-12">
								<h5 style="margin-bottom: 15px;color: white;padding: 7px;background: #17a2b8;text-align-last: center;font-weight: 800;border-radius: 10px;font-style: italic;">Rincian Standar Biaya Masukan (SBM) per Tanggal <?=$tanggal?></h5>
							</div>
							<div class="col-sm-12">
								<div class="table-responsive" id="form-sbm">
									<table class="table table-bordered table-striped" id="table-sbm">
										<thead>
											<tr class="tb-header-bg">
												<td align="center" width="4%">#</td>
												<th width="30%">Nama SBM</th>
												<th width="10%">Jumlah Hari</th>
												<th width="20%">Nilai Rupiah</th>
												<th width="20%">Total</th>
												<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
											</tr>
										</thead>
										<tbody>
											<?php
											$grand_total = 0;
											foreach ($detail as $row) 
											{
												$grand_total += $row->total * 1;
												?>
												<tr>
													<td class='countrow'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('sbu_id[]',$list_sbm,$row->sbu_id,'', "class='form-control binput1' style='width:100%;' required"))?></td>
													<td><input type='number' class='form-control' name='jumlah_hari[]' id='jumlah_hari-<?=$row->id?>' value='<?=$row->jumlah_hari?>' placeholder='Jumlah Hari' required/></td>
													<td><input type='number' class='form-control' name='nilai_rupiah[]' id='ammount-<?=$row->id?>' value='<?=$row->nominal * 1?>' placeholder='Nilai Rupiah' required/></td>
													<td><input type='number' class='form-control SumTotal' name='total[]' id='total-<?=$row->id?>' value='<?=$row->total * 1?>' placeholder='Total' readonly required/></td>
													<td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td>
												</tr>
												<script type="text/javascript">
													$(document).ready(function () {
														$("#jumlah_hari-<?=$row->id?>").change(function() {    
															var hari = $(this).val();
															var nilai = $("#ammount-<?=$row->id?>").val();
															var total = nilai * hari;
															$("#total-<?=$row->id?>").val(total);
															CalculateTotal()
														});

														$("#ammount-<?=$row->id?>").change(function() {    
															var nilai = $(this).val();
															var hari = $("#jumlah_hari-<?=$row->id?>").val();
															var total = nilai * hari;
															$("#total-<?=$row->id?>").val(total);
															CalculateTotal()
														});

														function CalculateTotal() {
															var calculated_total_sum = 0;
															$("#table-sbm .SumTotal").each(function () {
																var get_textbox_value = $(this).val();
																if ($.isNumeric(get_textbox_value)) {
																	calculated_total_sum += parseFloat(get_textbox_value);
																}                  
															});
															$(".TotSum").val(calculated_total_sum);
														}
													});
												</script>
												<?php
											}
											?>
										</tbody>
										<tfoot>
											<tr style="background: aliceblue;font-weight: 600;">
												<td colspan="4" align="center">Grand Total</td>
												<td><input type="number" class="form-control TotSum" name="grand_total" value="<?=$grand_total?>" placeholder="Grand Total" readonly /></td>
												<td>&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
								<?php
								if ($detail) 
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="ubah" value="ubah" style="width: 100%;"><i class="fa fa-edit"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="simpan" value="simpan" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-sbm table tbody').append("<tr><td class='countrow'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('sbu_id[]',$list_sbm,'','', "class='form-control binput1' style='width:100%;' required"))?></td><td><input type='number' class='form-control' name='jumlah_hari[]' id='jumlah_hari-"+bcount+"' value='0' placeholder='Jumlah Hari' required/></td><td><input type='number' class='form-control' name='nilai_rupiah[]' id='ammount-"+bcount+"' value='0' placeholder='Nilai Rupiah' required/></td><td><input type='number' class='form-control SumTotal' name='total[]' id='total-"+bcount+"' value='0' placeholder='Total' readonly required/></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-sbm table tbody tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$("#binput1-"+bcount).select2();
			$("#binput1-"+bcount).change(function() {    
				var sbu_id 	  = $(this).val();
				var tujuan_id = '<?=$header->tujuan_id?>';
				$.ajax({
					type: "POST",
					url : "<?php echo site_url('/audit/manajemen/get_sbu_rinci')?>",
					dataType: "json",
					data: {sbu_id: sbu_id, tujuan_id: tujuan_id},
					success: function(data){
						if (data) 
						{
							if (data.status == 0) 
							{
								var hari = 0;
							}
							else if (data.status == 1) 
							{
								var hari = '<?=$jumlah_hari * 1?>';
							}
							else if (data.status == 2) 
							{
								var hari = '<?=($jumlah_hari * 1) - 1?>';
							}
							else if (data.status == 3) 
							{
								var hari = 1;
							}
							else
							{
								var hari = 0;
							}
							$("#jumlah_hari-"+bcount).val(hari);

							var nilai_rupiah = data.ammount * 1;
							var jumlah_hari = $("#jumlah_hari-"+bcount).val();
							if (jumlah_hari > 0) { jumlah_hari = jumlah_hari; } else { jumlah_hari = 0; }
							var total = nilai_rupiah * jumlah_hari;

							$("#total-"+bcount).val(total);
							$("#ammount-"+bcount).val(nilai_rupiah);
						}

						CalculateTotal()
					}
				});
			});

			$("#jumlah_hari-"+bcount).change(function() {    
				var hari = $(this).val();
				var nilai = $("#ammount-"+bcount).val();
				var total = nilai * hari;
				$("#total-"+bcount).val(total);
				CalculateTotal()
			});

			$("#ammount-"+bcount).change(function() {    
				var nilai = $(this).val();
				var hari = $("#jumlah_hari-"+bcount).val();
				var total = nilai * hari;
				$("#total-"+bcount).val(total);
				CalculateTotal()
			});

			nomorCounter();
		});

		$("#form-sbm").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-sbm table tbody tr').length>1){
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
				CalculateTotal();
			}
		});

		function CalculateTotal() {
			var calculated_total_sum = 0;
			$("#table-sbm .SumTotal").each(function () {
				var get_textbox_value = $(this).val();
				if ($.isNumeric(get_textbox_value)) {
					calculated_total_sum += parseFloat(get_textbox_value);
				}                  
			});
			$(".TotSum").val(calculated_total_sum);
		}

		function nomorCounter(){
			$('#form-sbm table tbody tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-sbm table tr');
				$(this).html(rowIndex);
			});
		}

		nomorCounter();
	});
</script>