<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
  .fcprimary {
    color: #0194f3;
  }
  .bgprimary {
    background: #0194f3;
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
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-3">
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
							<div class="col-sm-3">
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
							<div class="col-sm-3">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Nomor Surat Tugas</label>
                  <input type="text" name="surat_tugas" value="<?=$surat_tugas?>" class="form-control form-control-sm" placeholder="Masukan nomor surat tugas"/>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Tipe Penugasan</label>
                  <?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Sub Tipe Penugasan</label>
                  <?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Status Bukti</label>
                  <?=form_dropdown('status_bukti',$list_status_bukti,set_value('status_bukti',isset($default['status_bukti']) ? $default['status_bukti'] : $status_bukti),'', "id='status_bukti' class='form-control form-control-sm select2' style='width: 100%;'")?>
                </div>
              </div>
              <div class="col-sm-3">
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
              <h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';">
                <?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?>
              </h5>
            </center>
            <table id="datatable" class="table table-bordered table-sm fs14">
              <thead class="fw800">
                <tr>
                  <td class="tvalign" rowspan="2" align="center" width="1%">No</td>
                  <td class="tvalign" rowspan="2" align="center" width="20%">JUDUL KEGIATAN</td>
                  <td class="tvalign" rowspan="2" align="center">TANGGAL</td>
                  <td class="tvalign" rowspan="2" align="center">LOKASI</td>
                  <td class="tvalign" rowspan="2" align="center">SATUAN KERJA</td>
                  <td class="tvalign" colspan="2" align="center">RINCIAN BUKTI FISIK</td>
                  <td class="tvalign" rowspan="2" align="center" width="1%">STATUS BUKTI</td>
                  <td class="tvalign" rowspan="2" align="center">PIC KEGIATAN</td>
                </tr>
                <tr>
                  <td class="tvalign" align="center">PELAKSANA TUGAS</td>
                  <td class="tvalign" align="center" width="40%">BUKTI</td>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                $internal_id = '';
                $spj_pelaksana_id = '';
                foreach ($result as $row)
                {
                  if ($row->start_date == $row->end_date)
                  {
                    $tanggal_kegiatan = tanggal2($row->start_date);
                  }
                  else
                  {
                    $tanggal_kegiatan = tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date);
                  }
                  $lokasi                    = $this->spj_model->get_lokasi_penugasan($row->id);
                  $lampiran_all[$row->id]    = $this->spj_model->get_bukti_fisik($row->spj_id, 'ALL', 'ALL', $status_bukti);
                  $jumlah_lampiran[$row->id] = COUNT($this->spj_model->cek_bukti_fisik($row->spj_id, 'ALL', 'ALL', $status_bukti)) + COUNT($this->spj_model->cek_bukti_fisik_visum($row->spj_id, 'ALL', $status_bukti));
                  foreach ($lampiran_all[$row->id] as $row_lampiran)
                  {
                    if ($row_lampiran->kode == 'VISUM') {
                      $show = true;
                    } else {
                      if ($row_lampiran->deleted_detail == '0') 
                      {
                        $show = true;
                      }
                      else
                      {
                        $show = false;
                      }
                    }

                    if ($show == true) 
                    {
                      $jumlah_pelaksana[$row->id] = COUNT($this->spj_model->cek_bukti_fisik($row->spj_id, $row_lampiran->spj_pelaksana_id, 'ALL', $status_bukti)) + COUNT($this->spj_model->cek_bukti_fisik_visum($row->spj_id, $row_lampiran->spj_pelaksana_id, $status_bukti));
                      if ($internal_id != $row->id)
                      {
                        $rowspan     = true;
                        $rowspan_ket = 'rowspan="'.$jumlah_lampiran[$row->id].'"';
                      }
                      else
                      {
                        $rowspan     = false;
                        $rowspan_ket = '';
                      }

                      if ($spj_pelaksana_id != $row_lampiran->spj_pelaksana_id)
                      {
                        $rowspan_pelaksana     = true;
                        $rowspan_pelaksana_ket = 'rowspan="'.$jumlah_pelaksana[$row->id].'"';
                      }
                      else
                      {
                        $rowspan_pelaksana     = false;
                        $rowspan_pelaksana_ket = '';
                      }

                      if ($row_lampiran->sbm_kategori_id == '1')
                      {
                        if (trim($row_lampiran->keterangan_komponen) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan_komponen.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = 'Biaya Transport : ';
                        }
                      }
                      else if ($row_lampiran->sbm_kategori_id == '2')
                      {
                        if (trim($row_lampiran->keterangan_komponen) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan_komponen.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = 'Uang Harian '.($row_lampiran->jumlah_hari * 1).' Hari : ';
                        }
                      }
                      else if ($row_lampiran->sbm_kategori_id == '3')
                      {
                        if (trim($row_lampiran->keterangan_komponen) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan_komponen.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = 'Penginapan '.($row_lampiran->jumlah_hari * 1).' Malam : ';
                        }
                      }
                      else if ($row_lampiran->sbm_kategori_id == '4')
                      {
                        if (trim($row_lampiran->keterangan_komponen) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan_komponen.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = 'Uang Representasi '.($row_lampiran->jumlah_hari * 1).' Hari : ';
                        }
                      }
                      else if ($row_lampiran->sbm_kategori_id == '5')
                      {
                        if (trim($row_lampiran->keterangan_komponen) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan_komponen.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = $row_lampiran->komponen_spj.' : ';
                        }
                      }
                      else if ($row_lampiran->kode == 'VISUM')
                      {
                        if (trim($row_lampiran->keterangan) != '')
                        {
                          $keterangan_lampiran = $row_lampiran->keterangan.' : ';
                        }
                        else
                        {
                          $keterangan_lampiran = 'Bukti Visum : ';
                        }
                      }
                      else
                      {
                        $keterangan_lampiran = '';
                      }

                      if (trim($row->judul) != '')
                      {
                        $judul_kegiatan = $row->judul;
                      }
                      else
                      {
                        $judul_kegiatan = $row->tugas;
                      }
                      ?>
                      <tr>
                        <?php
                        if ($rowspan == true)
                        {
                          ?>
                          <td align="center" <?=$rowspan_ket?>><?=$no++?>.</td>
                          <td <?=$rowspan_ket?> title="<?=$judul_kegiatan?>"><b class="fcgreen cpointer open-st" id="<?=$row->id?>"><?=$row->nomor_st?></b> - <?=max_character($judul_kegiatan, 100)?></td>
                          <td <?=$rowspan_ket?>><?=$tanggal_kegiatan?></td>
                          <td <?=$rowspan_ket?>>
                            <?php
                            if ($lokasi)
                            {
                              foreach ($lokasi as $row_lokasi)
                              {
                                echo $row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama.'<br>';
                              }
                            }
                            else
                            {
                              if ($row->provinsi != '')
                              {
                                echo $row->provinsi.', '.$row->lokasi;
                              }
                              else
                              {
                                echo '-';
                              }
                            }
                            ?>
                          </td>
                          <td <?=$rowspan_ket?>><?=$row->pelaksana?></td>
                          <?php
                        }
                        ?>
                        <?php
                        if ($rowspan_pelaksana == true)
                        {
                          ?>
                          <td <?=$rowspan_pelaksana_ket?> title="Rincian Monitoring Bukti Fisik"><b class="fcorange cpointer open-monitoring-bukti" id="<?=$row->id?>:<?=$row->spj_id?>:<?=$row_lampiran->spj_pelaksana_id?>"><?=$row_lampiran->nama_pelaksana?></b></td>
                          <?php
                        }
                        ?>
                        <td><?=$keterangan_lampiran?><a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran->file_pendukung?>" target="_blank"><?=$row_lampiran->file_pendukung?></a></td>
                        <td align="center">
                          <?php
                          if ($row_lampiran->penerima_by == 0)
                          {
                            echo '<span style="color:red;font-weight:800;">X</span>';
                          }
                          else
                          {
                            echo '<span style="color:green;font-weight:800;"><i class="fa fa-check"></i></span>';
                          }
                          ?>
                        </td>
                        <?php
                        if ($rowspan == true)
                        {
                          ?>
                          <td <?=$rowspan_ket?> align="center">
                            <?php if ($row_lampiran->pic_nama != '') { echo $row_lampiran->pic_nama; } else { echo '<span class="badge badge-warning"><i class="fa fa-warning"></i> Belum Dipilih</span>'; } ?>
                          </td>
                          <?php
                        }
                        ?>
                      </tr>
                      <?php
                      $internal_id = $row->id;
                      $spj_pelaksana_id = $row_lampiran->spj_pelaksana_id;
                    }
                  }
                }
                ?>
              </tbody>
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

    $('.open-st').on('click', function() {
      var internal_id = $(this).attr("id");
      $.ajax({
        url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($internal_id)?>',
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

    $('.open-monitoring-bukti').on('click', function() {
      var exId = $(this).attr("id");
      var internal_id     = exId.split(":")[0];
      var spj_id          = exId.split(":")[1];
      var pelaksana_id    = exId.split(":")[2];
      var indikator_bukti = '<?=$status_bukti?>';
      var url = '<?=site_url()?>espj/transaksi/pengajuan_monitoring_bukti/'+btoa(internal_id)+'/'+btoa(spj_id)+'/'+btoa(pelaksana_id)+'/'+btoa(indikator_bukti);
      window.open(url, "_blank");
    });
  });
</script>
