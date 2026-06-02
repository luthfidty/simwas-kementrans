<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter extends Cms_Controller {

	var $module_path = '/pepka';
	var $controller_path = '/parameter';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('anggaran_indikator_ro_model', null, true);
		$this->load->model('anggaran_indikator_pk_model', null, true);
		$this->load->model('anggaran_mapping_satker_model', null, true);
	}

	public function indikator_pk()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_pk');
		if ($this->input->post('cari')) {
			$tahun        = $this->input->post('tahun');
			$pelaksana_id = $this->input->post('pelaksana_id');
		} else {
			$tahun        = date('Y');
			$pelaksana_id = 'ALL';
		}

		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_anggaran_indikator_pk a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		$this->db->order_by("b.kode");
		$this->db->order_by("a.indikator_no");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('toolbar_title','Master Indikator PK');
		Template::render();
	}

	public function indikator_pk_add()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_pk');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_pk");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id              = $this->input->post('id');
			$tahun           = $this->input->post('tahun');
			$pelaksana_id    = $this->input->post('pelaksana_id');
			$sasaran      	 = $this->input->post('sasaran', TRUE);
			$indikator_no    = $this->input->post('indikator_no', TRUE);
			$indikator 		 = $this->input->post('indikator', TRUE);

			$data = array(
				"tahun"        => $tahun,
				"pelaksana_id" => $pelaksana_id,
				"sasaran"      => trim($sasaran),
				"indikator_no" => $indikator_no,
				"indikator"    => trim($indikator),
			);

			if ($id != '') {
				$data['modified_at'] = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_anggaran_indikator_pk", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Master Indikator PK', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
				} else {
					Template::set_message('Gagal Merubah Master Indikator PK', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
				}
			} else {
				$data['created_at'] = date('Y-m-d H:i:s', time());
				$hasil = $this->anggaran_indikator_pk_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambah Master Indikator PK', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
				} else {
					Template::set_message('Gagal Menambah Master Indikator PK', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
				}
			}
		}

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);
		Template::set('toolbar_title','Kelola Master Indikator PK');
		Template::render();
	}

	public function indikator_pk_delete()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_pk');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_pk");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data['deleted']     = 1;
			$data['modified_at'] = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_anggaran_indikator_pk", $data);
			if ($hasil) {
				Template::set_message('Berhasil Menghapus Master Indikator PK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
			} else {
				Template::set_message('Gagal Menghapus Master Indikator PK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
			}
		} else {
			Template::set_message('Gagal Menghapus Master Indikator PK', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/indikator_pk');
		}
	}

	public function indikator_ro()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_ro');
		if ($this->input->post('cari')) {
			$tahun = $this->input->post('tahun');
		} else {
			$tahun = date('Y');
		}

		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_ro");
		$this->db->where("deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("tahun", $tahun);
		}
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$this->db->order_by("kode_suboutput");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Master Indikator RO');
		Template::render();
	}

	public function indikator_ro_add()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_ro');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_ro");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id              = $this->input->post('id');
			$tahun           = $this->input->post('tahun');
			$kode_program    = $this->input->post('kode_program');
			$kode_kegiatan   = $this->input->post('kode_kegiatan');
			$kode_output     = $this->input->post('kode_output');
			$kode_suboutput  = $this->input->post('kode_suboutput');
			$uraian 		 = $this->input->post('uraian');
			$target 		 = $this->input->post('target');
			$satuan 		 = $this->input->post('satuan');

			$data = array(
				"tahun"          => $tahun,
				"kode_program"   => trim($kode_program),
				"kode_kegiatan"  => trim($kode_kegiatan),
				"kode_output"    => trim($kode_output),
				"kode_suboutput" => trim($kode_suboutput),
				"uraian"         => trim($uraian),
				"target"         => trim($target),
				"satuan"         => trim($satuan),
			);

			if ($id != '') {
				$data['modified_at'] = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_anggaran_indikator_ro", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Master Indikator RO', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
				} else {
					Template::set_message('Gagal Merubah Master Indikator RO', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
				}
			} else {
				$data['created_at'] = date('Y-m-d H:i:s', time());
				$hasil = $this->anggaran_indikator_ro_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambah Master Indikator RO', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
				} else {
					Template::set_message('Gagal Menambah Master Indikator RO', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
				}
			}
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);
		Template::set('toolbar_title','Kelola Master Indikator RO');
		Template::render();
	}

	public function indikator_ro_delete()
	{
		$this->auth->restrict('Pepka.Parameter.Indikator_ro');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_ro");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data['deleted']     = 1;
			$data['modified_at'] = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_anggaran_indikator_ro", $data);
			if ($hasil) {
				Template::set_message('Berhasil Menghapus Master Indikator RO', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
			} else {
				Template::set_message('Gagal Menghapus Master Indikator RO', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
			}
		} else {
			Template::set_message('Gagal Menghapus Master Indikator RO', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/indikator_ro');
		}
	}

	public function mapping_anggaran_satker()
	{
		$this->auth->restrict('Pepka.Parameter.Mapping_anggaran_satker');
		if ($this->input->post('cari')) {
			$tahun 		  = $this->input->post('tahun');
			$pelaksana_id = $this->input->post('pelaksana_id');
		} else {
			$tahun 		  = date('Y');
			$pelaksana_id = 'ALL';
		}

		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_anggaran_mapping_satker a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		$this->db->order_by("b.kode");
		$this->db->order_by("a.kode_program");
		$this->db->order_by("a.kode_kegiatan");
		$this->db->order_by("a.kode_output");
		$this->db->order_by("a.kode_suboutput");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tahun', $tahun);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('toolbar_title','Mapping Anggaran Satuan Kerja');
		Template::render();
	}

	public function mapping_anggaran_satker_add()
	{
		$this->auth->restrict('Pepka.Parameter.Mapping_anggaran_satker');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_anggaran_mapping_satker");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id              = $this->input->post('id');
			$tahun           = $this->input->post('tahun');
			$pelaksana_id    = $this->input->post('pelaksana_id');
			$kode_program    = $this->input->post('kode_program');
			$kode_kegiatan   = $this->input->post('kode_kegiatan');
			$kode_output     = $this->input->post('kode_output');
			$kode_suboutput  = $this->input->post('kode_suboutput');
			
			$data = array(
				"tahun"          => $tahun,
				"pelaksana_id"   => $pelaksana_id,
				"kode_program"   => trim($kode_program),
				"kode_kegiatan"  => trim($kode_kegiatan),
				"kode_output"    => trim($kode_output),
				"kode_suboutput" => trim($kode_suboutput),
			);

			if ($id != '') {
				$data['modified_at'] = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_anggaran_mapping_satker", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Mapping Anggaran Satuan Kerja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
				} else {
					Template::set_message('Gagal Merubah Mapping Anggaran Satuan Kerja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
				}
			} else {
				$data['created_at'] = date('Y-m-d H:i:s', time());
				$hasil = $this->anggaran_mapping_satker_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambah Mapping Anggaran Satuan Kerja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
				} else {
					Template::set_message('Gagal Menambah Mapping Anggaran Satuan Kerja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
				}
			}
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('toolbar_title','Kelola Mapping Anggaran Satuan Kerja');
		Template::render();
	}

	public function mapping_anggaran_satker_delete()
	{
		$this->auth->restrict('Pepka.Parameter.Mapping_anggaran_satker');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_anggaran_mapping_satker");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data['deleted']     = 1;
			$data['modified_at'] = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_anggaran_mapping_satker", $data);
			if ($hasil) {
				Template::set_message('Berhasil Menghapus Mapping Anggaran Satuan Kerja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
			} else {
				Template::set_message('Gagal Menghapus Mapping Anggaran Satuan Kerja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
			}
		} else {
			Template::set_message('Gagal Menghapus Mapping Anggaran Satuan Kerja', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_anggaran_satker');
		}
	}
}
