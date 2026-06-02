<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Rekam_jejak_pegawai_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_rekam_jejak_pegawai';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_list()
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

    public function get_detail($id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
    }

    public function get_list_pemantauan($kategori, $pegawai_id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai");
		$this->db->where("deleted", 0);
        if ($pegawai_id != 'ALL') {
            $this->db->where("master_id", $pegawai_id);
        }
        if ($kategori != 'ALL') {
		    $this->db->where("kategori", $kategori);
        }
		$this->db->order_by("periode");
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		return $result;
    }

    public function get_list_eksternal($tahun, $eselon_id, $instansi_penerbit, $status, $pegawai_id, $rekomendasi_satker_id)
	{
		if ($status == 1) {
			$status = 4;
		} else if ($status == 2) {
			$status = 2;
		} else if ($status == 3) {
			$status = 0;
		} else if ($status == 4) {
			$status = 3;
		} else {
			$status = 'ALL';
		}

		$this->db->select("a.*, b.kategori as kategori_kksa, b.deskripsi as deskripsi_kksa, c.id as rekomendasi_id, c.nomor as rekomendasi_nomor, c.rekomendasi_deskripsi, c.nilai as rekomendasi_nilai, c.status as rekomendasi_status, e.nomor as temuan_nomor, e.judul as temuan_deskripsi, e.nilai as temuan_nilai, f.id as lhp_id, f.nomor as lhp_nomor, f.judul as lhp_judul, f.tahun_audit, f.instansi_penerbit, g.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal_rekam_jejak a");
		$this->db->join("z_audit_eksternal_temuan_kksa b", "a.eksternal_kksa_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.rekomendasi_satker_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "c.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "c.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal f", "c.eksternal_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("f.tahun_audit", $tahun);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("c.esselon_id", $eselon_id);
		}
		if ($instansi_penerbit != 'ALL') {
			$this->db->where("f.instansi_penerbit", $instansi_penerbit);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($rekomendasi_satker_id != 'ALL') {
			$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		}
		$this->db->where("a.kategori NOT IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 1);
		$this->db->order_by("a.nama");
		$this->db->order_by("f.tahun_audit");
		$this->db->order_by("f.id");
		$this->db->order_by("e.nomor");
		$this->db->order_by("c.nomor");
		$this->db->order_by("a.kategori");
		$result = $this->db->get()->result();

		return $result;
	}

	public function get_list_eksternal_terkait($tahun, $eselon_id, $instansi_penerbit, $status, $pegawai_id, $rekomendasi_satker_id)
	{
		if ($status == 1) {
			$status = 4;
		} else if ($status == 2) {
			$status = 2;
		} else if ($status == 3) {
			$status = 0;
		} else if ($status == 4) {
			$status = 3;
		} else {
			$status = 'ALL';
		}

		$this->db->select("a.*, b.kategori as kategori_kksa, b.deskripsi as deskripsi_kksa, c.id as rekomendasi_id, c.nomor as rekomendasi_nomor, c.rekomendasi_deskripsi, c.nilai as rekomendasi_nilai, c.status as rekomendasi_status, e.nomor as temuan_nomor, e.judul as temuan_deskripsi, e.nilai as temuan_nilai, f.id as lhp_id, f.nomor as lhp_nomor, f.judul as lhp_judul, f.tahun_audit, f.instansi_penerbit, g.kode as unit_kerja, h.nomor as nomor_sk, h.file_pendukung", false);
		$this->db->from("z_audit_eksternal_rekam_jejak a");
		$this->db->join("z_audit_eksternal_temuan_kksa b", "a.eksternal_kksa_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.rekomendasi_satker_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "c.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "c.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal f", "c.eksternal_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.esselon_id = g.id AND g.deleted = 0", "LEFT");
		$this->db->join("z_rekam_jejak_sk h", "a.sk_id = h.id AND h.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("f.tahun_audit", $tahun);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("c.esselon_id", $eselon_id);
		}
		if ($instansi_penerbit != 'ALL') {
			$this->db->where("f.instansi_penerbit", $instansi_penerbit);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($rekomendasi_satker_id != 'ALL') {
			$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		}
		$this->db->where("a.kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 1);
		$this->db->order_by("a.id");
		$this->db->order_by("f.tahun_audit");
		$this->db->order_by("f.id");
		$this->db->order_by("e.nomor");
		$this->db->order_by("c.nomor");
		$result = $this->db->get()->result();

		return $result;
	}

	public function get_list_internal($tahun, $eselon_id, $instansi_penerbit, $status, $pegawai_id, $internal_tlhp_rekomendasi_id)
	{
		$this->db->select("a.*, b.kategori as kategori_kksa, b.deskripsi as deskripsi_kksa, c.id as rekomendasi_id, c.nomor as rekomendasi_nomor, c.rekomendasi_deskripsi, c.nilai as rekomendasi_nilai, c.status as rekomendasi_status, e.nomor as temuan_nomor, e.judul as temuan_deskripsi, e.nilai as temuan_nilai, f.id as lhp_id, f.nomor as lhp_nomor, f.judul as lhp_judul, f.tahun_audit, g.kode as unit_kerja, h.nomor as nomor_sk, h.file_pendukung", false);
		$this->db->from("z_audit_internal_tlhp_rekam_jejak a");
		$this->db->join("z_audit_internal_tlhp_temuan_kksa b", "a.internal_tlhp_kksa_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e", "c.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp f", "c.internal_tlhp_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.eselon_id = g.id AND g.deleted = 0", "LEFT");
		$this->db->join("z_rekam_jejak_sk h", "a.sk_id = h.id AND h.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("f.tahun_audit", $tahun);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("c.eselon_id", $eselon_id);
		}
		if ($instansi_penerbit != 'ALL') {
			// $this->db->where("f.instansi_penerbit", $instansi_penerbit);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($internal_tlhp_rekomendasi_id != 'ALL') {
			$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		}
		$this->db->where("a.kategori NOT IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 1);
		$this->db->order_by("a.nama");
		$this->db->order_by("f.tahun_audit");
		$this->db->order_by("f.id");
		$this->db->order_by("e.nomor");
		$this->db->order_by("c.nomor");
		$this->db->order_by("a.kategori");
		$result = $this->db->get()->result();

		return $result;
	}

	public function get_list_internal_terkait($tahun, $eselon_id, $instansi_penerbit, $status, $pegawai_id, $internal_tlhp_rekomendasi_id)
	{
		$this->db->select("a.*, b.kategori as kategori_kksa, b.deskripsi as deskripsi_kksa, c.id as rekomendasi_id, c.nomor as rekomendasi_nomor, c.rekomendasi_deskripsi, c.nilai as rekomendasi_nilai, c.status as rekomendasi_status, e.nomor as temuan_nomor, e.judul as temuan_deskripsi, e.nilai as temuan_nilai, f.id as lhp_id, f.nomor as lhp_nomor, f.judul as lhp_judul, f.tahun_audit, g.kode as unit_kerja, h.nomor as nomor_sk, h.file_pendukung", false);
		$this->db->from("z_audit_internal_tlhp_rekam_jejak a");
		$this->db->join("z_audit_internal_tlhp_temuan_kksa b", "a.internal_tlhp_kksa_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e", "c.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp f", "c.internal_tlhp_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.eselon_id = g.id AND g.deleted = 0", "LEFT");
		$this->db->join("z_rekam_jejak_sk h", "a.sk_id = h.id AND h.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("f.tahun_audit", $tahun);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("c.eselon_id", $eselon_id);
		}
		if ($instansi_penerbit != 'ALL') {
			// $this->db->where("f.instansi_penerbit", $instansi_penerbit);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($internal_tlhp_rekomendasi_id != 'ALL') {
			$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		}
		$this->db->where("a.kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 1);
		$this->db->order_by("a.id");
		$this->db->order_by("f.tahun_audit");
		$this->db->order_by("f.id");
		$this->db->order_by("e.nomor");
		$this->db->order_by("c.nomor");
		$result = $this->db->get()->result();

		return $result;
	}
}
