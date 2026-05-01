<?php
class Auth extends CI_Controller {

    private $api = "http://127.0.0.1:8000";

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function login() {
        $this->load->view('login');
    }

    public function signup() {
        $this->load->view('signup');
    }

    private function callApi($endpoint, $data = []) {

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->api . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public function do_signup() {

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'password' => $this->input->post('password')
        ];

        $res = $this->callApi('/signup', $data);

        if ($res && isset($res['message'])) {
            echo "success";
        } else {
            echo "Signup failed";
        }
    }

    public function do_login() {

        $data = [
            'email' => $this->input->post('email'),
            'password' => $this->input->post('password')
        ];

        $res = $this->callApi('/login', $data);

        if ($res && isset($res['token'])) {

            $this->session->set_userdata('token', $res['token']);
            echo "success";

        } else {
            echo "Invalid credentials";
        }
    }

    public function logout() {
        $this->session->unset_userdata('token');
        redirect('auth/login');
    }
}