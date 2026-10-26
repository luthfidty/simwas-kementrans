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
                            <th width="10%" class="tvalign py-4">Kondisi</th>
                            <th width="10%" class="tvalign py-4">Tanggal Pinjam</th>
                            <th width="10%" class="tvalign py-4">Tanggal Kembali</th>
                            <th width="10%" class="tvalign py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result) 
                        {
                            foreach ($result as $row) 
                            {
                                $tanggal_kembali = ($row->tanggal_kembali == null) ? '-' : tanggal($row->tanggal_kembali);
                                $status     = Modules::run('ebmn/ebmn/get_status', $row->pengajuan_status_pengembalian);
                                $aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
                                $aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
                                ?>
                                <tr class="tr-border-hover">
                                    <td class="tvalign tborder open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas">
                                        <?php if ($aset_image): ?>
                                            <img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
                                        <?php else: ?>
                                            <img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
                                        <?php endif; ?>
                                    </td>
                                    <td class="tvalign tborder"><?=$aset->kode_barang?></td>
                                    <td class="tvalign tborder"><?=$aset->nup?></td>
                                    <td class="tvalign tborder"><?=$aset->nama_barang?></td>
                                    <td class="tvalign tborder"><?=$aset->merk?></td>
                                    <td class="tvalign tborder"><?=$status?></td>
                                    <td class="tvalign tborder"><?php echo ($row->kondisi_pengembalian != '') ? $row->kondisi_pengembalian : '-'; ?></td>
                                    <td class="tvalign tborder"><?=tanggal($row->tanggal_peminjaman)?></td>
                                    <td class="tvalign tborder"><?=$tanggal_kembali?></td>
                                    
                                    <td class="tvalign tborder" align="center">
                                        <button type="button" class="btn btn-sm btn-default action-print-pengembalian" title="Cetak Surat" id="<?=$row->kode?>"><i class="fa fa-file-pdf-o"></i></button>

                                        <?php if ($this->auth->role_id() == 1): ?>
                                            <button type="button" class="btn btn-warning btn-sm action-verifikasi-cepat ml-1" title="Verifikasi Pengembalian" 
                                                data-id="<?=$row->id?>"
                                                data-peminjaman_id="<?=$row->peminjaman_id?>"
                                                data-aset_id="<?=$row->aset_id?>"
                                                data-aset_kategori="<?=$row->aset_kategori?>">
                                                <i class="fa fa-check-square"></i> Verifikasi
                                            </button>
                                        <?php endif; ?>

                                        <?php
                                        // LOGIKA MUNCUL TOMBOL AJUKAN ULANG
                                        $status_ditolak = array(3, 6, 8);
                                        if (in_array($row->pengajuan_status_pengembalian, $status_ditolak)) {
                                            echo '<button type="button" class="btn btn-sm btn-warning action-ajukan-ulang ml-1" title="Ajukan Ulang Pengembalian" id="'.$row->kode.'"><i class="fa fa-refresh"></i></button>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } 
                        else 
                        {
                            echo '<tr><td colspan="10" align="center"><h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Belum ada proses pengembalian</h5></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
// Mengambil data tanpa kondisi deleted = 0 karena sepertinya kolom tersebut tidak ada di tabel
$query_pegawai = $this->db->query("SELECT id, nama FROM z_manajemen_auditor ORDER BY nama")->result();
?>

<!-- MODAL VERIFIKASI CEPAT (TERIMA BARANG) -->
<div class="modal fade" id="modalVerifikasiCepat" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?=site_url('ebmn/manajemen/proses_verifikasi_cepat_tol')?>" method="post">
                
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title fw800"><i class="fa fa-check-square-o"></i> Verifikasi Penerimaan Barang</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                
                <div class="modal-body" style="background: #f8f9fa;">
                    <input type="hidden" name="id" id="vc_id">
                    <input type="hidden" name="peminjaman_id" id="vc_peminjaman_id">
                    <input type="hidden" name="aset_id" id="vc_aset_id">
                    <input type="hidden" name="aset_kategori" id="vc_aset_kategori">

                    <!-- DROPDOWN 1: PENERIMA FISIK (Tetap Kosong Default-nya) -->
                    <div class="form-group">
                        <label class="fcprimary fw800">1. Penerima Fisik Barang <span class="text-danger">*</span></label>
                        <select name="menerima_pegawai_id" class="form-control select2" required style="width:100%;">
                            <option value="">Pilih Penerima Barang...</option>
                            <?php if (!empty($query_pegawai)): ?>
                                <?php foreach($query_pegawai as $p): ?>
                                    <option value="<?=$p->id?>"><?=$p->nama?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- DROPDOWN 2: MEMVALIDASI (Default ID = 5) -->
                    <div class="form-group mt-3">
                        <label class="fcprimary fw800">2. Pejabat Memvalidasi / Mengetahui <span class="text-danger">*</span></label>
                        <select name="memvalidasi_pegawai_id" class="form-control select2" required style="width:100%;">
                            <option value="">Pilih Pejabat Memvalidasi...</option>
                            <?php if (!empty($query_pegawai)): ?>
                                <?php foreach($query_pegawai as $p): ?>
                                    <!-- Logika: Jika ID pegawai adalah 5, tambahkan atribut 'selected' -->
                                    <option value="<?=$p->id?>" <?= ($p->id == 5) ? 'selected' : '' ?>><?=$p->nama?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- DROPDOWN 3: MENYETUJUI (Default ID = 7) -->
                    <div class="form-group mt-3">
                        <label class="fcprimary fw800">3. Pejabat Menyetujui <span class="text-danger">*</span></label>
                        <select name="menyetujui_pegawai_id" class="form-control select2" required style="width:100%;">
                            <option value="">Pilih Pejabat Menyetujui...</option>
                            <?php if (!empty($query_pegawai)): ?>
                                <?php foreach($query_pegawai as $p): ?>
                                    <!-- Logika: Jika ID pegawai adalah 7, tambahkan atribut 'selected' -->
                                    <option value="<?=$p->id?>" <?= ($p->id == 7) ? 'selected' : '' ?>><?=$p->nama?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning mt-4 mb-0 fs12">
                        <i class="fa fa-info-circle"></i> Info: Setelah disimpan, proses pengembalian akan langsung masuk ke tab <b>Selesai</b>.
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm fw800" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm fw800"><i class="fa fa-check"></i> Terima Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        
        // 1. Inisialisasi Select2
        $('#modalVerifikasiCepat').on('shown.bs.modal', function () {
            $(this).find('.select2').select2({
                dropdownParent: $('#modalVerifikasiCepat'),
                width: '100%'
            });
        });

        // 2. Aksi ketika tombol "Verifikasi" kuning di tabel diklik
        $('.action-verifikasi-cepat').on('click', function(e) {
            e.preventDefault();
            
            // Reset input form dasar
            $('#modalVerifikasiCepat form')[0].reset();
            
            // ==========================================================
            // KUNCI UTAMA: PAKSA SELECT2 MEMILIH DEFAULT LEWAT JAVASCRIPT
            // ==========================================================
            
            // a. Penerima Fisik dibiarkan KOSONG menunggu dipilih
            $('select[name="menerima_pegawai_id"]').val('').trigger('change');
            
            // b. Paksa isi Memvalidasi/Mengetahui jadi Adityo Wisnu S (ID: 5)
            $('select[name="memvalidasi_pegawai_id"]').val('5').trigger('change');
            
            // c. Paksa isi Menyetujui jadi Dimas Hardiansyah (ID: 7)
            $('select[name="menyetujui_pegawai_id"]').val('7').trigger('change');
            
            // ==========================================================
            
            // Masukkan data atribut dari tombol ke Hidden Input form
            $('#vc_id').val($(this).attr('data-id'));
            $('#vc_peminjaman_id').val($(this).attr('data-peminjaman_id'));
            $('#vc_aset_id').val($(this).attr('data-aset_id'));
            $('#vc_aset_kategori').val($(this).attr('data-aset_kategori'));
            
            // Buka Modal
            $('#modalVerifikasiCepat').modal('show');
        });
        
    });
</script>