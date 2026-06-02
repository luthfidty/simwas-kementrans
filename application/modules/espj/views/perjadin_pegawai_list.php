<div class="kegiatan-content">
  <?php
  if ($result)
  {
    $no = 0;
    $today = date('Y-m-d');
    $time  = date('G');
    foreach ($result as $row)
    {
      $this->db->select("COUNT(*) as jumlah");
      $this->db->from("z_audit_internal_auditor");
      $this->db->where("internal_id",$row->id);
      $this->db->where("deleted",0);
      $this->db->group_by("internal_id");
      $auditor = $this->db->get()->row();

      $this->db->select("a.*");
      $this->db->from("z_audit_internal_auditor_detail a");
      $this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
      $this->db->where("a.internal_id",$row->id);
      $this->db->where("b.auditor_id",$users->id);
      $this->db->where("a.deleted",0);
      $this->db->group_by("a.tanggal");
      $this->db->order_by("a.tanggal");
      $result_tanggal = $this->db->get()->result();

      $this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
      $this->db->from("z_audit_internal_lokasi a");
      $this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
      $this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
      $this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
      $this->db->where("a.internal_id",$row->id);
      $this->db->where("a.deleted",0);
      $lokasi = $this->db->get()->result();

      if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

      if ($row->start_date == $row->end_date)
      {
        $tanggal_pelaksanaan = tanggal($row->start_date);
      }
      else
      {
        $tanggal_pelaksanaan = tanggal($row->start_date).' s.d '.tanggal($row->end_date);
      }

      if ($row->status_spj == '0')
      {
        $status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
        $status_spj_cl = '#6c757d';
      }
      else if ($row->status_spj == '1')
      {
        $status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
        $status_spj_cl = 'orange';
      }
      else if ($row->status_spj == '2')
      {
        $status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
        $status_spj_cl = '#3c8dbc';
      }
      else if ($row->status_spj == '3')
      {
        $status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
        $status_spj_cl = '#28a745';
      }
      else if ($row->status_spj == '4')
      {
        $status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
        $status_spj_cl = '#dc3545';
      }
      else if ($row->status_spj == '5')
      {
        $status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
        $status_spj_cl = '#ffc107';
      }
      else if ($row->status_spj == '6')
      {
        $status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
        $status_spj_cl = '#28a745';
      }
      else if ($row->status_spj == '7')
      {
        $status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
        $status_spj_cl = '#dc3545';
      }
      else
      {
        if ($row->sppd_verifikasi == '0')
        {
          $status_spj       = '<i class="fa fa-info-circle"></i> SPD Belum Terbit';
          $status_spj_cl = '#6c757d';
        }
        else
        {
          $status_spj       = '<i class="fa fa-info-circle"></i> SPJ Belum Dibuat';
          $status_spj_cl = '#6c757d';
        }
      }

      if ($row->ttd == '0')
      {
        if ($row->tipe_id == '5')
        {
          if ($row->end_date == $today)
          {
            if ($time >= '12')
            {
              $ttd = true;
              $ttd_ket = '';
            }
            else
            {
              $ttd = false;
              $ttd_ket = '<br><b class="fcred">*</b><i class="fs12">Tanda tangan sudah bisa dilakukan pada pukul <b class="fcorange">12:00</b> PM</i><br><br>';
            }
          }
          else if ($row->end_date < $today)
          {
            $ttd     = true;
            $ttd_ket = '';
          }
          else
          {
            $ttd     = false;
            $ttd_ket = '<br><b class="fcred">*</b><i class="fs12">Tanda tangan sudah bisa dilakukan pada tanggal <b class="fcorange">'.tanggal($row->end_date).'</b></i><br><br>';
          }
        }
        else
        {
          $ttd     = true;
          $ttd_ket = '';
        }
      }
      else
      {
        $ttd     = false;
        $ttd_ket = '';
      }

      if ($row->status_spj != 6)
      {
        if ($row->status_spj != null && $row->spj_pelaksana_id == null)
        {
          // code...
        }
        else
        {
          $no++;
          ?>
          <div class="card width-available box-border ffRoboto m-2">
            <div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>">
              <div class="row m-0">
                <div class="col-12">
                  <button class="btn btn-link deskripsi-tugas collapsed width-available pd0 fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$row->id?>" style="text-align: left;">
                    <span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
                    <span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$row->tipe_pengawasan?></span>
                    <span class="ribbon-third"><?=$row->nomor_st?></span>
                    <div class="row mt-2 fw200">
                      <div class="col-sm-12 mb-2">
                        <span class="fcgrey"><?php if ($row->judul_spj != null) { echo $row->judul_spj; } elseif ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; }?></span>
                      </div>
                    </div>
                  </button>
                  <div class="row">
                    <div class="col-sm-12 fs12">
                      <div class="ribbon-bottom" style="display: inline-flex;background: white;border: 1px dashed #ccc;color: <?=$status_spj_cl?>;">
                        <span class="fw800">
                          <?=$status_spj?>
                        </span>
                      </div>
                      <?php
                      if ($row->spj_id != null)
                      {
                        ?>
                        <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-detail-<?=$row->id?> bgorange ml-2" title="Rincian SPJ"><i class="fa fa-angle-double-right fcwhite"></i> <b class="fcwhite">Rincian SPJ</b></span>
                        <?php
                      }
                      ?>
                      <?php
                      if ($row->status_spj == '0' || $row->status_spj == '4')
                      {
                        ?>
                        <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-bukti-<?=$row->id?> bgorange ml-2" title="Upload Bukti"><i class="fa fa-cloud-upload fcwhite"></i> <b class="fcwhite">Upload Bukti</b></span>
                        <?php
                      }
                      ?>
                      <?php
                      if ($ttd == true)
                      {
                        ?>
                        <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="alert-box open-ttd-<?=$row->id?> ml-2" title="Tanda Tangan Disini"><i class="fas fa-signature fcwhite"></i> <b class="fcwhite">Butuh Tanda Tangan</b></span>
                        <?php
                      }
                      else
                      {
                        echo $ttd_ket;
                      }
                      ?>
                      <div class="ribbon-bottom">
                        <span><i class="ion-android-calendar fcred"></i> <b class="fcdarkblue"><?=$tanggal_pelaksanaan?></b></span>
                      </div>
                      <div class="ribbon-bottom">
                        <span>
                          <i class="ion-android-pin fcred"></i>
                          <?php
                          if ($lokasi)
                          {
                            foreach ($lokasi as $row_lokasi)
                            {
                              if ($row->jenis_perjadin == 1)
                              {
                                ?>
                                <b class="fcdarkblue"><?=$row_lokasi->negara_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
                                <?php
                              }
                              else
                              {
                                ?>
                                <b class="fcdarkblue"><?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
                                <?php
                              }
                              ?>
                              <?php
                            }
                          }
                          else
                          {
                            if ($row->provinsi != '')
                            {
                              ?>
                              <b class="fcdarkblue"><?=$row->provinsi.', '.$row->lokasi?></b>
                              <?php
                            }
                          }
                          ?>
                        </span>
                        <span class="ml-1 mr-1"> | </span>
                        <span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->sub_tipe_pengawasan?></b></span>
                        <span class="ml-1 mr-1"> | </span>
                        <span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div id="collapse-kegiatan-<?=$row->id?>" class="collapse" aria-labelledby="heading-kegiatan-<?=$row->id?>" data-parent=".kegiatan-content">
              <div class="card-body p-0 fs12">
                <div class="row px-3 py-2">
                  <div class="ribbon-bottom col-sm-12 mb-1" style="text-align:center; background: aliceblue;">
                    <span class="fs14 fcorange fw800">Rincian Tanggal Pelaksana</span>
                  </div>
                  <?php
                  foreach ($result_tanggal as $row_tanggal)
                  {
                    ?>
                    <div class="ribbon-bottom col-sm-4 mb-1" style="background: aliceblue;border: 1px dashed #ccc;">
                      <span><i class="ion-android-calendar fcred"></i> <b class="fcdarkblue"><?=tanggal($row_tanggal->tanggal)?></b></span>
                    </div>
                    <?php
                  }
                  ?>
                  <div class="col-sm-12">
                    <div class="row">
                      <?php
                      if ($row->spj_id != null)
                      {
                        ?>
                        <div class="col-sm-4 mt-2 pl-0 pr-1">
                          <button type="button" name="detail_st" value="detail_st" class="btn btn-sm btn-secondary open-st-<?=$row->id?>" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Surat Tugas</button>
                        </div>
                        <div class="col-sm-4 mt-2 pl-1 pr-1">
                          <button type="button" name="download_spd" value="download_spd" class="btn btn-sm btn-secondary open-spd-<?=$row->id?>" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">SPD</button>
                        </div>
                        <div class="col-sm-4 mt-2 pr-0 pl-1">
                          <button type="button" name="download_visum" value="download_visum" class="btn btn-sm btn-secondary open-visum-<?=$row->id?>" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Visum</button>
                        </div>
                        <?php
                      }
                      else
                      {
                        ?>
                        <div class="col-sm-12 mt-2 px-0">
                          <button type="button" name="detail_st" value="detail_st" class="btn btn-sm btn-secondary open-st-<?=$row->id?>" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Surat Tugas</button>
                        </div>
                        <?php
                      }
                      ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <script type="text/javascript">
            $('.open-st-<?=$row->id?>').on('click', function() {
              <?php
              if ($row->file_pendukung == '' || $row->file_pendukung == '0')
              {
                ?>
                $.ajax({
                  url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row->id)?>',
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
                <?php
              }
              else
              {
                ?>
                var url = '<?=base_url()?>uploads/lampiran/<?=$row->file_pendukung?>';
                window.open(url, "_blank");
                <?php
              }
              ?>
            });
            $('.open-spd-<?=$row->id?>').on('click', function() {
              var url = '<?=site_url()?>espj/transaksi/spd_cetak_single/<?=base64_encode($row->id)?>/<?=base64_encode($users->id)?>';
              window.open(url, "_blank");
            });
            $('.open-visum-<?=$row->id?>').on('click', function() {
              var url = '<?=base_url()?>uploads/lampiran/Visum PPK Dwibayu Jan 2023 Kertas A4.pdf';
              window.open(url, "_blank");
            });
            $('.open-detail-<?=$row->id?>').on('click', function() {
              var url = '<?=site_url()?>espj/transaksi/pengajuan_review/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>';
              window.open(url, "_blank");
            });
            $('.open-bukti-<?=$row->id?>').on('click', function() {
              var url = '<?=site_url()?>espj/transaksi/pengajuan_upload/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>/<?=base64_encode($row->spj_pelaksana_id)?>';
              window.open(url, "_blank");
            });
            // TANDA TANGAN DIGITAL
            $('.open-ttd-<?=$row->id?>').on('click', function() {
              var spj_pelaksana_id = $(this).attr("id");
              var url = '<?=site_url()?>api/espj/spj_pelaksana_ttd/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>/<?=base64_encode($row->spj_pelaksana_id)?>';
              window.open(url, "_self");
            });
          </script>
          <?php
        }
      }
    }

    if ($no == 0)
    {
      ?>
      <h5 class="fs14 p-2 m-0 fcred" style="background:antiquewhite;text-align: center;"><i class="fa fa-info-circle"></i> Data Penugasan Tidak Tersedia</h5>
      <?php
    }
  }
  else
  {
    ?>
    <h5 class="fs14 p-2 m-0 fcred" style="background:antiquewhite;text-align: center;"><i class="fa fa-info-circle"></i> Data Penugasan Tidak Tersedia</h5>
    <?php
  }
  ?>
</div>
<script type="text/javascript">
  // function search
  var qsRegex;
  var buttonFilter;

  var $grid = $('.kegiatan-content').isotope({
    itemSelector: '.box-border',
    layoutMode: 'fitRows',
    filter: function() {
      var $this = $(this);
      var searchResult = qsRegex ? $this.text().match( qsRegex ) : true;
      var buttonResult = buttonFilter ? $this.is( buttonFilter ) : true;
      return searchResult && buttonResult;
    }
  });

  var $search = $('#search').keyup( debounce( function() {
    qsRegex = new RegExp( $search.val(), 'gi' );
    $grid.isotope();
  }) );

  function debounce( fn, threshold ) {
    var timeout;
    return function debounced() {
      if ( timeout ) {
        clearTimeout( timeout );
      }
      function delayed() {
        fn();
        timeout = null;
      }
      setTimeout( delayed, threshold || 100 );
    };
  }
</script>
