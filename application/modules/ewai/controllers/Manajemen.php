<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/manajemen';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('wai_ak_model', null, true);
		$this->load->model('wai_ak_detail_model', null, true);
		$this->load->model('wai_ak_kenaikan_model', null, true);
		$this->load->model('wai_ak_forecasting_model', null, true);
		$this->load->model('wai_peta_jabatan_model', null, true);
		$this->load->model('wai_kp_reguler_model', null, true);
		$this->load->model('wai_kategori_kompetensi_model', null, true);
		$this->load->model('wai_subkategori_kompetensi_model', null, true);
		$this->load->model('wai_jenis_kompetensi_model', null, true);
		$this->load->model('wai_subjenis_kompetensi_model', null, true);
		$this->load->model('wai_kompetensi_model', null, true);
		$this->load->model('wai_kelompok_kompetensi_model', null, true);
		$this->load->model('wai_subkelompok_kompetensi_model', null, true);
		$this->load->model('wai_gap_kompetensi_model', null, true);
		$this->load->model('wai_gap_kompetensi_detail_model', null, true);
		$this->load->model('wai_master_jabatan_model', null, true);
		$this->load->model('wai_saran_kompetensi_model', null, true);
        
        $this->load->model('crm/crm_posts_model', null, true);
        $this->load->model('crm/crm_posts_file_model', null, true);
	}

	public function angka_kredit()
	{
		$this->auth->restrict('Ewai.Manajemen.Angka_kredit');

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

        Template::set('tahun', date('Y'));
		Template::set('toolbar_title', 'Angka Kredit Pegawai');
		Template::render('materialize');
    }

    public function angka_kredit_list()
    {
		$this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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
			'12' => 'B12', 
			'13' => 'Tahunan', 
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

    public function angka_kredit_referensi()
    {
		$this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$satker_id = $this->input->post('satker_id');
		$tahun     = $this->input->post('tahun');
		$result    = $this->wai_ak_model->get_list($satker_id, $tahun);
		Template::set('result', $result);
		Template::set('satker_id', $satker_id);
		Template::set('tahun', $tahun);
		Template::render();
    }

    public function angka_kredit_referensi_form()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_referensi_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_referensi_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_forecasting()
    {
		$this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$satker_id = $this->input->post('satker_id');
		$result    = $this->wai_ak_forecasting_model->get_list($satker_id);
		Template::set('result', $result);
		Template::set('satker_id', $satker_id);
		Template::render();
    }

    public function angka_kredit_forecasting_form()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_forecasting_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_forecasting_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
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

    public function angka_kredit_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$id 	            = $this->input->post('id');
		$pegawai_nip 	    = $this->input->post('pegawai_nip');
		$tahun              = $this->input->post('tahun');
		$bulan              = $this->input->post('bulan');
		$penilaian_id       = $this->input->post('penilaian_id');

		$pegawai            = $this->wai_ak_model->get_master_pegawai_by_nip($pegawai_nip);
		$referensi          = $this->wai_ak_model->get_detail_by_nip($pegawai_nip, $tahun);
		$penilaian          = $this->wai_ak_model->get_master_penilaian($penilaian_id);
        $cek_recent_month   = $this->wai_ak_detail_model->get_detail($pegawai_nip, $tahun, $bulan);

        if ($referensi) { 
            $pembagi = $this->angka_kredit_pembagi($pegawai_nip, $tahun, $bulan);
            if ($cek_recent_month) {
                $bulan_pembagi = $this->angka_kredit_pembagi2($cek_recent_month->bulan_pembagi);
            } else {
                $bulan_pembagi = $pembagi['pembagi'];
            }
            $nilai_angka_kredit = $referensi->nilai_saldo + ((($referensi->koefisien_konversi * $penilaian->persentase) / 100) * $bulan_pembagi);
        } else { 
            $nilai_angka_kredit = 0;
        }

		$data = array(
            'satker_id'            => $pegawai->inspektorat_id, 
            'pegawai_id'           => $pegawai->id, 
            'pegawai_nip'          => $pegawai->nip, 
            'pegawai_nama'         => $pegawai->nama, 
            'bulan'                => $bulan, 
            'tahun'                => $tahun, 
            'jenjang_id'           => $referensi->jenjang_id, 
            'jenjang_nama'         => $referensi->jenjang_nama, 
            'jenjang_target'       => $referensi->jenjang_target * 1, 
            'penilaian_id'         => $penilaian->id, 
            'penilaian_nama'       => $penilaian->nama, 
            'penilaian_persentase' => $penilaian->persentase * 1, 
            'koefisien_id'         => $referensi->koefisien_id, 
            'koefisien_konversi'   => $referensi->koefisien_konversi * 1, 
            'nilai_saldo'          => $referensi->nilai_saldo * 1, 
            'nilai_angka_kredit'   => $nilai_angka_kredit, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_ak_detail", $data);
        } else {
            if ($cek_recent_month) {
                $data['modified_by']       = $this->auth->user_id();
                $data['modified_username'] = $this->auth->user_name();
                $data['modified_on']       = date('Y-m-d H:i:s', time());
                $this->db->where("id", $cek_recent_month->id);
                $hasil = $this->db->update("z_wai_ak_detail", $data);
            } else {
                $data['bulan_pembagi']    = $pembagi['bulan_pembagi'];
                $data['created_by']       = $this->auth->user_id();
                $data['created_username'] = $this->auth->user_name();
                $data['created_on']       = date('Y-m-d H:i:s', time());
                $hasil = $this->wai_ak_detail_model->insert($data);
                if ($pembagi['pembagi_next'] != '') {
			        $data_referensi['bulan_pembagi'] = $pembagi['pembagi_next'];
                }
            }
        }
        
        if ($hasil) {
            $last_detail = $this->wai_ak_detail_model->get_detail($pegawai->nip, $tahun, 'ALL');
            if ($referensi) {
			    $data_referensi['nilai_angka_kredit'] = $last_detail->nilai_angka_kredit * 1;
                $data_referensi['modified_by']       = $this->auth->user_id();
                $data_referensi['modified_username'] = $this->auth->user_name();
                $data_referensi['modified_on']       = date('Y-m-d H:i:s', time());
                $this->db->where("id", $referensi->id);
                $this->db->update("z_wai_ak", $data_referensi);
            }

            $result['nilai_angka_kredit_last'] = $last_detail->nilai_angka_kredit * 1;
            $result['nilai_angka_kredit']      = round($nilai_angka_kredit, 2);
            $result['status'] = 'success';
            $result['msg']    = 'Data angka kredit pegawai berhasil disimpan';
        } else {
            $result['nilai_angka_kredit_last'] = 0;
            $result['nilai_angka_kredit']      = 0;
            $result['status'] = 'error';
            $result['msg']    = 'Data angka kredit pegawai gagal disimpan';
        }

        die(json_encode($result));
    }

    public function angka_kredit_pembagi($pegawai_nip, $tahun, $bulan)
    {
        if ($bulan == '13') { $bulan = '12'; }

		$referensi = $this->wai_ak_model->get_detail_by_nip($pegawai_nip, $tahun);
        if ($referensi->bulan_pembagi != '') {
            $bulan_pembagi = $referensi->bulan_pembagi;
            if ($bulan_pembagi == '1/12') {
                $pembagi = (1 / 12);
                $pembagi_next = '2/12';
            } else if ($bulan_pembagi == '2/12') {
                $pembagi = (2 / 12);
                $pembagi_next = '3/12';
            } else if ($bulan_pembagi == '3/12') {
                $pembagi = (3 / 12);
                $pembagi_next = '4/12';
            } else if ($bulan_pembagi == '4/12') {
                $pembagi = (4 / 12);
                $pembagi_next = '5/12';
            } else if ($bulan_pembagi == '5/12') {
                $pembagi = (5 / 12);
                $pembagi_next = '6/12';
            } else if ($bulan_pembagi == '6/12') {
                $pembagi = (6 / 12);
                $pembagi_next = '7/12';
            } else if ($bulan_pembagi == '7/12') {
                $pembagi = (7 / 12);
                $pembagi_next = '8/12';
            } else if ($bulan_pembagi == '8/12') {
                $pembagi = (8 / 12);
                $pembagi_next = '9/12';
            } else if ($bulan_pembagi == '9/12') {
                $pembagi = (9 / 12);
                $pembagi_next = '10/12';
            } else if ($bulan_pembagi == '10/12') {
                $pembagi = (10 / 12);
                $pembagi_next = '11/12';
            } else if ($bulan_pembagi == '11/12') {
                $pembagi = (11 / 12);
                $pembagi_next = '12/12';
            } else if ($bulan_pembagi == '12/12') {
                $pembagi = (12 / 12);
                $pembagi_next = '';
            } else {
                $pembagi = 0;
                $pembagi_next = '';
            }
        } else {
            if ($bulan == '1') {
                $pembagi = (1 / 12);
            } else if ($bulan == '2') {
                $pembagi = (2 / 12);
            } else if ($bulan == '3') {
                $pembagi = (3 / 12);
            } else if ($bulan == '4') {
                $pembagi = (4 / 12);
            } else if ($bulan == '5') {
                $pembagi = (5 / 12);
            } else if ($bulan == '6') {
                $pembagi = (6 / 12);
            } else if ($bulan == '7') {
                $pembagi = (7 / 12);
            } else if ($bulan == '8') {
                $pembagi = (8 / 12);
            } else if ($bulan == '9') {
                $pembagi = (9 / 12);
            } else if ($bulan == '10') {
                $pembagi = (10 / 12);
            } else if ($bulan == '11') {
                $pembagi = (11 / 12);
            } else if ($bulan == '12') {
                $pembagi = (12 / 12);
            } else {
                $pembagi = 0;
            }
            $pembagi_next  = '';
            $bulan_pembagi = $bulan.'/12';
        }

        $data = array(
			'pembagi'       => $pembagi, 
			'pembagi_next'  => $pembagi_next, 
			'bulan_pembagi' => $bulan_pembagi, 
		);
        return $data;
    }

    public function angka_kredit_pembagi2($bulan_pembagi)
    {
        if ($bulan_pembagi == '1/12') {
            $pembagi = (1 / 12);
        } else if ($bulan_pembagi == '2/12') {
            $pembagi = (2 / 12);
        } else if ($bulan_pembagi == '3/12') {
            $pembagi = (3 / 12);
        } else if ($bulan_pembagi == '4/12') {
            $pembagi = (4 / 12);
        } else if ($bulan_pembagi == '5/12') {
            $pembagi = (5 / 12);
        } else if ($bulan_pembagi == '6/12') {
            $pembagi = (6 / 12);
        } else if ($bulan_pembagi == '7/12') {
            $pembagi = (7 / 12);
        } else if ($bulan_pembagi == '8/12') {
            $pembagi = (8 / 12);
        } else if ($bulan_pembagi == '9/12') {
            $pembagi = (9 / 12);
        } else if ($bulan_pembagi == '10/12') {
            $pembagi = (10 / 12);
        } else if ($bulan_pembagi == '11/12') {
            $pembagi = (11 / 12);
        } else if ($bulan_pembagi == '12/12') {
            $pembagi = (12 / 12);
        } else {
            $pembagi = 0;
        }
        
        return $pembagi;
    }

    public function angka_kredit_kenaikan_form()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$tahun       = $this->input->post('tahun');
		$kategori    = $this->input->post('kategori');
		$pegawai_id  = $this->input->post('pegawai_id');
		$pegawai_nip = $this->input->post('pegawai_nip');

		$header = $this->wai_ak_model->get_detail_by_nip($pegawai_nip, $tahun);
		Template::set('header', $header);

        $list_jenjang[''] = 'Pilih Pangkat';
        $query_jenjang = $this->db->query("SELECT * FROM z_wai_ak_jenjang WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_jenjang as $row) { $list_jenjang[$row->id] = $row->nama; }
		Template::set('list_jenjang', $list_jenjang);

        $list_koefisien[''] = 'Pilih Jenjang';
        $query_koefisien = $this->db->query("SELECT * FROM z_wai_ak_koefisien WHERE deleted = 0 ORDER BY konversi")->result();
        foreach ($query_koefisien as $row) { $list_koefisien[$row->id] = $row->nama; }
		Template::set('list_koefisien', $list_koefisien);

        $list_bulan = array(
			''   => 'Pilih Bulan', 
			'1'  => 'Januari', 
			'2'  => 'Februari', 
			'3'  => 'Maret', 
			'4'  => 'April', 
			'5'  => 'Mei', 
			'6'  => 'Juni', 
			'7'  => 'Juli', 
			'8'  => 'Agustus', 
			'9'  => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

        $list_tahun = array(
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('kategori', $kategori);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('pegawai_nip', $pegawai_nip);
		Template::set('toolbar_title', 'Form Kenaikan '.ucwords(strtolower($kategori)).' Pegawai');
		Template::render();
    }

    public function angka_kredit_kenaikan_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$kategori 	        = $this->input->post('kategori');
		$pegawai_id 	    = $this->input->post('pegawai_id');
		$pegawai_nip 	    = $this->input->post('pegawai_nip');
		$bulan              = $this->input->post('bulan');
		$tahun              = $this->input->post('tahun');
		$jenjang_id         = $this->input->post('jenjang_id');
		$koefisien_id       = $this->input->post('koefisien_id');
		$nilai_saldo        = $this->input->post('nilai_saldo');
		$nilai_angka_kredit = $this->input->post('nilai_angka_kredit');
		$keterangan         = $this->input->post('keterangan');

        if ($kategori == 'PANGKAT & JENJANG') {
            $data[] = array(
                'kategori'           => 'PANGKAT', 
                'pegawai_id'         => $pegawai_id, 
                'pegawai_nip'        => $pegawai_nip, 
                'bulan'              => $bulan, 
                'tahun'              => $tahun, 
                'jenjang_id'         => $jenjang_id, 
                'koefisien_id'       => $koefisien_id, 
                'nilai_saldo'        => $nilai_saldo, 
                'nilai_angka_kredit' => $nilai_angka_kredit, 
                'keterangan'         => $keterangan, 
                'created_by'         => $this->auth->user_id(), 
                'created_username'   => $this->auth->user_name(), 
                'created_on'         => date('Y-m-d H:i:s', time()), 
            );

            $data[] = array(
                'kategori'           => 'JENJANG', 
                'pegawai_id'         => $pegawai_id, 
                'pegawai_nip'        => $pegawai_nip,  
                'bulan'              => $bulan, 
                'tahun'              => $tahun, 
                'jenjang_id'         => $jenjang_id, 
                'koefisien_id'       => $koefisien_id, 
                'nilai_saldo'        => $nilai_saldo, 
                'nilai_angka_kredit' => $nilai_angka_kredit, 
                'keterangan'         => $keterangan, 
                'created_by'         => $this->auth->user_id(), 
                'created_username'   => $this->auth->user_name(), 
                'created_on'         => date('Y-m-d H:i:s', time()), 
            );
        } else {
            $data[] = array(
                'kategori'           => 'PANGKAT', 
                'pegawai_id'         => $pegawai_id, 
                'pegawai_nip'        => $pegawai_nip, 
                'bulan'              => $bulan, 
                'tahun'              => $tahun, 
                'jenjang_id'         => $jenjang_id, 
                'koefisien_id'       => $koefisien_id, 
                'nilai_saldo'        => $nilai_saldo, 
                'nilai_angka_kredit' => $nilai_angka_kredit, 
                'keterangan'         => $keterangan, 
                'created_by'         => $this->auth->user_id(), 
                'created_username'   => $this->auth->user_name(), 
                'created_on'         => date('Y-m-d H:i:s', time()), 
            );
        }
        $hasil = $this->wai_ak_kenaikan_model->insert_batch($data);
        if ($hasil) {
            // UPDATE HEADER
		    $cek = $this->wai_ak_model->get_detail_by_nip($pegawai_nip, $tahun);
            if ($cek) {
                $jenjang   = $this->wai_ak_model->get_master_jenjang($jenjang_id);
		        $koefisien = $this->wai_ak_model->get_master_koefisien($koefisien_id);
                $data_header = array(
                    'jenjang_id'         => $jenjang->id, 
                    'jenjang_nama'       => $jenjang->nama, 
                    'jenjang_target'     => $jenjang->target, 
                    'koefisien_id'       => $koefisien->id, 
                    'koefisien_konversi' => $koefisien->konversi, 
                    'modified_by'        => $this->auth->user_id(), 
                    'modified_username'  => $this->auth->user_name(), 
                    'modified_on'        => date('Y-m-d H:i:s', time()), 
                );
                if ($jenjang->reset == 1) {
                    $data_header['bulan_pembagi']      = '1/12';
                    $data_header['nilai_saldo']        = 0;
                    $data_header['nilai_angka_kredit'] = 0;
                } else {
                    $data_header['nilai_angka_kredit'] = $nilai_angka_kredit;
                    $data_header['nilai_saldo']        = $nilai_saldo;
                }

                $this->db->where("id", $cek->id);
                $this->db->update("z_wai_ak", $data_header);
            }

            $result['status'] = 'success';
            $result['msg']    = 'Data kenaikan '.$kategori.' pegawai berhasil disubmit';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kenaikan '.$kategori.' pegawai gagal disubmit';
        }

        die(json_encode($result));
    }

    public function angka_kredit_closing()
    {
        $this->auth->restrict('Ewai.Manajemen.Angka_kredit');
		$tahun            = $this->input->post('tahun');
        $tahun_berikutnya = $tahun + 1;
		$pegawai_nip      = $this->input->post('pegawai_nip');
        $referensi        = $this->wai_ak_model->get_detail_by_nip($pegawai_nip, $tahun);
        $ak_lastyear      = $this->wai_ak_detail_model->get_detail($pegawai_nip, $tahun, 13);
        if ($referensi) { 
            $data = array(
                'tahun'              => $tahun_berikutnya, 
                'pegawai_id'         => $referensi->pegawai_id, 
                'pegawai_nip'        => $referensi->pegawai_nip, 
                'pegawai_nama'       => $referensi->pegawai_nama, 
                'jenjang_id'         => $referensi->jenjang_id, 
                'jenjang_nama'       => $referensi->jenjang_nama, 
                'jenjang_target'     => $referensi->jenjang_target, 
                'bulan_pembagi'      => '', 
                'koefisien_id'       => $referensi->koefisien_id, 
                'koefisien_konversi' => $referensi->koefisien_konversi, 
                'nilai_saldo'        => $ak_lastyear->nilai_angka_kredit, 
                'nilai_angka_kredit' => $ak_lastyear->nilai_angka_kredit, 
                'created_by'         => $this->auth->user_id(), 
                'created_username'   => $this->auth->user_name(), 
                'created_on'         => date('Y-m-d H:i:s', time()), 
            );
            $hasil = $this->wai_ak_model->insert($data);
            if ($hasil) {
                $data2['closing']           = 1;
                $data2['modified_by']       = $this->auth->user_id();
                $data2['modified_username'] = $this->auth->user_name();
                $data2['modified_on']       = date('Y-m-d H:i:s', time());
                $this->db->where("id", $referensi->id);
                $this->db->update("z_wai_ak", $data2);

                $result['status'] = 'success';
                $result['msg']    = 'Data angka kredit pegawai berhasil disimpan';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data angka kredit pegawai gagal disimpan';
            }
        } else { 
            $result['status'] = 'error';
            $result['msg']    = 'Data angka kredit pegawai gagal disimpan';
        }

        die(json_encode($result));
    }

    public function peta_jabatan()
	{
		$this->auth->restrict('Ewai.Manajemen.Peta_jabatan');

		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id != 2 ORDER BY kode")->result();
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

        Template::set('tahun', date('Y'));
		Template::set('toolbar_title', 'Peta Jabatan');
		Template::render('materialize');
    }

    public function peta_jabatan_list()
	{
		$this->auth->restrict('Ewai.Manajemen.Peta_jabatan');
        $tahun     = $this->input->post('tahun');
		$satker_id = $this->input->post('satker_id');

		$result = $this->wai_peta_jabatan_model->get_list($tahun, $satker_id);
        Template::set('result', $result);

		$satker = $this->wai_peta_jabatan_model->get_satker($satker_id);
        Template::set('satker', $satker);

        Template::set('tahun', $tahun);
        Template::set('satker_id', $satker_id);
		Template::render();
    }

    public function peta_jabatan_rekap()
	{
		$this->auth->restrict('Ewai.Manajemen.Peta_jabatan');
        $tahun     = $this->input->post('tahun');

		$result = $this->wai_peta_jabatan_model->get_list_group($tahun);
        Template::set('result', $result);

		$list_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id != 2 ORDER BY kode")->result();
        Template::set('list_satker', $list_satker);

        Template::set('tahun', $tahun);
		Template::render();
    }
    
    public function peta_jabatan_form()
    {
		$this->auth->restrict('Ewai.Manajemen.Peta_jabatan');
		$tahun     = $this->input->post('tahun');
		$satker_id = $this->input->post('satker_id');
		$id        = $this->input->post('id');

		$detail = $this->wai_peta_jabatan_model->get_detail($id);
		Template::set('detail', $detail);

        $list_jabatan[''] = 'Pilih Jabatan';
        $query_jabatan = $this->db->query("SELECT * FROM z_wai_master_jabatan WHERE deleted = 0")->result();
        foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
		Template::set('list_jabatan', $list_jabatan);

        $list_tahun = array(
			'' => 'Pilih Tahun', 
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

        if ($detail) { $tahun = $detail->tahun; }

		Template::set('tahun', $tahun);
		Template::set('satker_id', $satker_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Peta Jabatan');
		Template::render();
    }

    public function peta_jabatan_save()
    {
		$this->auth->restrict('Ewai.Manajemen.Peta_jabatan');
		$id                 = $this->input->post('id');
		$tahun              = $this->input->post('tahun');
		$satker_id          = $this->input->post('satker_id');
		$jabatan_id         = $this->input->post('jabatan_id');
		$abk                = $this->input->post('abk');
		$bezetting          = $this->input->post('bezetting');
		$pns                = $this->input->post('pns');
		$cpns               = $this->input->post('cpns');
		$pppk               = $this->input->post('pppk');
		$peruntukan_formasi = $this->input->post('peruntukan_formasi');
		$keterangan_pegawai = $this->input->post('keterangan_pegawai');
        $jabatan            = $this->wai_peta_jabatan_model->get_jabatan_master($jabatan_id);
        $data = array(
            'tahun'              => $tahun, 
            'satker_id'          => $satker_id, 
            'jabatan_id'         => $jabatan->id, 
            'jabatan_nama'       => $jabatan->nama, 
            'abk'                => $abk, 
            'bezetting'          => $bezetting, 
            'pns'                => $pns, 
            'cpns'               => $cpns, 
            'pppk'               => $pppk, 
            'peruntukan_formasi' => $peruntukan_formasi, 
            'keterangan_pegawai' => $keterangan_pegawai, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_peta_jabatan", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_peta_jabatan_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data peta jabatan berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data peta jabatan gagal disimpan';
        }

        die(json_encode($result));
    }

    public function peta_jabatan_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Peta_jabatan');
		$id  = $this->input->post('id');
		$cek = $this->wai_peta_jabatan_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_peta_jabatan", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data jabatan berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data jabatan gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data jabatan tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

    public function kp_reguler()
	{
		$this->auth->restrict('Ewai.Manajemen.Kp_reguler');

        $list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('toolbar_title', 'Kenaikan Pangkat Reguler');
		Template::render('materialize');
    }

    public function kp_reguler_list()
	{
		$this->auth->restrict('Ewai.Manajemen.Kp_reguler');
		$satker_id = $this->input->post('satker_id');

        $result = $this->wai_kp_reguler_model->get_list($satker_id);
		Template::set('result', $result);

		Template::set('satker_id', $satker_id);
		Template::render();
    }

    public function kp_reguler_form()
	{
		$this->auth->restrict('Ewai.Manajemen.Kp_reguler');
		$id = $this->input->post('id');

        $detail = $this->wai_kp_reguler_model->get_detail($id);
		Template::set('detail', $detail);

        $list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_pangkat[''] = 'Pilih Pangkat';
		$query_pangkat = $this->db->query("SELECT * FROM z_wai_ak_jenjang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pangkat as $row) { $list_pangkat[$row->id] = $row->nama; }
		Template::set('list_pangkat', $list_pangkat);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Kelola Kenaikan Pangkat Reguler');
		Template::render('materialize');
    }

    public function kp_reguler_save()
	{
		$this->auth->restrict('Ewai.Manajemen.Kp_reguler');
		$id          = $this->input->post('id');
		$pegawai_nip = $this->input->post('pegawai_nip');
		$jenjang_id  = $this->input->post('jenjang_id');
		$tmt_awal    = $this->input->post('tmt_awal');
		$tmt_akhir   = $this->input->post('tmt_akhir');
		$keterangan  = $this->input->post('keterangan');

        $data = array(
            'pegawai_nip' => $pegawai_nip,
            'jenjang_id'  => $jenjang_id,
            'tmt_awal'    => $tmt_awal,
            'tmt_akhir'   => $tmt_akhir,
            'keterangan'  => $keterangan,
        );

        if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kp_reguler", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_kp_reguler_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kenaikan pangkat reguler pegawai berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kenaikan pangkat reguler pegawai gagal disimpan';
        }

        die(json_encode($result));
    }

    public function kp_reguler_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Kp_reguler');
		$id     = $this->input->post('id');
        $detail = $this->wai_kp_reguler_model->get_detail($id);
        if ($detail) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kp_reguler", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data kenaikan pangkat reguler pegawai berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data kenaikan pangkat reguler pegawai gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kenaikan pangkat reguler tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

    public function konten() 
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
       
        if ($this->input->post('cari')) {
            $tanggal_awal  = $this->input->post('tanggal_awal');
            $tanggal_akhir = $this->input->post('tanggal_akhir');
            $type          = $this->input->post('type');
            $status        = $this->input->post('status');
        } else {
            $tanggal_awal  = date('Y-01-01');
            $tanggal_akhir = date('Y-m-t');
            $type          = 'ALL';
            $status        = 'ALL';
        }   

        $list_kategori = array(
            'ALL'         => 'Pilih Semua',
            'BEASISWA'    => 'Beasiswa',
            'DIKLAT'      => 'Penawaran Diklat',
            'SELEKSI JPT' => 'Seleksi JPT',
            'UJI KOMPETENSI' => 'Uji Kompetensi',
            'LAINNYA'     => 'Lainnya',
        );
        Template::set('list_kategori', $list_kategori);

        $list_status = array(
            'ALL' => 'Pilih Semua',
            '0'   => 'Draft',
            '1'   => 'Publish',
        );
        Template::set('list_status', $list_status);

        $result = $this->crm_posts_model->get_list_posts_ewai($tanggal_awal, $tanggal_akhir, $type, $status);
        Template::set('result', $result);

        Template::set('tanggal_awal', $tanggal_awal);
        Template::set('tanggal_akhir', $tanggal_akhir);
        Template::set('type', $type);
        Template::set('status', $status);
		Template::set('toolbar_title', 'Daftar Konten');
		Template::render('materialize');
	}

    public function konten_list() 
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
        $tanggal_awal  = $this->input->post('tanggal_awal');
        $tanggal_akhir = $this->input->post('tanggal_akhir');
        $type          = $this->input->post('type');
        $status        = $this->input->post('status');
       
        $result = $this->crm_posts_model->get_list_posts_ewai($tanggal_awal, $tanggal_akhir, $type, $status);
        Template::set('result', $result);

        Template::set('tanggal_awal', $tanggal_awal);
        Template::set('tanggal_akhir', $tanggal_akhir);
        Template::set('type', $type);
        Template::set('status', $status);
		Template::render();
	}

    public function konten_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
		$id     = $this->input->post('id');
		$detail = $this->crm_posts_model->get_detail_posts($id);
        $file   = $this->crm_posts_model->get_list_posts_file($id, 'ALL');
		Template::set('id', $id);
		Template::set('detail', $detail);
		Template::set('file', $file);

        $list_type = array(
			''            => 'Pilih',
			'BEASISWA'    => 'Beasiswa',
			'DIKLAT'      => 'Penawaran Diklat',
            'SELEKSI JPT' => 'Seleksi JPT',
            'UJI KOMPETENSI' => 'Uji Kompetensi',
            'LAINNYA'     => 'Lainnya',
		);
		Template::set('list_type', $list_type);

		$list_popup = array(
			'0' => 'TIDAK',
			'1' => 'YA',
		);
		Template::set('list_popup', $list_popup);

        $list_status = array(
			'0' => 'DRAFT',
			'1' => 'PUBLISH',
		);
		Template::set('list_status', $list_status);

        $list_author[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_author[$row->id] = $row->nama; }
		Template::set('list_author', $list_author);

		$users = $this->crm_posts_model->get_data_pegawai($this->auth->user_id());
        if ($detail) {
            $author = $detail->author;
        } else {
            $author = $users->id;
        }
		Template::set('author', $author);

        Template::set('toolbar_title', 'Kelola Konten');
		Template::render();
	}

    public function konten_preview()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
		$konten_id = base64_decode($this->uri->segment(4));
		$detail  = $this->crm_posts_model->get_detail_posts($konten_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($konten_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($konten_id, '1');
		Template::set('thumbnail', $thumbnail);

        Template::set('toolbar_title', 'Preview Konten');
		Template::render();
	}

	public function konten_view()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
		$konten_id = base64_decode($this->uri->segment(4));
		
		$detail  = $this->crm_posts_model->get_detail_posts($konten_id);
		Template::set('detail', $detail);

		$views     = $this->crm_posts_model->get_list_posts_view($konten_id);
		Template::set('views', $views);

        Template::set('toolbar_title', $detail->title);
		Template::render();
	}

    public function konten_thumbnail()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
		$konten_id = base64_decode($this->uri->segment(4));
		$detail    = $this->crm_posts_model->get_detail_posts($konten_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file_thumbnail($konten_id);
		Template::set('file', $file);

		Template::set('konten_id', $konten_id);
        Template::set('toolbar_title', 'Set Thumbnail');
		Template::render();
	}
    
    public function konten_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');

        $id           = $this->input->post('id');
		$title        = $this->input->post('title');
		$content      = $this->input->post('content');
		$author       = $this->input->post('author');
		$type         = $this->input->post('type');
		$category_id  = $this->input->post('category_id');
		$popup  	  = $this->input->post('popup');
		$status       = $this->input->post('status');
		$published_at = $this->input->post('published_at');
		$expired_at   = $this->input->post('expired_at');
		
		if ($published_at != '') {
			$published_at = $published_at;
		} else {
			$published_at = null;
		}

        if ($expired_at != '') {
			$expired_at = $expired_at;
		} else {
			$expired_at = null;
		}

		$data = array(
			"title"        => $title,
			"content"      => $content,
			"author"       => $author,
			"type"         => $type,
			"category_id"  => $category_id,
			"popup"  	   => $popup,
			"status"       => $status,
			"published_at" => $published_at,
			"expired_at"   => $expired_at,
		);

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $this->db->update("z_crm_posts", $data);
            $post_id = $id;
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $post_id = $this->crm_posts_model->insert($data);
        }

        $uploaddir 	= './uploads/lampiran/posts/';
        $fileStatus = false;

        $config = array(
            'upload_path'   => $uploaddir,
            'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
            'remove_spaces' => FALSE,
            'overwrite'     => TRUE,
        );
        $this->load->library('upload', $config);
        $files = array();
        foreach ($_FILES['files']['error'] as $key => $error) {
            if ($error == UPLOAD_ERR_OK) {
                $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                $size_file              = $_FILES['files']['size'][$key];
                $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                $files[]                = $nama_file;
                $config['file_name']    = $nama_file;
                $this->upload->initialize($config);

                if ($this->upload->do_upload('files[]')) {
                    $upload = $this->upload->data();
                    // Validasi MIME type dan isi file
                    $file_path = $upload['full_path'];
                    $result_file = check_file_content($file_path);
                    if ($result_file['status']) {
                        $fileStatus = true;
                    } else {
                        $fileStatus = false;
                        $error = array('error' => $result_file['error']);
                        unlink($file_path); // Hapus file yang tidak valid
                    }
                    if ($fileStatus) {
                        $data_file = array(
                            "post_id"    => $post_id,
                            "keterangan" => null,
                        );
                        $data_file['file_pendukung']   = $upload['file_name'];
                        $data_file['file_ukuran']      = $size_file;
                        $data_file['file_tipe']        = strtolower($ext_file);
                        $data_file['created_by']       = $this->auth->user_id();
                        $data_file['created_username'] = $this->auth->user_name();
                        $data_file['created_on']       = date('Y-m-d H:i:s', time());
                        $this->crm_posts_file_model->insert($data_file);
                    }
                }
            }
        }

        if ($post_id != '') {
            $result['status'] = 'success';
            $result['msg']    = 'Konten berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Konten gagal disimpan. Pastikan file yang diunggah sesuai dengan ketentuan.';
        }

        die(json_encode($result));
	}
    
    public function konten_delete()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
        
        $id = $this->input->post('id');
		$cek = $this->crm_posts_model->get_detail_posts($id);
		if ($cek) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts", $data);
			if($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Berhasil menghapus konten';
			} else {
                $result['status'] = 'error';
                $result['msg']    = 'Gagal menghapus konten';
			}
		} else {
            $result['status'] = 'error';
            $result['msg']    = 'Gagal menghapus konten dikarenakan tidak terdapat didalam database';
		}

        die(json_encode($result));
	}

    public function konten_file_delete()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
        $id        = $this->input->post('id');
		$cek       = $this->crm_posts_model->get_detail_posts_file($id);
		if ($cek) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts_file", $data);
			if($hasil) {
                $dir = './uploads/lampiran/post/' . $cek->file_pendukung;
				unlink($dir);

                $result['status'] = 'success';
                $result['msg']    = 'Berhasil menghapus file konten';
			} else {
                $result['status'] = 'error';
                $result['msg']    = 'Gagal menghapus file konten';
			}
		} else {
            $result['status'] = 'error';
            $result['msg']    = 'Gagal menghapus file konten dikarenakan tidak terdapat didalam database';
		}

        die(json_encode($result));
	}
    
    public function konten_file_thumbnail_save()
	{
		$this->auth->restrict('Ewai.Manajemen.Konten');
		$id        = $this->input->post('id');
		$konten_id = $this->input->post('konten_id');
		$thumbnail = $this->input->post('thumbnail');
		$cek       = $this->crm_posts_model->get_detail_posts_file($id);
		if ($cek) {
			$data2['thumbnail'] = 0;
            $this->db->where("post_id", $konten_id);
			$this->db->update("z_crm_posts_file", $data2);
            
			$data['thumbnail']         = $thumbnail;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts_file", $data);
			if($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Berhasil menyimpan thumbnail konten';
			} else {
                $result['status'] = 'error';
                $result['msg']    = 'Gagal menyimpan thumbnail konten';
			}
		} else {
            $result['status'] = 'error';
            $result['msg']    = 'Gagal menyimpan thumbnail konten dikarenakan tidak terdapat didalam database';
		}

        die(json_encode($result));
	}

    public function cascading_kompetensi() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $tahun = date('Y');

        $list_tahun = array(
            date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
            date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
            date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
            date('Y')                       => date('Y'),
            date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
        );
        Template::set('list_tahun', $list_tahun);

        $tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-m-t');
		$kategori      = 'ALL';
		$nip           = 'ALL';
		$satker        = 'ALL';
		$kompetensi    = 'ALL';
		$status        = 'ALL';

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'1'   => 'Sudah Dimapping',
			'0'   => 'Belum Dimapping',
		);
		Template::set('list_status', $list_status);

		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

        $list_kompetensi['ALL'] = 'Pilih Semua';
		$query_kompetensi = $this->db->query("SELECT * FROM z_wai_kompetensi WHERE deleted = 0 ORDER BY kategori_id, subkategori_id, jenis_id, subjenis_id, nama")->result();
		foreach ($query_kompetensi as $row) { $list_kompetensi[$row->id] = $row->nama; }
		Template::set('list_kompetensi', $list_kompetensi);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('kompetensi', $kompetensi);
		Template::set('status', $status);

        Template::set('tahun', $tahun);
		Template::set('toolbar_title', 'Cascading Kompetensi');
		Template::render('materialize');
	}

    public function cascading_kompetensi_mapping() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$nip           = $this->input->post('nip');
		$satker        = $this->input->post('satker');
		$kompetensi    = $this->input->post('kompetensi');
		$status        = $this->input->post('status');
		
		$result = $this->wai_kompetensi_model->get_list_mapping($tanggal_awal, $tanggal_akhir, $kategori, $nip, $satker, $kompetensi, $status);
		Template::set('result', $result);

        $list_kompetensi['0'] = 'Belum Di Mapping';
		$query_kompetensi = $this->db->query("SELECT * FROM z_wai_kompetensi WHERE deleted = 0 ORDER BY kategori_id, subkategori_id, jenis_id, subjenis_id, nama")->result();
		foreach ($query_kompetensi as $row) { $list_kompetensi[$row->id] = $row->nama; }
		Template::set('list_kompetensi', $list_kompetensi);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('kompetensi', $kompetensi);
		Template::set('status', $status);
		Template::render();
	}

    public function cascading_kompetensi_mapping_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
		$diklat_id       = $this->input->post('diklat_id');
		$kompetensi_id   = $this->input->post('kompetensi_id');
		$kompetensi_nama = $this->input->post('kompetensi_nama');

        $data['kompetensi_id']     = $kompetensi_id;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $diklat_id);
        $hasil = $this->db->update("z_wai_diklat", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data pelatihan berhasil dimapping ke kategori kompetensi <b>'.$kompetensi_nama.'</b>';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data pelatihan gagal dimapping';
        }

        die(json_encode($result));
	}

    public function cascading_kompetensi_list() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $tahun = $this->input->post('tahun');

        $result = $this->wai_kategori_kompetensi_model->get_list();
        Template::set('result', $result);
       
        Template::set('tahun', $tahun);
		Template::render();
	}

    public function cascading_kategori_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');

		$id     = $this->input->post('id');
		$detail = $this->wai_kategori_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Kategori Kompetensi');
		Template::render();
	}

    public function cascading_subkategori_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
		$id          = $this->input->post('id');
		$detail      = $this->wai_subkategori_kompetensi_model->get_detail($id);

        $list_kategori['0'] = 'Pilih Kategori';
        $query_kategori = $this->wai_kategori_kompetensi_model->get_list();
		foreach ($query_kategori as $row) { $list_kategori[$row->id] = $row->nama; }
		Template::set('list_kategori', $list_kategori);
        
		Template::set('id', $id);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Sub Kategori Kompetensi');
		Template::render();
	}

    public function cascading_jenis_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');

		$id             = $this->input->post('id');
		$detail         = $this->wai_jenis_kompetensi_model->get_detail($id);

        $list_subkategori['0'] = 'Pilih Sub Kategori';
        $query_subkategori = $this->wai_subkategori_kompetensi_model->get_list();
		foreach ($query_subkategori as $row) { $list_subkategori[$row->id] = $row->nama; }
		Template::set('list_subkategori', $list_subkategori);
        
		Template::set('id', $id);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Jenis Kompetensi');
		Template::render();
	}

    public function cascading_subjenis_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');

		$id       = $this->input->post('id');
		$detail   = $this->wai_subjenis_kompetensi_model->get_detail($id);

        $list_jenis['0'] = 'Pilih Jenis';
        $query_jenis = $this->wai_jenis_kompetensi_model->get_list();
		foreach ($query_jenis as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

        $list_status = array(
            '0' => 'Untuk Semua Pegawai',
            '1' => 'Khusus Auditor',
            '2' => 'Khusus Non Auditor',
        );
        Template::set('list_status', $list_status);
        
		Template::set('id', $id);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Sub Jenis Kompetensi');
		Template::render();
	}

    public function cascading_kompetensi_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');

		$id       = $this->input->post('id');
		$detail   = $this->wai_kompetensi_model->get_detail($id);
        if ($detail) {
            $tahun = $detail->tahun;
        } else {
            $tahun = date('Y');
        }

        $list_tahun = array(
            ''                              => 'Pilih Tahun',
            date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
            date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
            date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
            date('Y')                       => date('Y'),
            date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
        );
        Template::set('list_tahun', $list_tahun);

        $list_kategori['0'] = 'Pilih Kategori';
        $query_kategori = $this->wai_kategori_kompetensi_model->get_list();
		foreach ($query_kategori as $row) { $list_kategori[$row->id] = $row->nama; }
		Template::set('list_kategori', $list_kategori);

        $list_subkategori['0'] = 'Pilih Sub Kategori';
        $query_subkategori = $this->wai_subkategori_kompetensi_model->get_list();
		foreach ($query_subkategori as $row) { $list_subkategori[$row->id] = $row->nama; }
		Template::set('list_subkategori', $list_subkategori);

        $list_jenis['0'] = 'Pilih Jenis';
        $query_jenis = $this->wai_jenis_kompetensi_model->get_list();
		foreach ($query_jenis as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

        $list_subjenis['0'] = 'Pilih Sub Jenis';
        $query_subjenis = $this->wai_subjenis_kompetensi_model->get_list();
		foreach ($query_subjenis as $row) { $list_subjenis[$row->id] = $row->nama; }
		Template::set('list_subjenis', $list_subjenis);
        
		Template::set('id', $id);
		Template::set('tahun', $tahun);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Kompetensi');
		Template::render();
	}

    public function cascading_kategori_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
		$id   = $this->input->post('id');
		$nama = $this->input->post('nama');

        $data = array(
            'nama' => $nama, 
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kategori_kompetensi", $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_kategori_kompetensi_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kategori kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kategori kompetensi gagal disimpan';
        }

        die(json_encode($result));
	}

    public function cascading_subkategori_save() 
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id          = $this->input->post('id');
        $kategori_id = $this->input->post('kategori_id');
        $nama        = $this->input->post('nama');

        $data = array(
            'kategori_id' => $kategori_id, 
            'nama'        => $nama, 
        );
        
        if ($id == '' || $id == '0') {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_subkategori_kompetensi_model->insert($data);
        } else {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_subkategori_kompetensi", $data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub kategori kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kategori kompetensi gagal disimpan';
        }

        die(json_encode($result));
    }

    public function cascading_jenis_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id             = $this->input->post('id');
        $subkategori_id = $this->input->post('subkategori_id');
        $nama           = $this->input->post('nama');
        $data = array(
            'subkategori_id' => $subkategori_id, 
            'nama'           => $nama, 
        );
        if ($id == '' || $id == '0') {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_jenis_kompetensi_model->insert($data);
        } else {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_jenis_kompetensi", $data);
        }
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data jenis kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data jenis kompetensi gagal disimpan';
        }
        die(json_encode($result));
    }

    public function cascading_subjenis_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id             = $this->input->post('id');
        $jenis_id       = $this->input->post('jenis_id');
        $nama           = $this->input->post('nama');
        $status         = $this->input->post('status');
        $data = array(
            'jenis_id' => $jenis_id, 
            'nama'     => $nama, 
            'status'   => $status,
        );
        if ($id == '' || $id == '0') {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_subjenis_kompetensi_model->insert($data);
        } else {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_subjenis_kompetensi", $data);
        }
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub jenis kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub jenis kompetensi gagal disimpan';
        }
        die(json_encode($result));
    }

    public function cascading_kompetensi_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id             = $this->input->post('id');
        $tahun          = $this->input->post('tahun');
        $kategori_id    = $this->input->post('kategori_id');
        $subkategori_id = $this->input->post('subkategori_id');
        $jenis_id       = $this->input->post('jenis_id');
        $subjenis_id    = $this->input->post('subjenis_id');
        $nama           = $this->input->post('nama');
        $data = array(
            'tahun'          => $tahun, 
            'kategori_id'    => $kategori_id, 
            'subkategori_id' => $subkategori_id, 
            'subjenis_id'    => $subjenis_id,
            'jenis_id'       => $jenis_id, 
            'nama'           => $nama, 
        );
        if ($id == '' || $id == '0') {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_kompetensi_model->insert($data);
        } else {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kompetensi", $data);
        }
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kompetensi gagal disimpan';
        }
        die(json_encode($result));
    }

    public function cascading_kategori_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id = $this->input->post('id');
        $data['deleted']           = 1;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_wai_kategori_kompetensi", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kategori kompetensi berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kategori kompetensi gagal dihapus';
        }
        die(json_encode($result));
    }

    public function cascading_subkategori_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id = $this->input->post('id');
        $data['deleted']           = 1;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_wai_subkategori_kompetensi", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub kategori kompetensi berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kategori kompetensi gagal dihapus';
        }
        die(json_encode($result));
    }

    public function cascading_jenis_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id = $this->input->post('id');
        $data['deleted']           = 1;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_wai_jenis_kompetensi", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data jenis kompetensi berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data jenis kompetensi gagal dihapus';
        }
        die(json_encode($result));
    }

    public function cascading_subjenis_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id = $this->input->post('id');
        $data['deleted']           = 1;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_wai_subjenis_kompetensi", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub jenis kompetensi berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub jenis kompetensi gagal dihapus';
        }
        die(json_encode($result));
    }

    public function cascading_kompetensi_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Cascading_kompetensi');
        $id = $this->input->post('id');
        $data['deleted']           = 1;
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_wai_kompetensi", $data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kompetensi berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kompetensi gagal dihapus';
        }
        die(json_encode($result));
    }

    public function gap_kompetensi()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
        $tahun = date('Y');

        $list_tahun = array(
            date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
            date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
            date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
            date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
            date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
            date('Y') => date('Y'),
            date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
        );
        Template::set('list_tahun', $list_tahun);

        $list_kategori = array(
            'ALL' => 'Pilih Semua Kategori',
            '1'   => 'Pegawai Yang Menyarankan',
            '2'   => 'SDM Yang Menyarankan',
        );
        Template::set('list_kategori', $list_kategori);

        $list_satker ['ALL'] = 'Pilih Semua Satker';
        $query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0")->result();
        foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
        Template::set('list_satker', $list_satker);
        
        Template::set('tahun', $tahun);
        Template::set('toolbar_title', 'Matriks Gap Kompetensi');
		Template::render('materialize');
    }

    public function gap_kompetensi_matriks()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$tahun = $this->input->post('tahun');

        $result = $this->wai_gap_kompetensi_model->get_list_pegawai($tahun);
		Template::set('result', $result);

        $kelompok = $this->wai_kelompok_kompetensi_model->get_list();
		Template::set('kelompok', $kelompok);

		Template::set('tahun', $tahun);
		Template::render();
    }

    public function gap_kompetensi_parameter()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');

        $result = $this->wai_kelompok_kompetensi_model->get_list();
		Template::set('result', $result);
       
		Template::render();
    }

    public function gap_kompetensi_saran()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$kategori = $this->input->post('kategori');
		$nip      = 'ALL';
		$satker   = $this->input->post('satker');

        $result = $this->wai_saran_kompetensi_model->get_list($kategori, $nip, $satker);
		Template::set('result', $result);

		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::render();
    }
    
    public function gap_kompetensi_kelompok_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');

		$id     = $this->input->post('id');
		$detail = $this->wai_kelompok_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('detail', $detail);
       
        Template::set('toolbar_title', 'Kelola Kelompok Gap Kompetensi');
		Template::render();
	}

    public function gap_kompetensi_subkelompok_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');

		$id     = $this->input->post('id');
		$detail = $this->wai_subkelompok_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('detail', $detail);

        $list_kelompok['0'] = 'Pilih Kelompok';
        $query_kelompok = $this->wai_kelompok_kompetensi_model->get_list();
        foreach ($query_kelompok as $row) { $list_kelompok[$row->id] = $row->nama; }
        Template::set('list_kelompok', $list_kelompok);

        $list_jabatan['0'] = 'Semua Jabatan';
		$query_jabatan = $this->db->query("SELECT * FROM z_wai_master_jabatan WHERE deleted = 0 ORDER BY 'group'")->result();
        foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
        Template::set('list_jabatan', $list_jabatan);
       
        Template::set('toolbar_title', 'Kelola Sub Kelompok Gap Kompetensi');
		Template::render();
	}

    public function gap_kompetensi_saran_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');

		$id       = $this->input->post('id');
		$kategori = $this->input->post('kategori');
        if ($kategori == '') { $kategori = '2'; }
		$detail   = $this->wai_saran_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('kategori', $kategori);
		Template::set('detail', $detail);

        $list_pegawai[''] = 'Pilih Pegawai';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
       
        Template::set('toolbar_title', 'Kelola Saran Pengembangan Kompetensi');
		Template::render();
	}
    
    public function gap_kompetensi_kelompok_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id   = $this->input->post('id');
		$nama = $this->input->post('nama');

        $data = array(
            'nama' => $nama, 
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kelompok_kompetensi", $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_kelompok_kompetensi_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kelompok gap kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kelompok gap kompetensi gagal disimpan';
        }

        die(json_encode($result));
	}

    public function gap_kompetensi_subkelompok_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id          = $this->input->post('id');
		$kelompok_id = $this->input->post('kelompok_id');
		$nama        = $this->input->post('nama');
		$jabatan_id  = $this->input->post('jabatan_id');

        $data = array(
            'kelompok_id' => $kelompok_id,
            'nama'        => $nama, 
            'jabatan_id'  => $jabatan_id
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_subkelompok_kompetensi", $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_subkelompok_kompetensi_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub kelompok gap kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kelompok gap kompetensi gagal disimpan';
        }

        die(json_encode($result));
	}

    public function gap_kompetensi_saran_save() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id                   = $this->input->post('id');
		$nip                  = $this->input->post('nip');
		$kategori             = $this->input->post('kategori');
		$program_pengembangan = $this->input->post('program_pengembangan');
		$provider             = $this->input->post('provider');
		$link_tautan          = $this->input->post('link_tautan');

        $data = array(
            'nip'                  => $nip,
            'kategori'             => $kategori,
            'program_pengembangan' => $program_pengembangan,
            'provider'             => $provider,
            'link_tautan'          => $link_tautan
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_saran_kompetensi", $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_saran_kompetensi_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data saran kompetensi berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data saran kompetensi gagal disimpan';
        }

        die(json_encode($result));
	}

    public function gap_kompetensi_kelompok_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id  = $this->input->post('id');
		$cek = $this->wai_kelompok_kompetensi_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_kelompok_kompetensi", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data kelompok gap kompetensi berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data kelompok gap kompetensi gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kelompok gap kompetensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

    public function gap_kompetensi_subkelompok_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id  = $this->input->post('id');
		$cek = $this->wai_subkelompok_kompetensi_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_subkelompok_kompetensi", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data sub kelompok gap kompetensi berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data sub kelompok gap kompetensi gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kelompok gap kompetensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

    public function gap_kompetensi_saran_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id  = $this->input->post('id');
		$cek = $this->wai_saran_kompetensi_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_saran_kompetensi", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data saran kompetensi berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data saran kompetensi gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data saran kompetensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

    public function gap_kompetensi_matriks_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');

		$id     = $this->input->post('id');
		$detail = $this->wai_gap_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('detail', $detail);

        $list_tahun = array(
            '' => 'Pilih Tahun', 
            date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
            date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
            date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
            date('Y') => date('Y'),
            date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
        );
        Template::set('list_tahun', $list_tahun);

        $list_pegawai[''] = 'Pilih Pegawai';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_jabatan[''] = 'Pilih Jabatan';
		$query_jabatan = $this->db->query("SELECT * FROM z_wai_master_jabatan WHERE deleted = 0 ORDER BY 'group'")->result();
        foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
        Template::set('list_jabatan', $list_jabatan);
       
        Template::set('toolbar_title', 'Kelola Matriks Gap Kompetensi');
		Template::render();
	}

    public function gap_kompetensi_matriks_detail_form() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$gap_kompetensi_id = $this->input->post('gap_kompetensi_id');
		$tahun             = $this->input->post('tahun');
		$nip               = $this->input->post('nip');
		$jabatan_id        = $this->input->post('jabatan_id');

        $detail = $this->wai_gap_kompetensi_model->get_detail_by_pegawai($tahun, $nip);
        if ($detail) {
            $gap_kompetensi_id = $detail->id;
        }
        Template::set('detail', $detail);

        Template::set('gap_kompetensi_id', $gap_kompetensi_id);
        Template::set('tahun', $tahun);
        Template::set('nip', $nip);
        Template::set('jabatan_id', $jabatan_id);

        $list_jenjang = array(
            ''             => 'Pilih Jenjang', 
            'Utama'        => 'Utama',
            'Madya'        => 'Madya',
            'Muda'         => 'Muda',
            'Pertama'      => 'Pertama',
            'JFU/Terampil' => 'JFU/Terampil',
        );
        Template::set('list_jenjang', $list_jenjang);

        $list_prioritas = array(
            ''       => 'Pilih Prioritas',
            'Tinggi' => 'Tinggi',
            'Sedang' => 'Sedang',
            'Rendah' => 'Rendah',
        );
        Template::set('list_prioritas', $list_prioritas);

        $list_kategori_nilai = array(
            ''       => 'Pilih Kategori Nilai',
            'Tinggi' => 'Tinggi',
            'Sedang' => 'Sedang',
            'Rendah' => 'Rendah',
        );
        Template::set('list_kategori_nilai', $list_kategori_nilai);

        $kelompok = $this->wai_kelompok_kompetensi_model->get_list();
        Template::set('kelompok', $kelompok);

		Template::render();
	}

    public function gap_kompetensi_matriks_detail() 
	{
		$this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
        $gap_kompetensi_id = $this->input->post('gap_kompetensi_id');

		$detail = $this->wai_gap_kompetensi_model->get_detail($gap_kompetensi_id);
		Template::set('detail', $detail);

        $kelompok = $this->wai_kelompok_kompetensi_model->get_list();
        Template::set('kelompok', $kelompok);
        
        Template::set('gap_kompetensi_id', $gap_kompetensi_id);
        Template::set('jabatan_id', $detail->jabatan_id);
        Template::set('toolbar_title', 'Rincian Matriks Gap Kompetensi');
		Template::render();
	}

    public function gap_kompetensi_matriks_save()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id                        = $this->input->post('id');
		$tahun                     = $this->input->post('tahun');
		$nip                       = $this->input->post('nip');
		$jabatan_id                = $this->input->post('jabatan_id');

		$detail_id                 = $this->input->post('detail_id');
		$gap_kompetensi_id         = $this->input->post('gap_kompetensi_id');
		$kelompok_kompetensi_id    = $this->input->post('kelompok_kompetensi_id');
		$subkelompok_kompetensi_id = $this->input->post('subkelompok_kompetensi_id');
		$jenjang                   = $this->input->post('jenjang');
		$kategori                  = $this->input->post('kategori');
		$nilai                     = $this->input->post('nilai');
		$kategori_nilai            = $this->input->post('kategori_nilai');
		$prioritas                 = $this->input->post('prioritas');

        $jumlah_row = COUNT($kelompok_kompetensi_id);
        if ($jumlah_row > 0) {
            $master_jabatan = $this->wai_master_jabatan_model->get_detail($jabatan_id);
            $jabatan_nama   = $master_jabatan->nama;

            $data = array(
                'nip'          => $nip,
                'jabatan_id'   => $jabatan_id,
                'jabatan_nama' => $jabatan_nama,
                'tahun'        => $tahun,
            );

            if ($id != '') {
                $data['modified_by']       = $this->auth->user_id();
                $data['modified_username'] = $this->auth->user_name();
                $data['modified_on']       = date('Y-m-d H:i:s', time());
                $this->db->where("id", $id);
                $hasil = $this->db->update("z_wai_gap_kompetensi", $data);
                $gap_kompetensi_id = $id;
            } else {
                $data['created_by']       = $this->auth->user_id();
                $data['created_username'] = $this->auth->user_name();
                $data['created_on']       = date('Y-m-d H:i:s', time());
                $hasil = $this->wai_gap_kompetensi_model->insert($data);
                $gap_kompetensi_id = $hasil;
            }

            if ($hasil) {
                $this->wai_gap_kompetensi_detail_model->delete_by_gap_kompetensi($gap_kompetensi_id);

                for ($i=0; $i < $jumlah_row; $i++) {
                    $data_detail = array(
                        'gap_kompetensi_id'         => $gap_kompetensi_id,
                        'kelompok_kompetensi_id'    => $kelompok_kompetensi_id[$i],
                        'subkelompok_kompetensi_id' => $subkelompok_kompetensi_id[$i],
                        'jenjang'                   => $jenjang[$i],
                        'kategori'                  => $kategori[$i],
                        'nilai'                     => $nilai[$i] * 1,
                        'kategori_nilai'            => $kategori_nilai[$i],
                        'prioritas'                 => $prioritas[$i],
                    );

                    if ($detail_id[$i] != '') {
                        $data_detail['deleted']           = 0;
                        $data_detail['modified_by']       = $this->auth->user_id();
                        $data_detail['modified_username'] = $this->auth->user_name();
                        $data_detail['modified_on']       = date('Y-m-d H:i:s', time());
                        $this->db->where("id", $detail_id[$i]);
                        $this->db->update("z_wai_gap_kompetensi_detail", $data_detail);
                    } else {
                        $data_detail['deleted']           = 0;
                        $data_detail['created_by']       = $this->auth->user_id();
                        $data_detail['created_username'] = $this->auth->user_name();
                        $data_detail['created_on']       = date('Y-m-d H:i:s', time());
                        $this->wai_gap_kompetensi_detail_model->insert($data_detail);
                    }
                }

                $result['status'] = 'success';
                $result['msg']    = 'Data matriks berhasil disimpan';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data matriks gagal disimpan';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data matriks galal disimpan dikarenakan tidak ada data yang diinputkan';
        }

        die(json_encode($result));
    }

    public function gap_kompetensi_matriks_delete()
    {
        $this->auth->restrict('Ewai.Manajemen.Gap_kompetensi');
		$id  = $this->input->post('id');
		$cek = $this->wai_gap_kompetensi_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_gap_kompetensi", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data matriks kompetensi berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data matriks kompetensi gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data matriks kompetensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }
}
