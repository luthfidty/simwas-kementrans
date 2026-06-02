<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Renval extends Front_Controller
{
	var $module_path = '/api';
	var $controller_path = '/renval';

	var $username	= 'username';
	var $password	= 'xxx';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('pepka/anggaran_model', null, true);
		$this->load->model('pepka/anggaran_uraian_model', null, true);
		$this->load->model('pepka/anggaran_status_model', null, true);
		$this->load->model('pepka/anggaran_spby_sakti_model', null, true);
		$this->load->model('pepka/anggaran_realisasi_sakti_model', null, true);
		$this->load->model('pepka/anggaran_realisasi_span_model', null, true);
		$this->load->model('pepka/kinerja_pantau_detail_model', null, true);
		$this->load->model('pepka/pantau_propri_model', null, true);
		$this->load->model('pepka/pantau_propri_detail_model', null, true);
		$this->load->model('pepka/pantau_propri_reviu_model', null, true);
		$this->load->model('pepka/pantau_propri_upload_model', null, true);
		$this->load->model('pepka/manajemen_risiko_model', null, true);

		$this->load->model('pepka/monsakti_kontrak_header_model', null, true);
		$this->load->model('pepka/monsakti_kontrak_coa_model', null, true);
		$this->load->model('pepka/monsakti_kontrak_termin_model', null, true);
		$this->load->model('pepka/krisna_rincian_output_model', null, true);
		$this->load->model('pepka/prioritas_rincian_output_model', null, true);
		$this->load->model('pepka/prioritas_rincian_output_file_model', null, true);
		$this->load->model('pepka/pantau_propri_mapping_ro_model', null, true);
		$this->load->model('pepka/pepka_program_kerja_model', null, true);
	}

	// 1. Jalankan data_status_monsakti()
	// 2. Jalankan data_uraian_monsakti()
	// 3. Jalankan data_anggaran_monsakti()
	// 4. Jalankan data_anggaran_realisasi_monsakti()
	// 5. Jalankan data_anggaran_realisasi_span()
	// 6. Jalankan data_kinerja_pantau()
	// 7. Jalankan data_uraian_non()
	// 8. Jalankan data_anggaran_spby_monsakti()
	// 9. Jalankan data_pantau_propri()
	// 10. Jalankan data_pantau_propri_detail()
	// 11. Jalankan data_pantau_propri_reviu()
	// 12. Jalankan data_pantau_propri_upload()

	// Ini belum ada di cronjob perlu di tes dulu di lokal ->
	// 13. Jalankan data_monsakti_kontrak_header()
	// 14. Jalankan data_monsakti_kontrak_coa()
	// 15. Jalankan data_monsakti_kontrak_termin()
	// 16. Jalankan data_krisna_ro()
	// 17. Jalankan data_prioritas_ro()
	// 18. Jalankan data_prioritas_ro_file()
	// 19. Jalankan data_pantau_propri_mapping_ro()
	// 20. Jalankan data_mr_unit()

	public function data_status_monsakti()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$url = "https://xxx/status?kdsatker=".$kdsatker."&tahun=".$tahun;
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];
			$return  = $this->getCURL($url, $headers);
			$getData = json_decode($return);
			$result  = $getData->data;
			for ($i=0; $i < COUNT($result); $i++) { 
				$cek_status = $this->check_data_status_monsakti($result[$i]->kode_sts_history, $result[$i]->digital_stamp);
				if (!$cek_status) {
					$data = array(
						'id_api' 			   => $result[$i]->id, 
						'tahun' 			   => $result[$i]->tahun, 
						'kdsatker' 			   => $result[$i]->kdsatker, 
						'id_status' 		   => $result[$i]->id_status, 
						'pagu_belanja' 		   => $result[$i]->pagu_belanja, 
						'jenis_revisi' 		   => $result[$i]->jenis_revisi, 
						'kode_sts_history'     => $result[$i]->kode_sts_history, 
						'revisi_ke' 		   => $result[$i]->revisi_ke, 
						'no_dipa' 			   => $result[$i]->no_dipa, 
						'tgl_dipa' 			   => $result[$i]->tgl_dipa, 
						'tgl_revisi' 		   => $result[$i]->tgl_revisi, 
						'status_referensi'     => $result[$i]->status_referensi, 
						'status_uraian' 	   => 'false', 
						'status_data' 		   => 'false', 
						'status_generate_json' => $result[$i]->status_generate_json, 
						'status_rekap_output'  => $result[$i]->status_rekap_output, 
						'status_rekap_akun'    => $result[$i]->status_rekap_akun, 
						'approve' 			   => $result[$i]->approve, 
						'approve_span'         => $result[$i]->approve_span, 
						'validated' 		   => $result[$i]->validated, 
						'flag_update_coa'      => $result[$i]->flag_update_coa, 
						'owner' 			   => $result[$i]->owner, 
						'digital_stamp' 	   => $result[$i]->digital_stamp, 
						'created_at' 	       => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
						'updated_at' 	       => date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
					);
					$hasil = $this->anggaran_status_model->insert($data);
				}
			}
		}
		die(var_dump($hasil));

		die('Error');
	}

	public function data_uraian_monsakti()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];
			$status_anggaran = $this->get_data_status_monsakti($tahun, 'status_uraian');
			if ($status_anggaran) {
				foreach ($status_anggaran as $row) {
					$url     = "https://xxx/uraian?kdsatker=".$kdsatker."&tahun=".$tahun."&sts_history=".$row->kode_sts_history;
					$return  = $this->getCURL($url, $headers);
					$getData = json_decode($return);
					$result  = $getData->data;
					if ($result) {
						$data_uraian = $this->get_data_uraian_monsakti($tahun, $row->kode_sts_history);
						if ($data_uraian) {
							$this->db->where('tahun', $tahun);
							$this->db->where('kode_sts_history', $row->kode_sts_history);
							$this->db->delete('z_anggaran_uraian');
						}

						for ($i=0; $i < COUNT($result); $i++) { 
							$data[] = array(
								'id_api' 			 => $result[$i]->id, 
								'tahun' 			 => $result[$i]->tahun, 
								'kdsatker' 			 => $result[$i]->kdsatker, 
								'kode_sts_history' 	 => $result[$i]->kode_sts_history, 
								'kode_program' 		 => $result[$i]->kode_program, 
								'uraian_program' 	 => $result[$i]->uraian_program, 
								'kode_kegiatan' 	 => $result[$i]->kode_kegiatan, 
								'uraian_kegiatan' 	 => $result[$i]->uraian_kegiatan, 
								'kode_output' 	     => $result[$i]->kode_output, 
								'uraian_output' 	 => $result[$i]->uraian_output, 
								'kode_suboutput' 	 => $result[$i]->kode_suboutput, 
								'uraian_suboutput' 	 => $result[$i]->uraian_suboutput, 
								'kode_komponen' 	 => $result[$i]->kode_komponen, 
								'uraian_komponen' 	 => $result[$i]->uraian_komponen, 
								'kode_subkomponen' 	 => $result[$i]->kode_subkomponen, 
								'uraian_subkomponen' => $result[$i]->uraian_subkomponen, 
								'kode_akun' 		 => $result[$i]->kode_akun, 
								'uraian_akun' 		 => $result[$i]->uraian_akun, 
								'kode_item' 		 => $result[$i]->kode_item, 
								'uraian_item' 		 => $result[$i]->uraian_item, 
								'created_at' 	     => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
								'updated_at' 	     => date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
							);
						}

						$data_update['status_uraian'] = 'true';
						$this->db->where("id", $row->id);
						$this->db->update("z_anggaran_status", $data_update);
					}
				}

				if (COUNT($data) > 0) {
					$hasil = $this->anggaran_uraian_model->insert_batch($data);
				}
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_anggaran_monsakti()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];
			$status_anggaran = $this->get_data_status_monsakti($tahun, 'status_data');
			if ($status_anggaran) {
				foreach ($status_anggaran as $row) {
					$url     = "https://xxx/anggaran?kdsatker=".$kdsatker."&tahun=".$tahun."&sts_history=".$row->kode_sts_history;
					$return  = $this->getCURL($url, $headers);
					$getData = json_decode($return);
					$result  = $getData->data;
					if ($result) {
						$data_anggaran = $this->get_data_anggaran_monsakti($tahun, $row->kode_sts_history);
						if ($data_anggaran) {
							$this->db->where('tahun', $tahun);
							$this->db->where('kode_sts_history', $row->kode_sts_history);
							$this->db->delete('z_anggaran');
						}

						for ($i=0; $i < COUNT($result); $i++) { 
							$data[] = array(
								'id_api' 			 => $result[$i]->id, 
								'tahun' 			 => $result[$i]->tahun, 
								'kdsatker' 			 => $result[$i]->kdsatker, 
								'kode_program' 	 	 => $result[$i]->kode_program, 
								'kode_kegiatan' 	 => $result[$i]->kode_kegiatan, 
								'kode_output' 	 	 => $result[$i]->kode_output, 
								'kode_suboutput' 	 => $result[$i]->kode_suboutput, 
								'kode_komponen' 	 => $result[$i]->kode_komponen, 
								'kode_subkomponen' 	 => $result[$i]->kode_subkomponen, 
								'kode_akun' 	 	 => $result[$i]->kode_akun, 
								'kode_jenis_beban' 	 => $result[$i]->kode_jenis_beban, 
								'kode_cara_tarik' 	 => $result[$i]->kode_cara_tarik, 
								'header1' 	 		 => $result[$i]->header1, 
								'header2' 			 => $result[$i]->header2, 
								'kode_item' 		 => $result[$i]->kode_item, 
								'nomor_item' 		 => $result[$i]->nomor_item, 
								'uraian_item' 		 => $result[$i]->uraian_item, 
								'sumber_dana' 		 => $result[$i]->sumber_dana, 
								'volkeg' 		 	 => $result[$i]->volkeg, 
								'satkeg' 		 	 => $result[$i]->satkeg, 
								'vol_keg_1' 		 => $result[$i]->vol_keg_1, 
								'sat_keg_1' 		 => $result[$i]->sat_keg_1, 
								'vol_keg_2' 		 => $result[$i]->vol_keg_2, 
								'sat_keg_2' 		 => $result[$i]->sat_keg_2, 
								'vol_keg_3' 		 => $result[$i]->vol_keg_3, 
								'sat_keg_3' 		 => $result[$i]->sat_keg_3, 
								'vol_keg_4' 		 => $result[$i]->vol_keg_4, 
								'sat_keg_4' 		 => $result[$i]->sat_keg_4, 
								'hargasat' 		 	 => $result[$i]->hargasat, 
								'total' 		 	 => $result[$i]->total, 
								'kode_blokir' 		 => $result[$i]->kode_blokir, 
								'kdib' 		 		 => $result[$i]->kdib, 
								'kode_sts_history' 	 => $result[$i]->kode_sts_history, 
								'jenis_revisi' 		 => $result[$i]->jenis_revisi, 
								'revisi_ke' 		 => $result[$i]->revisi_ke, 
								'owner' 		 	 => $result[$i]->owner, 
								'nomor_dipa' 		 => $result[$i]->nomor_dipa, 
								'tanggal_revisi' 	 => $result[$i]->tanggal_revisi, 
								'pok_nilai_1' 		 => $result[$i]->pok_nilai_1, 
								'pok_nilai_2' 		 => $result[$i]->pok_nilai_2, 
								'pok_nilai_3' 		 => $result[$i]->pok_nilai_3, 
								'pok_nilai_4' 		 => $result[$i]->pok_nilai_4, 
								'pok_nilai_5' 		 => $result[$i]->pok_nilai_5, 
								'pok_nilai_6' 		 => $result[$i]->pok_nilai_6, 
								'pok_nilai_7' 		 => $result[$i]->pok_nilai_7, 
								'pok_nilai_8' 		 => $result[$i]->pok_nilai_8, 
								'pok_nilai_9' 		 => $result[$i]->pok_nilai_9, 
								'pok_nilai_10' 		 => $result[$i]->pok_nilai_10, 
								'pok_nilai_11' 		 => $result[$i]->pok_nilai_11, 
								'pok_nilai_12' 		 => $result[$i]->pok_nilai_12, 
								'volume_output' 	 => $result[$i]->volume_output, 
								'satuan_output' 	 => $result[$i]->satuan_output, 
								'volume_suboutput' 	 => $result[$i]->volume_suboutput, 
								'satuan_suboutput' 	 => $result[$i]->satuan_suboutput, 
								'uraian_subkomponen' => $result[$i]->uraian_subkomponen, 
								'kode_jenis_bantuan' => $result[$i]->kode_jenis_bantuan, 
								'nilai_blokir' 		 => $result[$i]->nilai_blokir, 
								'created_at' 	     => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
								'updated_at' 	     => date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
							);
						}

						$data_update['status_data'] = 'true';
						$this->db->where("id", $row->id);
						$this->db->update("z_anggaran_status", $data_update);
					}
				}

				if (COUNT($data) > 0) {
					$hasil = $this->anggaran_model->insert_batch($data);
				}
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_anggaran_realisasi_monsakti()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/realisasi-sakti?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_api' 		   => $result[$i]->id, 
							'tahun' 		   => $result[$i]->tahun, 
							'kdsatker' 		   => $result[$i]->kdsatker, 
							'kode_kementerian' => $result[$i]->kode_kementerian, 
							'kd_jns_spp' 	   => $result[$i]->kd_jns_spp, 
							'no_spp' 	 	   => $result[$i]->no_spp, 
							'tgl_spp' 	 	   => $result[$i]->tgl_spp, 
							'no_spm' 	 	   => $result[$i]->no_spm, 
							'tgl_spm' 	 	   => $result[$i]->tgl_spm, 
							'tgl_sp2d' 	 	   => $result[$i]->tgl_sp2d, 
							'uraian' 	 	   => $result[$i]->uraian, 
							'kode_coa' 	 	   => $result[$i]->kode_coa, 
							'kode_program' 	   => $result[$i]->kode_program, 
							'kode_kegiatan'    => $result[$i]->kode_kegiatan, 
							'kode_output' 	   => $result[$i]->kode_output, 
							'kode_suboutput'   => $result[$i]->kode_suboutput, 
							'kode_komponen'    => $result[$i]->kode_komponen, 
							'kode_subkomponen' => $result[$i]->kode_subkomponen, 
							'kode_akun' 	   => $result[$i]->kode_akun, 
							'kode_item' 	   => $result[$i]->kode_item, 
							'mata_uang' 	   => $result[$i]->mata_uang, 
							'kurs' 		 	   => $result[$i]->kurs, 
							'nilai_valas' 	   => $result[$i]->nilai_valas, 
							'nilai_rupiah' 	   => $result[$i]->nilai_rupiah, 
							'status_data' 	   => $result[$i]->status_data, 
							'kode_kppn' 	   => $result[$i]->kode_kppn, 
							'baes1' 		   => $result[$i]->baes1, 
							'sumber_dana' 	   => $result[$i]->sumber_dana, 
							'kode_kewenangan'  => $result[$i]->kode_kewenangan, 
							'kode_kab_kota'    => $result[$i]->kode_kab_kota, 
							'tipe_anggaran'    => $result[$i]->tipe_anggaran, 
							'kode_status' 	   => $result[$i]->kode_status, 
							'no_sp2d' 		   => $result[$i]->no_sp2d, 
							'no_sp2b' 		   => $result[$i]->no_sp2b, 
							'tgl_sp2b' 		   => $result[$i]->tgl_sp2b, 
							'created_at' 	   => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   => date('Y-m-d H:i:s', time()), 
						);
					}
				}
			}
			
			if (COUNT($data) > 0) {
				$cek = $this->get_data_anggaran_realisasi_monsakti($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('z_anggaran_realisasi_sakti');
				}

				$hasil = $this->anggaran_realisasi_sakti_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_anggaran_realisasi_span()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/realisasi-span?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_api' 		   	=> $result[$i]->id, 
							'tanggal' 		   	=> $result[$i]->tanggal, 
							'tahun' 			=> $result[$i]->tahun, 
							'kdsatker' 	   		=> $result[$i]->kdsatker, 
							'kppn' 	 	   		=> $result[$i]->kppn, 
							'ba' 	 	   		=> $result[$i]->ba, 
							'baes1' 	 	   	=> $result[$i]->baes1, 
							'akun' 	 	   		=> $result[$i]->akun, 
							'program' 	 	   	=> $result[$i]->program, 
							'kegiatan' 	 	   	=> $result[$i]->kegiatan, 
							'output' 	 	   	=> $result[$i]->output, 
							'kewenangan' 	   	=> $result[$i]->kewenangan, 
							'sumber_dana'    	=> $result[$i]->sumber_dana, 
							'cara_tarik' 	   	=> $result[$i]->cara_tarik, 
							'kdregister'   		=> $result[$i]->kdregister, 
							'lokasi'    		=> $result[$i]->lokasi, 
							'budget_type' 		=> $result[$i]->budget_type, 
							'tanggal_realisasi' => $result[$i]->tanggal_realisasi, 
							'maxdate_realisasi' => $result[$i]->maxdate_realisasi, 
							'amount' 	   		=> $result[$i]->amount, 
							'kode_program' 		=> $result[$i]->kode_program, 
							'row_num' 	   		=> $result[$i]->row_num, 
							'kanwil' 	   		=> $result[$i]->kanwil, 
							'created_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   	=> date('Y-m-d H:i:s', time()), 
						);
					}
				}
			}
			
			if (COUNT($data) > 0) {
				$cek = $this->get_data_anggaran_realisasi_span($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('z_anggaran_realisasi_span');
				}

				$hasil = $this->anggaran_realisasi_span_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_kinerja_pantau()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/kinerja?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_api' 		   				 => $result[$i]->id, 
							'tanggal' 		   				 => $result[$i]->tanggal, 
							'tahun' 		   				 => $result[$i]->tahun, 
							'es1_satker_id' 				 => $result[$i]->es1_satker_id, 
							'kd_satker_dipa' 	   			 => $result[$i]->kd_satker_dipa, 
							'kode_eselon_1' 	 	   		 => $result[$i]->kode_eselon_1, 
							'nama_eselon_1' 	 	   		 => $result[$i]->nama_eselon_1, 
							'kode_eselon_2_upt' 	 	   	 => $result[$i]->kode_eselon_2_upt, 
							'nama_eselon_2_upt' 	 	   	 => $result[$i]->nama_eselon_2_upt, 
							'parent_id' 	 	   			 => $result[$i]->parent_id, 
							'bulan' 	 	   				 => $result[$i]->bulan, 
							'sasaran' 	 	   				 => $result[$i]->sasaran, 
							'kode' 	   						 => $result[$i]->kode, 
							'indikator_kinerja'    			 => $result[$i]->indikator_kinerja, 
							'cascading' 	   				 => $result[$i]->cascading, 
							'status_persetujuan'   			 => $result[$i]->status_persetujuan, 
							'status_verifikasi'    			 => $result[$i]->status_verifikasi, 
							'satuan_target_bulanan' 		 => $result[$i]->satuan_target_bulanan, 
							'capaian_sd_bulan_sebelumnya' 	 => $result[$i]->capaian_sd_bulan_sebelumnya, 
							'target_bulan' 	   				 => $result[$i]->target_bulan, 
							'capaian_bulan' 	   			 => $result[$i]->capaian_bulan, 
							'capaian_bulan_sebelum_override' => $result[$i]->capaian_bulan_sebelum_override, 
							'persen_capaian_bulan' 	   		 => str_replace(',', '', $result[$i]->persen_capaian_bulan), 
							'satuan_target_tahunan' 	     => $result[$i]->satuan_target_tahunan, 
							'target_tahun' 	   				 => $result[$i]->target_tahun, 
							'capaian_tahun_sd_bulan' 	   	 => $result[$i]->capaian_tahun_sd_bulan, 
							'capaian_tahun_sebelum_override' => $result[$i]->capaian_tahun_sebelum_override, 
							'persen_capaian_tahun' 	   		 => str_replace(',', '', $result[$i]->persen_capaian_tahun), 
							'pagu_anggaran'  				 => str_replace(',', '', $result[$i]->pagu_anggaran), 
							'realisasi_anggaran'    		 => str_replace(',', '', $result[$i]->realisasi_anggaran), 
							'persen_realisasi_anggaran'      => $result[$i]->persen_realisasi_anggaran, 
							'status_evaluasi' 	   			 => $result[$i]->status_evaluasi, 
							'perhitungan_target' 		     => $result[$i]->perhitungan_target, 
							'target_bulan_1' 		   		 => $result[$i]->target_bulan_1, 
							'target_bulan_2' 		   		 => $result[$i]->target_bulan_2, 
							'target_bulan_3' 		   		 => $result[$i]->target_bulan_3, 
							'target_bulan_4' 		   		 => $result[$i]->target_bulan_4, 
							'target_bulan_5' 		   		 => $result[$i]->target_bulan_5, 
							'target_bulan_6' 		   		 => $result[$i]->target_bulan_6, 
							'target_bulan_7' 		   		 => $result[$i]->target_bulan_7, 
							'target_bulan_8' 		   		 => $result[$i]->target_bulan_8, 
							'target_bulan_9' 		   		 => $result[$i]->target_bulan_9, 
							'target_bulan_10' 		   		 => $result[$i]->target_bulan_10, 
							'target_bulan_11' 		   		 => $result[$i]->target_bulan_11, 
							'target_bulan_12' 		   		 => $result[$i]->target_bulan_12,
							'capaian_bulan_1' 		   		 => $result[$i]->capaian_bulan_1, 
							'capaian_bulan_2' 		   		 => $result[$i]->capaian_bulan_2, 
							'capaian_bulan_3' 		   		 => $result[$i]->capaian_bulan_3, 
							'capaian_bulan_4' 		   		 => $result[$i]->capaian_bulan_4, 
							'capaian_bulan_5' 		   		 => $result[$i]->capaian_bulan_5, 
							'capaian_bulan_6' 		   		 => $result[$i]->capaian_bulan_6, 
							'capaian_bulan_7' 		   		 => $result[$i]->capaian_bulan_7, 
							'capaian_bulan_8' 		   		 => $result[$i]->capaian_bulan_8, 
							'capaian_bulan_9' 		   		 => $result[$i]->capaian_bulan_9, 
							'capaian_bulan_10' 		   		 => $result[$i]->capaian_bulan_10, 
							'capaian_bulan_11' 		   		 => $result[$i]->capaian_bulan_11, 
							'capaian_bulan_12' 		   		 => $result[$i]->capaian_bulan_12, 
							'penjelasan_target_bulan' 		 => $result[$i]->penjelasan_target_bulan, 
							'keterangan_capaian_bulan' 		 => $result[$i]->keterangan_capaian_bulan, 
							'isu_risiko_bulan' 		   		 => $result[$i]->isu_risiko_bulan, 
							'mitigasi_bulan' 		   		 => $result[$i]->mitigasi_bulan, 
							'data_dukung1' 		   			 => $result[$i]->data_dukung1, 
							'data_dukung2' 		   			 => $result[$i]->data_dukung2, 
							'data_dukung3' 		   			 => $result[$i]->data_dukung3, 
							'data_dukung4' 		   			 => $result[$i]->data_dukung4, 
							'file1' 		   				 => $result[$i]->file1, 
							'file2' 		   				 => $result[$i]->file2, 
							'file3' 		   				 => $result[$i]->file3, 
							'file4' 		   				 => $result[$i]->file4, 
							'created_at' 	   				 => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   				 => date('Y-m-d H:i:s', time()), 
						);
					}
				}
			}
			
			if (COUNT($data) > 0) {
				$cek = $this->get_data_kinerja_pantau($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('z_pantau_detail');
				}

				$hasil = $this->kinerja_pantau_detail_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_uraian_non()
	{
		$tahun = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		$status = $this->get_data_status_monsakti($tahun, 'status_non');
		foreach ($status as $row) {
			$this->db->select("*", false);
			$this->db->from("z_anggaran_uraian");
			$this->db->where("tahun", $tahun);
			$this->db->where("kode_sts_history", $row->kode_sts_history);
			$this->db->group_by("kode_sts_history");
			$this->db->group_by("kode_program");
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
			$this->db->group_by("kode_komponen");
			$this->db->order_by("kode_program");
			$this->db->order_by("kode_kegiatan");
			$this->db->order_by("kode_output");
			$this->db->order_by("kode_suboutput");
			$this->db->order_by("kode_komponen");
			$uraian = $this->db->get()->result();

			foreach ($uraian as $row_uraian) {
				$this->db->select("*", false);
				$this->db->from("z_anggaran_uraian");
				$this->db->where("tahun", $tahun);
				$this->db->where("kode_sts_history", $row->kode_sts_history);
				$this->db->where("kode_program", $row_uraian->kode_program);
				$this->db->where("kode_kegiatan", $row_uraian->kode_kegiatan);
				$this->db->where("kode_output", $row_uraian->kode_output);
				$this->db->where("kode_suboutput", $row_uraian->kode_suboutput);
				$this->db->where("kode_komponen", $row_uraian->kode_komponen);
				$this->db->order_by("kode_subkomponen","DESC");
				$this->db->group_by("kode_subkomponen");
				$uraian_detail = $this->db->get()->row();
				if ($uraian_detail) {
					$kode_subkomponen = $uraian_detail->kode_subkomponen;
					$kode_subkomponen++;

					$data[] = array(
						'id_api' => 0, 
						'non' => 1, 
						'tahun' => $uraian_detail->tahun, 
						'kdsatker' => $uraian_detail->kdsatker, 
						'kode_sts_history' => $uraian_detail->kode_sts_history, 
						'kode_program' => $uraian_detail->kode_program, 
						'uraian_program' => $uraian_detail->uraian_program, 
						'kode_kegiatan' => $uraian_detail->kode_kegiatan, 
						'uraian_kegiatan' => $uraian_detail->uraian_kegiatan, 
						'kode_output' => $uraian_detail->kode_output, 
						'uraian_output' => $uraian_detail->uraian_output, 
						'kode_suboutput' => $uraian_detail->kode_suboutput, 
						'uraian_suboutput' => $uraian_detail->uraian_suboutput, 
						'kode_komponen' => $uraian_detail->kode_komponen, 
						'uraian_komponen' => $uraian_detail->uraian_komponen, 
						'kode_subkomponen' => $kode_subkomponen, 
						'uraian_subkomponen' => 'Penyelenggaraan Aktivitas Terkait', 
						'kode_akun' => '0', 
						'uraian_akun' => null, 
						'kode_item' => '0', 
						'uraian_item' => null, 
						'created_at' => date('Y-m-d H:i:s'), 
					);
				}
			}
			$data_update['status_non'] = 'true';
			$this->db->where("id", $row->id);
			$this->db->update("z_anggaran_status", $data_update);
		}

		if (COUNT($data) > 0) {
			$hasil = $this->anggaran_uraian_model->insert_batch($data);
		}

		die(var_dump($hasil));
	}

	public function data_anggaran_spby_monsakti()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/spby?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_api' 		   			 => $result[$i]->id, 
							'tanggal' 		   			 => $result[$i]->tanggal, 
							'tahun' 		   			 => $result[$i]->tahun, 
							'kdsatker' 		   			 => $result[$i]->kdsatker, 
							'id_spby' 		   			 => $result[$i]->id_spby, 
							'id_bast' 	   				 => $result[$i]->id_bast, 
							'wajib_pajak_id' 	 	   	 => $result[$i]->wajib_pajak_id, 
							'thang' 	 	   			 => $result[$i]->thang, 
							'jenis_perintah_bayar' 	 	 => $result[$i]->jenis_perintah_bayar, 
							'no_perintah_bayar' 	 	 => $result[$i]->no_perintah_bayar, 
							'ref_kwintansi_supplier' 	 => $result[$i]->ref_kwintansi_supplier, 
							'no_uang_muka' 	 	   		 => $result[$i]->no_uang_muka, 
							'is_returned' 	 	   		 => $result[$i]->is_returned, 
							'tgl_perintah_bayar' 	     => $result[$i]->tgl_perintah_bayar, 
							'cara_tarik'    			 => $result[$i]->cara_tarik, 
							'no_register' 	   			 => $result[$i]->no_register, 
							'status_kwitansi'   		 => $result[$i]->status_kwitansi, 
							'status_pungutan'    		 => $result[$i]->status_pungutan, 
							'um_returned' 				 => $result[$i]->um_returned, 
							'status_spp' 	   			 => $result[$i]->status_spp, 
							'status_sptb' 	   			 => $result[$i]->status_sptb, 
							'kode_unit_teknis' 	   		 => $result[$i]->kode_unit_teknis, 
							'uraian_perintah_bayar' 	 => $result[$i]->uraian_perintah_bayar, 
							'uraian' 	   				 => $result[$i]->uraian, 
							'keterangan_validasi' 	     => $result[$i]->keterangan_validasi, 
							'ada_bast' 	   				 => $result[$i]->ada_bast, 
							'kategori_pengeluaran' 	   	 => $result[$i]->kategori_pengeluaran, 
							'tahun_anggaran_hibah' 		 => $result[$i]->tahun_anggaran_hibah, 
							'kategori_pengeluaran_hibah' => $result[$i]->kategori_pengeluaran_hibah, 
							'kode_akun'  				 => $result[$i]->kode_akun, 
							'jumlah'    				 => $result[$i]->jumlah, 
							'status_validasi'    		 => $result[$i]->status_validasi, 
							'kode_coa' 	   				 => $result[$i]->kode_coa, 
							'baes1' 		   			 => $result[$i]->baes1, 
							'kode_program' 		   		 => $result[$i]->kode_program, 
							'kode_kegiatan' 		     => $result[$i]->kode_kegiatan, 
							'kode_outoput' 		   		 => $result[$i]->kode_outoput, 
							'kode_suboutput' 		   	 => $result[$i]->kode_suboutput, 
							'kode_komponen' 		   	 => $result[$i]->kode_komponen, 
							'nama_wp' 		   			 => $result[$i]->nama_wp, 
							'npwp_wp' 		   			 => $result[$i]->npwp_wp, 
							'nip_ppk' 		   			 => $result[$i]->nip_ppk, 
							'created_on' 	   			 => date('Y-m-d H:i:s', time()), 
							'modified_on' 	   			 => date('Y-m-d H:i:s', time()), 
						);
					}
				}
			}
			
			if (COUNT($data) > 0) {
				$cek = $this->get_data_anggaran_spby_monsakti($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('z_anggaran_spby_sakti');
				}

				$hasil = $this->anggaran_spby_sakti_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_pantau_propri()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/pantau-propri?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   			=> $result[$i]->tanggal, 
							'tahun' 		   			=> $result[$i]->tahun, 
							'bulan' 		   			=> $result[$i]->bulan, 
							'no_urut_pp' 		   	    => $result[$i]->no_urut_pp, 
							'kode_eselon_1' 		   	=> $result[$i]->kode_eselon_1, 
							'nama_eselon_1' 	   		=> $result[$i]->nama_eselon_1, 
							'kode_eselon_2_upt' 	 	=> $result[$i]->kode_eselon_2_upt, 
							'nama_eselon_2_upt' 	 	=> $result[$i]->nama_eselon_2_upt, 
							'pp_id' 	 	 			=> $result[$i]->pp_id, 
							'pp_desc' 	 	 			=> $result[$i]->pp_desc, 
							'target' 	 				=> $result[$i]->target, 
							'realisasi' 	 	   		=> $result[$i]->realisasi, 
							'persen_capaian' 	 	   	=> $result[$i]->persen_capaian, 
							'pagu_anggaran' 	        => $result[$i]->pagu_anggaran, 
							'realisasi_anggaran'    	=> $result[$i]->realisasi_anggaran, 
							'persen_realisasi_anggaran' => $result[$i]->persen_realisasi_anggaran, 
							'pp_status_id'   		 	=> $result[$i]->pp_status_id, 
							'pp_status_desc'    		=> $result[$i]->pp_status_desc, 
							'isu' 				 		=> $result[$i]->isu, 
							'tindak_lanjut' 	   		=> $result[$i]->tindak_lanjut, 
							'created_at' 	   			=> date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   			=> date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_pantau_propri($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_pantau_propi');
				}

				$hasil = $this->pantau_propri_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_pantau_propri_detail()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/pantau-propri-detail?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   		=> $result[$i]->tanggal, 
							'tahun' 		   		=> $result[$i]->tahun, 
							'bulan' 		   		=> $result[$i]->bulan, 
							'no_urut_pp' 		   	=> $result[$i]->no_urut_pp, 
							'pp_id' 		   	    => $result[$i]->pp_id, 
							'pp_desc' 		   	    => $result[$i]->pp_desc, 
							'no_urut_milestone' 	=> $result[$i]->no_urut_milestone, 
							'milestone_id' 		   	=> $result[$i]->milestone_id, 
							'milestone_desc' 	   	=> $result[$i]->milestone_desc, 
							'no_urut_progress' 	 	=> $result[$i]->no_urut_progress, 
							'progress_desc' 	 	=> $result[$i]->progress_desc, 
							'status_progress_id' 	=> $result[$i]->status_progress_id, 
							'status_progress_desc' 	=> $result[$i]->status_progress_desc, 
							'created_at' 	   		=> date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   		=> date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_pantau_propri_detail($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_pantau_propi_detail');
				}

				$hasil = $this->pantau_propri_detail_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_pantau_propri_reviu()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/reviu-propri?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'type' 		   		=> $result[$i]->type, 
							'tahun' 		   	=> $result[$i]->tahun, 
							'bulan' 		   	=> $result[$i]->bulan, 
							'no_urut_pp' 		=> $result[$i]->no_urut_pp, 
							'kode_eselon_1' 	=> $result[$i]->kode_eselon_1, 
							'nama_eselon_1' 	=> $result[$i]->nama_eselon_1, 
							'kode_eselon_2_upt'	=> $result[$i]->kode_eselon_2_upt, 
							'nama_eselon_2_upt' => $result[$i]->nama_eselon_2_upt, 
							'pp_id' 	   		=> $result[$i]->pp_id, 
							'pp_desc' 	 		=> $result[$i]->pp_desc, 
							'status' 	 		=> $result[$i]->status, 
							'kondisi' 			=> $result[$i]->kondisi, 
							'rekomendasi' 		=> $result[$i]->rekomendasi, 
							'created_by' 	   	=> $result[$i]->created_by, 
							'updated_by' 	   	=> $result[$i]->updated_by, 
							'approved_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->approved_at)), 
							'approved_by' 	   	=> $result[$i]->approved_by, 
							'created_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
							'catatan_inspektur' => $result[$i]->catatan_inspektur, 
							'catatan_irjen' 	=> $result[$i]->catatan_irjen, 
							'approved_irjen' 	=> $result[$i]->approved_irjen, 
							'approved_by_irjen'	=> $result[$i]->approved_by_irjen, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_pantau_propri_reviu($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_reviu_program_prioritas');
				}

				$hasil = $this->pantau_propri_reviu_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_pantau_propri_upload()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/upload-propri?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tahun' 		   	=> $result[$i]->tahun, 
							'no_urut_pp' 		=> $result[$i]->no_urut_pp, 
							'kode_eselon_1' 	=> $result[$i]->kode_eselon_1, 
							'kode_eselon_2_upt' => $result[$i]->kode_eselon_2_upt, 
							'pp_id' 			=> $result[$i]->pp_id, 
							'created_by' 	   	=> $result[$i]->created_by, 
							'updated_by' 	   	=> $result[$i]->updated_by, 
							'created_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   	=> date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)), 
							'pp_desc' 	   		=> $result[$i]->pp_desc, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_pantau_propri_upload($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_upload_program_prioritas');
				}

				$hasil = $this->pantau_propri_upload_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function data_monsakti_kontrak_header()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/monsakti_kontrak_header?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   			  => $result[$i]->tanggal, 
							'tahun' 					  => $result[$i]->tahun, 
							'kdsatker' 					  => $result[$i]->kdsatker, 
							'id_kontrak' 				  => $result[$i]->id_kontrak, 
							'no_kontrak' 				  => $result[$i]->no_kontrak, 
							'tanggal_kontrak' 	   		  => $result[$i]->tanggal_kontrak, 
							'tanggal_mulai_pelaksanaan'   => $result[$i]->tanggal_mulai_pelaksanaan, 
							'tanggal_selesai_pelaksanaan' => $result[$i]->tanggal_selesai_pelaksanaan, 
							'nilai_kontrak' 	   		  => $result[$i]->nilai_kontrak, 
							'mata_uang' 	   			  => $result[$i]->mata_uang, 
							'tipe_kontrak' 	   			  => $result[$i]->tipe_kontrak, 
							'nomor_can' 	   			  => $result[$i]->nomor_can, 
							'jenis_kontrak' 	   		  => $result[$i]->jenis_kontrak, 
							'uraian_kontrak' 	   		  => $result[$i]->uraian_kontrak, 
							'id_supplier' 	   			  => $result[$i]->id_supplier, 
							'nama_supplier' 	   		  => $result[$i]->nama_supplier, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_monsakti_kontrak_header($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_monsakti_kontrak_header');
				}

				$hasil = $this->monsakti_kontrak_header_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_monsakti_kontrak_header($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_monsakti_kontrak_header");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_monsakti_kontrak_coa()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/monsakti_kontrak_coa?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   	   => $result[$i]->tanggal, 
							'tahun' 			   => $result[$i]->tahun, 
							'kdsatker' 			   => $result[$i]->kdsatker, 
							'id_kontrak' 		   => $result[$i]->id_kontrak, 
							'id_line_kontrak' 	   => $result[$i]->id_line_kontrak, 
							'id_jadwal_pembayaran' => $result[$i]->id_jadwal_pembayaran, 
							'kode_program'   	   => $result[$i]->kode_program, 
							'kode_kegiatan' 	   => $result[$i]->kode_kegiatan, 
							'kode_output' 	   	   => $result[$i]->kode_output, 
							'kode_akun' 	   	   => $result[$i]->kode_akun, 
							'kode_suboutput' 	   => $result[$i]->kode_suboutput, 
							'kode_komponen' 	   => $result[$i]->kode_komponen, 
							'kode_subkomponen' 	   => $result[$i]->kode_subkomponen, 
							'kode_item' 	   	   => $result[$i]->kode_item, 
							'kode_coa' 	   		   => $result[$i]->kode_coa, 
							'vol_suboutput' 	   => $result[$i]->vol_suboutput, 
							'nilai_coa_detail' 	   => $result[$i]->nilai_coa_detail, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_monsakti_kontrak_coa($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_monsakti_kontrak_coa');
				}

				$hasil = $this->monsakti_kontrak_coa_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_monsakti_kontrak_coa($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_monsakti_kontrak_coa");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_monsakti_kontrak_termin()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/monsakti_kontrak_termin?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   	   => $result[$i]->tanggal, 
							'tahun' 			   => $result[$i]->tahun, 
							'kdsatker' 			   => $result[$i]->kdsatker, 
							'id_kontrak' 		   => $result[$i]->id_kontrak, 
							'id_line_kontrak' 	   => $result[$i]->id_line_kontrak, 
							'id_jadwal_pembayaran' => $result[$i]->id_jadwal_pembayaran, 
							'termin_ke'   	       => $result[$i]->termin_ke, 
							'deskripsi_termin' 	   => $result[$i]->deskripsi_termin, 
							'tanggal_termin' 	   => $result[$i]->tanggal_termin, 
							'nilai_termin' 	   	   => $result[$i]->nilai_termin, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_monsakti_kontrak_termin($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_monsakti_kontrak_termin');
				}

				$hasil = $this->monsakti_kontrak_termin_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_monsakti_kontrak_termin($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_monsakti_kontrak_termin");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_krisna_ro()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/krisna_ro?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'tanggal' 		   	   	  => $result[$i]->tanggal, 
							'tahun' 			   	  => $result[$i]->tahun, 
							'id_rincian_output' 	  => $result[$i]->id_rincian_output, 
							'parent_id' 		   	  => $result[$i]->parent_id, 
							'tahun_anggaran' 	   	  => $result[$i]->tahun_anggaran, 
							'kode_departemen' 		  => $result[$i]->kode_departemen, 
							'kode_unit'   	       	  => $result[$i]->kode_unit, 
							'kode_satker_es2' 	   	  => $result[$i]->kode_satker_es2, 
							'kode_program' 	  		  => $result[$i]->kode_program, 
							'kode_kegiatan' 	   	  => $result[$i]->kode_kegiatan, 
							'kode_output' 	   	   	  => $result[$i]->kode_output, 
							'kode_suboutput' 	   	  => $result[$i]->kode_suboutput, 
							'nama_suboutput' 	   	  => $result[$i]->nama_suboutput, 
							'kdsaskeg' 	   	   		  => $result[$i]->kdsaskeg, 
							'satuan' 	   	   		  => $result[$i]->satuan, 
							'kode_janji_presiden' 	  => $result[$i]->kode_janji_presiden, 
							'kode_nawacita' 	   	  => $result[$i]->kode_nawacita, 
							'kode_major_project' 	  => $result[$i]->kode_major_project, 
							'kode_prioritas_nasional' => $result[$i]->kode_prioritas_nasional, 
							'kode_prioritas_program'  => $result[$i]->kode_prioritas_program, 
							'kode_kegiatan_prioritas' => $result[$i]->kode_kegiatan_prioritas, 
							'kode_proyek_prioritas'   => $result[$i]->kode_proyek_prioritas, 
							'kdkr' 	   	   			  => $result[$i]->kdkr, 
							'jeniskeg' 	   	   		  => $result[$i]->jeniskeg, 
							'kode_tematik' 	   	      => $result[$i]->kode_tematik, 
							'kdmulti' 	   	   		  => $result[$i]->kdmulti, 
							'alokasi_total' 	   	  => $result[$i]->alokasi_total, 
							'approved' 	   	   		  => $result[$i]->approved, 
							'suspended' 	   	   	  => $result[$i]->suspended, 
							'submitted' 	   	   	  => $result[$i]->submitted, 
							'myc' 	   	   			  => $result[$i]->myc, 
							'referensi_id' 	   	      => $result[$i]->referensi_id, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_krisna_ro($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_krisna_rincian_output');
				}

				$hasil = $this->krisna_rincian_output_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_krisna_ro($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_krisna_rincian_output");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_prioritas_ro()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/prioritas_ro?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_prioritas_rincian_output' => $result[$i]->id, 
							'tahun' 			 		  => $result[$i]->tahun, 
							'kode_unit' 	  	 		  => $result[$i]->kode_unit, 
							'kode_program' 		 		  => $result[$i]->kode_program, 
							'kode_kegiatan' 	 		  => $result[$i]->kode_kegiatan, 
							'kode_output' 		 		  => $result[$i]->kode_output, 
							'kode_suboutput'   	 		  => $result[$i]->kode_suboutput, 
							'permasalahan' 	   	 		  => $result[$i]->permasalahan, 
							'rekomendasi' 	     		  => $result[$i]->rekomendasi, 
							'approved_inspektur' 		  => $result[$i]->approved_inspektur, 
							'created_by' 	   	 		  => $result[$i]->created_by, 
							'updated_by' 	   	 		  => $result[$i]->updated_by, 
							'created_at' 	     		  => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	     		  => date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)),
							'approved_irjen' 	 		  => $result[$i]->approved_irjen, 
							'catatan_inspektur'  		  => $result[$i]->catatan_inspektur, 
							'catatan_irjen' 	 		  => $result[$i]->catatan_irjen, 
							'status' 	   	  	 		  => $result[$i]->status, 
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_prioritas_ro($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_prioritas_rincian_output');
				}

				$hasil = $this->prioritas_rincian_output_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_prioritas_ro($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_prioritas_rincian_output");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_prioritas_ro_file()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/prioritas_ro_file?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'id_prioritas_rincian_output' => $result[$i]->id_prioritas_rincian_output, 
							'nama' 			 		  	  => $result[$i]->nama, 
							'ext' 	  	 		  		  => $result[$i]->ext, 
							'nama_file' 		 		  => $result[$i]->nama_file, 
							'path' 	 		  			  => $result[$i]->path, 
							'created_by' 		 		  => $result[$i]->created_by, 
							'updated_by'   	 		      => $result[$i]->updated_by, 
							'created_at' 	     		  => $result[$i]->created_at, 
							'updated_at' 	     		  => $result[$i]->updated_at,
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_prioritas_ro_file();
				if ($cek) {
					$this->db->truncate('tbl_prioritas_rincian_output_file');
				}

				$hasil = $this->prioritas_rincian_output_file_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_prioritas_ro_file()
	{
		$this->db->select("*", false);
		$this->db->from("tbl_prioritas_rincian_output_file");
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_pantau_propri_mapping_ro()
	{
		$get_token   = $this->get_token();
		$kdsatker    = '664280';
		$tahun       = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		if ($get_token->access_token != '') {
			$headers = [
				'Content-Type: application/json',
				'Accept: application/json',
				'Authorization:Bearer '.$get_token->access_token
			];

			for ($page_no=1; $page_no < 4; $page_no++) { 
				$url     = "https://xxx/pantau_propri_mapping_ro?page=".$page_no."&kdsatker=".$kdsatker."&tahun=".$tahun;
				$return  = $this->getCURL($url, $headers);
				$getData = json_decode($return);
				$result  = $getData->data;
				if ($result) {
					for ($i=0; $i < COUNT($result); $i++) { 
						$data[] = array(
							'pp_id' 		   => $result[$i]->pp_id, 
							'tahun' 		   => $result[$i]->tahun, 
							'kode_program' 	   => $result[$i]->kode_program, 
							'kode_kegiatan'    => $result[$i]->kode_kegiatan, 
							'kode_output' 	   => $result[$i]->kode_output, 
							'kode_suboutput'   => $result[$i]->kode_suboutput, 
							'nama_suboutput'   => $result[$i]->nama_suboutput, 
							'kode_satker_dipa' => $result[$i]->kode_satker_dipa, 
							'nama_satker_dipa' => $result[$i]->nama_satker_dipa, 
							'created_at' 	   => date('Y-m-d H:i:s', strtotime($result[$i]->created_at)), 
							'updated_at' 	   => date('Y-m-d H:i:s', strtotime($result[$i]->updated_at)),
						);
					}
				}
			}

			if (COUNT($data) > 0) {
				$cek = $this->get_data_pantau_propri_mapping_ro($tahun);
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('tbl_pantau_propi_mapping_ro');
				}

				$hasil = $this->pantau_propri_mapping_ro_model->insert_batch($data);
			}
		}
		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_pantau_propri_mapping_ro($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_pantau_propi_mapping_ro");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function check_data_status_monsakti($kode_sts_history, $digital_stamp)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("digital_stamp", $digital_stamp);
		$this->db->where("kode_sts_history", $kode_sts_history);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_status_monsakti($tahun, $status)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->where($status, "false");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_uraian_monsakti($tahun, $kode_sts_history)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_sts_history", $kode_sts_history);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_anggaran_monsakti($tahun, $kode_sts_history)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_sts_history", $kode_sts_history);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_anggaran_realisasi_monsakti($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_realisasi_sakti");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_anggaran_spby_monsakti($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_spby_sakti");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_anggaran_realisasi_span($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_realisasi_span");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_kinerja_pantau($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_pantau_detail");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pantau_propri($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_pantau_propi");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pantau_propri_detail($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_pantau_propi_detail");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pantau_propri_reviu($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_reviu_program_prioritas");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pantau_propri_upload($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("tbl_upload_program_prioritas");
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->result();
		return $result;
	}

	public function data_mr_unit()
	{
		$tahun = $this->uri->segment(4);
		if ($tahun == '') { $tahun = date('Y'); }
		$url    = "https://mr.xxx.go.id/xxx/".$tahun;
		$result = json_decode(file_get_contents($url));
		if ($result) {
			foreach ($result as $row) {
				$data[] = array(
					'tahun'  		 	 => $tahun,
					'eselon_id'  		 => $row->eselon_id,
					'satker_id'  		 => $row->satker_id,
					'indikator_kinerja'  => $row->indikator_kinerja,
					'risiko_id'  		 => $row->risiko_id,
					'risiko_uraian' 	 => $row->risiko,
					'risiko_nama' 		 => $row->risiko_nama,
					'risiko_level' 		 => $row->risiko_level,
					'risiko_warna' 		 => $row->risiko_warna,
					'risiko_penyebab' 	 => $row->risiko_penyebab,
					'rencana_penanganan' => $row->rencana_penanganan,
					'opsi_penanganan'    => $row->opsi_penanganan,
					'potensi_pkpt'       => $row->potensi_pkpt,
					'created_by'       	 => $this->auth->user_id(),
					'created_username' 	 => $this->auth->user_name(),
					'created_on'       	 => date('Y-m-d H:i:s', time())
				);
			}

			if (COUNT($data) > 0) {
				$this->db->select("*", false);
				$this->db->from("z_manajemen_risiko");
				$this->db->where("tahun", $tahun);
				$cek = $this->db->get()->result();
				if ($cek) {
					$this->db->where('tahun', $tahun);
					$this->db->delete('z_manajemen_risiko');
				}

				$hasil = $this->manajemen_risiko_model->insert_batch($data);
			}
		}

		die(var_dump($hasil));
		
		die('Error');
	}

	public function get_data_perencanaan()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	        return $this->_sendResponse(null, "ERROR", "Invalid method", 405);
	    }

	    $input = json_decode(file_get_contents("php://input"), true);
	    if (!$input || !isset($input['tahun'], $input['bulan'], $input['pelaksana_id'])) {
	        return $this->_sendResponse(null, "ERROR", "Invalid input", 400);
	    }

	    $tahun   	  = $input['tahun'];
	    $bulan 		  = $input['bulan'];
	    $pelaksana_id = $input['pelaksana_id'];

		$this->db->select("a.*, b.id as plan_id, c.id as realisasi_id", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_plan_realisasi c","a.kode = c.kode AND c.deleted = 0", "LEFT");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		$this->db->where("YEAR(a.start_date) = '$tahun' AND MONTH(a.start_date) = '$bulan'");
		$this->db->where("a.revisi", 0);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.start_date");
		$this->db->group_by("a.id");
		$data = $this->db->get()->result();
		if ($data) 
		{
			$data_return = [];
			foreach ($data as $row) {
				$this->db->select("a.id as internal_id, a.judul, a.start_date, a.end_date, d.nomor as nomor_st", false);
				$this->db->from("z_audit_internal a");
				$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0","LEFT");
				$this->db->join("z_audit_internal_auditor_detail c","a.id = c.internal_id AND b.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
				$this->db->join("z_audit_internal_surat_tugas d","a.id = d.internal_id","LEFT");
				$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
				$this->db->join("z_parameter_pengawasan_tipe f","e.tipe_id = f.id","LEFT");
				$this->db->join("z_manajemen_auditor g","b.auditor_id = g.id AND g.deleted = 0","LEFT");
				$this->db->where("a.kode", $row->kode);
				$this->db->where("a.deleted",0);
				$this->db->order_by("a.start_date");
				$this->db->group_by("a.id");
				$detail = $this->db->get()->result();

				if ($row->plan_id == null) {
					if ($row->realisasi_id == null) {
						$realisasi = 0;
					} else {
						$realisasi = 1;
					}
				} else {
					$realisasi = 1;
				}

				$data_return[] = [
	                'rincian_tahapan' => $row->rincian_tahapan,
	                'surat_tugas'     => $detail,
	                'realisasi'       => $realisasi,

	            ];
			}
			return $this->_sendResponse($data_return, "SUCCESS", "Data ditemukan");
		} 
		else 
		{
			return $this->_sendResponse([], "ERROR", "Tidak ada data pada rentang waktu ini");
		}
	}

	public function get_data_spip()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	        return $this->_sendResponse(null, "ERROR", "Invalid method", 405);
	    }

		$input = $this->input->get();
	    if (!$input || !isset($input['tahun'], $input['pelaksana_id'])) {
	        return $this->_sendResponse(null, "ERROR", "Invalid input", 400);
	    }

	    $tahun   	  = $input['tahun'];
	    $pelaksana_id = $input['pelaksana_id'];

		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_renval_performa_generik a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id AND b.deleted = 0");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("b.inspektorat_id", $pelaksana_id);
		}
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "SPIP");
		$this->db->group_by("a.id");
		$data = $this->db->get()->result();
		if ($data) 
		{
			$data_return = [];
			foreach ($data as $row) {
				$data_return[] = [
	                'target'     => $row->target,
	                'realisasi'  => $row->realisasi,
	                'unit_kerja' => $row->unit_kerja,
	            ];
			}
			return $this->_sendResponse($data_return, "SUCCESS", "Data ditemukan");
		} 
		else 
		{
			return $this->_sendResponse([], "ERROR", "Tidak ada data pada rentang waktu ini");
		}
	}

	public function get_data_capaian_pk()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	        return $this->_sendResponse(null, "ERROR", "Invalid method", 405);
	    }

		$input = $this->input->get();
	    if (!$input || !isset($input['tahun'], $input['pelaksana_id'])) {
	        return $this->_sendResponse(null, "ERROR", "Invalid input", 400);
	    }

	    $tahun   	  = $input['tahun'];
	    $bulan   	  = $input['bulan'];
	    $pelaksana_id = $input['pelaksana_id'];
		if ($pelaksana_id == 1) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = 'SEKRETARIAT INSPEKTORAT JENDERAL';
		} else if ($pelaksana_id == 2) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = '';
		} else if ($pelaksana_id == 3) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = 'INSPEKTORAT I';
		} else if ($pelaksana_id == 4) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = 'INSPEKTORAT II';
		} else if ($pelaksana_id == 4) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = 'INSPEKTORAT III';
		} else if ($pelaksana_id == 4) {
			$eselon = 'INSPEKTORAT JENDERAL';
			$satker = 'INSPEKTORAT IV';
		} else {
			$eselon = '';
			$satker = '';
		}

		if ($bulan == 12) {
			$kategori = '2';
		} else {
			$kategori = '1';
		}

		$data         = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, $eselon, $satker);
		if ($data) 
		{
			$data_return = [];
			foreach ($data as $row) {
				if ($kategori == 2) {
                    $satuan     = $row->satuan_target_tahunan;
                    $target     = $row->target_tahun;
                    $capaian    = $row->capaian_tahun_sd_bulan;
                    $persentase = $row->persen_capaian_tahun;
                } else {
                    $satuan = $row->satuan_target_bulanan;
                    if ($bulan == 1) {
                        $target  = $row->target_bulan_1;
                        $capaian = $row->capaian_bulan_1;
                    } else if ($bulan == 2) {
                        $target  = $row->target_bulan_2;
                        $capaian = $row->capaian_bulan_2;
                    } else if ($bulan == 3) {
                        $target  = $row->target_bulan_3;
                        $capaian = $row->capaian_bulan_3;
                    } else if ($bulan == 4) {
                        $target  = $row->target_bulan_4;
                        $capaian = $row->capaian_bulan_4;
                    } else if ($bulan == 5) {
                        $target  = $row->target_bulan_5;
                        $capaian = $row->capaian_bulan_5;
                    } else if ($bulan == 6) {
                        $target  = $row->target_bulan_6;
                        $capaian = $row->capaian_bulan_6;
                    } else if ($bulan == 7) {
                        $target  = $row->target_bulan_7;
                        $capaian = $row->capaian_bulan_7;
                    } else if ($bulan == 8) {
                        $target  = $row->target_bulan_8;
                        $capaian = $row->capaian_bulan_8;
                    } else if ($bulan == 9) {
                        $target  = $row->target_bulan_9;
                        $capaian = $row->capaian_bulan_9;
                    } else if ($bulan == 10) {
                        $target  = $row->target_bulan_10;
                        $capaian = $row->capaian_bulan_10;
                    } else if ($bulan == 11) {
                        $target  = $row->target_bulan_11;
                        $capaian = $row->capaian_bulan_11;
                    } else {
                        $target  = $row->target_bulan_12;
                        $capaian = $row->capaian_bulan_12;
                    }
                    $persentase = ($target / $capaian) * 100;
                }

				$data_return[] = [
					'bulan'      => $bulan,
					'tahun'      => $tahun,
	                'target'     => $target,
	                'realisasi'  => $capaian,
					'satuan'     => $satuan,
					'persentase' => number_format($persentase, 2),
	                'indikator_kinerja' => $row->indikator_kinerja,
	            ];
			}
			return $this->_sendResponse($data_return, "SUCCESS", "Data ditemukan");
		} 
		else 
		{
			return $this->_sendResponse([], "ERROR", "Tidak ada data pada rentang waktu ini");
		}
	}
	
	public function get_token(){
		$url = "https://xxx/login";
		$params = array(
			"username" => $this->username,
			"password" => $this->password,
		);
		$headers = [
			'Content-Type: application/json',
			'Accept: application/json'
		];
		$returndata = $this->sendCURL($url, $params, $headers);
		$data = json_decode($returndata);
		return $data;
	}

	public function sendCURL($url, $params, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
	}

	public function getCURL($url, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
	}

	private function _sendResponse($data, $status, $msg, $httpCode = 200)
	{
	    $response = [
	        'status'       => $status,
	        'status_code'  => $status === "SUCCESS" ? 0 : 1,
	        'message'      => $msg,
	        'data'         => $data,
	    ];

	    $this->output
	        ->set_status_header($httpCode)
	        ->set_content_type('application/json')
	        ->set_output(json_encode($response));
	}
}
