<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class V1 extends Front_Controller
{
    var $module_path = '/api';
    var $controller_path = '/v1';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('audit/daftar_hadir_model', null, true);
        $this->load->model('audit/daftar_hadir_waktu_model', null, true);
        $this->load->model('audit/daftar_hadir_pegawai_model', null, true);
        $this->load->model('audit/daftar_hadir_lampiran_model', null, true);
        $this->load->model('pasti/pasti_layanan_model', null, true);
    }

    public function daftar_hadir()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Daftar Hadir SIMWAS');
        Template::render('front');
    }

    public function presensi_lampiran()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));
        $kategori = base64_decode($this->uri->segment(5));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $lampiran = $this->daftar_hadir_lampiran_model->get_list($daftar_hadir_id, $kategori);
        Template::set('lampiran', $lampiran);

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('kategori', $kategori);
        Template::set('toolbar_title', 'Lampiran ' . ucwords(strtolower($kategori)));
        Template::render();
    }

    public function presensi_qr()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'QR Kegiatan');
        Template::render();
    }

    public function seminarkit()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $list_peran = [
            '' => '--- Pilih Peran ---',
            '1' => 'Peserta Internal',
            '2' => 'Peserta Eksternal',
            '3' => 'Narasumber',
        ];
        Template::set('list_peran', $list_peran);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'SEMINAR KIT');
        Template::set('result_peserta', $result_peserta);

        if ($this->input->post('submit')) {
            $daftar_hadir_id = $this->input->post('daftar_hadir_id');
            $seminarkit_id = $this->seminarkit_save();
            if ($seminarkit_id) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Data seminar kit telah berhasil disimpan, terima kasih atas partisipasi anda.',
                    'icon' => 'success',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/seminarkit_result/' . base64_encode($daftar_hadir_id) . '/' . base64_encode($seminarkit_id));
            } else {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal!',
                    'text' => 'Data seminar kit gagal disimpan, silahkan coba lagi.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/seminarkit/' . base64_encode($daftar_hadir_id));
            }
        }

        if (!$detail) {
            $this->session->set_flashdata('swal', [
                'title' => 'Gagal!',
                'text' => 'Data seminar kit tidak ditemukan.',
                'icon' => 'error',
            ]);
            Template::redirect($this->module_path . $this->controller_path . '/daftar_hadir/' . base64_encode($daftar_hadir_id));
        }

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Daftar Hadir SIMWAS');
        Template::render('front');
    }

    public function seminarkit_result()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));
        $presensi_id = base64_decode($this->uri->segment(5));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $detail_peserta = $this->daftar_hadir_pegawai_model->get_detail($presensi_id);
        Template::set('detail_peserta', $detail_peserta);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'SEMINAR KIT');
        Template::set('result_peserta', $result_peserta);

        if (!$detail) {
            $this->session->set_flashdata('swal', [
                'title' => 'Gagal!',
                'text' => 'Data presensi tidak ditemukan.',
                'icon' => 'error',
            ]);
            Template::redirect($this->module_path . $this->controller_path . '/daftar_hadir/' . base64_encode($daftar_hadir_id));
        }

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('presensi_id', $presensi_id);
        Template::set('toolbar_title', 'Seminar Kit SIMWAS');
        Template::render('front');
    }

    public function seminarkit_partisipan()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'SEMINAR KIT');
        Template::set('result_peserta', $result_peserta);

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Partisipan Acara');
        Template::render();
    }

    public function presensi()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $is_input_manual = 1;
        $attendance_status = 'none';
        $show_button_checkin = false;
        $show_button_checkout = false;
        $show_signature_pad = true; // Default untuk input manual

        $tanggal = date('Y-m-d');

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        // ✅ KATEGORI 2 & 3: Login required dengan checkin/checkout
        if ($detail->kategori == 2 || $detail->kategori == 3) {
            // $this->auth->restrict('profil.profil.index');
            $data_pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
            Template::set('data_pegawai', $data_pegawai);
            $is_input_manual = 0;
            $attendance_status = 'none';
            $show_button_checkin = false;
            $show_button_checkout = false;
            $show_signature_pad = false; // Untuk auto mode, akan di-set ulang

            if (!$is_input_manual) {
                $this->db->select('a.*, b.judul, b.is_jam');
                $this->db->from('z_daftar_hadir_pegawai a');
                $this->db->join('z_daftar_hadir b', 'a.daftar_hadir_id = b.id AND b.deleted = 0');
                $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
                $this->db->where('a.pegawai_id', $data_pegawai->id);
                $this->db->where('a.tanggal', $tanggal);
                $this->db->where('a.kategori', 'DAFTAR HADIR');
                $this->db->where('a.deleted', 0);
                $this->db->where('b.is_jam', 1);
                $query = $this->db->get();
                $attendance = $query->row();
                Template::set('detail_peserta', $attendance);

                if ($attendance) {
                    if ($attendance->jam_checkout == '00:00:00') {
                        $attendance_status = 'can_checkout';
                        $show_button_checkout = true;
                        $show_signature_pad = false;
                    } else {
                        $attendance_status = 'completed';
                        $show_signature_pad = false;
                    }
                } else {
                    $attendance_status = 'can_checkin';
                    $show_button_checkin = true;
                    $show_signature_pad = true;
                }
            }
            Template::set('attendance_status', $attendance_status);
            Template::set('show_button_checkin', $show_button_checkin);
            Template::set('show_button_checkout', $show_button_checkout);
        }
        // Kategori 1 & 4: Input manual normal (tanpa checkin/checkout)
        else {
            $is_input_manual = 1;
            $attendance_status = 'none';
            $show_button_checkin = false;
            $show_button_checkout = false;
            $show_signature_pad = true;
        }

        Template::set('is_input_manual', $is_input_manual);
        Template::set('attendance_status', $attendance_status);
        Template::set('show_button_checkin', $show_button_checkin);
        Template::set('show_signature_pad', $show_signature_pad);
        Template::set('show_button_checkout', $show_button_checkout);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $list_tanggal[''] = '--- Pilih Hari Presensi ---';
        $no_tanggal = 1;
        foreach ($waktu as $row) {
            $list_tanggal[$row->tanggal] = tanggal8($row->tanggal) . ' (Hari Ke-' . $no_tanggal . ')';
            $no_tanggal++;
        }
        Template::set('list_tanggal', $list_tanggal);

        $list_peran = [
            '' => '--- Pilih Peran ---',
            '1' => 'Peserta Internal',
            '2' => 'Peserta Eksternal',
            '3' => 'Narasumber',
        ];
        Template::set('list_peran', $list_peran);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'DAFTAR HADIR');
        Template::set('result_peserta', $result_peserta);

        if ($this->input->post('submit')) {
            $daftar_hadir_id = $this->input->post('daftar_hadir_id');
            $presensi_id = $this->presensi_save();
            if ($presensi_id) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Data presensi telah berhasil disimpan, terima kasih atas partisipasi anda.',
                    'icon' => 'success',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi_result/' . base64_encode($daftar_hadir_id) . '/' . base64_encode($presensi_id));
            } else {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal!',
                    'text' => 'Data presensi gagal disimpan, silahkan coba lagi.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi/' . base64_encode($daftar_hadir_id));
            }
        }

        if ($this->input->post('submit_checkin')) {
            $daftar_hadir_id = $this->input->post('daftar_hadir_id');
            $tanggal = $this->input->post('tanggal');

            $today = date('Y-m-d');
            if ($tanggal != $today) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal Check-in',
                    'text' => 'Check-in hanya dapat dilakukan pada tanggal hari ini (' . tanggal8($today) . '). Anda tidak dapat check-in untuk tanggal ' . tanggal8($tanggal) . '.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi/' . base64_encode($daftar_hadir_id));
                return;
            }

            $presensi_id = $this->presensi_save();

            // Jika request adalah AJAX, kembalikan JSON
            if ($this->input->is_ajax_request()) {
                if ($presensi_id) {
                    // Get updated attendance data
                    $data_pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
                    $this->db->select('a.*');
                    $this->db->from('z_daftar_hadir_pegawai a');
                    $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
                    $this->db->where('a.pegawai_id', $data_pegawai->id);
                    $this->db->where('a.kategori', 'DAFTAR HADIR');
                    $this->db->where('a.deleted', 0);
                    $query = $this->db->get();
                    $attendance = $query->row();

                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Check-in berhasil direkam',
                        'attendance' => $attendance,
                    ]);
                } else {
                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data presensi gagal disimpan, silahkan coba lagi.',
                    ]);
                }
                exit();
            }

            // Jika bukan AJAX, gunakan redirect dengan flashdata (untuk browser normal submit)
            if ($presensi_id) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Data presensi telah berhasil disimpan, terima kasih atas partisipasi anda.',
                    'icon' => 'success',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi_result/' . base64_encode($daftar_hadir_id) . '/' . base64_encode($presensi_id));
            } else {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal!',
                    'text' => 'Data presensi gagal disimpan, silahkan coba lagi.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi/' . base64_encode($daftar_hadir_id));
            }
        }

        if ($this->input->post('submit_checkout')) {
            $daftar_hadir_id = $this->input->post('daftar_hadir_id');
            $tanggal = $this->input->post('tanggal');

            $today = date('Y-m-d');
            if ($tanggal != $today) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal Check-out',
                    'text' => 'Check-out hanya dapat dilakukan pada tanggal hari ini (' . tanggal8($today) . '). Anda tidak dapat check-out untuk tanggal ' . tanggal8($tanggal) . '.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi/' . base64_encode($daftar_hadir_id));
                return;
            }

            $presensi_id = $this->presensi_update();

            // Jika request adalah AJAX, kembalikan JSON
            if ($this->input->is_ajax_request()) {
                if ($presensi_id) {
                    // Get updated attendance data
                    $data_pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
                    $this->db->select('a.*');
                    $this->db->from('z_daftar_hadir_pegawai a');
                    $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
                    $this->db->where('a.pegawai_id', $data_pegawai->id);
                    $this->db->where('a.kategori', 'DAFTAR HADIR');
                    $this->db->where('a.deleted', 0);
                    $query = $this->db->get();
                    $attendance = $query->row();

                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Check-out berhasil direkam',
                        'attendance' => $attendance,
                    ]);
                } else {
                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Check-out gagal direkam, silahkan coba lagi.',
                    ]);
                }
                exit();
            }

            // Jika bukan AJAX, gunakan redirect dengan flashdata (untuk browser normal submit)
            if ($presensi_id) {
                $this->session->set_flashdata('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Check-out berhasil direkam, terima kasih atas partisipasi anda.',
                    'icon' => 'success',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi_result/' . base64_encode($daftar_hadir_id) . '/' . base64_encode($presensi_id));
            } else {
                $this->session->set_flashdata('swal', [
                    'title' => 'Gagal!',
                    'text' => 'Check-out gagal direkam, silahkan coba lagi.',
                    'icon' => 'error',
                ]);
                Template::redirect($this->module_path . $this->controller_path . '/presensi/' . base64_encode($daftar_hadir_id));
            }
        }

        if (!$detail) {
            $this->session->set_flashdata('swal', [
                'title' => 'Gagal!',
                'text' => 'Data presensi tidak ditemukan.',
                'icon' => 'error',
            ]);
            Template::redirect($this->module_path . $this->controller_path . '/daftar_hadir/' . base64_encode($daftar_hadir_id));
        }

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Daftar Hadir SIMWAS');
        Template::render('front');
    }

    public function presensi_result()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));
        $presensi_id = base64_decode($this->uri->segment(5));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $detail_peserta = $this->daftar_hadir_pegawai_model->get_detail($presensi_id);
        Template::set('detail_peserta', $detail_peserta);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'DAFTAR HADIR');
        Template::set('result_peserta', $result_peserta);

        if (!$detail) {
            $this->session->set_flashdata('swal', [
                'title' => 'Gagal!',
                'text' => 'Data presensi tidak ditemukan.',
                'icon' => 'error',
            ]);
            Template::redirect($this->module_path . $this->controller_path . '/daftar_hadir/' . base64_encode($daftar_hadir_id));
        }

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('presensi_id', $presensi_id);
        Template::set('toolbar_title', 'Daftar Hadir SIMWAS');
        Template::render('front');
    }

    public function presensi_partisipan()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);

        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'DAFTAR HADIR');
        Template::set('result_peserta', $result_peserta);

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Partisipan Acara');
        Template::render();
    }

    public function tte()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));
        $ttd_type = base64_decode($this->uri->segment(5)); // Parameter ttd1 atau ttd2
        $tglparams = base64_decode($this->uri->segment(6)); // Parameter tanggal

        // Validasi ttd_type, default ke ttd1 jika kosong
        if (!in_array($ttd_type, ['ttd1', 'ttd2'])) {
            $ttd_type = 'ttd1';
        }

        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        Template::set('detail', $detail);
        Template::set('ttd_type', $ttd_type);

        // Ambil data waktu dan filter berdasarkan tglparams jika ada
        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu', $waktu);

        if ($tglparams != '') {
            // Mode update tanggal spesifik
            $selected_waktu = null;
            foreach ($waktu as $row) {
                if ($row->tanggal == $tglparams) {
                    $selected_waktu = $row;
                    break;
                }
            }
            Template::set('selected_waktu', $selected_waktu);
            Template::set('tglparams', $tglparams);

            // Cek existing TTE untuk tanggal spesifik
            $existing_tte = $this->check_existing_tte($daftar_hadir_id, $tglparams, $ttd_type);
        } else {
            // Mode update semua tanggal - tidak perlu form pilih tanggal
            Template::set('selected_waktu', null);
            Template::set('tglparams', '');

            // Ambil data TTE dari record pertama untuk show nama/jabatan
            $first_tanggal = count($waktu) > 0 ? $waktu[0]->tanggal : '';
            $existing_tte = $this->check_existing_tte($daftar_hadir_id, $first_tanggal, $ttd_type);
        }

        Template::set('waktu', $waktu);
        Template::set('existing_tte', $existing_tte);

        // Ambil data TTD status untuk ditampilkan di signature pad
        $this->db->select('ttd, ttd2, ttd_img, ttd2_img, ttd_nama, ttd2_nama, ttd_jabatan, ttd2_jabatan');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('deleted', 0);
        $this->db->limit(1);
        $ttd_status_data = $this->db->get()->row();

        // Hitung status signed
        $ttd1_signed = ($ttd_status_data && $ttd_status_data->ttd == 1);
        $ttd2_signed = ($ttd_status_data && $ttd_status_data->ttd2 == 1);

        // Ambil nama untuk label
        $ttd1_nama = ($ttd_status_data && !empty($ttd_status_data->ttd_nama)) ? $ttd_status_data->ttd_nama : 'Tanda Tangan 1';
        $ttd2_nama = ($ttd_status_data && !empty($ttd_status_data->ttd2_nama)) ? $ttd_status_data->ttd2_nama : 'Tanda Tangan 2';

        // Tentukan mana yang aktif berdasarkan ttd_type
        $ttd1_enabled = ($ttd_type == 'ttd1' && !$ttd1_signed);
        $ttd2_enabled = ($ttd_type == 'ttd2' && !$ttd2_signed);

        // Set ke template
        Template::set('ttd_status_data', $ttd_status_data);
        Template::set('ttd1_signed', $ttd1_signed);
        Template::set('ttd2_signed', $ttd2_signed);
        Template::set('ttd1_nama', $ttd1_nama);
        Template::set('ttd2_nama', $ttd2_nama);
        Template::set('ttd1_enabled', $ttd1_enabled);
        Template::set('ttd2_enabled', $ttd2_enabled);

        // Ambil data peserta untuk tabel
        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'DAFTAR HADIR');
        Template::set('result_peserta', $result_peserta);

        // Handle form submission
        if ($this->input->post('submit_tte')) {
            $tte_save_result = $this->tte_save($ttd_type);

            // Jika request adalah AJAX, kembalikan JSON
            if ($this->input->is_ajax_request()) {
                if ($tte_save_result) {
                    $penandatangan = ($ttd_type == 'ttd1') ? $ttd1_nama : $ttd2_nama;

                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Terima kasih ' . $penandatangan . ', tanda tangan elektronik Anda telah berhasil disimpan.',
                    ]);
                } else {
                    $this->output->set_content_type('application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Maaf, tanda tangan elektronik gagal disimpan. Silakan coba lagi atau hubungi administrator jika masalah berlanjut.',
                    ]);
                }
                exit();
            }
        }

        if (!$detail) {
            $this->session->set_flashdata('swal', [
                'title' => 'Gagal!',
                'text' => 'Data tidak ditemukan.',
                'icon' => 'error',
            ]);
            Template::redirect($this->module_path . $this->controller_path . '/daftar_hadir/' . base64_encode($daftar_hadir_id));
        }

        Template::set('daftar_hadir_id', $daftar_hadir_id);
        Template::set('toolbar_title', 'Tanda Tangan Elektronik');
        Template::render('front');
    }

    public function tte_partisipan_table()
    {
        $daftar_hadir_id = base64_decode($this->uri->segment(4));
        $selected_tanggal = base64_decode($this->uri->segment(5)); // Parameter tanggal yang dipilih

        $result_tanggal = '';
        $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
        $waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        $result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'DAFTAR HADIR');
        foreach ($result_peserta as $row) {
            $result_tanggal = $this->daftar_hadir_pegawai_model->get_presensi_by_name($daftar_hadir_id, $selected_tanggal, $row->nama, 'DAFTAR HADIR');
        }
        // Prepare data untuk view
        $data = [
            'result_tanggal' => $result_tanggal,
            'detail' => $detail,
            'waktu' => $waktu,
            'selected_tanggal' => $selected_tanggal,
            'result_peserta' => $result_peserta,
            'daftar_hadir_id' => $daftar_hadir_id
        ];

        // Render hanya tabel tanpa layout - langsung ke view tanpa Template
        $this->load->view('api/v1/tte_partisipan_table', $data);
    }

    public function presensi_save()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $kategori = 'DAFTAR HADIR';
        $tanggal = $this->input->post('tanggal');
        $peran = $this->input->post('peran');
        $pegawai_id = $this->input->post('pegawai_id');
        $nama = $this->input->post('nama');
        $jabatan = $this->input->post('jabatan');
        $organisasi = $this->input->post('organisasi');
        $email = $this->input->post('email');
        $no_telp = $this->input->post('no_telp');
        $ttd = $this->input->post('ttd');
        $jam_checkin = $this->input->post('submit_checkin') ? date('H:i:s') : '00:00:00';
        $jam_checkout = $this->input->post('submit_checkout') ? date('H:i:s') : '00:00:00';
        $ttd = $this->input->post('ttd');
        $latlng = $this->input->post('latlng');
        $latitude = $this->input->post('latitude');
        $longitude = $this->input->post('longitude');
        $alamat = $this->input->post('alamat');
        if ($latlng == '') {
            $latlng = '0';
        }
        if ($latitude == '') {
            $latitude = '0';
        }
        if ($longitude == '') {
            $longitude = '0';
        }

        $data = [
            'daftar_hadir_id' => $daftar_hadir_id,
            'kategori' => $kategori,
            'tanggal' => $tanggal,
            'peran' => $peran,
            'pegawai_id' => $pegawai_id,
            'nama' => $nama,
            'jabatan' => $jabatan,
            'organisasi' => $organisasi,
            'email' => $email,
            'no_telp' => $no_telp,
            'ttd' => $ttd,
            'jam_checkin' => $jam_checkin,
            'jam_checkout' => $jam_checkout,
            'latlng' => $latlng,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'alamat' => $alamat,
        ];
        $hasil = $this->daftar_hadir_pegawai_model->insert($data);

        if ($hasil && $this->input->post('tanda_terima')) {
            $this->seminarkit_save();
        }

        return $hasil;
    }

    public function seminarkit_save()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $kategori = 'SEMINAR KIT';
        $peran = $this->input->post('peran');
        $pegawai_id = $this->input->post('pegawai_id');
        $nama = $this->input->post('nama');
        $jabatan = $this->input->post('jabatan');
        $organisasi = $this->input->post('organisasi');
        $email = $this->input->post('email');
        $no_telp = $this->input->post('no_telp');
        $ttd = $this->input->post('ttd');

        $data = [
            'daftar_hadir_id' => $daftar_hadir_id,
            'kategori' => $kategori,
            'peran' => $peran,
            'pegawai_id' => $pegawai_id,
            'nama' => $nama,
            'jabatan' => $jabatan,
            'organisasi' => $organisasi,
            'email' => $email,
            'no_telp' => $no_telp,
            'ttd' => $ttd,
        ];
        $hasil = $this->daftar_hadir_pegawai_model->insert($data);
        return $hasil;
    }

    public function tte_save($ttd_type)
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $tanggal = $this->input->post('tanggal');

        // Ambil signature berdasarkan ttd_type
        $ttd_img = ($ttd_type == 'ttd1') ? $this->input->post('ttd1') : $this->input->post('ttd2');

        // Ambil data nama dan jabatan yang sudah ada dari database
        $this->db->select('ttd_nama, ttd2_nama, ttd_jabatan, ttd2_jabatan');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('deleted', 0);
        $this->db->limit(1);
        $existing_data = $this->db->get()->row();

        // Tentukan field mana yang akan diupdate berdasarkan ttd_type
        $field_ttd = ($ttd_type == 'ttd1') ? 'ttd' : 'ttd2';
        $field_nama = ($ttd_type == 'ttd1') ? 'ttd_nama' : 'ttd2_nama';
        $field_jabatan = ($ttd_type == 'ttd1') ? 'ttd_jabatan' : 'ttd2_jabatan';
        $field_img = ($ttd_type == 'ttd1') ? 'ttd_img' : 'ttd2_img';

        $nama = ($ttd_type == 'ttd1') ? $existing_data->ttd_nama : $existing_data->ttd2_nama;
        $jabatan = ($ttd_type == 'ttd1') ? $existing_data->ttd_jabatan : $existing_data->ttd2_jabatan;

        $data = [
            $field_ttd => 1,
            $field_nama => $nama,
            $field_jabatan => $jabatan,
            $field_img => $ttd_img,
            'modified_on' => date('Y-m-d H:i:s')
        ];

        if ($tanggal != '') {
            // Update untuk tanggal spesifik
            $this->db->where('daftar_hadir_id', $daftar_hadir_id);
            $this->db->where('tanggal', $tanggal);
            $this->db->where('deleted', 0);
            $result = $this->db->update('z_daftar_hadir_waktu', $data);
            return $result;
        } else {
            // Update untuk semua tanggal di daftar hadir ini
            $this->db->where('daftar_hadir_id', $daftar_hadir_id);
            $this->db->where('deleted', 0);
            $result = $this->db->update('z_daftar_hadir_waktu', $data);
            return $result;
        }

        return false;
    }

    public function presensi_update()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $tanggal = $this->input->post('tanggal');
        $pegawai_id = $this->input->post('pegawai_id');
        $nama = $this->input->post('nama');
        $jam_checkout = date('H:i:s');

        // Get the existing record ID first
        $this->db->select('id');
        $this->db->from('z_daftar_hadir_pegawai');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('tanggal', $tanggal);

        // KONDISI: Jika pegawai_id = 0 (input manual), cari by nama
        if ($pegawai_id == 0 || empty($pegawai_id)) {
            $this->db->where('nama', $nama);
            $this->db->where('pegawai_id', 0);
        } else {
            // Jika pegawai_id ada (dari autocomplete), cari by pegawai_id
            $this->db->where('pegawai_id', $pegawai_id);
        }

        $this->db->where('kategori', 'DAFTAR HADIR');
        $this->db->where('deleted', 0);
        $query = $this->db->get();
        $record = $query->row();

        if ($record) {
            // Update only the checkout time
            $data = [
                'jam_checkout' => $jam_checkout,
                'modified_on' => date('Y-m-d H:i:s'),
            ];

            $this->db->where('id', $record->id);
            $this->db->update('z_daftar_hadir_pegawai', $data);

            return $record->id;
        }

        return false;
    }

    public function presensi_check_other()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $tanggal = $this->input->post('tanggal');
        $pegawai_id = $this->input->post('pegawai_id');

        $this->db->select('a.*, b.judul');
        $this->db->from('z_daftar_hadir_pegawai a');
        $this->db->join('z_daftar_hadir b', 'a.daftar_hadir_id = b.id AND b.deleted = 0');
        $this->db->where('a.daftar_hadir_id !=', $daftar_hadir_id);
        $this->db->where('a.tanggal', $tanggal);
        $this->db->where('a.pegawai_id', $pegawai_id);
        $this->db->where('a.kategori', 'DAFTAR HADIR');
        $this->db->where('a.deleted', 0);
        $this->db->group_by('a.daftar_hadir_id');
        $result = $this->db->get()->result();

        $return = [
            'success' => true,
            'result' => $result,
            'jumlah_daftar_hadir' => COUNT($result),
        ];

        die(json_encode($return));
    }

    public function get_data_pegawai_st()
    {
        $term = $this->input->get('term');
        $internal_id = $this->input->get('internal_id');
        $daftar_hadir_id = $this->input->get('daftar_hadir_id');

        // $this->db->select("a.*", false);
        // $this->db->from("z_audit_internal_auditor a");
        // $this->db->join("z_audit_internal b", "a.internal_id = b.id AND b.deleted = 0");
        // $this->db->where("a.deleted", 0);
        // $this->db->where("a.internal_id", $internal_id);
        // $this->db->like("a.eksternal_nama", $term);
        // $result = $this->db->get()->result();

        $this->db->select('*');
        $this->db->from('z_daftar_hadir_pegawai');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('deleted', 0);
        $this->db->like('nama', $term);
        $this->db->order_by('nama');
        $this->db->group_by('nama');
        $result2 = $this->db->get()->result();
        if (!$result2) {
            $this->db->select('a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama', false);
            $this->db->from('z_manajemen_auditor a');
            $this->db->join('z_parameter_pegawai_inspektorat b', 'a.inspektorat_id = b.id', 'LEFT');
            $this->db->join('z_parameter_pegawai_inspektorat_bidang c', 'a.inspektorat_bidang_id = c.id', 'LEFT');
            $this->db->join('z_manajemen_auditee d', 'a.auditee_id = d.id', 'LEFT');
            $this->db->where('a.deleted', 0);
            $this->db->where('a.active', 1);
            $this->db->where('a.internal', 1);
            $this->db->like('a.nama', $term);
            $this->db->order_by('a.nama');
            $result = $this->db->get()->result();
        }

        $return_map = [];

        foreach ($result as $row) {
            $label = $row->nama;
            if (!isset($return_map[$label])) {
                $return_map[$label] = [
                    'label' => $label,
                    'value' => $label,
                    'pegawai_id' => $row->id,
                    'jabatan' => $row->jabatan,
                    'instansi' => $row->unit_nama,
                ];
            }
        }

        foreach ($result2 as $row) {
            $label = $row->nama;
            if (!isset($return_map[$label])) {
                $return_map[$label] = [
                    'label' => $label,
                    'value' => $label,
                    'pegawai_id' => $row->pegawai_id,
                    'jabatan' => $row->jabatan,
                    'instansi' => $row->organisasi,
                ];
            }
        }

        $return = array_values($return_map);
        die(json_encode($return));
    }

    public function presensi_check_manual_data()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $tanggal = $this->input->post('tanggal');
        $nama = $this->input->post('nama');

        // Cek data manual input dengan nama dan pegawai_id = 0
        $this->db->select('a.*, b.is_jam');
        $this->db->from('z_daftar_hadir_pegawai a');
        $this->db->join('z_daftar_hadir b', 'a.daftar_hadir_id = b.id AND b.deleted = 0');
        $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('a.tanggal', $tanggal);
        $this->db->where('a.nama', $nama);
        $this->db->where('a.kategori', 'DAFTAR HADIR');
        $this->db->where('a.deleted', 0);
        $query = $this->db->get();
        $attendance = $query->row();

        $return = [
            'success' => true,
            'found' => $attendance ? true : false,
            'attendance' => $attendance,
            'show_signature_pad' => $attendance ? false : true,
            'show_button' => true,
        ];

        die(json_encode($return));
    }

    public function presensi_check_pegawai_jam()
    {
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $tanggal = $this->input->post('tanggal');
        $pegawai_id = $this->input->post('pegawai_id');
        $nama = $this->input->post('nama');

        $this->db->select('a.*, b.judul, b.is_jam');
        $this->db->from('z_daftar_hadir_pegawai a');
        $this->db->join('z_daftar_hadir b', 'a.daftar_hadir_id = b.id AND b.deleted = 0');
        $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('a.tanggal', $tanggal);

        // ✅ KONDISI: Jika pegawai_id = 0 (input manual), cari by nama
        if ($pegawai_id == 0 || empty($pegawai_id)) {
            $this->db->where('a.nama', $nama);
            $this->db->where('a.pegawai_id', 0);
        } else {
            // Jika pegawai_id ada (dari autocomplete), cari by pegawai_id
            $this->db->where('a.pegawai_id', $pegawai_id);
        }

        $this->db->where('a.kategori', 'DAFTAR HADIR');
        $this->db->where('a.deleted', 0);
        $this->db->where('b.is_jam', 1);
        $this->db->where('a.daftar_hadir_id', $daftar_hadir_id);
        $this->db->order_by('a.id', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->result();

        $return = [
            'success' => true,
            'result' => $result,
            'jumlah_daftar_hadir' => COUNT($result),
        ];

        die(json_encode($return));
    }

    public function check_existing_tte($daftar_hadir_id, $tanggal, $ttd_type)
    {
        $this->db->select('*');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('deleted', 0);

        if ($tanggal != '') {
            // Cek untuk tanggal spesifik
            $this->db->where('tanggal', $tanggal);
        } else {
            // Ambil record pertama untuk mendapatkan data nama/jabatan
            $this->db->limit(1);
        }

        $query = $this->db->get();
        $waktu_data = $query->row();

        if ($waktu_data) {
            $field_ttd = ($ttd_type == 'ttd1') ? 'ttd' : 'ttd2';
            $field_nama = ($ttd_type == 'ttd1') ? 'ttd_nama' : 'ttd2_nama';
            $field_jabatan = ($ttd_type == 'ttd1') ? 'ttd_jabatan' : 'ttd2_jabatan';
            $field_img = ($ttd_type == 'ttd1') ? 'ttd_img' : 'ttd2_img';

            return [
                'found' => !empty($waktu_data->$field_nama) && !empty($waktu_data->$field_jabatan),
                'ttd_status' => $waktu_data->$field_ttd,
                'nama' => $waktu_data->$field_nama,
                'jabatan' => $waktu_data->$field_jabatan,
                'img' => $waktu_data->$field_img, // Base64 signature image
                'waktu_id' => $waktu_data->id
            ];
        }

        return ['found' => false];
    }

    public function check_tte_status_by_date()
    {
        $daftar_hadir_id = base64_decode($this->input->get('daftar_hadir_id'));
        $tanggal = base64_decode($this->input->get('tanggal'));
        $ttd_type = $this->input->get('ttd_type');

        // Query untuk mendapatkan status TTD pada tanggal tertentu
        $this->db->select('ttd, ttd2, ttd_nama, ttd2_nama, ttd_jabatan, ttd2_jabatan');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('tanggal', $tanggal);
        $this->db->where('deleted', 0);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();

            $ttd1_signed = ($row->ttd == 1);
            $ttd2_signed = ($row->ttd2 == 1);

            $response = [
                'found' => true,
                'ttd1_signed' => $ttd1_signed,
                'ttd2_signed' => $ttd2_signed,
                'ttd1_nama' => $row->ttd_nama ?: 'Tanda Tangan 1',
                'ttd2_nama' => $row->ttd2_nama ?: 'Tanda Tangan 2',
                'ttd1_jabatan' => $row->ttd_jabatan ?: '',
                'ttd2_jabatan' => $row->ttd2_jabatan ?: '',
            ];
        } else {
            $response = [
                'found' => false,
                'ttd1_signed' => false,
                'ttd2_signed' => false,
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
