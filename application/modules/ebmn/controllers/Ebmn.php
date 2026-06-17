<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
use Dompdf\Dompdf;
use Dompdf\Options;
class Ebmn extends Cms_Controller {

	var $module_path = '/ebmn';
	var $controller_path = '/ebmn';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('bmn_model', null, true);
		$this->load->model('bmn_aset_tik_model', null, true);
		$this->load->model('bmn_aset_non_tik_model', null, true);
		$this->load->model('bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('bmn_peminjaman_model', null, true);
	}

	public function index() 
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');
		// Template::redirect($this->module_path.'/transaksi/peminjaman');
		Template::set('toolbar_title', 'BMN');
		Template::render('wide_simwas');
	}

	public function surat_pengajuan_pdf()
	{
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		$status    		= base64_decode($this->uri->segment(5));
		$nomor_surat    = base64_decode($this->uri->segment(6));

		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, d.jabatan as jabatan_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui, e.jabatan as jabatan_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas f","a.internal_id = f.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		if ($status != 'ALL') {
			$this->db->where("a.pengajuan_status", $status);
		}
		if ($nomor_surat != '') {
			$this->db->where("a.nomor", $nomor_surat);
		}
		$this->db->order_by("a.aset_kategori", "ASC");
		$result = $this->db->get()->result();

		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}

		$aset_header = $this->get_aset($result[0]->aset_kategori, $result[0]->aset_id);

		$data['result'] 	   = $result;
		$data['aset_header']   = $aset_header;
		$data['metode'] 	   = $metode;
		$data['nomor_surat']   = $nomor_surat;
		$data['toolbar_title'] = 'Surat '.$metode.' Barang Milik Negara a.n '.$result[0]->pegawai_nama;
		$this->load->library('pdf');
		$html = $this->load->view('output/surat_pengajuan_pdf', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'legal', 'portrait');

		Template::render();
	}

	public function surat_pengajuan_pdf2($kode_pengajuan, $status, $nomor_surat)
	{
		$kode_pengajuan = base64_decode($kode_pengajuan);
		$status    		= base64_decode($status);
		$nomor_surat    = base64_decode($nomor_surat);

		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, f.nomor as nomor_st, f.tanggal as tanggal_st", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas f","a.internal_id = f.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		if ($status != 'ALL') {
			$this->db->where("a.pengajuan_status", $status);
		}
		if ($nomor_surat != '') {
			$this->db->where("a.nomor", $nomor_surat);
		}
		$this->db->order_by("a.aset_kategori", "ASC");
		$result = $this->db->get()->result();

		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}

		$options = new Options();
		$options->set('isRemoteEnabled', true);
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$aset_header 		   = $this->get_aset($result[0]->aset_kategori, $result[0]->aset_id);
		$nama_file 			   = $result[0]->id.'-'.time().'-'.str_replace('/', '-', $result[0]->nomor);
		$data['result'] 	   = $result;
		$data['aset_header']   = $aset_header;
		$data['metode'] 	   = $metode;
		$data['nomor_surat']   = $nomor_surat;
		$data['toolbar_title'] = 'Surat '.$metode.' Barang Milik Negara a.n '.$result[0]->pegawai_nama;
		$html = $this->load->view('output/surat_pengajuan_pdf', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'uploads/lampiran/ebmn/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function surat_pengembalian_pdf()
	{
		$kode = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, c.jabatan as jabatan_memvalidasi, c.nip as nip_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.jabatan as jabatan_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.jabatan as jabatan_mengetahui, e.nip as nip_mengetahui, f.signature as signature_menerima, f.nama as nama_menerima, f.jabatan as jabatan_menerima, f.nip as nip_menerima, x.nomor as nomor_surat, x.kode as kode_pengembalian, x.tanggal as tanggal_penyerahan, x.pengajuan_status as pengajuan_status_pengembalian, x.mengetahui_pegawai_jabatan as mengetahui_pegawai_jabatan_pengembalian, g.nomor as nomor_st, g.tanggal as tanggal_st", false);
		$this->db->from("z_bmn_peminjaman a"); // <--- TAMBAHKAN BARIS INI KEMBALI
		$this->db->join("z_bmn_pengembalian x","a.id = x.peminjaman_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","x.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","x.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","x.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","x.menerima_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.internal_id = g.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("x.kode", $kode);
		$this->db->order_by("a.aset_kategori", "ASC");
		$result = $this->db->get()->result();

		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}

		$aset_header = $this->get_aset($result[0]->aset_kategori, $result[0]->aset_id);

		$data['result'] 	   = $result;
		$data['aset_header']   = $aset_header;
		$data['metode'] 	   = $metode;
		$data['toolbar_title'] = 'Berita Acara Pengembalian BMN a.n '.$result[0]->pegawai_nama.' ('.$result[0]->kode_pengembalian.') ';
		$this->load->library('pdf');
		$html = $this->load->view('output/surat_pengembalian_pdf', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'legal', 'portrait');

		Template::render();
	}

	public function surat_pengembalian_pdf2($kode)
	{
		$kode = base64_decode($kode);

		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, c.jabatan as jabatan_memvalidasi, c.nip as nip_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.jabatan as jabatan_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.jabatan as jabatan_mengetahui, e.nip as nip_mengetahui, f.signature as signature_menerima, f.nama as nama_menerima, f.jabatan as jabatan_menerima, f.nip as nip_menerima, x.nomor as nomor_surat, x.kode as kode_pengembalian, x.tanggal as tanggal_penyerahan, x.pengajuan_status as pengajuan_status_pengembalian, x.mengetahui_pegawai_jabatan as mengetahui_pegawai_jabatan_pengembalian, g.nomor as nomor_st, g.tanggal as tanggal_st", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian x","a.id = x.peminjaman_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","x.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","x.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","x.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","x.menerima_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.internal_id = g.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("x.kode", $kode);
		$this->db->order_by("a.aset_kategori", "ASC");
		$result = $this->db->get()->result();

		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}

		$options = new Options();
		$options->set('isRemoteEnabled', true);
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$aset_header 		   = $this->get_aset($result[0]->aset_kategori, $result[0]->aset_id);
		$nama_file 			   = $result[0]->id.'-'.time().'-'.str_replace('/', '-', $result[0]->nomor_surat);
		$data['result'] 	   = $result;
		$data['aset_header']   = $aset_header;
		$data['metode'] 	   = $metode;
		$data['nomor_surat']   = $result[0]->nomor_surat;
		$data['toolbar_title'] = 'Berita Acara Pengembalian BMN a.n '.$result[0]->pegawai_nama.' ('.$result[0]->kode_pengembalian.') ';
		$html = $this->load->view('output/surat_pengembalian_pdf', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'uploads/lampiran/ebmn/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function update_available_aset($aset_kategori, $aset_id, $status)
	{
		$aset = $this->get_aset($aset_kategori, $aset_id);
		if ($aset) {
			$data['status'] = $status;
			$this->db->where("id", $aset->id);
			if ($aset_kategori == 1) {
				$this->db->update("z_bmn_aset_tik", $data);
			} else if ($aset_kategori == 2) {
				$this->db->update("z_bmn_aset_non_tik", $data);
			} else if ($aset_kategori == 3) {
				$this->db->update("z_bmn_aset_alat_angkutan", $data);
			}
		}
		
		return true;
	}

	public function update_kondisi_aset($aset_kategori, $aset_id, $kondisi)
	{
		$aset = $this->get_aset($aset_kategori, $aset_id);
		if ($aset) {
			$data['kondisi'] = $kondisi;
			$this->db->where("id", $aset->id);
			if ($aset_kategori == 1) {
				$this->db->update("z_bmn_aset_tik", $data);
			} else if ($aset_kategori == 2) {
				$this->db->update("z_bmn_aset_non_tik", $data);
			} else if ($aset_kategori == 3) {
				$this->db->update("z_bmn_aset_alat_angkutan", $data);
			}
		}
		
		return true;
	}

	public function update_status_aset($kategori, $kode_pengajuan, $status)
	{
		if ($kategori == 'PEMELIHARAAN') {
			$this->db->select("*");
			$this->db->from("z_bmn_pemeliharaan");
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$this->db->where("deleted", 0);
			$result = $this->db->get()->result();
			foreach ($result as $row) {
				$aset = $this->get_aset($row->aset_kategori, $row->aset_id);
				if ($aset) {
					$data['status'] = $status;
					$this->db->where("id", $aset->id);
					if ($row->aset_kategori == 1) {
						$this->db->update("z_bmn_aset_tik", $data);
					} else if ($row->aset_kategori == 2) {
						$this->db->update("z_bmn_aset_non_tik", $data);
					} else if ($row->aset_kategori == 3) {
						$this->db->update("z_bmn_aset_alat_angkutan", $data);
					}
				}
			}
		}
		
		return true;
	}

	public function get_aset($aset_kategori, $aset_id)
	{
		if ($aset_kategori == 1) {
			$aset = $this->bmn_aset_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 2) {
			$aset = $this->bmn_aset_non_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 3) {
			$aset = $this->bmn_aset_alat_angkutan_model->get_detail($aset_id);
		}

		return $aset;
	}

	public function get_status($value)
	{
		if ($value == 1) 
		{
			$status = '<span class="badge badge-warning fs12">Menunggu Verifikasi</span>';
		}
		else if ($value == 2) 
		{
			$status = '<span class="badge badge-info fs12">Proses Verifikasi</span>';
		}
		else if ($value == 3) 
		{
			$status = '<span class="badge badge-danger fs12">Ditolak Verifikator</span>';
		}
		else if ($value == 4) 
		{
			$status = '<span class="badge badge-warning fs12">Menunggu Persetujuan Validator</span>';
		}
		else if ($value == 5) 
		{
			$status = '<span class="badge badge-warning fs12">Menunggu Persetujuan Approval</span>';
		}
		else if ($value == 6) 
		{
			$status = '<span class="badge badge-danger fs12">Ditolak Validator</span>';
		}
		else if ($value == 7) 
		{
			$status = '<span class="badge badge-success fs12">Disetujui Approval</span>';
		}
		else if ($value == 8) 
		{
			$status = '<span class="badge badge-danger fs12">Ditolak Approval</span>';
		}
		else
		{
			$status = '<span class="badge badge-secondary fs12">Belum Diajukan</span>';
		}

		return $status;
	}

	public function get_status_nolabel($value)
	{
		if ($value == 1) 
		{
			$status = 'Menunggu Verifikasi';
		}
		else if ($value == 2) 
		{
			$status = 'Proses Verifikasi';
		}
		else if ($value == 3) 
		{
			$status = 'Ditolak Verifikator';
		}
		else if ($value == 4) 
		{
			$status = 'Menunggu Persetujuan Validator';
		}
		else if ($value == 5) 
		{
			$status = 'Menunggu Persetujuan Approval';
		}
		else if ($value == 6) 
		{
			$status = 'Ditolak Validator';
		}
		else if ($value == 7) 
		{
			$status = 'Disetujui Approval';
		}
		else if ($value == 8) 
		{
			$status = 'Ditolak Approval';
		}
		else
		{
			$status = 'Belum Diajukan';
		}

		return $status;
	}

	public function get_status_pemeliharaan($value)
	{
		if ($value == 1) 
		{
			$status = '<span class="badge badge-warning fs12">Menunggu Verifikasi</span>';
		}
		else if ($value == 2) 
		{
			$status = '<span class="badge badge-info fs12">Proses Pengecekan</span>';
		}
		else if ($value == 3) 
		{
			$status = '<span class="badge badge-danger fs12">Dikembalikan Verifikator</span>';
		}
		else if ($value == 4) 
		{
			$status = '<span class="badge badge-warning fs12">Diperbaiki Rumah Tangga</span>';
		}
		else if ($value == 5) 
		{
			$status = '<span class="badge badge-warning fs12">Menunggu Persetujuan PPK</span>';
		}
		else if ($value == 6) 
		{
			$status = '<span class="badge badge-danger fs12">Dikembalikan PPK</span>';
		}
		else if ($value == 7) 
		{
			$status = '<span class="badge badge-success fs12">Disetujui PPK</span>';
		}
		else if ($value == 8) 
		{
			$status = '<span class="badge badge-info fs12">Proses Perbaikan Vendor</span>';
		}
		else if ($value == 9) 
		{
			$status = '<span class="badge badge-success fs12">Selesai Diperbaiki</span>';
		}
		else
		{
			$status = '<span class="badge badge-secondary fs12">Belum Diajukan</span>';
		}

		return $status;
	}

	public function get_status_pemeliharaan_nolabel($value)
	{
		if ($value == 1) 
		{
			$status = 'Menunggu Verifikasi';
		}
		else if ($value == 2) 
		{
			$status = 'Proses Pengecekan';
		}
		else if ($value == 3) 
		{
			$status = 'Dikembalikan Verifikator';
		}
		else if ($value == 4) 
		{
			$status = 'Diperbaiki Rumah Tangga';
		}
		else if ($value == 5) 
		{
			$status = 'Menunggu Persetujuan PPK';
		}
		else if ($value == 6) 
		{
			$status = 'Dikembalikan PPK';
		}
		else if ($value == 7) 
		{
			$status = 'Disetujui PPK';
		}
		else if ($value == 8) 
		{
			$status = 'Proses Perbaikan Vendor';
		}
		else if ($value == 9) 
		{
			$status = 'Selesai Diperbaiki';
		}
		else
		{
			$status = 'Belum Diajukan';
		}

		return $status;
	}
}