<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
use Dompdf\Dompdf;
use Dompdf\Options;

class Survey extends Front_Controller
{

	var $module_path = '/api';
	var $controller_path = '/survey';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('survey/survey_model', null, true);
		$this->load->model('survey/survey_response_model', null, true);
		$this->load->model('survey/survey_response_answer_model', null, true);
		$this->load->model('survey/survey_pic_satker_model', null, true);
	}

	public function formulir()
	{
		$survey_id   = base64_decode($this->uri->segment(4));
		$internal_id = base64_decode($this->uri->segment(5));

		$header    = $this->survey_model->get_survey($survey_id);
		$question  = $this->survey_model->get_survey_question($survey_id);
		$question2 = $this->survey_model->get_survey_question2($survey_id);
		$penugasan = $this->survey_model->get_penugasan($internal_id);

		if ($this->input->post('submit')) 
		{
			$return = $this->save_survey();
			if ($return) 
			{
				Template::redirect($this->module_path.$this->controller_path.'/formulir_response/'.base64_encode('success'));
			}
			else
			{
				Template::redirect($this->module_path.$this->controller_path.'/formulir_response/'.base64_encode('error'));
			}
		}

		Template::set('header', $header);
		Template::set('question', $question);
		Template::set('question2', $question2);
		Template::set('penugasan', $penugasan);
		Template::set('survey_id', $survey_id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Formulir Kuesioner Survei Kepuasan Auditan '.date('Y', strtotime($penugasan->start_date)).' Pada Aspek '.ucwords(strtolower($header->aspek)));
		Template::render('front');
	}

	public function formulir2()
	{
		$survey_id   = base64_decode($this->uri->segment(4));
		$internal_id = base64_decode($this->uri->segment(5));

		$header    = $this->survey_model->get_survey($survey_id);
		$question  = $this->survey_model->get_survey_question($survey_id);
		$question2 = $this->survey_model->get_survey_question2($survey_id);
		$penugasan = $this->survey_model->get_penugasan($internal_id);

		if ($this->input->post('submit')) 
		{
			$return = $this->save_survey();
			if ($return) 
			{
				Template::redirect($this->module_path.$this->controller_path.'/formulir_response/'.base64_encode('success'));
			}
			else
			{
				Template::redirect($this->module_path.$this->controller_path.'/formulir_response/'.base64_encode('error'));
			}
		}

		Template::set('header', $header);
		Template::set('question', $question);
		Template::set('question2', $question2);
		Template::set('penugasan', $penugasan);
		Template::set('survey_id', $survey_id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Formulir '.$header->judul);
		Template::render('front');
	}

	public function formulir_response()
	{
		$status = base64_decode($this->uri->segment(4));
		Template::set('status', $status);
		Template::set('toolbar_title', 'Response Survey');
		Template::render('front');
	}

	public function save_survey()
	{
		$internal_id         = $this->input->post('internal_id');
		$survey_id           = $this->input->post('survey_id');
		$nama                = $this->input->post('nama');
		$start_time          = $this->input->post('start_time');
		$end_time            = date('Y-m-d H:i:s', time());

		$survey_question_id  = $this->input->post('survey_question_id');
		$survey_sugestion_id = $this->input->post('survey_sugestion_id');
		$answer              = $this->input->post('answer');

		$ip_address          = $this->get_client_ip();
		$host_name           = null;
		$header = array(
			"survey_id"        => $survey_id, 
			"kode"             => $internal_id, 
			"nama"             => $nama, 
			"ip_address"       => $ip_address, 
			"host_name"        => $host_name, 
			"start_time"       => $start_time, 
			"end_time"         => $end_time, 
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$survey_response_id = $this->survey_response_model->insert($header);
		if ($survey_response_id) 
		{
			for ($i=0; $i < COUNT($survey_question_id); $i++) 
			{ 
				$cek_answer = $this->survey_model->get_survey_sugestion_detail($survey_sugestion_id[$survey_question_id[$i]]);
				if ($cek_answer) 
				{
					$answer_sugestion = $cek_answer->label;
				}
				else
				{
					$answer_sugestion = $answer[$survey_question_id[$i]];
				}

				$detail[] = array(
					"survey_id"           => $survey_id, 
					"survey_question_id"  => $survey_question_id[$i], 
					"survey_sugestion_id" => $survey_sugestion_id[$survey_question_id[$i]], 
					"survey_response_id"  => $survey_response_id, 
					"answer"              => $answer_sugestion, 
					"created_by"          => $this->auth->user_id(),
					"created_username"    => $this->auth->user_name(),
					"created_on"          => date('Y-m-d H:i:s', time()),
				);
			}
			$hasil = $this->survey_response_answer_model->insert_batch($detail);
			if ($hasil) 
			{
				$return = true;
			}
			else
			{
				$return = false;
			}
		}
		else
		{
			$return = false;
		}
		
		return $return;
	}

	public function permintaan_data()
	{
		if ($this->input->post('submit')) 
		{
			$return = $this->save_permintaan_data();
			if ($return) {
				Template::redirect($this->module_path.$this->controller_path.'/permintaan_data_response/'.base64_encode('success').'/'.base64_encode($return));
			} else {
				Template::redirect($this->module_path.$this->controller_path.'/permintaan_data_response/'.base64_encode('error'));
			}
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('toolbar_title', 'Formulir Persetujuan Penggunaan Data Pribadi');
		Template::render('front');
	}

	public function permintaan_data_response()
	{
		$status = base64_decode($this->uri->segment(4));
		$id     = base64_decode($this->uri->segment(5));

		$detail = $this->survey_pic_satker_model->get_detail($id);
		Template::set('detail', $detail);

		Template::set('status', $status);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Formulir Persetujuan Penggunaan Data Pribadi');
		Template::render('front');
	}

	public function permintaan_data_pdf()
	{
		$id = base64_decode($this->uri->segment(4));

		$detail = $this->survey_pic_satker_model->get_detail($id);
	
		$options = new Options();
		$options->set('isRemoteEnabled', true);
		$dompdf = new Dompdf($options);

		// Render HTML dari view
		$html = $this->load->view('api/survey/permintaan_data_pdf', ['detail' => $detail], true);

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		// Output PDF ke browser
		$pdfFileName = 'Formulir_Pernyataan_Data_Pribadi_'.$detail->nama.'.pdf';
		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="'.$pdfFileName.'"');
		header('Cache-Control: public, must-revalidate, max-age=0');
		$dompdf->stream($pdfFileName, ["Attachment" => false]);
	}
	
	function save_permintaan_data() {
		$nama       = $this->input->post('nama');
		$jabatan    = $this->input->post('jabatan');
		$satker_id  = $this->input->post('satker_id');
		$email      = $this->input->post('email');
		$no_telp    = $this->input->post('no_telp');
		$ttd        = $this->input->post('ttd');
		$ip_address = $this->get_client_ip();

		$data_satker = $this->survey_pic_satker_model->get_satker_name($satker_id);

		$data = array(
			"nama"        => $nama, 
			"jabatan"     => $jabatan, 
			"satker_id"   => $satker_id, 
			"satker_nama" => $data_satker->nama ?? '', 
			"email"       => $email, 
			"no_telp"     => $no_telp, 
			"ttd"         => $ttd, 
			"ip_address"  => $ip_address,
			"tanggal"     => date('Y-m-d'), 
			"created_on"  => date('Y-m-d H:i:s', time()),
		);
		$return = $this->survey_pic_satker_model->insert($data);
		return $return;
	}

	public function get_client_ip() {
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
			$ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}
}