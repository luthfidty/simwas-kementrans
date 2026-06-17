<div class="card card-shadow-none mb-1" style="overflow:auto;">
    <div class="card-body p-0">
        <div class="row">
            <div class="col-sm-12">
                <table class="table table-sm m-0">
                    <thead>
                        <tr>
                            <th width="10%" class="tvalign py-4">Gambar</th>
                            <th width="12%" class="tvalign py-4">Kode</th>
                            <th width="5%" class="tvalign py-4">NUP</th>
                            <th width="15%" class="tvalign py-4">Nama</th>
                            <th width="20%" class="tvalign py-4">Merk</th>
                            <th width="10%" class="tvalign py-4">Status</th>
                            <th width="8%" class="tvalign py-4">Kondisi</th>
                            <th width="10%" class="tvalign py-4">Tgl Pinjam</th>
                            <th width="10%" class="tvalign py-4">Tgl Kembali</th>
                            <th width="5%" class="tvalign py-4">Surat Peminjaman</th>
                            <th width="10%" class="tvalign py-4">Surat Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result) 
                        {
                            foreach ($result as $row) 
                            {
                                if ($row->tanggal_kembali == null) 
                                {
                                    $tanggal_kembali = '-';
                                }
                                else
                                {
                                    $tanggal_kembali = tanggal($row->tanggal_kembali);
                                }

                                $status     = Modules::run('ebmn/ebmn/get_status', $row->pengajuan_status_pengembalian);
                                $aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
                                $aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
                                ?>
                                <tr class="tr-border-hover">
                                    <td class="tvalign tborder open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas">
                                        <?php if ($aset_image) { ?>
                                            <img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
                                        <?php } else { ?>
                                            <img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
                                        <?php } ?>
                                    </td>
                                    <td class="tvalign tborder"><?=$aset->kode_barang?></td>
                                    <td class="tvalign tborder"><?=$aset->nup?></td>
                                    <td class="tvalign tborder"><?=$aset->nama_barang?></td>
                                    <td class="tvalign tborder"><?=$aset->merk?></td>
                                    <td class="tvalign tborder"><span class="badge badge-success fs12">Sudah Dikembalikan</span></td>
                                    <td class="tvalign tborder"><?=$row->kondisi?></td>
                                    <td class="tvalign tborder"><?=tanggal($row->tanggal_peminjaman)?></td>
                                    <td class="tvalign tborder"><?=$tanggal_kembali?></td>
                                    
                                    <td class="tvalign tborder" align="center">
                                        <button type="button" class="btn btn-sm btn-default action-print mb-1" title="Cetak Surat Peminjaman" id="<?=$row->kode_pengajuan?>:<?=$row->pengajuan_status?>:<?=$row->nomor?>">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </button>
                                        
                                        <?php if(isset($row->file_scan_surat) && !empty($row->file_scan_surat)): ?>
                                            <a href="<?=base_url('uploads/lampiran/ebmn/scan/'.$row->file_scan_surat)?>" target="_blank" class="btn btn-success btn-sm mb-1" title="Lihat Dokumen TTD Basah Peminjaman">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>

                                    <td class="tvalign tborder" align="center">
                                        <button type="button" class="btn btn-sm btn-default action-print-pengembalian mb-1" title="Cetak Surat Pengembalian" id="<?=$row->kode?>">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </button>
                                        
                                        <button type="button" class="btn btn-primary btn-sm btn-upload-pengembalian mb-1" data-id="<?=$row->id?>" title="Upload Scan TTD Pengembalian">
                                            <i class="fa fa-upload"></i>
                                        </button>

                                        <?php if(isset($row->file_scan_pengembalian) && !empty($row->file_scan_pengembalian)): ?>
                                            <a href="<?=base_url('uploads/lampiran/ebmn/scan/'.$row->file_scan_pengembalian)?>" target="_blank" class="btn btn-success btn-sm mb-1" title="Lihat TTD Basah Pengembalian">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } 
                        else 
                        {
                            ?>
                            <tr>
                                <td colspan="11" align="center"><h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Belum ada proses pengembalian</h5></td>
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

<div class="modal fade" id="modalUploadPengembalian" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <form action="<?=site_url('ebmn/manajemen/upload_scan_pengembalian')?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw800">Upload Surat Pengembalian TTD Basah</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body fs14">
                    <input type="hidden" name="peminjaman_id" id="scan_pengembalian_id">
                    <div class="form-group">
                        <label>Pilih File PDF Dokumen Pengembalian :</label>
                        <input type="file" name="file_scan" class="form-control" accept="application/pdf" required>
                        <small class="text-danger">* Hanya menerima format .PDF, maksimal ukuran 5MB.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm" style="background:#f96d01; border-color:#f96d01;">Upload File</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        // Menampilkan modal saat tombol upload pengembalian diklik
        $('.btn-upload-pengembalian').click(function(){
            var id = $(this).data('id');
            $('#scan_pengembalian_id').val(id);
            $('#modalUploadPengembalian').modal('show');
        });
    });
</script>