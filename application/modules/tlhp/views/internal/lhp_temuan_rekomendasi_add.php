<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	.nav-tabs.flex-column .nav-item.show .nav-link, .nav-tabs.flex-column .nav-link.active {
		border-color: #dee2e6 transparent #dee2e6 #dee2e6;
		color: #ffffff;
		font-weight: 800;
		background: #001225;
	}
	.nav-tabs.flex-column .nav-link {
		border-bottom-left-radius: .25rem;
		border-top-right-radius: 0;
		margin-right: -1px;
		color: grey;
	}

	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.users-list>li {
		float: left;
		padding: 10px;
		text-align: center;
		width: 10%;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>

<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-add" title="Tambah" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
</div>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-tasks"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>Profil LHP</strong>
											<br>
											<span><?=$header->nomor?></span>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top" width="15%">Tahun Anggaran</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->tahun_anggaran?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top">Tahun Audit</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->tahun_audit?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
										<td valign="top">Judul LHP</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->judul?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-android-calendar"></i></td>
										<td valign="top">Tanggal LHP</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=tanggal($header->tanggal)?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="fa fa-building"></i></td>
										<td valign="top">Satuan Kerja</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?php
											$no_satker = 1;
											foreach ($satuan_kerja as $row_satker) 
											{
												?>
												<?=$no_satker++?>. <?=$row_satker->satuan_kerja?><br>
												<?php
											}
											?>
										</td>
									</tr>
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12" style="overflow: auto;">
								<div class="form-group row">
									<div class="col-sm-12">
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h5><i class="icon fas fa-info"></i> Info!</h5>
											Silahkan masukan data temuan dan rekomendasi
										</div>
										<div class="table-responsive" id="form-temuan-rekomendasi" style="width: 150%;">
											<table class="table table-bordered table-sm">
												<tr>
													<th align="center" width="4%">No.</th>
													<th align="center">Obrik</th>
													<th align="center" width="1%">No Temuan</th>
													<th align="center">Rincian Temuan</th>
													<th align="center">Nilai Temuan</th>
													<th align="center" width="1%">No Rekomendasi</th>
													<th align="center">Rincian Rekomendasi</th>
													<th align="center">Nilai Rekomendasi</th>
													<th width="3%">&nbsp;</th>
												</tr>
												<tr>
												</tr>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-6">
								<br>
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<br>
								<input type="hidden" name="internal_tlhp_id" value="<?=$internal_tlhp_id?>">
								<button type="submit" name="submit" value="submit" onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-success" style="width: 100%;"><i class="ion-android-done-all mr-1"></i> Simpan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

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

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-temuan-rekomendasi table').append("<tr><td class='countrow' align='center' width='1%'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id[]',$list_satker,'','', "class='form-control binput1' style='width:100%;' required"))?></td><td><input type='text' class='form-control' name='temuan_nomor[]' value='' placeholder='Nomor Temuan'/></td><td width='25%'><textarea class='form-control' name='temuan_deskripsi[]' value='' placeholder='Deskripsi Temuan'></textarea></td><td width='10%'><input type='text' alt='integer' class='form-control' name='temuan_nilai[]' value='' placeholder='Nilai Temuan' required/></td><td><input type='text' class='form-control' name='rekomendasi_nomor[]' value='' placeholder='Nomor Temuan'/></td><td width='25%'><textarea class='form-control' name='rekomendasi_deskripsi[]' value='' placeholder='Deskripsi Rekomendasi'></textarea></td><td width='10%'><input type='text' alt='integer' class='form-control' name='rekomendasi_nilai[]' value='' placeholder='Nilai Rekomendasi' required/></td><td align='center'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-temuan-rekomendasi table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$("#binput1-"+bcount).select2();
			
			nomorCounter();
			$('input[type="text"]').setMask();
		});

		$("#form-temuan-rekomendasi").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-temuan-rekomendasi table tr').length>1){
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
			$('#form-temuan-rekomendasi table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-temuan-rekomendasi table tr');
				$(this).html(rowIndex-1);
			});
		}

		nomorCounter();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/lhp_detail/<?=base64_encode($internal_tlhp_id)?>");
		});
	});
</script>