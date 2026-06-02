<table class="table table-bordered table-hover table-sm" id="datatable-rekomendasi">
  <thead class="fcwhite" style="background: #00679e;">
    <tr class="fw800">
      <td align="center" class="tvalign" rowspan="2">Satuan Kerja</td>
      <td align="center" class="tvalign" rowspan="2">Judul Temuan</td>
      <td align="center" class="tvalign" colspan="5">Rekomendasi</td>
      <td align="center" class="tvalign" rowspan="2">Aksi</td>
    </tr>
    <tr class="fw800">
      <td align="center" class="tvalign">Kode</td>
      <td align="center" class="tvalign">Rincian Saran</td>
      <td align="center" class="tvalign">Nilai</td>
      <td align="center" class="tvalign">Jumlah TL</td>
      <td align="center" class="tvalign">Status</td>
    </tr>
  </thead>
  <tbody>
    <?php
    $tnilai = 0;
    foreach ($rekomendasi as $row_rekomendasi)
    {
      $this->db->select("COUNT(*) as jumlah");
      $this->db->from("z_audit_internal_tlhp_tindaklanjut");
      $this->db->where("internal_tlhp_rekomendasi_id", $row_rekomendasi->id);
      $this->db->where("deleted", 0);
      $jumlah_tl = $this->db->get()->row();

      $this->db->select("a.*, b.deskripsi, c.nomor as nomor_sk, c.file_pendukung", false);
      $this->db->from("z_audit_internal_tlhp_rekam_jejak a");
		  $this->db->join("z_audit_internal_tlhp_temuan_kksa b","a.internal_tlhp_kksa_id = b.id","LEFT");
      $this->db->join("z_rekam_jejak_sk c","a.sk_id = c.id AND c.deleted = 0","LEFT");
      $this->db->where("a.kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		  $this->db->where("a.internal_tlhp_rekomendasi_id", $row_rekomendasi->id);
      $this->db->where("a.deleted", 0);
      $pejabat_terkait = $this->db->get()->result();

      $pj       = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($row_rekomendasi->id, 'PJ');
      $kondisi  = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($row_rekomendasi->id, 'KONDISI');
      $kriteria = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($row_rekomendasi->id, 'KRITERIA');
      $sebab    = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($row_rekomendasi->id, 'SEBAB');
      $akibat   = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($row_rekomendasi->id, 'AKIBAT');

      if($row_rekomendasi->status == 1){
        $status = "Sesuai";
        $background = "#28a745";
      }else if($row_rekomendasi->status == 2){
        $status = "Belum Sesuai";
        $background = "#dc3545";
      }else if($row_rekomendasi->status == 3){
        $status = "Belum Ditindaklanjuti";
        $background = "#808080";
      }else if($row_rekomendasi->status == 4){
        $status = "Tidak Dapat Ditindaklanjuti";
        $background = "#17a2b8";
      }else{
        $status = "Belum Ditindaklanjuti";
        $background = "#808080";
      }

      $tnilai += $row_rekomendasi->nilai * 1;
      ?>
      <tr data-toggle="collapse" data-target="#tr-rekomendasi-<?=$row_rekomendasi->id?>" aria-expanded="false" aria-controls="tr-rekomendasi-<?=$row_rekomendasi->id?>" class="accordion-toggle cpointer">
        <td width="20%"><?=$row_rekomendasi->satker_nama?></td>
        <td width="20%"><?=$row_rekomendasi->judul_temuan?></td>
        <td width="1%" align="center" title="<?=$row_rekomendasi->kelompok_nama?>"><?php if ($row_rekomendasi->kode_kelompok != 0) { echo $row_rekomendasi->kode_kelompok; } else { echo "-"; } ?></td>
        <td width="23%"><?=$row_rekomendasi->rekomendasi_deskripsi?></td>
        <td width="10%" align="right"><?=rupiah($row_rekomendasi->nilai)?></td>
        <td width="1%" align="center"><b><?=rupiah($jumlah_tl->jumlah)?></b><br><a class="btn bg-gradient-warning btn-xs detail-tindaklanjut" id="<?=$row_rekomendasi->id?>" title="Tindak Lanjut Satker"><i class="fa fa-search"></i></a></td>
        <td align="center" class="fcwhite fw800" style="background: <?=$background?>;">
          <?=$status?>
        </td>
        <td align="center" width="8%">
          <?php
          if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
          {
            ?>
            <button type="button" class="btn btn-tool btn-xs btn-success bypass-rekomendasi" id="<?=$row_rekomendasi->id?>" title="By Pass Data Rekomendasi"><i class="fa fa-key"></i></button>
            <button type="button" class="btn btn-tool btn-xs btn-info mapping-rekam-jejak" id="<?=$row_rekomendasi->internal_tlhp_id?>:<?=$row_rekomendasi->internal_tlhp_temuan_id?>:<?=$row_rekomendasi->id?>" title="Mapping Rekam Jejak"><i class="fa fa-exchange"></i></button>
            <button type="button" class="btn btn-tool btn-xs btn-primary edit-rekomendasi" id="<?=$row_rekomendasi->id?>" title="Ubah Data Rekomendasi"><i class="fa fa-pencil"></i></button>
            <button type="button" class="btn btn-tool btn-xs btn-danger delete-rekomendasi" id="<?=$row_rekomendasi->id?>" title="Hapus Data Rekomendasi"><i class="fa fa-trash"></i></button>
            <?php
          }
          else
          {
            if ($this->auth->user_id() == 226)
            {
              ?>
              <button type="button" class="btn btn-tool btn-xs btn-primary edit-rekomendasi" id="<?=$row_rekomendasi->id?>" title="Ubah Data Rekomendasi"><i class="fa fa-pencil"></i></button>
              <?php
            }
            else
            {
              echo "-";
            }
          }
          ?>
        </td>
      </tr>
      <tr>
        <td class="hiddenRow" colspan="8">
          <div class="accordian-body collapse" id="tr-rekomendasi-<?=$row_rekomendasi->id?>" data-parent="#datatable-rekomendasi">
            <table class="table table-bordered table-sm fs14 ffRoboto mb-0">
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Pejabat Terkait</td>
              </tr>
              <?php
              if ($pejabat_terkait) {
                $no = 1;
                foreach ($pejabat_terkait as $row) {
                  ?>
                  <tr>
                    <td align="center" width="1%"><?=$no++?>.</td>
                    <td width="15%">
                      <b><?=$row->kategori?></b>
                    </td>
                    <td width="25%">
                      <?=$row->nama?>
                      <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                    </td>
                    <td width="15%">
                      <?php
                      if ($row->file_pendukung != null) {
                        ?>
                        <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row->file_pendukung?>" target="_blank"><i class="fa fa-file-pdf-o mr-1"></i><?=$row->nomor_sk?></a>
                        <?php
                      } else {
                        echo '-';
                      }
                      ?>
                    </td>
                  </tr>
                  <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Pejabat terkait belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Penanggung Jawab</td>
              </tr>
              <?php
              if ($pj) {
                $no = 1;
                foreach ($pj as $row) {
                  ?>
                  <tr>
                    <td align="center" width="1%"><?=$no++?>.</td>
                    <td colspan="3">
                      <?=$row->nama?>
                      <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                      <?php 
                      if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
                        echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
                      } else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
                        echo ' ('.tanggal2($row->tanggal_awal).')'; 
                      } else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
                        echo ' ('.tanggal2($row->tanggal_akhir).')'; 
                      }
                      ?>
                    </td>
                  </tr>
                  <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Penanggung jawab belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Kondisi</td>
              </tr>
              <?php
              if ($kondisi) {
                $no = 1;
                $internal_tlhp_kksa_id = '';
                foreach ($kondisi as $row) {
                  if ($internal_tlhp_kksa_id != $row->internal_tlhp_kksa_id) {
                    ?>
                    <tr>
                      <td align="center" width="1%"><?=$no++?>.</td>
                      <td colspan="3"><?=$row->deskripsi?></td>
                    </tr>
                    <?php
                  }

                  if ($row->nama != '') {
                    ?>
                    <tr>
                      <td align="center" width="1%"></td>
                      <td width="15%" colspan="2">
                        <?=$row->nama?>
                        <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                        <?php 
                        if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
                          echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
                        } else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
                          echo ' ('.tanggal2($row->tanggal_awal).')'; 
                        } else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
                          echo ' ('.tanggal2($row->tanggal_akhir).')'; 
                        }
                        ?>
                      </td>
                      <td>
                        <u>Keterangan</u> : <i><?=$row->keterangan?></i>
                      </td>
                    </tr>
                    <?php
                  }
                  $internal_tlhp_kksa_id = $row->internal_tlhp_kksa_id;
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Kondisi belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Kriteria</td>
              </tr>
              <?php
              if ($kriteria) {
                $no = 1;
                $internal_tlhp_kksa_id = '';
                foreach ($kriteria as $row) {
                  if ($internal_tlhp_kksa_id != $row->internal_tlhp_kksa_id) {
                    ?>
                    <tr>
                      <td align="center" width="1%"><?=$no++?>.</td>
                      <td colspan="3"><?=$row->deskripsi?></td>
                    </tr>
                    <?php
                  }

                  if ($row->nama != '') {
                    ?>
                    <tr>
                      <td align="center" width="1%"></td>
                      <td width="15%" colspan="2">
                        <?=$row->nama?>
                        <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                        <?php 
                        if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
                          echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
                        } else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
                          echo ' ('.tanggal2($row->tanggal_awal).')'; 
                        } else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
                          echo ' ('.tanggal2($row->tanggal_akhir).')'; 
                        }
                        ?>
                      </td>
                      <td>
                        <u>Keterangan</u> : <i><?=$row->keterangan?></i>
                      </td>
                    </tr>
                    <?php
                  }
                  $internal_tlhp_kksa_id = $row->internal_tlhp_kksa_id;
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Kriteria belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Sebab</td>
              </tr>
              <?php
              if ($sebab) {
                $no = 1;
                $internal_tlhp_kksa_id = '';
                foreach ($sebab as $row) {
                  if ($internal_tlhp_kksa_id != $row->internal_tlhp_kksa_id) {
                    ?>
                    <tr>
                      <td align="center" width="1%"><?=$no++?>.</td>
                      <td colspan="3"><?=$row->deskripsi?></td>
                    </tr>
                    <?php
                  }

                  if ($row->nama != '') {
                    ?>
                    <tr>
                      <td align="center" width="1%"></td>
                      <td width="15%" colspan="2">
                        <?=$row->nama?>
                        <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                        <?php 
                        if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
                          echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
                        } else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
                          echo ' ('.tanggal2($row->tanggal_awal).')'; 
                        } else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
                          echo ' ('.tanggal2($row->tanggal_akhir).')'; 
                        }
                        ?>
                      </td>
                      <td>
                        <u>Keterangan</u> : <i><?=$row->keterangan?></i>
                      </td>
                    </tr>
                    <?php
                  }
                  $internal_tlhp_kksa_id = $row->internal_tlhp_kksa_id;
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Sebab belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="4"><i class="fa fa-angle-double-right"></i> Akibat</td>
              </tr>
              <?php
              if ($akibat) {
                $no = 1;
                $internal_tlhp_kksa_id = '';
                foreach ($akibat as $row) {
                  if ($internal_tlhp_kksa_id != $row->internal_tlhp_kksa_id) {
                    ?>
                    <tr>
                      <td align="center" width="1%"><?=$no++?>.</td>
                      <td colspan="3"><?=$row->deskripsi?></td>
                    </tr>
                    <?php
                  }

                  if ($row->nama != '') {
                    ?>
                    <tr>
                      <td align="center" width="1%"></td>
                      <td width="15%" colspan="2">
                        <?=$row->nama?>
                        <?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
                        <?php 
                        if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
                          echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
                        } else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
                          echo ' ('.tanggal2($row->tanggal_awal).')'; 
                        } else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
                          echo ' ('.tanggal2($row->tanggal_akhir).')'; 
                        }
                        ?>
                      </td>
                      <td>
                        <u>Keterangan</u> : <i><?=$row->keterangan?></i>
                      </td>
                    </tr>
                    <?php
                  }
                  $internal_tlhp_kksa_id = $row->internal_tlhp_kksa_id;
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" align="center">
                    <i class="fa fa-info-circle"></i> Akibat belum tersedia
                  </td>
                </tr>
                <?php
              }
              ?>
            </table>
          </div>
        </td>
        <td class="dnone"></td>
        <td class="dnone"></td>
        <td class="dnone"></td>
        <td class="dnone"></td>
        <td class="dnone"></td>
        <td class="dnone"></td>
        <td class="dnone"></td>
      </tr>
      <?php
    }
    ?>
  </tbody>
  <tfoot>
    <tr class="fw800">
      <td colspan="4" align="center">Total</td>
      <td align="right"><?=rupiah($tnilai)?></td>
      <td colspan="2">&nbsp;</td>
    </tr>
  </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
    $("#datatable-rekomendasi").dataTable({
     "dom": '<"dt-buttons"Bfli>rtp',
     "pageLength": 50,
     "responsive": false,
     "autoWidth": false,
     "fixedHeader": false,
     "paging": true,
     "aaSorting": [],
     "ordering": false,
     "info": true,
     "buttons": [
       'colvis',
       'copyHtml5',
       ],
   });
  });
</script>
