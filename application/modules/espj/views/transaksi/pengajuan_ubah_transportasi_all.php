<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body" style="overflow: auto;">
				<div class="row">
					<div class="col-sm-12 mb-3" style="max-height: 250px;overflow: auto;">
						<table class="table table-sm table-bordered table-hover ffRoboto fw200 mb-0" id="datatable" width="100%">
							<thead>
								<tr style="background: aliceblue;">
									<td align="center">No.</td>
									<td align="center">Nama</td>
									<td align="center">Ubah <input type="checkbox" name="ubah_all" value="1" class="form-control cb-ubah-transportasi-all" style="width: 17px;height: 17px;cursor: pointer;" checked></td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_pelaksana  = 1;
								if ($data['detail_pelaksana']) 
								{
									foreach ($data['detail_pelaksana'] as $row) 
									{
										?>
										<tr>
											<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
											<td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row->nama?></td>
											<td align="center" class="tvalign"><input type="checkbox" name="cbubah[]" id="cb-ubah-transportasi-<?=$row->id?>" value="1" class="form-control cb-ubah-transportasi" style="width: 16px;height: 16px;cursor: pointer;" checked><input type="hidden" name="ubah[]" class="ip-ubah-transportasi" id="ip-ubah-transportasi-<?=$row->id?>" value="1"><input type="hidden" name="spj_pelaksana_id[]" value="<?=$row->id?>"></td>
										</tr>
										<?php
									}
								}
								?>
							</tbody>
						</table>
					</div>
					<div class="col-sm-12">
						<h6 class="header-bluesky fs14">BIAYA TRANSPORTASI <span class="action-add-transportasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
					</div>
					<div class="col-sm-12">
						<div class="row mb-3 mt-3 ffRoboto">
							<label class="col-sm-2">Lokasi Tujuan</label>
							<div class="col-sm-3">
								<?= form_dropdown('internal_lokasi_id', $list_lokasi, set_value('internal_lokasi_id', isset($default['internal_lokasi_id']) ? $default['internal_lokasi_id'] : $internal_lokasi_id), '', "id='internal_lokasi_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
							</div>
						</div>
					</div>
					<div class="col-sm-12 mt-2" style="overflow:auto;">
						<div id="form-transportasi">
							<table class="table table-sm table-bordered m-0 ffRoboto fw200" width="100%">
								<tr>
									<td align="center" width="1%">No</td>
									<td align="center" width="10%">Metode Pengeluaran</td>
									<td align="center" width="35%">Komponen / Rincian Biaya</td>
									<td align="center" width="5%">Qty</td>
									<td align="center" width="12%">Biaya</td>
									<td align="center" width="12%">Jumlah</td>
									<td align="center" width="15%">Keterangan</td>
									<td width="1%">Aksi</td>
								</tr>
								<tfoot>
									<tr>
										<td colspan="4" align="center" class="tvalign">Total</td>
										<td><input type="text" class="form-control form-control-sm total" id="total-transportasi" value="<?=$subtotal_transportasi?>" alt="integer" readonly></td>
										<td colspan="3">&nbsp;</td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<div class="row">
						<div class="col-lg-6 pl-1">
							<button type="button" class="btn btn-sm btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-lg-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$spj_id?>">
							<button onclick="return confirm('Apakah anda yakin akan merubah semua biaya transportasi?');" type="submit" id="submit" class="btn btn-sm btn-success" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah Biaya Transportasi</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		// TRANSPORTASI
		$('.action-add-transportasi').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-transportasi table').append("<tr><td class='countrow-transportasi' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('biaya_riil[]', $list_biaya_riil, '', '', "class='binput-metode-pengeluaran form-control form-control-sm' style='width:100%;'")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_kategori_detail_id[]', $list_komponen_atcost, '', '', "class='binput-sbm-kategori-detail form-control form-control-sm mb-1' style='width:100%;'")) ?><textarea name='rincian[]' id='rincian-transportasi-"+bcount+"' class='form-control form-control-sm brincian' placeholder='Rincian' required></textarea><input type='hidden' name='spj_jenis_id[]' value='0'/><input type='hidden' name='spj_kategori_id[]' value='0'/></td><td><input type='text' alt='integer' name='hari[]' id='hari-transportasi-"+bcount+"' value='1' class='form-control form-control-sm hari-transportasi' placeholder='Qty' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-transportasi-"+bcount+"' value='' class='form-control form-control-sm biaya-transportasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-transportasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-transportasi-"+bcount+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='1'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-transportasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorCost('transportasi');
			$('input[type="text"]').setMask();
			$('#form-transportasi table tbody tr:last').find('.binput-metode-pengeluaran').attr('id', 'metode-pengeluaran-' + bcount);
			$('#form-transportasi table tbody tr:last').find('.binput-sbm-kategori-detail').attr('id', 'sbm-kategori-detail-' + bcount);
			$('#metode-pengeluaran-'+bcount).on('change', function() {
				var kabkota_id      = $("#internal_lokasi_id").val();
				var metode_pengeluaran = $(this).val();
				get_mapping_transportasi(kabkota_id, metode_pengeluaran, bcount);
				get_mapping_sbm_kategori_detail(metode_pengeluaran, 1, bcount);
			});
		});
		
		$("#form-transportasi").delegate("a.action-delete-transportasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('transportasi', trdel);
		});
	});

	function nomorCost(kategori) 
	{
		$('#form-'+kategori+' table tr td.countrow-'+kategori).each(function(index) {
			var rowIndex = $(this).parent().index('#form-'+kategori+' table tr');
			$(this).html(rowIndex+'.');
		});
	}
	function deleteCost(kategori, trdel) 
	{
		if ($('#form-'+kategori+' table tr').length > 1) {
			if (trdel.find('.brincian').val()) {
				var setuju = confirm('Anda Yakin Menghapus Data?');
				if (setuju == true) {
					trdel.closest("tr").remove();
					nomorCost(kategori);
					hitungTotalTransportasi();
				}
			} else {
				trdel.closest("tr").remove();
				nomorCost(kategori);
				hitungTotalTransportasi();
			}
		}
	}
	function hitungTotalTransportasi() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-transportasi');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);  
		}
		document.getElementById('total-transportasi').value=toRp(total);
	}
	function hitungTransportasi(id) {
		var hari_transportasi   = $("#hari-transportasi-"+id).val().replace(/\./g, "") * 1;
		var biaya_transportasi  = $("#biaya-transportasi-"+id).val().replace(/\./g, "") * 1;
		var jumlah_transportasi = $("#jumlah-transportasi-"+id).val(toRp(hari_transportasi * biaya_transportasi));
		hitungTotalTransportasi();
	}
	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	function get_mapping_transportasi(kabkota_id, metode_pengeluaran, idDiv) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_mapping_transportasi') ?>",
			dataType: "json",
			data: {
				kabkota_id: kabkota_id,
				metode_pengeluaran: metode_pengeluaran,
				tahun: '<?=$data['detail']->tahun?>'
			},
			success: function(dt) {
				if (dt.status == 'success') 
				{
					$("#biaya-transportasi-"+idDiv).val(toRp(dt.data['nominal'] * 1));
					$("#rincian-transportasi-"+idDiv).val(dt.data['keterangan']);
					$("#keterangan-transportasi-"+idDiv).val('Sesuai SBM');
				}
				else
				{
					$("#biaya-transportasi-"+idDiv).val(0);
					$("#rincian-transportasi-"+idDiv).val('');
					$("#keterangan-transportasi-"+idDiv).val('');
				}
				hitungTransportasi(idDiv);
			},
		});
	}

	function get_mapping_sbm_kategori_detail(metode_pengeluaran, sbm_kategori_id, idDiv)
	{
		var html = '<option value="0">Pilih Komponen</option>';
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_kategori_sbm_detail') ?>",
			dataType: "json",
			data: {
				metode_pengeluaran: metode_pengeluaran,
				sbm_kategori_id: sbm_kategori_id,
			},
			success: function(json) {
				$.each(json, function(i, value) {
					html += '<option value="' + value.id + '">' + value.nama + '</option>';
				});
				$("#sbm-kategori-detail-"+idDiv).html(html);
			},
		});

		if (metode_pengeluaran == '0') {
			$("#sbm-kategori-detail-"+idDiv).show();
		} else {
			$("#sbm-kategori-detail-"+idDiv).hide();
		}
	}
</script>