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
                                        
                                        <!-- TOMBOL UPLOAD SURAT PEMINJAMAN -->
                                        <button type="button" class="btn btn-primary btn-sm btn-upload-peminjaman mb-1" data-id="<?=$row->peminjaman_id?>" title="Upload Scan TTD Peminjaman">
                                            <i class="fa fa-upload"></i>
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
                                        
                                        <!-- BENAR: Menggunakan peminjaman_id agar nyambung dengan Controller -->
                                        <button type="button" class="btn btn-primary btn-sm btn-upload-pengembalian mb-1" data-id="<?=$row->peminjaman_id?>" title="Upload Scan TTD Pengembalian">
                                            <i class="fa fa-upload"></i>
                                        </button>

                                        <?php if(isset($row->file_scan_pengembalian) && !empty($row->file_scan_pengembalian)): ?>
                                            <a href="<?=base_url('uploads/lampiran/ebmn/scan/'.$row->file_scan_pengembalian)?>" target="_blank" class="btn btn-success btn-sm mb-1" title="Lihat TTD Basah Pengembalian">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                        <!-- CARI KODE TOMBOL EDIT SURAT, LALU UBAH MENJADI SEPERTI INI: -->
                                            <?php
                                            // AMBIL DATA DEFAULT DARI SURAT PEMINJAMAN
                                            $ci =& get_instance();
                                            $default_mengetahui = 0;
                                            $default_jabatan = '';
                                            // $row->peminjaman_id adalah ID peminjaman dari tabel z_bmn_pengembalian
                                            $q_default = $ci->db->query("SELECT mengetahui_pegawai_id, mengetahui_pegawai_jabatan FROM z_bmn_peminjaman WHERE id = '".$row->peminjaman_id."'")->row();
                                            if ($q_default) {
                                                $default_mengetahui = $q_default->mengetahui_pegawai_id;
                                                $default_jabatan = $q_default->mengetahui_pegawai_jabatan;
                                            }
                                            ?>

                                            <button type="button" class="btn btn-info btn-sm btn-edit-surat ml-1" title="Edit Data Surat"
                                                data-id="<?=$row->id?>"
                                                data-nomor="<?=$row->nomor?>"
                                                data-mengetahui="<?=$row->mengetahui_pegawai_id?>"
                                                data-jabatan="<?=$row->mengetahui_pegawai_jabatan?>"
                                                data-default-mengetahui="<?=$default_mengetahui?>"
                                                data-default-jabatan="<?=$default_jabatan?>">
                                                <i class="fa fa-pencil"></i> Surat
                                            </button>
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

<!-- Modal Upload PDF Peminjaman -->
<div class="modal fade" id="modalUploadPeminjaman" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <form action="<?=site_url('ebmn/manajemen/upload_scan_peminjaman_selesai')?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw800">Upload Surat Peminjaman TTD Basah</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body fs14">
                    <input type="hidden" name="peminjaman_id" id="scan_peminjaman_id">
                    <div class="form-group">
                        <label>Pilih File PDF Dokumen Peminjaman :</label>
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

<?php
$query_mengetahui = $this->db->query("SELECT id, nama FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
?>

<div class="modal fade" id="modalEditSurat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?php echo form_open('ebmn/manajemen/update_surat_pengembalian'); ?>
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw800"><i class="fa fa-pencil"></i> Lengkapi Data Surat</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="form-group">
                        <label class="fcprimary fw800">Nomor Surat Pengembalian</label>
                        <input type="text" name="nomor" id="edit_nomor" class="form-control" placeholder="Masukkan nomor surat...">
                    </div>
                    <div class="form-group mt-3">
                        <label class="fcprimary fw800">Pejabat Mengetahui</label>
                        <select name="mengetahui_pegawai_id" id="edit_mengetahui" class="form-control select2" style="width:100%;">
                            <option value="0">== Pilih Pejabat ==</option>
                            <?php foreach($query_mengetahui as $m): ?>
                                <option value="<?=$m->id?>"><?=$m->nama?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label class="fcprimary fw800">Jabatan Pejabat TTD</label>
                        <input type="text" name="mengetahui_pegawai_jabatan" id="edit_jabatan" class="form-control" placeholder="Masukkan jabatan...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm fw800" data-dismiss="modal">Batal</button>
                    <button type="submit" name="submit" value="submit" class="btn btn-info btn-sm fw800"><i class="fa fa-save"></i> Simpan Surat</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function(){
    $('.select2').select2({ dropdownParent: $('#modalEditSurat') });

    // Saat tombol edit diklik
    $('.btn-edit-surat').on('click', function(e){
        e.preventDefault();
        
        // Ambil data dari tombol
        var id = $(this).attr('data-id');
        var nomor = $(this).attr('data-nomor');
        var mengetahui = $(this).attr('data-mengetahui');
        var jabatan = $(this).attr('data-jabatan');
        
        // AMBIL DATA DEFAULT DARI PEMINJAMAN
        var default_mengetahui = $(this).attr('data-default-mengetahui');
        var default_jabatan = $(this).attr('data-default-jabatan');
        
        // Bersihkan form
        $('#modalEditSurat form')[0].reset();
        
        // Masukkan ke modal
        $('#edit_id').val(id);
        $('#edit_nomor').val(nomor === '-' ? '' : nomor);
        
        // LOGIKA KUNCI:
        if (mengetahui === '0' || mengetahui === '' || mengetahui === null) {
            // Jika Pengembalian belum diedit, GUNAKAN DATA SURAT PEMINJAMAN
            $('#edit_mengetahui').val(default_mengetahui).trigger('change.select2');
            $('#edit_jabatan').val(default_jabatan);
        } else {
            // Jika sudah pernah diedit & disave, GUNAKAN HASIL EDITAN
            $('#edit_mengetahui').val(mengetahui).trigger('change.select2');
            $('#edit_jabatan').val(jabatan);
        }
        
        $('#modalEditSurat').modal('show');
    });

    // Otomatisasi isi Jabatan
    $('#edit_mengetahui').on('change', function() {
        var auditor_id = $(this).val();
        if(auditor_id && auditor_id != "0") {
            $.ajax({
                type: 'post',
                url: '<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>',
                data: {auditor_id: auditor_id},
                dataType: 'json',
                success: function (dt) {
                    if (dt.status == 'success') {
                        $('#edit_jabatan').val(dt.result['jabatan']);
                    }
                }
            });
        }
    });
});
</script>

<script>
    $(document).ready(function(){
        // Menampilkan modal saat tombol upload pengembalian diklik
        $('.btn-upload-pengembalian').click(function(){
            var id = $(this).data('id');
            $('#scan_pengembalian_id').val(id);
            $('#modalUploadPengembalian').modal('show');
        });

        // TAMBAHAN: Menampilkan modal saat tombol upload peminjaman diklik
        $('.btn-upload-peminjaman').click(function(){
            var id = $(this).data('id');
            $('#scan_peminjaman_id').val(id);
            $('#modalUploadPeminjaman').modal('show');
        });
    });
</script>