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
    background: rgba(9,30,66,.04);
    margin-right: 15px;
    font-family: sans-serif;
  }
  .bg-empty {
    background: #ffdce9;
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
							<div class="col-sm-2">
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
							<div class="col-sm-2">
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
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-2">
                <div class="form-group">
                  <label>Tim Kerja</label>
                  <?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                </div>
              </div>
              <div class="col-sm-2">
                <div class="form-group">
                  <label>Nomor Surat Tugas</label>
                  <input type="text" name="surat_tugas" value="<?=$surat_tugas?>" class="form-control form-control-sm" placeholder="Masukan nomor surat tugas"/>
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
                <div class="form-group">
                  <label>Kategori Lampiran</label>
                  <?=form_dropdown('kategori_lampiran',$list_kategori_lampiran,set_value('kategori_lampiran',isset($default['kategori_lampiran']) ? $default['kategori_lampiran'] : $kategori_lampiran),'', "id='kategori_lampiran' class='form-control form-control-sm select2' style='width: 100%;'")?>
                </div>
              </div>
              <div class="col-sm-2">
                <div class="form-group">
                  <label>Status Lampiran</label>
                  <?=form_dropdown('status_lampiran',$list_status_lampiran,set_value('status_lampiran',isset($default['status_lampiran']) ? $default['status_lampiran'] : $status_lampiran),'', "id='status_lampiran' class='form-control form-control-sm select2' style='width: 100%;'")?>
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
              <h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';">
                <?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?>
                <a target="_blank" href="<?=site_url()?>espj/laporan/rekap_bukti_dukung_excel/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($pelaksana_bidang_id)?>/<?=base64_encode($tipe_id)?>/<?=base64_encode($sub_tipe_id)?>/<?=base64_encode($kategori_lampiran)?>/<?=base64_encode($status_lampiran)?>/<?=base64_encode($surat_tugas)?>" class="float-right btn btn-xs btn-default">Export Excel <i class="ion-ios-printer-outline"></i></a>
              </h5>
            </center>
            <table id="datatable" class="table table-bordered table-sm fs14">
              <thead class="fw800">
                <tr>
                  <td class="tvalign" rowspan="2" align="center" width="1%">NO</td>
                  <td class="tvalign" rowspan="2" align="center" width="30%">KEGIATAN</td>
                  <td class="tvalign" rowspan="2" align="center" width="10%">TANGGAL</td>
                  <td class="tvalign" rowspan="2" align="center" width="10%">SATUAN KERJA</td>
                  <td class="tvalign" colspan="10" align="center">KATEGORI BUKTI DUKUNG</td>
                </tr>
                <tr>
                  <td class="tvalign" align="center" width="7%">SURAT TUGAS</td>
                  <td class="tvalign" align="center" width="7%">LAPORAN FINAL</td>
                  <td class="tvalign" align="center" width="7%">VISUM</td>
                  <td class="tvalign" align="center" width="7%">SUSUNAN ACARA</td>
                  <td class="tvalign" align="center" width="7%">DRAFT LAPORAN</td>
                  <td class="tvalign" align="center" width="7%">NOTULA</td>
                  <td class="tvalign" align="center" width="7%">UNDANGAN</td>
                  <td class="tvalign" align="center" width="7%">DATA DUKUNG NARASUMBER</td>
                  <td class="tvalign" align="center" width="7%">DAFTAR HADIR</td>
                  <td class="tvalign" align="center" width="7%">PENDUKUNG LAINNYA</td>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                foreach ($result as $row)
                {
                  $surat_tugas      = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($row->id);
                  $laporan          = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'LAPORAN PENUGASAN');
                  $visum            = $this->spj_model->get_bukti_visum_pelaksana($row->id, 'ALL', 'ALL');
                  $susunan_acara    = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_ruangan($row->id);
                  $draft_laporan    = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'DRAFT LAPORAN PENUGASAN');
                  $notula           = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'NOTULA');
                  $undangan         = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'UNDANGAN');
                  $narsum           = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'BAHAN NARASUMBER');
                  $daftarhadir      = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'DAFTAR HADIR');
                  $pendukung        = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'FILE PENDUKUNG PENUGASAN');

                  if ($kategori_lampiran == 'ALL' || $status_lampiran == 'ALL') {
                    $tampil = true;
                  } else {
                    if ($kategori_lampiran == 'SURAT PENUGASAN' && $status_lampiran == 'DONE') {
                      if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'SURAT PENUGASAN' && $status_lampiran == 'PENDING') {
                      if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'LAPORAN PENUGASAN' && $status_lampiran == 'DONE') {
                      if (!$laporan) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'LAPORAN PENUGASAN' && $status_lampiran == 'PENDING') {
                      if (!$laporan) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'VISUM' && $status_lampiran == 'DONE') {
                      if (!$visum) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'VISUM' && $status_lampiran == 'PENDING') {
                      if (!$visum) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'SUSUNAN ACARA' && $status_lampiran == 'DONE') {
                      if (!$susunan_acara) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'SUSUNAN ACARA' && $status_lampiran == 'PENDING') {
                      if (!$susunan_acara) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'DRAFT LAPORAN PENUGASAN' && $status_lampiran == 'DONE') {
                      if (!$draft_laporan) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'DRAFT LAPORAN PENUGASAN' && $status_lampiran == 'PENDING') {
                      if (!$draft_laporan) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'NOTULA' && $status_lampiran == 'DONE') {
                      if (!$notula) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'NOTULA' && $status_lampiran == 'PENDING') {
                      if (!$notula) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'UNDANGAN' && $status_lampiran == 'DONE') {
                      if (!$undangan) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'UNDANGAN' && $status_lampiran == 'PENDING') {
                      if (!$undangan) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'BAHAN NARASUMBER' && $status_lampiran == 'DONE') {
                      if (!$narsum) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'BAHAN NARASUMBER' && $status_lampiran == 'PENDING') {
                      if (!$narsum) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'DAFTAR HADIR' && $status_lampiran == 'DONE') {
                      if (!$daftarhadir) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'DAFTAR HADIR' && $status_lampiran == 'PENDING') {
                      if (!$daftarhadir) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else if ($kategori_lampiran == 'FILE PENDUKUNG PENUGASAN' && $status_lampiran == 'DONE') {
                      if (!$pendukung) {
                        $tampil = false;
                      } else {
                        $tampil = true;
                      }
                    } else if ($kategori_lampiran == 'FILE PENDUKUNG PENUGASAN' && $status_lampiran == 'PENDING') {
                      if (!$pendukung) {
                        $tampil = true;
                      } else {
                        $tampil = false;
                      }
                    } else {
                      $tampil = true;
                    }
                  }

                  if ($tampil) {
                    ?>
                    <tr>
                      <td align="center"><?=$no++?>.</td>
                      <td><b class="fcgreen cpointer open-st" id="<?=$row->id?>"><?=$row->nomor_st?></b><br><?=$row->judul?></td>
                      <td><?php if ($row->start_date == $row->end_date) { echo tanggal2($row->start_date); } else { echo tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date); } ?></td>
                      <td><?=$row->pelaksana?></td>
                      <td class="tvalign">
                        <?php
                        if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:SURAT PENUGASAN" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($laporan) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:LAPORAN PENUGASAN" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($visum) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:VISUM" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($susunan_acara) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:SUSUNAN ACARA" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($draft_laporan) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:DRAFT LAPORAN PENUGASAN" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($notula) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:NOTULA" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($undangan) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:UNDANGAN" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($narsum) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:BAHAN NARASUMBER" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($daftarhadir) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:DAFTAR HADIR" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                      <td class="tvalign">
                        <?php
                        if ($pendukung) {
                          ?>
                          <center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->id?>:FILE PENDUKUNG PENUGASAN" style="font-size: 26px;"></i></center>
                          <?php
                        } else {
                          ?>
                          <center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
                          <?php
                        }
                        ?>
                      </td>
                    </tr>
                    <?php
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

    $("#datatable").dataTable({
      "dom": '<"dt-buttons"Bfli>rtp',
      "responsive": false,
      "paging":   false,
      "autoWidth": true,
      "info":     true,
      "searching": true,
      "ordering": false,
      "fixedHeader": true,
      "buttons": [
        'colvis',
        'copyHtml5',
        ],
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

    $('.open-st').on('click', function() {
      var internal_id = $(this).attr("id");
      $.ajax({
        url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(internal_id),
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

    $('.open-lampiran').on('click', function() {
      var internal_id = $(this).attr("id").split(":")[0];
      var kategori    = $(this).attr("id").split(":")[1];
      $.ajax({
        url: '<?php echo site_url();?>espj/laporan/rekap_bukti_dukung_detail/'+btoa(internal_id)+'/'+btoa(kategori),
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
          $.unblockUI();
          $('#activator').html(data);
        }
      });
    });

  });
</script>
