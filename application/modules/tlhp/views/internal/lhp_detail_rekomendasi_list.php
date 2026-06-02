<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
        <div class="form-group row mb-0">
          <div class="col-sm-12">
            <table class="table table-bordered table-sm mb-0">
							<thead class="fcwhite" style="background: #00679e;">
						    <tr class="fw800">
						      <td align="center" class="tvalign" rowspan="2">Satuan Kerja</td>
						      <td align="center" class="tvalign" rowspan="2">Judul Temuan</td>
						      <td align="center" class="tvalign" colspan="5">Rekomendasi</td>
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
                  <tr class="cpointer">
                    <td width="25%"><?=$row_rekomendasi->satker_nama?></td>
                    <td width="25%"><?=$row_rekomendasi->judul_temuan?></td>
										<td width="1%" align="center" title="<?=$row_rekomendasi->kelompok_nama?>"><?php if ($row_rekomendasi->kode_kelompok != 0) { echo $row_rekomendasi->kode_kelompok; } else { echo "-"; } ?></td>
                    <td width="25%"><?=$row_rekomendasi->rekomendasi_deskripsi?></td>
                    <td width="10%" align="right"><?=rupiah($row_rekomendasi->nilai)?></td>
                    <td width="1%" align="center"><b><?=rupiah($jumlah_tl->jumlah)?></b><br><a class="btn bg-gradient-warning btn-xs detail-tindaklanjut" id="<?=$row_rekomendasi->id?>" title="Tindak Lanjut Satker"><i class="fa fa-search"></i></a></td>
                    <td align="center" class="fcwhite fw800" style="background: <?=$background?>;">
                      <?=$status?>
                    </td>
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
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-12">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
    $("#form_modal").modal({
      show:true,
      backdrop:'static'
    });
	});
</script>
