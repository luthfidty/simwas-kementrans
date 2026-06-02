<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Navigation extends Base_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!class_exists('CI_Session')) {
            $this->load->library('session');
        }
    }

    public function menu_module()
    {
        $this->db->select("menu_module.*");
        $this->db->from("permissions");
        $this->db->join("role_permissions", "role_permissions.permission_id = permissions.permission_id");
        $this->db->join("menu_module", "menu_module.module_id = permissions.module_id AND menu_module.deleted = 0");
        $this->db->where("role_id", $this->session->userdata('role_id'));
        $this->db->where("menu_module.name != 'profil'");
        $this->db->where("permissions.status", "active");
        $this->db->group_by("menu_module.module_id");
        
        // Pastikan kolom 'order' di tabel menu_module sudah terisi angka urutan
        $this->db->order_by("menu_module.order", "ASC"); 
        return $this->db->get()->result();
    }

    public function menu_kategori()
    {
        $current_module = $this->uri->segment(1);
        $data = array(); // Inisialisasi array kosong agar tidak error jika segment kosong

        if($current_module != "")
        {
            // 1. Ambil Kategori Menu (Parent)
            $this->db->select('menu_type.*');
            $this->db->from('permissions');
            $this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
            $this->db->join('menu_type', 'menu_type.type_id = permissions.type_id');
            $this->db->where('permissions.type_id <> 0');
            $this->db->where('role_id', $this->session->userdata('role_id'));
            $this->db->where('permissions.name LIKE "'.$current_module.'%"');
            $this->db->where('permissions.status', 'active');
            $this->db->group_by('permissions.type_id');
            
            // KUNCI URUTAN PARENT: Pastikan kolom 'urutan' di tabel menu_type sudah benar
            $this->db->order_by('menu_type.urutan', 'ASC'); 
            $kat_role = $this->db->get()->result();

            // 2. Ambil Permission (Submenu)
            $this->db->select('permissions.*');
            $this->db->from('permissions');
            $this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
            $this->db->where('permissions.status', 'active');
            $this->db->where('role_id', $this->session->userdata('role_id'));
            $this->db->where('name LIKE "'.$current_module.'%"');
            
            // KUNCI URUTAN SUBMENU: Berdasarkan kolom 'urutan' di tabel permissions
            $this->db->order_by('permissions.urutan', 'ASC');
            $this->db->order_by('permissions.permission_id', 'ASC');
            $permission_role = $this->db->get()->result();

            foreach ($kat_role as $kat)
            {
                $submenu = array(); // Reset submenu untuk setiap kategori
                foreach ($permission_role as $permission)
                {
                    if ($kat->type_id == $permission->type_id)
                    {
                        $namelow = strtolower($permission->name);
                        $exName = explode('.', $namelow);
                        
                        // Ambil segmen ke-3 untuk name_sub (biasanya nama function)
                        $name_sub = isset($exName[2]) ? $exName[2] : $namelow;

                        $submenu[] = array(
                            'uri'      => site_url().str_replace('.', '/', $namelow),
                            'caption'  => $permission->description,
                            'name_sub' => $name_sub
                        );
                    }
                }

                if(!empty($submenu)){
                    $data[] = array(
                        'name'    => $kat->name,
                        'caption' => $kat->caption,
                        'icon'    => $kat->icon,
                        'submenu' => $submenu
                    );
                }
            }
        }
        return $data;
    }
}