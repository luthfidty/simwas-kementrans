<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Rekam_jejak_master_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_rekam_jejak_master';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_list($pegawai_id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_master");
		$this->db->where("deleted", 0);
        if ($pegawai_id != 'ALL') {
		    $this->db->where("id", $pegawai_id);
        }
		$this->db->order_by("satker");
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_list_transaksi($pegawai_id)
    {
		$data = [];

        $this->db->select("a.*", false);
		$this->db->from("z_rekam_jejak_master a");
		$this->db->join("z_audit_eksternal_rekam_jejak b","a.id = b.pegawai_id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
        if ($pegawai_id != 'ALL') {
		    $this->db->where("a.id", $pegawai_id);
        }
		$this->db->order_by("a.satker");
		$this->db->order_by("a.nama");
		$this->db->group_by("a.id");
		$bpk = $this->db->get()->result();

		$this->db->select("a.*", false);
		$this->db->from("z_rekam_jejak_master a");
		$this->db->join("z_audit_internal_tlhp_rekam_jejak b","a.id = b.pegawai_id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
        if ($pegawai_id != 'ALL') {
		    $this->db->where("a.id", $pegawai_id);
        }
		$this->db->order_by("a.satker");
		$this->db->order_by("a.nama");
		$this->db->group_by("a.id");
		$apip = $this->db->get()->result();

		$this->db->select("a.*", false);
		$this->db->from("z_rekam_jejak_master a");
		$this->db->join("z_rekam_jejak_pegawai b","a.id = b.master_id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
        if ($pegawai_id != 'ALL') {
		    $this->db->where("a.id", $pegawai_id);
        }
		$this->db->order_by("a.satker");
		$this->db->order_by("a.nama");
		$this->db->group_by("a.id");
		$transaksi = $this->db->get()->result();

		foreach (array_merge($bpk, $apip, $transaksi) as $row) {
			$id = $row->id; // Gunakan id sebagai key
		
			if (!isset($data[$id])) {
				// Jika id belum ada, simpan data
				$data[$id] = [
					'id'        => $row->id, 
					'nip'       => $row->nip, 
					'nama'      => $row->nama, 
					'jabatan'   => $row->jabatan, 
					'satker_id' => $row->satker_id, 
					'satker'    => $row->satker, 
				];
			}
		}
		
		$data = array_values($data);
		return $data;
    }

	public function get_list_catatan($pegawai_id)
    {
		$data = [];

		$this->db->select("a.*", false);
		$this->db->from("z_rekam_jejak_master a");
		$this->db->join("z_rekam_jejak_pegawai_catatan b","a.id = b.master_id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
        if ($pegawai_id != 'ALL') {
		    $this->db->where("a.id", $pegawai_id);
        }
		$this->db->order_by("a.satker");
		$this->db->order_by("a.nama");
		$this->db->group_by("a.id");
		$transaksi = $this->db->get()->result();

		foreach (array_merge($transaksi) as $row) {
			$id = $row->id; // Gunakan id sebagai key
		
			if (!isset($data[$id])) {
				// Jika id belum ada, simpan data
				$data[$id] = [
					'id'        => $row->id, 
					'nip'       => $row->nip, 
					'nama'      => $row->nama, 
					'jabatan'   => $row->jabatan, 
					'satker_id' => $row->satker_id, 
					'satker'    => $row->satker, 
				];
			}
		}
		
		$data = array_values($data);
		return $data;
    }

    public function get_detail($id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_master");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
    }
}
