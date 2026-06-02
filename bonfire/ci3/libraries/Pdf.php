<?php
defined('BASEPATH') OR exit('No direct script access allowed');
include APPPATH.'third_party/dompdf/autoload.inc.php';
class CI_Pdf
{
    function createPDF($html, $filename='', $download=TRUE, $paper='A4', $orientation='portrait'){
        $dompdf = new Dompdf\Dompdf();
        $options = new Dompdf\Options();
        $options->setChroot(FCPATH);
        $options->setDefaultFont('courier');
        $options->setIsRemoteEnabled(true);
        $dompdf->setOptions($options);
        $dompdf->load_html($html);
        $dompdf->set_paper($paper, $orientation);
        $dompdf->render();
        if($download)
            $dompdf->stream($filename.'.pdf', array('Attachment' => 1));
        else
            $dompdf->stream($filename.'.pdf', array('Attachment' => 0));
    }
}
?>