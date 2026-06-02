<?php
if ($satuan_kerja)
{
  foreach ($satuan_kerja as $row_satker)
  {
    $this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_lampiran");
    $this->db->where("deleted", 0);
    $this->db->where("kategori", "LAMPIRAN SATKER");
		$this->db->where("kode", $row_satker->id);
		$lampiran_satker = $this->db->get()->result();
    ?>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header py-2">
          <h3 class="card-title fw800 fs14" style="display:contents;">
            <i class="fa fa-building-o"></i> <?=$row_satker->satker_nama?>
            <center class="mt-1">
              <span title="Tampilkan Rinci" data-toggle="collapse" data-target="#tr-<?=$row_satker->id?>" aria-expanded="false" aria-controls="tr-<?=$row_satker->id?>" class="accordion-toggle cpointer btn btn-tool btn-xs btn-primary">Show More <i class="fa fa-angle-down"></i></span>
              <?php
              if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
              {
                ?>
                <button type="button" class="btn btn-tool btn-xs btn-primary edit-satker" id="<?=$row_satker->id?>" title="Ubah Data Satker"><i class="fa fa-pencil"></i></button>
                <button type="button" class="btn btn-tool btn-xs btn-danger delete-satker" id="<?=$row_satker->id?>" title="Hapus Data Satker"><i class="fa fa-trash"></i></button>
                <?php
              }
              ?>
            </center>
          </h3>
        </div>
        <div class="card-body p-0">
          <table class="table table-bordered table-sm mb-0">
            <tr>
              <td width="35%">Pimpinan</td>
              <td><?php if (trim($row_satker->pimpinan) != '') { echo $row_satker->pimpinan; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
            </tr>
            <tr>
              <td>KPA</td>
              <td><?php if (trim($row_satker->kpa) != '') { echo $row_satker->kpa; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
            </tr>
            <tr>
              <td>PPK</td>
              <td><?php if (trim($row_satker->ppk) != '') { echo $row_satker->ppk; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
            </tr>
            <tr>
              <td class="hiddenRow" colspan="2">
                <div class="accordian-body collapse" id="tr-<?=$row_satker->id?>">
                  <table class="table table-bordered table-sm mb-0">
                    <tr>
                      <td width="35%">Panitia Pengadaan</td>
                      <td><?php if (trim($row_satker->panitia_pengadaan) != '') { echo $row_satker->panitia_pengadaan; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
                    </tr>
                    <tr>
                      <td>Pejabat Pengadaan</td>
                      <td><?php if (trim($row_satker->pejabat_pengadaan) != '') { echo $row_satker->pejabat_pengadaan; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
                    </tr>
                    <tr>
                      <td>Penerima Pekerjaan</td>
                      <td><?php if (trim($row_satker->tim_penerima_pekerjaan) != '') { echo $row_satker->tim_penerima_pekerjaan; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
                    </tr>
                    <tr>
                      <td>Pengelolaan BMN</td>
                      <td><?php if (trim($row_satker->pengelolaan_bmn) != '') { echo $row_satker->pengelolaan_bmn; } else { echo "<i class='fcgrey'>Belum di isi</i>"; } ?></td>
                    </tr>
                    <tr style="background: aliceblue;">
                      <td colspan="2" align="center">Lampiran Pendukung</td>
                    </tr>
                    <?php
                    if ($lampiran_satker)
                    {
                      foreach ($lampiran_satker as $row)
                      {
                        ?>
                        <tr>
                          <td colspan="2"><i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row->file_pendukung?></a></td>
                        </tr>
                        <?php
                      }
                    }
                    else
                    {
                      ?>
                      <tr>
                        <td colspan="2" align="center"><i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span></td>
                      </tr>
                      <?php
                    }
                    ?>
                  </table>
                </div>
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>
    <?php
  }
}
else
{
  ?>
  <div class="col-sm-12">
    <center>
      <button type="button" class="btn btn-sm btn-warning manage-satker mb-3"><i class="fa fa-warning"></i> Tambahkan satuan kerja di sini</button>
    </center>
  </div>
  <?php
}
?>
