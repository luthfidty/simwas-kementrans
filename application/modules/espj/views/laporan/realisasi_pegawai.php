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
  .fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
  .tvalign {
    vertical-align: middle !important;
  }
  .cpointer {
    cursor: pointer;
  }
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3">
				<div class="card">
          <div class="card-header p-3">
						<h3 class="card-title fs14"><i class="fa fa-filter fcprimary"></i> Filter :</h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-12">
								<div class="form-group">
									<label>Unit Bidang</label>
									<?=form_dropdown('bidang_id',$list_bidang,set_value('bidang_id',isset($default['bidang_id']) ? $default['bidang_id'] : $bidang_id),'', "id='bidang_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-12">
								<div class="form-group">
									<label>Status Pegawai</label>
									<?=form_dropdown('status_pegawai',$list_status_pegawai,set_value('status_pegawai',isset($default['status_pegawai']) ? $default['status_pegawai'] : $status_pegawai),'', "id='status_pegawai' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
                <button class="btn btn-secondary btn-sm fw800 fcwhite" type="submit" value="cari" name="cari" id="cari" style="width: 100%;border-color: #0194f3;background: #0194f3;"><i class="fa fa-search"></i> Cari Kegiatan</button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
      <div class="col-sm-9">
				<div class="card">
          <div class="card-header p-3">
						<h3 class="card-title fs14"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h3>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-bordered table-striped table-sm" id="datatable">
									<thead class="fw800">
										<tr>
											<td rowspan="2" align="center" class="tvalign">No</td>
                      <td rowspan="2" align="center" class="tvalign">Nama</td>
                      <td rowspan="2" align="center" class="tvalign">Satuan Kerja</td>
                      <td rowspan="2" align="center" class="tvalign">Status Pegawai</td>
											<td colspan="4" align="center" class="tvalign">Jumlah</td>
										</tr>
                    <tr>
                      <td align="center" class="tvalign">Surat Tugas</td>
											<td align="center" class="tvalign">Realisasi Perjadin</td>
											<td align="center" class="tvalign">Hari</td>
											<td align="center" class="tvalign">Nominal UH</td>
                    </tr>
									</thead>
									<tbody>
                    <?php
                    $no = 1;
                    foreach ($result as $row)
                    {
                      $summary_st 					= $this->spj_model->get_realisasi_pegawai($row->id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, 'ST');
                      $summary_spj 					= $this->spj_model->get_realisasi_pegawai($row->id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, 'SPJ');
                      $summary_hari 				= $this->spj_model->get_realisasi_harian($row->id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, 'JUMLAH');
                      $summary_hari_nominal = $this->spj_model->get_realisasi_harian($row->id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, 'TOTAL');
                      ?>
                      <tr>
                        <td width="1%" align="center"><?=$no++?>.</td>
                        <td><?=$row->nama?></td>
                        <td><?=$row->satuan_kerja?></td>
                        <td align="center" width="5%"><?=$row->status_pegawai?></td>
                        <td align="center" class="open-detail fw800 fcgreen cpointer" title="Rincian Kegiatan" id="ST:<?=$row->id?>" width="10%"><?=rupiah2(COUNT($summary_st))?></td>
                        <td align="center" class="open-detail fw800 fcgreen cpointer" title="Rincian Kegiatan" id="SPJ:<?=$row->id?>" width="10%"><?=rupiah2(COUNT($summary_spj))?></td>
                        <td align="center" class="fw800 fcgreen cpointer" width="10%"><?=rupiah2($summary_hari->nominal)?></td>
                        <td align="right" class="fw800 fcgreen cpointer" width="15%"><?=rupiah2($summary_hari_nominal->nominal)?></td>
                      </tr>
                      <?php
                    }
                    ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
      "paging": false,
      "ordering": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

    $('.open-detail').on('click', function() {
      var exId          = $(this).attr('id');
      var auditor_id    = exId.split(":")[1];
      var tanggal_awal  = '<?=$tanggal_awal?>';
      var tanggal_akhir = '<?=$tanggal_akhir?>';
      var tipe_id       = '<?=$tipe_id?>';
      var sub_tipe_id   = '<?=$sub_tipe_id?>';
      var kategori      = exId.split(":")[0];
      $.ajax({
        url: '<?php echo site_url();?>espj/laporan/realisasi_pegawai_detail/'+btoa(auditor_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(tipe_id)+'/'+btoa(sub_tipe_id)+'/'+btoa(kategori),
        dataType: 'html',
        beforeSend: function() {
          $.blockUI({ css: {
            border: 'none',
            backgroundColor: '#000',
            '-webkit-border-radius': '10px',
            '-moz-border-radius': '10px',
            opacity: .5,
            color: '#fff'
          } });
        },
        success: function (data) {
          setTimeout(function(){
            $.unblockUI();
            $('#activator').html(data);
          }, 500);
        }
      });
		});

		$('#pelaksana_id').on('change', function() {
			var pelaksana_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_pelaksana_bidang')?>",
				dataType: "json",
				data: {pelaksana_id: pelaksana_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#bidang_id').html(html);
				},
			});
		});

    $('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
			});
		});

	});
</script>
