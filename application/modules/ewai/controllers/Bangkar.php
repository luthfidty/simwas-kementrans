<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bangkar extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/bangkar';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('users_model', null, true);
		$this->load->model('users_pengajuan_model', null, true);
		$this->load->model('manajemen_auditor_model', null, true);
		$this->load->model('manajemen_auditor_eksternal_model', null, true);
		$this->load->model('manajemen_auditee_model', null, true);
		$this->load->model('wai_struktur_organisasi_model', null, true);
		$this->load->model('wai_ak_model', null, true);
		$this->load->model('wai_ak_detail_model', null, true);
		$this->load->model('wai_ak_kenaikan_model', null, true);
		$this->load->model('wai_ak_forecasting_model', null, true);
		$this->load->model('wai_peta_jabatan_model', null, true);
		$this->load->model('wai_kp_reguler_model', null, true);
	}

    public function monitoring_angka_kredit()
	{
		$this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$users_id = $this->uri->segment(4);

		$list_pelaksana['ALL'] = 'Semua Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

        $list_tahun = array(
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

		$this->db->select("a.*, b.nama as satker, c.nama as timker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
		if ($users_id != '') {
			$this->db->where("a.users_id", $users_id);
		} else {
			$this->db->where("a.users_id", $this->auth->user_id());
		}
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("a.*, b.target as target_kp, b.target_kj, b.jabatan_eksisting, b.pangkat_eksisting, b.jabatan_target, b.pangkat_target", false);
		$this->db->from("z_wai_ak a");
		$this->db->join("z_wai_ak_jenjang b","a.jenjang_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.pegawai_nip", $users->nip);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun", "DESC");
		$angka_kredit = $this->db->get()->row();
		Template::set('angka_kredit', $angka_kredit);

		$this->db->select("*", false);
		$this->db->from("z_wai_ak_forecasting");
		$this->db->where("pegawai_nip", $users->nip);
		$this->db->where("deleted", 0);
		$this->db->order_by("created_on", "DESC");
		$forecasting = $this->db->get()->row();
		Template::set('forecasting', $forecasting);

        Template::set('tahun', date('Y'));
		Template::set('toolbar_title', 'Angka Kredit Pegawai');
		Template::render('materialize');
	}

	public function monitoring_angka_kredit_list()
    {
		$this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$tahun            = $this->input->post('tahun');
		$satker_id        = $this->input->post('satker_id');
        $tahun_sebelumnya = $tahun - 1;

        $list_bulan = array(
			'1'  => 'B01', 
			'2'  => 'B02', 
			'3'  => 'B03', 
			'4'  => 'B04', 
			'5'  => 'B05', 
			'6'  => 'B06', 
			'7'  => 'B07', 
			'8'  => 'B08', 
			'9'  => 'B09', 
			'10' => 'B10', 
			'11' => 'B11', 
			'12' => 'Tahunan', 
		);
		Template::set('list_bulan', $list_bulan);

        $result = $this->wai_ak_model->get_list($satker_id, $tahun);
		Template::set('result', $result);

        $list_nilai[''] = 'Pilih Nilai';
        $query_nilai = $this->db->query("SELECT * FROM z_wai_ak_penilaian WHERE deleted = 0 ORDER BY persentase DESC")->result();
        foreach ($query_nilai as $row) { $list_nilai[$row->id] = $row->nama; }
		Template::set('list_nilai', $list_nilai);

		Template::set('tahun', $tahun);
		Template::set('satker_id', $satker_id);
		Template::set('tahun_sebelumnya', $tahun_sebelumnya);
		Template::render();
    }

	public function monitoring_angka_kredit_referensi()
    {
		$this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$satker_id = $this->input->post('satker_id');
		$tahun     = $this->input->post('tahun');
		$result    = $this->wai_ak_model->get_list($satker_id, $tahun);
		Template::set('result', $result);
		Template::set('satker_id', $satker_id);
		Template::set('tahun', $tahun);
		Template::render();
    }

	public function monitoring_angka_kredit_referensi_form()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id = $this->input->post('id');

		$detail = $this->wai_ak_model->get_detail($id);
		Template::set('detail', $detail);

        $list_pegawai[''] = 'Pilih Pegawai';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_jenjang[''] = 'Pilih Jenjang';
        $query_jenjang = $this->db->query("SELECT * FROM z_wai_ak_jenjang WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_jenjang as $row) { $list_jenjang[$row->id] = $row->nama.' - '.$row->jabatan_eksisting; }
		Template::set('list_jenjang', $list_jenjang);

        $list_koefisien[''] = 'Pilih Koefisien';
        $query_koefisien = $this->db->query("SELECT * FROM z_wai_ak_koefisien WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_koefisien as $row) { $list_koefisien[$row->id] = $row->nama.' - '.($row->konversi * 1); }
		Template::set('list_koefisien', $list_koefisien);

        $list_bulan_pembagi = array(
			'' => 'Mengikuti Bulan Berjalan', 
			'1/12' => '1/12', 
			'2/12' => '2/12', 
			'3/12' => '3/12', 
			'4/12' => '4/12', 
			'5/12' => '5/12', 
			'6/12' => '6/12', 
			'7/12' => '7/12', 
			'8/12' => '8/12', 
			'9/12' => '9/12', 
			'10/12' => '10/12', 
			'11/12' => '11/12', 
			'12/12' => '12/12', 
		);
		Template::set('list_bulan_pembagi', $list_bulan_pembagi);

        $list_tahun = array(
			'' => 'Pilih Tahun', 
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

        if ($detail) { $tahun = $detail->tahun; } else { $tahun = date('Y'); }
		Template::set('tahun', $tahun);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Referensi Angka Kredit Pegawai');
		Template::render();
    }

	public function monitoring_angka_kredit_referensi_save()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id 	            = $this->input->post('id');
		$tahun 	            = $this->input->post('tahun');
		$pegawai_id 	    = $this->input->post('pegawai_id');
		$jenjang_id         = $this->input->post('jenjang_id');
		$bulan_pembagi      = $this->input->post('bulan_pembagi');
		$koefisien_id       = $this->input->post('koefisien_id');
		$nilai_saldo        = $this->input->post('nilai_saldo');
		$nilai_angka_kredit = $this->input->post('nilai_angka_kredit');

		$pegawai            = $this->wai_ak_model->get_master_pegawai_by_id($pegawai_id);
		$jenjang            = $this->wai_ak_model->get_master_jenjang($jenjang_id);
		$koefisien          = $this->wai_ak_model->get_master_koefisien($koefisien_id);

		$data = array(
            'tahun'              => $tahun, 
            'pegawai_id'         => $pegawai->id, 
            'pegawai_nip'        => $pegawai->nip, 
            'pegawai_nama'       => $pegawai->nama, 
            'jenjang_id'         => $jenjang->id, 
            'jenjang_nama'       => $jenjang->nama, 
            'jenjang_target'     => $jenjang->target, 
            'bulan_pembagi'      => $bulan_pembagi, 
            'koefisien_id'       => $koefisien->id, 
            'koefisien_konversi' => $koefisien->konversi, 
            'nilai_saldo'        => $nilai_saldo, 
            'nilai_angka_kredit' => $nilai_angka_kredit, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_ak", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_ak_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data referensi angka kredit pegawai berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data referensi angka kredit pegawai gagal disimpan';
        }

        die(json_encode($result));
    }

	public function monitoring_angka_kredit_referensi_delete()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id 	   = $this->input->post('id');
		$referensi = $this->wai_ak_model->get_detail($id);
        if ($referensi) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_ak", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data referensi angka kredit pegawai berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data referensi angka kredit pegawai gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data referensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

	public function monitoring_angka_kredit_forecasting()
    {
		$this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$satker_id = $this->input->post('satker_id');
		$result    = $this->wai_ak_forecasting_model->get_list($satker_id);
		Template::set('result', $result);
		Template::set('satker_id', $satker_id);
		Template::render('materialize');
    }

    public function monitoring_angka_kredit_forecasting_form()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id = $this->input->post('id');

		$detail = $this->wai_ak_forecasting_model->get_detail($id);
		Template::set('detail', $detail);

        $list_pegawai[''] = 'Pilih Pegawai';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_jenjang[''] = 'Pilih Jenjang';
        $query_jenjang = $this->db->query("SELECT * FROM z_wai_master_jabatan WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_jenjang as $row) { $list_jenjang[$row->nama] = $row->nama; }
		Template::set('list_jenjang', $list_jenjang);

        $list_bulan = array(
			'' => 'Pilih Bulan', 
			'B01' => 'B01', 
			'B02' => 'B02', 
			'B03' => 'B03', 
			'B04' => 'B04', 
			'B05' => 'B05', 
			'B06' => 'B06', 
			'B07' => 'B07', 
			'B08' => 'B08', 
			'B09' => 'B09', 
			'B10' => 'B10', 
			'B11' => 'B11', 
			'B12' => 'B12', 
		);
		Template::set('list_bulan', $list_bulan);

        $list_tahun = array(
			'' => 'Pilih Tahun', 
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

        if ($detail) { $tahun = $detail->tahun; } else { $tahun = date('Y'); }
		Template::set('tahun', $tahun);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Forecasting Angka Kredit Pegawai');
		Template::render();
    }

    public function monitoring_angka_kredit_forecasting_save()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id 	              = $this->input->post('id');
		$pegawai_id 	      = $this->input->post('pegawai_id');
		$jenjang_dituju       = $this->input->post('jenjang_dituju');
		$bulan1               = $this->input->post('bulan1');
		$tahun1               = $this->input->post('tahun1');
        $bulan2               = $this->input->post('bulan2');
		$tahun2               = $this->input->post('tahun2');
        $bulan3               = $this->input->post('bulan3');
		$tahun3               = $this->input->post('tahun3');
        $bulan4               = $this->input->post('bulan4');
		$tahun4               = $this->input->post('tahun4');
        $skenario1            = $bulan1.' '.$tahun1;
        $skenario2            = $bulan2.' '.$tahun2;
        $skenario3            = $bulan3.' '.$tahun3;
        $skenario4            = $bulan4.' '.$tahun4;
		$skenario1_keterangan = $this->input->post('skenario1_keterangan');
		$skenario2_keterangan = $this->input->post('skenario2_keterangan');
		$skenario3_keterangan = $this->input->post('skenario3_keterangan');
		$skenario4_keterangan = $this->input->post('skenario4_keterangan');
		$pegawai              = $this->wai_ak_model->get_master_pegawai_by_id($pegawai_id);

		$data = array(
            'pegawai_id'           => $pegawai->id, 
            'pegawai_nip'          => $pegawai->nip, 
            'pegawai_nama'         => $pegawai->nama, 
            'satker_id'            => $pegawai->inspektorat_id, 
            'jenjang_dituju'       => $jenjang_dituju, 
            'skenario1'            => $skenario1, 
            'skenario1_keterangan' => $skenario1_keterangan, 
            'skenario2'            => $skenario2, 
            'skenario2_keterangan' => $skenario2_keterangan, 
            'skenario3'            => $skenario3, 
            'skenario3_keterangan' => $skenario3_keterangan, 
            'skenario4'            => $skenario4, 
            'skenario4_keterangan' => $skenario4_keterangan, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_ak_forecasting", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_ak_forecasting_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data forecasting angka kredit pegawai berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data forecasting angka kredit pegawai gagal disimpan';
        }

        die(json_encode($result));
    }

    public function monitoring_angka_kredit_forecasting_delete()
    {
        $this->auth->restrict('Ewai.Bangkar.Monitoring_angka_kredit');
		$id 	     = $this->input->post('id');
		$forecasting = $this->wai_ak_forecasting_model->get_detail($id);
        if ($forecasting) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_ak_forecasting", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data forecasting angka kredit pegawai berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data forecasting angka kredit pegawai gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data forecasting tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }
}
