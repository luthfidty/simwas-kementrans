<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
            $this->db->select("COUNT(*) as jumlah");
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id",$row->internal_id);
			$this->db->where("deleted",0);
			$this->db->group_by("internal_id");
			$auditor = $this->db->get()->row();

            $lokasi                   = $this->spj_model->get_lokasi_penugasan($row->internal_id);
            $detail_pelaksana 		  = $this->spj_panjer_model->get_spj_pelaksana_panjer($row->id);
            $detail_pelaksana_waiting = $this->spj_panjer_model->get_spj_pelaksana_panjer_waiting($row->internal_id);

			if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

            if ($row->kategori == 1) {
                $start_date = $row->start_date;
                $end_date   = $row->end_date;
            } else {
                $start_date = date('Y-m-d', strtotime($row->creater_on));
                $end_date   = date('Y-m-d', strtotime($row->creater_on));
            }
			
            $tanggal_pelaksanaan = tanggal6($start_date, $end_date);

            $total_spj          = $this->spj_panjer_model->sum_biaya_spj($row->id, 'ALL', 'ALL', 'ALL', 'ALL');
            $verifikasi_all 	= COUNT($this->spj_panjer_model->cek_verifikasi_panjer($row->id, 'ALL', 'ALL'));
		    $verifikasi_pending	= COUNT($this->spj_panjer_model->cek_verifikasi_panjer($row->id, 'ALL', '0'));
			if ($verifikasi_pending > 0)
			{
				if ($verifikasi_all == $verifikasi_pending)
				{
					$status_verifikasi = '<span><i class="fa fa-warning fcred"></i> Belum Verifikasi</span>';
				}
				else
				{
					$status_verifikasi = '<span><i class="fa fa-info-circle fcorange"></i> Sudah Verifikasi Sebagian</span>';
				}
			}
			else
			{
				$status_verifikasi = '<span><i class="fa fa-check-circle fcgreen"></i> Sudah Verifikasi</span>';
			}

            if ($row->status == 1) {
				$status_spj    = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			} else if ($row->status == 7) {
				$status_spj    = '<i class="fa fa-times-circle fw800 mr-1"></i> Dikembalikan Bendahara';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			} else {
				$status_spj    = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_bg = 'aliceblue';
				$status_spj_cl = 'darkslateblue';
				$label_btn     = 'Verifikasi';
				$color_btn     = '#0069d9';
			}
            ?>
            <div class="card width-available box-border">
                <div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>" style="background-image: url('<?=base_url()?>/uploads/icon/bgcard-content-spj.png');background-repeat: no-repeat;background-size: cover;">
                    <div class="row m-0">
                        <div class="col-sm-12">
                            <button class="btn btn-link collapsed width-available pd0 fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$row->id?>" style="text-align: left;">
                                <?php
                                if ($row->kategori == 1) {
                                    ?>
                                    <span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
                                    <span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$row->tipe_pengawasan?></span>
                                    <span class="ribbon-third"><?=$row->nomor_st?></span>
                                    <?php
                                } else {
                                    ?>
                                    <span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->nomor_pengajuan?></span>
                                    <?php
                                }
                                ?>
                                <span class="ribbon-right"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></span>
                                <div class="row mt-2" style="display: block;">
                                    <div class="col-sm-12">
                                        <span class="fcgrey fw400"><?=$row->uraian?></span>
                                    </div>
                                </div>
                            </button>
                            <div class="row">
                                <div class="col-sm-12 fs12">
                                    <div class="fs12 mb-2 mt-2">
                                        <span class="mr-3 fcgrey fw400"><i class="fa fa-square fcgreen mr-1"></i> Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana))?></b></span>
                                        <span class="mr-3 fcgrey fw400"><i class="fa fa-square fcorange mr-1"></i> Waitting : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_waiting) + COUNT($detail_pelaksana_waiting2))?></b></span>
                                    </div>
								</div>
                                <div class="col-sm-12 fs12">
                                    <div class="ribbon-bottom" style="background:<?=$status_spj_bg?>;color: <?=$status_spj_cl?>;">
                                        <span class="fw800"><?=$status_spj?></span>
                                    </div>
									<div class="ribbon-bottom">
										<span class="fw800 fcdarkblue"><?=$status_verifikasi?></span>
									</div>
								</div>
                                <div class="col-sm-12 fs12">
                                    <?php
                                    if ($row->kategori == 1) {
                                        ?>
                                        <div class="ribbon-bottom">
                                            <span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->nomor_pengajuan?></b></span>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="ribbon-bottom">
                                        <span><i class="fa fa-money fcred"></i> <b class="fcdarkblue"><?=$row->jenis_belanja?></b></span>
                                    </div>
                                    <?php
                                    if ($row->kategori == 1) {
                                        ?>
                                        <div class="ribbon-bottom">
                                            <?php
                                            if ($lokasi)
                                            {
                                                echo '<span>';
                                                echo '<i class="ion-android-pin fcred"></i>';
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
                                                echo '</span>';
                                                echo '<span class="ml-1 mr-1"> | </span>';
                                            }
                                            else
                                            {
                                                if ($row->provinsi != '')
                                                {
                                                    echo '<span>';
                                                    echo '<i class="ion-android-pin fcred"></i>';
                                                    echo '<b class="fcdarkblue">'.$row->provinsi.', '.$row->lokasi.'</b>';
                                                    echo '</span>';
                                                    echo '<span class="ml-1 mr-1"> | </span>';
                                                }
                                            }
                                            ?>
                                            <span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->sub_tipe_pengawasan?></b></span>
                                            <span class="ml-1 mr-1"> | </span>
                                            <span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
                                    <div class="card px-2 pt-1 mb-0" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: #d4eeb7;">
										<span class="fcgreen fw800 fs14 float-left mr-1">Total Biaya : </span> <span class="fcgreen fw800 fs14 float-right"><?=rupiah($total_spj->sub_total)?></span>
									</div>
                                    <a class="btn btn-secondary ml-2 btn-sm fw800 detail-panjer px-5" type="button" value="detail" name="detail" id="<?=$row->id?>" style="border-color: #f96d01;background: #f96d01;color: white;float: right;">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div id="collapse-kegiatan-<?=$row->id?>" class="collapse" aria-labelledby="heading-kegiatan-<?=$row->id?>" data-parent="#kegiatan-content">
                    <div class="card-body">
                        <img id="loading-kegiatan-<?=$row->id?>" src="<?php echo base_url(); ?>loading.gif" style="display: ;">
                        <h4>Halo ...</h4>
                        <div id="content-detail-<?=$row->id?>"></div>
                    </div>
                </div> -->
            </div>
            <?php
		}
		?>
	</div>
	<?php
}
else
{
	?>
	<div class="col-12 bg-white mb-2" style="text-align-last:center;">
		<img src="<?php echo base_url(); ?>uploads/icon/no_available.jpg" class="user-image" style="width: 60%;">
	</div>
	<?php
}
?>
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

	var $search = $('.search-data').keyup( debounce( function() {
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
