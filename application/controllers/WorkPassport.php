<?php
defined('BASEPATH') or exit('No direct script access allowed');

class WorkPassport extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
            redirect(base_url('auth/login'));
        }
        $this->load->model('admin_model');
        $this->load->model('app_model');
        $this->load->library(['upload', 'email']);
        $this->load->helper('url');
    }

    // Default method
    public function index()
    {
        $data['sess_userdata_pakopintar']     = $this->session->userdata('sess_userdata_pakopintar');
        $data['report_data'] = $this->get_report_data();
        $view_file = APPPATH . 'views/wp40.php';
        if (file_exists($view_file)) {;
            $this->load->view('wp40', $data);
        } else {
            show_error('The requested view file does not exist at: ' . $view_file, 404, 'View Not Found');
        }
    }

    public function download_pdf()
    {
        require_once APPPATH . 'third_party/dompdf/autoload.inc.php';
        try {
            require_once APPPATH . 'third_party/dompdf/autoload.inc.php';

            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);

            $dompdf = new \Dompdf\Dompdf($options);

            $data['report_data'] = $this->get_report_data();
            if (empty($data['report_data'])) {
                show_error('No data available for PDF generation');
                return;
            }

            $html = $this->load->view('workpassport', $data, true);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $filename = "work_passport_" . date('Y-m-d') . ".pdf";
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: private, max-age=0, must-revalidate');

            $dompdf->stream($filename, array("Attachment" => true));
        } catch (Exception $e) {
            log_message('error', 'PDF Generation Error: ' . $e->getMessage());
            show_error('Error generating PDF: ' . $e->getMessage());
        }
    }
}
