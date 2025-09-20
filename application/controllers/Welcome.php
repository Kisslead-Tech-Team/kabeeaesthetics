<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Welcome extends CI_Controller {

    public $global_data = array();

    public function __construct() {
        parent::__construct();
        $this->load->library( 'email' );
        $this->load->library( 'session' );
        $this->load->model( 'MainModel' );
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');


    }


    public function index() {
        $this->load->view( 'index');
    }

     public function about() {
        $this->load->view( 'about');
    }

     public function services() {
        $this->load->view( 'services');
    }
     public function gallery() {
        $this->load->view( 'gallery');
    }
   public function contact() {
        $this->load->view( 'contact');
    }
  public function aesthetic_skin() {
        $this->load->view( 'components/service/aesthetic-skin');
    }

      public function aesthetics_hair() {
        $this->load->view( 'components/service/aesthetics-hair');
    }

       public function plastic_surgery() {
        $this->load->view( 'components/service/plastic-surgery');
    }
   public function dermatologist_consultation() {
        $this->load->view( 'components/service/dermatologist-consultation');
    }



public function send_contact_mail()
{
    // Optional: CORS support
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Access-Control-Allow-Methods: POST, OPTIONS");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    $this->load->helper(['form', 'url']);
    $this->load->library('form_validation');

    // Validation rules: add filter-date, phone, comments and choose-services
    $this->form_validation->set_rules('name', 'Name', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('phone', 'Phone', 'required');
    $this->form_validation->set_rules('comments', 'Message', 'required');
    $this->form_validation->set_rules('choose-services', 'Service', 'required');
    $this->form_validation->set_rules('filter-date', 'Date & Time', 'required');

    if ($this->form_validation->run()) {
        $name      = $this->input->post('name');
        $email     = $this->input->post('email');
        $phone     = $this->input->post('phone');
        $message   = $this->input->post('comments');
        $service   = $this->input->post('choose-services');
        $filterDate = $this->input->post('filter-date');

        $to = 'jayarajvmu@gmail.com'; // Replace with your email
        $subject = 'New Service Inquiry';

        $body  = "Service Request Details:\r\n\r\n";
        $body .= "Name: $name\r\n";
        $body .= "Email: $email\r\n";
        $body .= "Phone: $phone\r\n";
        $body .= "Service: $service\r\n";
        $body .= "Date & Time: $filterDate\r\n";
        $body .= "Message: $message\r\n";

        $headers  = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (mail($to, $subject, $body, $headers)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Mail sent successfully!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to send mail.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => strip_tags(validation_errors())
        ]);
    }
}



}