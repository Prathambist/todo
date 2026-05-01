<?php
class Dashboard extends CI_Controller {

    private $api = "http://127.0.0.1:8000";

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        $token = $this->session->userdata('token');

        if (!$token) {
            redirect('auth/login');
        }

        $payload = $this->decodeToken($token);

        $data = [
            'name' => $payload['name'] ?? 'User'
        ];

        $this->load->view('dashboard', $data);
    }

    private function decodeToken($token) {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return [];
        }

        $payload = json_decode(
            base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])),
            true
        );

        return is_array($payload) ? $payload : [];
    }

    private function callApi($method, $endpoint, $data = null) {
        $ch = curl_init();
        $token = $this->session->userdata('token');

        curl_setopt($ch, CURLOPT_URL, $this->api . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        curl_close($ch);

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function jsonResponse($data) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getTasks() {
        $this->jsonResponse($this->callApi("GET", "/tasks"));
    }

    public function addTask() {
        $text = trim((string) $this->input->post('task'));

        if ($text !== '') {
            $this->callApi("POST", "/tasks", [
                'text' => $text,
                'status' => 'to do'
            ]);
        }

        $this->jsonResponse($this->callApi("GET", "/tasks"));
    }

    public function deleteTask($id = null) {
        if ($id === null) {
            $id = $this->input->post('id');
        }

        if ($id !== null && $id !== '') {
            $this->callApi("DELETE", "/tasks/" . rawurlencode($id));
        }

        $this->jsonResponse($this->callApi("GET", "/tasks"));
    }

    public function updateTaskStatus() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $validStatuses = ['to do', 'ongoing', 'completed'];

        if ($id !== null && $id !== '' && in_array($status, $validStatuses, true)) {
            $this->callApi("PUT", "/tasks/" . rawurlencode($id), [
                'status' => $status
            ]);
        }

        $this->jsonResponse($this->callApi("GET", "/tasks"));
    }
}
