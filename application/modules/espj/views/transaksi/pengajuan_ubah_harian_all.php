<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2" style="max-height: 500px;overflow: auto;">
				<div class="row">
					<div class="col-sm-4" style="max-height: 450px;overflow: auto;">
						<table class="table table-sm table-bordered table-hover ffRoboto fw200" id="datatable" width="100%">
							<thead>
								<tr style="background: aliceblue;">
									<td align="center">No.</td>
									<td align="center">Nama</td>
									<td align="center">Ubah <input type="checkbox" name="ubah_all" value="1" class="form-control cb-ubah-harian-all" style="width: 17px;height: 17px;cursor: pointer;" checked></td>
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
											<td align="center" class="tvalign"><input type="checkbox" name="cbubah[]" id="cb-ubah-harian-<?=$row->id?>" value="1" class="form-control cb-ubah-harian" style="width: 16px;height: 16px;cursor: pointer;" checked><input type="hidden" name="ubah[]" class="ip-ubah-harian" id="ip-ubah-harian-<?=$row->id?>" value="1"><input type="hidden" name="spj_pelaksana_id[]" value="<?=$row->id?>"></td>
										</tr>
										<?php
									}
								}
								?>
							</tbody>
						</table>
					</div>

					<div class="col-sm-8">
						<div class="col-sm-12">
							<h6 class="header-bluesky fs14">UANG HARIAN <span class="action-add-harian float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
						</div>
						<div class="col-sm-12">
							<div class="row mb-3 mt-3 ffRoboto">
								<label class="col-sm-3">Lokasi Tujuan</label>
								<div class="col-sm-3">
									<?= form_dropdown('internal_lokasi_id', $list_lokasi, set_value('internal_lokasi_id', isset($default['internal_lokasi_id']) ? $default['internal_lokasi_id'] : $internal_lokasi_id), '', "id='internal_lokasi_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
								</div>
							</div>
						</div>
						<div class="col-sm-12 mt-2" style="overflow:auto;">
							<div id="form-harian">
								<table class="table table-sm table-bordered m-0 mb-3 ffRoboto fw200" width="100%">
									<tr>
										<td align="center" width="1%">No</td>
										<td align="center" width="15%">Jenis</td>
										<td align="center" width="15%">Kategori</td>
										<td align="center" width="5%">Hari</td>
										<td align="center" width="10%">Biaya</td>
										<td align="center" width="10%">Jumlah</td>
										<td align="center" width="10%">Keterangan</td>
										<td width="1%">Aksi</td>
									</tr>
									<tfoot>
										<tr>
											<td colspan="5" align="center" class="tvalign">Total</td>
											<td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$subtotal_harian?>" alt="integer" readonly></td>
											<td >&nbsp;</td>
											<td >&nbsp;</td>
										</tr>
									</tfoot>
								</table>
							</div>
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
							<button onclick="return confirm('Apakah anda yakin akan merubah semua uang harian?');" type="submit" id="submit" class="btn btn-sm btn-success" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah Uang Harian</button>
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

		// HARIAN
		$('.action-add-harian').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-harian table').append("<tr><td class='countrow-harian' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_jenis_id[]', $list_spj_jenis, '', '', "class='form-control form-control-sm binput-spj-jenis' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='2'/><input type='hidden' name='rincian[]' value='Uang Harian' class='form-control form-control-sm brincian' placeholder='Rincian' readonly/><input type='hidden' name='biaya_riil[]' value='0' class='form-control form-control-sm' placeholder='Surat Pernyataan'/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, '', '', "class='form-control form-control-sm binput-spj-kategori' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='hari[]' id='hari-harian-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-harian' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-harian-"+bcount+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-harian-"+bcount+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-harian' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-harian table tbody tr:last').find('.binput-spj-jenis').attr('id', 'spj-jenis-' + bcount);
			$('#form-harian table tbody tr:last').find('.binput-spj-kategori').attr('id', 'spj-kategori-' + bcount);
			$('input[type="text"]').setMask();
			$('#spj-jenis-'+bcount).on('change', function() {
				var spj_jenis_id    = $(this).val();
				get_mapping_spj_kategori(spj_jenis_id, bcount);
				var spj_kategori_id = $("#spj-kategori-"+bcount).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, bcount);
			});
			$('#spj-kategori-'+bcount).on('change', function() {
				var spj_jenis_id    = $("#spj-jenis-"+bcount).val();
				var spj_kategori_id = $(this).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				if (spj_kategori_id == 3) {
					spj_jenis_id = 1;
				}
				get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, bcount);
			});
			nomorCost('harian');
		});
		$("#form-harian").delegate("a.action-delete-harian", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('harian', trdel);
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
					hitungTotalHarian();
				}
			} else {
				trdel.closest("tr").remove();
				nomorCost(kategori);
				hitungTotalHarian();
			}
		}
	}
	function hitungTotalHarian() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-harian');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);  
		}
		document.getElementById('total-harian').value=toRp(total);
	}
	function hitungHarian(id) {
		var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
		var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
		var jumlah_harian = $("#jumlah-harian-"+id).val(toRp(hari_harian * biaya_harian));
		hitungTotalHarian();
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

	function get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, idDiv) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_mapping_harian') ?>",
			dataType: "json",
			data: {
				kabkota_id: kabkota_id,
				spj_jenis_id: spj_jenis_id,
				spj_kategori_id: spj_kategori_id,
				tahun: '<?=$data['detail']->tahun?>'
			},
			success: function(dt) {
				if (dt.status == 'success') 
				{
					$("#biaya-harian-"+idDiv).val(toRp(dt.data['nominal'] * 1));
				}
				else
				{
					$("#biaya-harian-"+idDiv).val(0);
				}
				hitungHarian(idDiv);
			},
		});
	}

	function get_mapping_spj_kategori(spj_jenis_id, idDiv) 
	{
		var html = '<option value="">Pilih Kategori SPJ</option>';
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_kategori_spj') ?>",
			dataType: "json",
			data: {
				spj_jenis_id: spj_jenis_id
			},
			success: function(json) {
				$.each(json, function(i, value) {
					html += '<option value="' + value.id + '">' + value.nama + '</option>';
				});
				$("#spj-kategori-"+idDiv).html(html);
			},
		});
	}
</script>