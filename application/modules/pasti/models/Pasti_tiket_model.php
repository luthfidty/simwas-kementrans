<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function soft_delete($id)
	{
		$data = array(
			'deleted' 			=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where('id', $id);
		$result = $this->db->update('z_pasti_tiket', $data);
		return $result;
	}

	public function get_list()
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket');
		$this->db->where('deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.users_id, h.username as pengaju_username, h.token as pengaju_fcm_token', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('users h', 'g.users_id = h.id', 'LEFT');
		$this->db->where('a.id', $id);
		$this->db->where('a.deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_my_list($pegawai_id, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		$this->db->where('DATE(a.tanggal_pengajuan) BETWEEN "'.$tanggal_awal.'" AND "'.$tanggal_akhir.'"');
		if ($pegawai_id != 'ALL') {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		if ($status != 'ALL') {
			$this->db->where('a.status', $status);
		}
		if ($status_tiket != 'ALL') {
			if ($status_tiket == 'ACTIVE') {
				$this->db->where("a.status IN('1','2','4','5','7','9')");
			} else if ($status_tiket == 'HOLD') {
				$this->db->where("a.status IN('8')");
			} else if ($status_tiket == 'CLOSE') {
				$this->db->where("a.status IN('3','6','10')");
			}
		}
		if ($respon != 'ALL') {
			$this->db->where("a.status IN('1')");
		}
		if ($prioritas != 'ALL') {
			$this->db->where('a.prioritas_id', $prioritas);
		}
		if ($assign != 'ALL') {
			$this->db->where('i.assign_to', $assign);
		}
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_approval_list($pegawai_id, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		$this->db->where('DATE(a.tanggal_pengajuan) BETWEEN "'.$tanggal_awal.'" AND "'.$tanggal_akhir.'"');
		if ($pegawai_id != 'ALL') {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		if ($status != 'ALL') {
			$this->db->where('a.status', $status);
		}
		if ($status_tiket != 'ALL') {
			if ($status_tiket == 'ACTIVE') {
				$this->db->where("a.status IN('4','5','7','9')");
			} else if ($status_tiket == 'HOLD') {
				$this->db->where("a.status IN('8')");
			} else if ($status_tiket == 'CLOSE') {
				$this->db->where("a.status IN('3','6','10')");
			}
		}
		if ($respon != 'ALL') {
			$this->db->where("a.status IN('1')");
		}
		if ($prioritas != 'ALL') {
			$this->db->where('a.prioritas_id', $prioritas);
		}
		if ($assign != 'ALL') {
			$this->db->where('i.assign_to', $assign);
		}
		$this->db->where('i.kategori', 'APPROVAL');
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_monitoring_list($pegawai_id, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign, $satker_id, $tags)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		$this->db->where('DATE(a.tanggal_pengajuan) BETWEEN "'.$tanggal_awal.'" AND "'.$tanggal_akhir.'"');
		if ($pegawai_id != 'ALL') {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where('g.inspektorat_id', $satker_id);
		}
		if ($status != 'ALL') {
			$this->db->where('a.status', $status);
		}
		if ($status_tiket != 'ALL') {
			if ($status_tiket == 'ACTIVE') {
				$this->db->where("a.status IN('1','2','4','5','7','9')");
			} else if ($status_tiket == 'HOLD') {
				$this->db->where("a.status IN('8')");
			} else if ($status_tiket == 'CLOSE') {
				$this->db->where("a.status IN('3','6','10')");
			} else if ($status_tiket == 'DONE') {
				$this->db->where("a.status IN('10')");
			}
		}
		if ($respon != 'ALL') {
			$this->db->where("a.status IN('1')");
		}
		if ($prioritas != 'ALL') {
			$this->db->where('a.prioritas_id', $prioritas);
		}
		if ($assign != 'ALL') {
			$this->db->where('i.assign_to', $assign);
		}
		if (!empty($tags)) {
			$this->db->group_start();
			foreach ($tags as $i => $tag) {
				if ($i == 0) {
					$this->db->like('a.tags', $tag);
				} else {
					$this->db->or_like('a.tags', $tag);
				}
			}
			$this->db->group_end();
		}
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_monitoring_list_flutter($username, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign, $satker_id, $tags)
	{
		// Ambil id dari z_manajemen_auditor dengan join ke users berdasarkan username
		if ($username != 'ALL') {
			$this->db->select('a.id');
			$this->db->from('z_manajemen_auditor a');
			$this->db->join('users u', 'a.users_id = u.id', 'LEFT');
			$this->db->where('u.username', $username);
			$auditor_row = $this->db->get()->row();
			$pegawai_id = $auditor_row ? $auditor_row->id : null;
		} else {
			$pegawai_id = 'ALL';
		}

		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		$this->db->where('DATE(a.tanggal_pengajuan) BETWEEN "'.$tanggal_awal.'" AND "'.$tanggal_akhir.'"');

		if ($pegawai_id != 'ALL' && $pegawai_id !== null) {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where('g.inspektorat_id', $satker_id);
		}
		if ($status != 'ALL') {
			$this->db->where('a.status', $status);
		}
		if ($status_tiket != 'ALL') {
			if ($status_tiket == 'ACTIVE') {
				$this->db->where("a.status IN('1','2','4','5','7','9')");
			} else if ($status_tiket == 'HOLD') {
				$this->db->where("a.status IN('8')");
			} else if ($status_tiket == 'CLOSE') {
				$this->db->where("a.status IN('3','6','10')");
			} else if ($status_tiket == 'DONE') {
				$this->db->where("a.status IN('10')");
			}
		}
		if ($respon != 'ALL') {
			$this->db->where("a.status IN('1')");
		}
		if ($prioritas != 'ALL') {
			$this->db->where('a.prioritas_id', $prioritas);
		}
		if ($assign != 'ALL') {
			$this->db->where('i.assign_to', $assign);
		}
		if (!empty($tags)) {
			$this->db->group_start();
			foreach ($tags as $i => $tag) {
				if ($i == 0) {
					$this->db->like('a.tags', $tag);
				} else {
					$this->db->or_like('a.tags', $tag);
				}
			}
			$this->db->group_end();
		}
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan');
		$this->db->group_by('a.id');
		
		$tiket_list = $this->db->get()->result();
		
		// Tambahkan data assignment dan komentar untuk setiap tiket
		foreach ($tiket_list as $tiket) {
			// Get assignment data untuk tiket ini
			$this->db->select('a.*, b.nama as assign_from_name, b.foto as assign_from_foto, b.whatsapp as assign_from_whatsapp, b.jabatan as assign_from_jabatan, c.nama as assign_to_name, c.foto as assign_to_foto, c.whatsapp as assign_to_whatsapp, c.jabatan as assign_to_jabatan, d.role as assign_to_role');
			$this->db->from('z_pasti_tiket_assignment a');
			$this->db->join('z_manajemen_auditor b', 'a.assign_from = b.id AND b.deleted = 0', 'LEFT');
			$this->db->join('z_manajemen_auditor c', 'a.assign_to = c.id AND c.deleted = 0', 'LEFT');
			$this->db->join('z_pasti_layanan_agen d', 'c.id = d.pegawai_id AND d.deleted = 0', 'LEFT');
			$this->db->where('a.deleted', 0);
			$this->db->where('a.tiket_id', $tiket->id);
			$this->db->order_by('a.kategori');
			$this->db->order_by('d.role');
			$this->db->order_by('c.nama');
			$tiket->assignments = $this->db->get()->result();
			
			// Get komentar data untuk tiket ini
			$this->db->select('a.*, b.nama as nama_pegawai, b.foto as foto_pegawai');
			$this->db->from('z_pasti_tiket_komentar a');
			$this->db->join('z_manajemen_auditor b', 'a.pegawai_id = b.id AND b.deleted = 0', 'LEFT');
			$this->db->where('a.tiket_id', $tiket->id);
			$this->db->where('a.deleted', 0);
			$this->db->order_by('a.created_on', 'ASC');
			$tiket->komentar = $this->db->get()->result();

			// Get lampiran data untuk tiket ini
			$this->db->select('*');
			$this->db->from('z_pasti_tiket_lampiran');
			$this->db->where('tiket_id', $tiket->id);
			$this->db->where('deleted', 0);
			$tiket->lampiran = $this->db->get()->result();

			$this->db->select('*');
			$this->db->from('z_pasti_tiket_log');
			$this->db->where('tiket_id', $tiket->id);
			$this->db->where('deleted', 0);
			$tiket->log = $this->db->get()->result();

			$this->db->select('*');
			$this->db->from('z_pasti_tiket_rating');
			$this->db->where('tiket_id', $tiket->id);
			$this->db->where('deleted', 0);
			$tiket->rating = $this->db->get()->result();
		}

		return $tiket_list;
	}

	// DATA STATISTIK

	public function get_statistik_tiket_status($layanan_id, $bulan, $tahun, $status, $kategori)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		if ($bulan != 'ALL') {
			$this->db->where("MONTH(a.tanggal_pengajuan) = '$bulan' AND YEAR(a.tanggal_pengajuan) = '$tahun'");
		} else {
			$this->db->where("YEAR(a.tanggal_pengajuan) = '$tahun'");
		}
		if ($layanan_id != 'ALL') {
			$this->db->where('a.layanan_id', $layanan_id);
		}
		if ($status != 'ALL') {
			if ($status == 'PENDING') {
				$this->db->where("a.status IN('1','8')");
			} else if ($status == 'PROSES') {
				$this->db->where("a.status IN('2','4','5','7','9')");
			} else if ($status == 'SELESAI') {
				$this->db->where("a.status IN('3','6','10')");
			} else {
				$this->db->where('a.status', $status);
			}
		}
		if ($kategori != 'ALL') {
			$this->db->where('a.kategori_id', $kategori);
		}
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_statistik_rating_layanan($layanan_id, $bulan, $tahun)
	{
		$this->db->select('a.rating, COUNT(*) as total');
		$this->db->from('z_pasti_tiket_rating a');
		$this->db->join('z_pasti_tiket b', 'b.id = a.tiket_id AND b.deleted = 0');
		if ($layanan_id != 'ALL') {
			$this->db->where('b.layanan_id', $layanan_id);
		}
		if ($bulan != 'ALL') {
			$this->db->where("MONTH(b.tanggal_pengajuan) = '$bulan' AND YEAR(b.tanggal_pengajuan) = '$tahun'");
		} else {
			$this->db->where("YEAR(b.tanggal_pengajuan) = '$tahun'");
		}
		$this->db->where('a.deleted', 0);
		$this->db->group_by('a.rating');
		$return = $this->db->get()->result_array();
		return $return;
	}

	public function get_statistik_rating_agen($layanan_id, $bulan, $tahun)
	{
		$this->db->select("
			b.assign_to AS agen_id,
			d.nama,
			d.jabatan,
			d.foto,
			COUNT(a.rating) AS total_review,
			ROUND(AVG(a.rating), '1') AS avg_rating
		");
		$this->db->from('z_pasti_tiket_rating a');
		$this->db->join('z_pasti_tiket_assignment b', 'b.tiket_id = a.tiket_id AND b.deleted = 0');
		$this->db->join('z_pasti_tiket c', 'a.tiket_id = c.id AND c.deleted = 0');
		$this->db->join('z_manajemen_auditor d', 'd.id = b.assign_to AND d.deleted = 0');
		$this->db->where('b.kategori', 'ASSIGN');
		if ($layanan_id != 'ALL') {
			$this->db->where('c.layanan_id', $layanan_id);
		}
		if ($bulan != 'ALL') {
			$this->db->where("MONTH(c.tanggal_pengajuan) = '$bulan' AND YEAR(c.tanggal_pengajuan) = '$tahun'");
		} else {
			$this->db->where("YEAR(c.tanggal_pengajuan) = '$tahun'");
		}
		$this->db->where('a.deleted', 0);
		$this->db->group_by('b.assign_to');
		$this->db->order_by('avg_rating', 'DESC');
		$this->db->order_by('total_review', 'DESC');
		$this->db->limit(5);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_statistik_pelapor($layanan_id, $bulan, $tahun)
	{
		$this->db->select('
			IFNULL(b.nama, "UNKNOWN") as nama,
			b.foto,
			IFNULL(c.nama, "-") as satker,
			COUNT(a.id) as total_tiket
		');
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_manajemen_auditor b', 'b.id = a.pengaju_id AND b.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat c', 'c.id = b.inspektorat_id AND c.deleted = 0', 'LEFT');
		if ($layanan_id != 'ALL') {
			$this->db->where('a.layanan_id', $layanan_id);
		}
		if ($bulan != 'ALL') {
			$this->db->where("MONTH(a.tanggal_pengajuan) = '$bulan' AND YEAR(a.tanggal_pengajuan) = '$tahun'");
		} else {
			$this->db->where("YEAR(a.tanggal_pengajuan) = '$tahun'");
		}
		$this->db->where('a.eksternal', 0);
		$this->db->where('a.deleted', 0);
		$this->db->group_by('a.pengaju_id');
		$this->db->order_by('total_tiket', 'DESC');
		$this->db->limit(5);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_statistik_proses($layanan_id, $pegawai_id, $status)
	{
		$this->db->select('a.*, b.nama as layanan_nama, c.nama as kategori_nama, d.nama as kategori_sub_nama, e.nama as prioritas_nama, f.nama as status_nama, g.nama as pemohon_nama, g.foto as pemohon_foto, h.nama as pemohon_satker', false);
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_layanan b','a.layanan_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('z_pasti_master_kategori c','a.kategori_id = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_kategori_sub d','a.kategori_sub_id = d.id AND d.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_prioritas e','a.prioritas_id = e.id AND e.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_master_status f','a.status = f.id AND f.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor g','a.pengaju_id = g.id AND g.deleted = 0', 'LEFT');
		$this->db->join('z_parameter_pegawai_inspektorat h','g.inspektorat_id = h.id AND h.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_tiket_assignment i','a.id = i.tiket_id AND i.deleted = 0', 'LEFT');
		if ($status != 'ALL') {
			if ($status == 'PROSES') {
				$this->db->where("a.status IN('2','4','5','7','9')");
			} else if ($status == 'PENDING') {
				$this->db->where("a.status IN('8')");
			} else if ($status == 'WAITING') {
				$this->db->where("a.status IN('1')");
			} else if ($status == 'OPEN') {
				$this->db->where("a.status IN('1','2','4','5','7','8','9')");
			} else {
				$this->db->where('a.status', $status);
			}
		}
		if ($layanan_id != 'ALL') {
			$this->db->where('a.layanan_id', $layanan_id);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		$this->db->where('a.deleted', 0);
		// $this->db->order_by('a.status', 'ASC');
		$this->db->order_by('a.tanggal_pengajuan', 'ASC');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_list_tags () {
		$query = $this->db->select('tags')->from('z_pasti_tiket')->where('tags IS NOT NULL', null, false)->get();
		$tags_array = [];
		foreach ($query->result() as $row) {
			$tags = json_decode($row->tags, true);
			if (is_array($tags)) {
				foreach ($tags as $tag) {
					if (isset($tag['value'])) {
						$tags_array[] = $tag['value'];
					}
				}
			}
		}
		$tags_array = array_values(array_unique($tags_array));
		$return = json_encode($tags_array);
		return $return;
	}
}
