<table class="table table-bordered table-hover table-sm" id="datatable-temuan">
  <thead class="fcwhite" style="background: #00679e;">
    <tr class="fw800">
      <td align="center" class="tvalign" colspan="8">Temuan</td>
      <td align="center" class="tvalign" rowspan="2">Aksi</td>
    </tr>
    <tr class="fw800">
      <td align="center" class="tvalign">No</td>
      <td align="center" class="tvalign" colspan="3">Kode</td>
      <td align="center" class="tvalign">Judul</td>
      <td align="center" class="tvalign">Nilai</td>
      <td align="center" class="tvalign">Jumlah Rek.</td>
      <td align="center" class="tvalign">Status</td>
    </tr>
  </thead>
  <tbody>
    <?php
    $tnilai = 0;
    foreach ($temuan as $row_temuan) {
      $this->db->select("COUNT(*) as jumlah");
      $this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
      $this->db->where("internal_tlhp_temuan_id", $row_temuan->id);
      $this->db->where("deleted", 0);
      $jumlah_rek = $this->db->get()->row();

      $kondisi  = $this->audit_internal_tlhp_model->get_temuan_kksa_list($id, $row_temuan->id, 'KONDISI');
      $kriteria = $this->audit_internal_tlhp_model->get_temuan_kksa_list($id, $row_temuan->id, 'KRITERIA');
      $sebab    = $this->audit_internal_tlhp_model->get_temuan_kksa_list($id, $row_temuan->id, 'SEBAB');
      $akibat   = $this->audit_internal_tlhp_model->get_temuan_kksa_list($id, $row_temuan->id, 'AKIBAT');

      if ($row_temuan->status == 1) {
        $status = "Sesuai";
        $background = "#28a745";
      } else if ($row_temuan->status == 2) {
        $status = "Belum Sesuai";
        $background = "#dc3545";
      } else if ($row_temuan->status == 3) {
        $status = "Belum Ditindaklanjuti";
        $background = "#808080";
      } else if ($row_temuan->status == 4) {
        $status = "Tidak Dapat Ditindaklanjuti";
        $background = "#17a2b8";
      } else {
        $status = "Belum Ditindaklanjuti";
        $background = "#808080";
      }

      $tnilai += $row_temuan->nilai * 1;
    ?>
      <tr data-toggle="collapse" data-target="#tr-temuan-<?= $row_temuan->id ?>" aria-expanded="false" aria-controls="tr-temuan-<?= $row_temuan->id ?>" class="accordion-toggle cpointer">
        <td width="1%" align="center"><?= $row_temuan->nomor ?></td>
        <td align="center" width="1%" title="<?= $row_temuan->kelompok_nama ?>">
          <?php if ($row_temuan->kode_kelompok != 0) {
            echo $row_temuan->kode_kelompok;
          } else {
            echo "-";
          } ?>
        </td>
        <td align="center" width="1%" title="<?= $row_temuan->kelompok_sub_nama ?>">
          <?php if ($row_temuan->kode_kelompok_sub != 0) {
            echo $row_temuan->kode_kelompok_sub;
          } else {
            echo "-";
          } ?>
        </td>
        <td align="center" width="1%" title="<?= $row_temuan->kelompok_jenis_nama ?>">
          <?php if ($row_temuan->kode_kelompok_sub_jenis != 0) {
            echo $row_temuan->kode_kelompok_sub_jenis;
          } else {
            echo "-";
          } ?>
        </td>
        <td width="70%"><?= $row_temuan->judul ?></td>
        <td width="10%" align="right"><?= rupiah($row_temuan->nilai) ?></td>
        <td width="1%" align="center"><b><?= rupiah($jumlah_rek->jumlah) ?></b><br><a class="btn bg-gradient-warning btn-xs detail-rekomendasi" id="<?= $row_temuan->id ?>" title="Rekomendasi Satker"><i class="fa fa-search"></i></a></td>
        <td align="center" class="fcwhite fw800" style="background: <?= $background ?>;">
          <?= $status ?>
        </td>
        <td align="center" width="8%">
          <?php
          if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
          ?>
            <button type="button" class="btn btn-tool btn-xs btn-primary edit-temuan" id="<?= $row_temuan->id ?>" title="Ubah Data Temuan"><i class="fa fa-pencil"></i></button>
            <button type="button" class="btn btn-tool btn-xs btn-danger delete-temuan" id="<?= $row_temuan->id ?>" title="Hapus Data Temuan"><i class="fa fa-trash"></i></button>
            <?php
          } else {
            if ($this->auth->user_id() == 226) {
            ?>
              <button type="button" class="btn btn-tool btn-xs btn-primary edit-temuan" id="<?= $row_temuan->id ?>" title="Ubah Data Temuan"><i class="fa fa-pencil"></i></button>
          <?php
            } else {
              echo "-";
            }
          }
          ?>
        </td>
      </tr>
      <tr>
        <td class="hiddenRow" colspan="9">
          <div class="accordian-body collapse" id="tr-temuan-<?= $row_temuan->id ?>" data-parent="#datatable-temuan">
            <table class="table table-bordered table-sm mb-0">
              <tr>
                <td>
                  <?php if ($row_temuan->kode_kelompok != 0) { ?>
                    <b>Kelompok Temuan :</b>
                    <br>
                    <span class="badge badge-default fs14 mb-1" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok ?> - <?= $row_temuan->kelompok_nama ?></span>
                  <?php } ?>
                  <?php if ($row_temuan->kode_kelompok_sub != 0) { ?>
                    <br>
                    <span class="badge badge-default fs14 mb-1" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok_sub ?> - <?= $row_temuan->kelompok_sub_nama ?></span>
                  <?php } ?>
                  <?php if ($row_temuan->kode_kelompok_sub_jenis != 0) { ?>
                    <br>
                    <span class="badge badge-default fs14" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok_sub_jenis ?> - <?= $row_temuan->kelompok_jenis_nama ?></span>
                    <br>
                  <?php } ?>
                  <!-- <b>Kondisi :</b>
                  <br>
                  <?php if (trim($row_temuan->kondisi) != '') {
                    echo $row_temuan->kondisi;
                  } else {
                    echo '-';
                  } ?>
                  <br>
                  <b>Kriteria :</b>
                  <br>
                  <?php if (trim($row_temuan->kriteria) != '') {
                    echo $row_temuan->kriteria;
                  } else {
                    echo '-';
                  } ?>
                  <br>
                  <b>Sebab :</b>
                  <br>
                  <?php if (trim($row_temuan->sebab) != '') {
                    echo $row_temuan->sebab;
                  } else {
                    echo '-';
                  } ?>
                  <br>
                  <b>Akibat :</b>
                  <br>
                  <?php if (trim($row_temuan->akibat) != '') {
                    echo $row_temuan->akibat;
                  } else {
                    echo '-';
                  } ?> -->
                </td>
              </tr>
            </table>
            <table class="table table-bordered table-sm fs14 ffRoboto mb-0">
              <tr style="background:#f2f2f2;">
                <td colspan="2"><i class="fa fa-angle-double-right"></i> Kondisi</td>
              </tr>
              <?php
              if ($kondisi) {
                $no = 1;
                foreach ($kondisi as $row) {
              ?>
                  <tr>
                    <td align="center" width="1%"><?= $no++ ?>.</td>
                    <td><?= $row->deskripsi ?></td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="2" align="center">
                    <i class="fa fa-info-circle"></i> Kondisi belum tersedia
                  </td>
                </tr>
              <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="2"><i class="fa fa-angle-double-right"></i> Kriteria</td>
              </tr>
              <?php
              if ($kriteria) {
                $no = 1;
                foreach ($kriteria as $row) {
              ?>
                  <tr>
                    <td align="center" width="1%"><?= $no++ ?>.</td>
                    <td><?= $row->deskripsi ?></td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="2" align="center">
                    <i class="fa fa-info-circle"></i> Kriteria belum tersedia
                  </td>
                </tr>
              <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="2"><i class="fa fa-angle-double-right"></i> Sebab</td>
              </tr>
              <?php
              if ($sebab) {
                $no = 1;
                foreach ($sebab as $row) {
              ?>
                  <tr>
                    <td align="center" width="1%"><?= $no++ ?>.</td>
                    <td><?= $row->deskripsi ?></td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="2" align="center">
                    <i class="fa fa-info-circle"></i> Sebab belum tersedia
                  </td>
                </tr>
              <?php
              }
              ?>
              <tr style="background:#f2f2f2;">
                <td colspan="2"><i class="fa fa-angle-double-right"></i> Akibat</td>
              </tr>
              <?php
              if ($akibat) {
                $no = 1;
                foreach ($akibat as $row) {
              ?>
                  <tr>
                    <td align="center" width="1%"><?= $no++ ?>.</td>
                    <td><?= $row->deskripsi ?></td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="2" align="center">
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
        <td class="dnone"></td>
      </tr>
    <?php
    }
    ?>
  </tbody>
  <tfoot>
    <tr class="fw800">
      <td colspan="5" align="center">Total</td>
      <td align="right"><?= rupiah($tnilai) ?></td>
      <td colspan="3">&nbsp;</td>
    </tr>
  </tfoot>
</table>
<script type="text/javascript">
  $(document).ready(function() {
    $("#datatable-temuan").dataTable({
      "dom": '<"dt-buttons"Bfli>rtp',
      "responsive": false,
      "autoWidth": false,
      "fixedHeader": false,
      "paging": true,
      "aaSorting": [],
      "ordering": false,
      "info": false,
      "buttons": [
        'colvis',
        'copyHtml5',
      ],
    });
  });
</script>