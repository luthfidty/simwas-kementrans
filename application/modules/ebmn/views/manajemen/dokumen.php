<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs" style="border-bottom: 2px solid #dee2e6;">
            <li class="nav-item">
                <a class="nav-link <?= ($tabs == 'peminjaman' || empty($tabs)) ? 'active fw800' : '' ?>" href="<?=site_url('ebmn/manajemen/dokumen?tabs=peminjaman')?>" <?= ($tabs == 'peminjaman' || empty($tabs)) ? 'style="border-top: 3px solid #f96d01; color: #001f3f;"' : 'style="color: #6c757d;"' ?>>
                    <i class="fa fa-file-text-o mr-1"></i> Data Peminjaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($tabs == 'pengembalian') ? 'active fw800' : '' ?>" href="<?=site_url('ebmn/manajemen/dokumen?tabs=pengembalian')?>" <?= ($tabs == 'pengembalian') ? 'style="border-top: 3px solid #f96d01; color: #001f3f;"' : 'style="color: #6c757d;"' ?>>
                    <i class="fa fa-folder-open-o mr-1"></i> Data Pengembalian
                </a>
            </li>
        </ul>

        <div class="card card-shadow-none mb-1 mt-2" style="overflow:auto;">
            <div class="card-body p-0">
                <table class="table table-sm m-0">
                    <thead style="background: aliceblue;">
                        <tr>
                            <th width="15%" class="tvalign py-3">Nama Peminjam</th>
                            <th width="8%" class="tvalign py-3 text-center">Gambar</th>
                            <th width="15%" class="tvalign py-3">Kode Barang</th>
                            <th width="8%" class="tvalign py-3">NUP</th>
                            <th width="20%" class="tvalign py-3">Nama Barang</th>
                            <th width="15%" class="tvalign py-3">Tanggal Pinjam</th>
                            <?php if($tabs == 'pengembalian'): ?>
                                <th width="15%" class="tvalign py-3">Tanggal Kembali</th>
                            <?php endif; ?>
                            <th width="15%" class="tvalign py-3 text-center">Dokumen Scan (PDF)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Cek tab mana yang sedang aktif untuk me-looping data
                        $data_loop = ($tabs == 'pengembalian') ? $result_pengembalian : $result_peminjaman;
                        
                        if ($data_loop) 
                        {
                            foreach ($data_loop as $row) 
                            {
                                $aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
                                $aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
                                ?>
                                <tr class="tr-border-hover">
                                    <td class="tvalign tborder"><?=$row->nama_peminjam?></td>
                                    <td class="tvalign tborder" align="center">
                                        <?php if ($aset_image) { ?>
                                            <img class="pic-1 img-circle-sm" style="width:40px;" src="<?=base_url('uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung)?>">
                                        <?php } else { ?>
                                            <img class="pic-1 img-circle-sm" style="width:40px;" src="<?=base_url('uploads/icon/noimage placeholder.png')?>">
                                        <?php } ?>
                                    </td>
                                    <td class="tvalign tborder"><?=$aset->kode_barang?></td>
                                    <td class="tvalign tborder"><?=$aset->nup?></td>
                                    <td class="tvalign tborder fw800"><?=$aset->nama_barang?></td>
                                    <td class="tvalign tborder"><?=tanggal($row->tanggal_peminjaman)?></td>
                                    
                                    <?php if($tabs == 'pengembalian'): ?>
                                        <td class="tvalign tborder"><?=isset($row->tanggal_kembali) ? tanggal($row->tanggal_kembali) : '-'?></td>
                                    <?php endif; ?>

                                    <td class="tvalign tborder" align="center">
                                        <?php if($tabs == 'peminjaman' && !empty($row->file_scan_surat)): ?>
                                            <a href="<?=base_url('uploads/lampiran/ebmn/scan/'.$row->file_scan_surat)?>" target="_blank" class="btn btn-success btn-sm" title="Lihat TTD Basah Peminjaman">
                                                <i class="fa fa-eye"></i> View PDF
                                            </a>
                                        <?php elseif($tabs == 'pengembalian' && !empty($row->file_scan_pengembalian)): ?>
                                            <a href="<?=base_url('uploads/lampiran/ebmn/scan/'.$row->file_scan_pengembalian)?>" target="_blank" class="btn btn-success btn-sm" title="Lihat TTD Basah Pengembalian">
                                                <i class="fa fa-eye"></i> View PDF
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } 
                        else 
                        {
                            $colspan = ($tabs == 'pengembalian') ? 7 : 6;
                            ?>
                            <tr>
                                <td colspan="<?=$colspan?>" align="center"><h5 class="fs14 p-4 m-0 fcred no_availaible"><i class="fa fa-folder-open-o mr-1"></i> Belum ada arsip dokumen yang diupload.</h5></td>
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