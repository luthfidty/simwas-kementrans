<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
  .dnone {
    display: none;
  }
</style>
<?php
function max_character($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter fcprimary"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
								<button type="submit" class="btn btn-default btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
							</div>
						</div>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?> <?php if ($result) { ?> <button type="button" id="export-excel" class="btn btn-xs btn-default float-right"><i class="fa fa-file-excel-o"></i> Export Excel</button> <?php } ?></h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
                <tr>
                  <td align="center" rowspan="2" class="tvalign" width="1%">No</td>
                  <td align="center" rowspan="2" class="tvalign">Nama Kegiatan</td>
                  <td align="center" colspan="3" class="tvalign">Waktu Pelaksanaan</td>
                  <td align="center" rowspan="2" class="tvalign">Tempat Pelaksanaan</td>
                  <td align="center" rowspan="2" class="tvalign">Uraian Kegiatan</td>
                  <td align="center" rowspan="2" colspan="2" class="tvalign">Nama Penerima Honor</td>
                  <td align="center" rowspan="2" class="tvalign">Jabatan Penerima Honor</td>
                  <td align="center" rowspan="2" class="tvalign">Unit Kerja</td>
                  <td align="center" rowspan="2" class="tvalign">Jumlah Honor (Rp)</td>
                  <td align="center" rowspan="2" class="tvalign">PPh (Rp)</td>
                  <td align="center" rowspan="2" class="tvalign">Jumlah Dibayarkan (Rp)</td>
                </tr>
								<tr>
                  <td align="center" class="tvalign">Mulai</td>
                  <td align="center" class="tvalign">Selesai</td>
                  <td align="center" class="tvalign">Pukul</td>
								</tr>
							</thead>
							<tbody>
                <?php
                $nomor          = 1;
                $nomor_penerima = 1;
                $thonor         = 0;
                $tpph           = 0;
                $tdibayarkan    = 0;
                $internal_id    = '';
                $bulan_pemisah  = '';
                foreach ($result as $row)
                {
                  $jumlah_honor      = $row->tarif_total * 1;
                  $jumlah_pph        = $row->tarif_pph * 1;
                  $jumlah_dibayarkan = $jumlah_honor - $jumlah_pph;

                  $thonor           += $jumlah_honor;
                  $tpph             += $jumlah_pph;
                  $tdibayarkan      += $jumlah_dibayarkan;

                  $bulan             = date('m', strtotime($row->start_date));

                  if ($bulan_pemisah != $bulan)
                  {
                    if ($nomor == 1)
                    {
                      $show_pemisah = false;
                    }
                    else
                    {
                      $show_pemisah = true;
                    }
                  }
                  else
                  {
                    $show_pemisah = false;
                  }

                  if ($row->start_time != '')
                  {
                    $waktu_mulai   = date('H:i', strtotime($row->start_time));
                    $waktu_selesai = date('H:i', strtotime($row->end_time));
                  }
                  else
                  {
                    $waktu_mulai   = date('H:i', strtotime('09:00:00'));
                    $waktu_selesai = date('H:i', strtotime('+7 hours', strtotime($row->start_date.' 09:00:00')));
                  }

                  if ($internal_id != $row->internal_id)
                  {
                    $no              = $nomor;
                    $nomor_penerima  = 1;
                    $nama_kegiatan   = $row->judul;
                    $uraian_kegiatan = $row->uraian;
                    $tanggal_mulai   = date('d/m/Y', strtotime($row->start_date));
                    $tanggal_selesai = date('d/m/Y', strtotime($row->end_date));
                    $tanggal_pukul   = $waktu_mulai.' - '.$waktu_selesai;
                    $tempat_kegiatan = $row->lokasi_detail;
                  }
                  else
                  {
                    $no              = '';
                    $nomor_penerima++;
                    $nama_kegiatan   = '';
                    $uraian_kegiatan = '';
                    $tanggal_mulai   = '';
                    $tanggal_selesai = '';
                    $tanggal_pukul   = '';
                    $tempat_kegiatan = '';
                  }
                  ?>
                  <?php
                  if ($show_pemisah == true)
                  {
                    ?>
                    <tr style="background:aquamarine;">
                      <td colspan="14">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                      <td class="dnone">&nbsp;</td>
                    </tr>
                    <?php
                  }
                  ?>
                  <tr>
                    <td align="center"><?=$no?></td>
                    <td><?=$nama_kegiatan?></td>
                    <td align="center"><?=$tanggal_mulai?></td>
                    <td align="center"><?=$tanggal_selesai?></td>
                    <td align="center"><?=$tanggal_pukul?></td>
                    <td align="center"><?=$tempat_kegiatan?></td>
                    <td><?=$uraian_kegiatan?></td>
                    <td width="1%"><?=$nomor_penerima?></td>
                    <td><?=$row->nama?></td>
                    <td><?=$row->jabatan?></td>
                    <td><?=$row->instansi?></td>
                    <td align="right"><?=rupiah2($jumlah_honor)?></td>
                    <td align="right"><?=rupiah2($jumlah_pph)?></td>
                    <td align="right"><?=rupiah2($jumlah_dibayarkan)?></td>
                  </tr>
                  <?php
                  if ($internal_id != $row->internal_id)
                  {
                    $nomor++;
                  }

                  $internal_id    = $row->internal_id;
                  $bulan_pemisah  = $bulan;
                }
                ?>
							</tbody>
              <tfoot>
                <tr class="fw800" style="background: aliceblue;">
                  <td colspan="11" align="center">Total</td>
                  <td align="right"><?=rupiah2($thonor)?></td>
                  <td align="right"><?=rupiah2($tpph)?></td>
                  <td align="right"><?=rupiah2($tdibayarkan)?></td>
                </tr>
              </tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
    $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
      "ordering": false,
      "iDisplayLength": 100,
			"buttons": [
			'colvis',
			'copyHtml5',
			],
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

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

    $('#export-excel').on('click', function() {
      var tanggal_awal  = $(".tanggal_awal").val();
      var tanggal_akhir = $(".tanggal_akhir").val();
      var pelaksana_id  = $("#pelaksana_id").val();
      var tipe_id       = $("#tipe_id").val();
      var sub_tipe_id   = $("#sub_tipe_id").val();
      window.open("<?php echo site_url();?>espj/laporan/rekap_honorarium_narsum_excel/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(tipe_id)+"/"+btoa(sub_tipe_id), "_blank");
		});

	});
</script>
