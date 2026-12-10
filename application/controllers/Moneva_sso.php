<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Moneva_sso extends Base_Controller {

    public function __construct() {
        parent::__construct();
        $this->auth->restrict();
    }

    public function index() {
        $uid      = $this->auth->user_id() ?: $this->session->userdata('user_id');
        $user_row = $this->db->select('display_name, username')->get_where('users', ['id' => $uid])->row();
        $name     = ($user_row && !empty($user_row->display_name))
            ? $user_row->display_name
            : ($this->session->userdata('auth_custom') ? $this->session->userdata('auth_custom') : $this->session->userdata('identity'));
        $exp      = time() + 300; // Berlaku 5 menit

        $user_audit = $this->db->get_where('z_manajemen_auditor', ['users_id' => $uid])->row();
        $foto = ($user_audit && !empty($user_audit->foto) && $user_audit->foto != '0')
                ? $user_audit->foto
                : base_url('assets/simwas-assets/dist/img/user2-160x160.jpg');

        // Ambil nama role dari tabel roles berdasarkan role_id user yang login
        $role_id  = $this->auth->role_id();
        $role_row = $this->db->select('role_name')->get_where('roles', ['role_id' => $role_id])->row();
        $role     = ($role_row && !empty($role_row->role_name)) ? $role_row->role_name : $name;

        // Ambil daftar modul sesuai hak akses role (sama persis dengan header & footer SIMWAS)
        $allowed_modules = [];
        if ((int) $role_id !== 20) {
            $module_menu = modules::run('navigation/menu_module');
            if (is_array($module_menu)) {
                foreach ($module_menu as $menu) {
                    $mName = strtolower($menu->name);
                    if (in_array($mName, ['parameter', 'tlhp', 'audit', 'ewai'], true)) {
                        $allowed_modules[] = $mName;
                    }
                }
            }
        }
        $allowed_modules = array_values(array_unique($allowed_modules));

        // Cek apakah role ini boleh melihat tombol Home
        $hide_home_roles = [10, 11, 12, 31, 32, 33, 19, 20, 34];
        $show_home       = !in_array((int) $role_id, $hide_home_roles, true);

        $data = [
            'uid'             => (string) $uid,
            'name'            => (string) $name,
            'role'            => (string) $role,
            'foto'            => (string) $foto,
            'allowed_modules' => $allowed_modules,
            'show_home'       => $show_home,
            'exp'             => $exp
        ];

        $jsonStr = json_encode($data);
        $b64 = rtrim(strtr(base64_encode($jsonStr), '+/', '-_'), '=');

        // Harus sama persis dengan SIMWAS_SSO_SECRET di .env Laravel
        $secret = 'rahasia-lokal-untuk-tes';

        $sig = hash_hmac('sha256', $b64, $secret);
        $token = $b64 . '.' . $sig;

        $is_local = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']);
        $base_moneva = $is_local ? 'http://127.0.0.1:8000' : rtrim(base_url(), '/') . '/moneva';

        redirect($base_moneva . '/sso?t=' . $token);
    }
}