<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('get_allowed_mime_types')) {
    function get_allowed_mime_types() {
        return [
            'application/msword', // doc
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // docx
            'application/vnd.ms-excel', // xls
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // xlsx
            'application/vnd.ms-powerpoint', // ppt
            'application/vnd.openxmlformats-officedocument.presentationml.presentation', // pptx
            'image/jpeg', // jpeg & jpg
            'image/png', // png
            'application/pdf' // pdf
        ];
    }
}

if (!function_exists('check_file_content')) {
    function check_file_content($file_path) {
        $allowed_mime_types = get_allowed_mime_types();
        $file_type = mime_content_type($file_path);

        // Cek MIME type
        if (!in_array($file_type, $allowed_mime_types)) {
            return ['status' => false, 'error' => 'File bukan jenis yang diizinkan.'];
        }

        // Jika file adalah RAR, lakukan pengecekan konten di dalamnya
        if ($file_type === 'application/x-rar-compressed' || $file_type === 'application/octet-stream') {
            if (!extension_loaded('rar')) {
                return ['status' => false, 'error' => 'Ekstensi PHP RAR tidak tersedia.'];
            }

            $rar_file = RarArchive::open($file_path);
            if ($rar_file === FALSE) {
                return ['status' => false, 'error' => 'File RAR tidak valid atau rusak.'];
            }

            $entries = $rar_file->getEntries();
            foreach ($entries as $entry) {
                $entry_name = $entry->getName();
                if (strpos($entry_name, '.js') !== false || strpos($entry_name, '.html') !== false || strpos($entry_name, '.php') !== false || strpos($entry_name, '.exe') !== false) {
                    $rar_file->close();
                    return ['status' => false, 'error' => 'File RAR berisi file berbahaya.'];
                }
            }
            $rar_file->close();
        } else {
            // Validasi file non-RAR
            $file_content = file_get_contents($file_path);
            if (strpos($file_content, '<?php') !== false || strpos($file_content, '<script') !== false) {
                return ['status' => false, 'error' => 'File mengandung kode berbahaya.'];
            }
        }

        return ['status' => true, 'error' => null];
    }
}

if (!function_exists('generateUniqueFileName')) {
    function generateUniqueFileName() {
        return sprintf('%s-%s-%s-%s-%s',
            bin2hex(random_bytes(4)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(6))
        );
    }
}