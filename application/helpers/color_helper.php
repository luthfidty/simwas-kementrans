<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('hexToRgb'))
{
	function hexToRgbString($hex) {
        // Hapus tanda "#" jika ada
        $hex = ltrim($hex, '#');
    
        // Jika formatnya pendek seperti #abc, ubah menjadi format panjang seperti #aabbcc
        if (strlen($hex) == 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
    
        // Mengambil nilai RGB dari string hex
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    
        // Mengembalikan nilai dalam format RGB string
        return "rgb($r, $g, $b)";
    }
}	