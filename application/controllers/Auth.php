<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->model('user_model');
        $this->load->library(['form_validation','session']);
        $this->load->helper('url');
    }

    public function login(){
        $this->form_validation->set_rules('email','Email','required|valid_email');
        $this->form_validation->set_rules('password','Password','required|min_length[3]');

        if($this->form_validation->run() == FALSE){
            $this->load->view('login');
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user = $this->user_model->check_login($email,$password);

            if($user){
                if($user->status == STATUS_INACTIVE){
                    $this->session->set_flashdata('error','Your account is inactive');
                    redirect('auth/login');
                } elseif($user->status == STATUS_DELETED){
                    $this->session->set_flashdata('error','Your account is deleted');
                    redirect('auth/login');
                }

                $this->session->set_userdata([
                    'name' => $user->name,
                    'user_id'   => $user->id,
                    'email'     => $user->email,
                    'is_admin'  => $user->is_admin,
                    'logged_in' => TRUE
                ]);
                if($user->is_admin == 1){
                    redirect('auth/admin_home');
                }else{
                    redirect('auth/user_home');
                }

            } else {
                $this->session->set_flashdata('error','Invalid username or password');
                redirect('auth/login');
            }
        }
    }

    public function admin_home(){
        if(!$this->session->userdata('logged_in') || $this->session->userdata('is_admin') != 1){
            show_error('Access Denied');
        }

        $this->load->view('include/header');
        $this->load->view('home'); 
        $this->load->view('include/footer');
    }

    public function user_home(){
        if(!$this->session->userdata('logged_in') || $this->session->userdata('is_admin') != 0){
            show_error('Access Denied');
        }

        $this->load->view('include/header');
        $this->load->view('user_home');
        $this->load->view('include/footer');
    }

    public function add_user(){
        if($this->session->userdata('is_admin') != STATUS_ACTIVE){
            show_error('Access Denied');
        }

        $data = [
            'name'     => $this->input->post('name'),
            'email'    => $this->input->post('email'),
            'password' => $this->input->post('password'),
            'is_admin' => 0,
            'status'   => STATUS_ACTIVE
        ];
        $this->user_model->insert_user($data);
        redirect('auth/admin_home');
    }

    public function edit_user($id){
        if($this->session->userdata('is_admin') != STATUS_ACTIVE){
            show_error('Access Denied');
        }

        $data = [
            'name'     => $this->input->post('name'),
            'email'    => $this->input->post('email'),
            'is_admin' => $this->input->post('is_admin'),
            'status'   => $this->input->post('status')
        ];
        if($this->input->post('password')){ 
            $data['password'] = $this->input->post('password');
        }
        $updated_by = $this->session->userdata('user_id');
        $this->user_model->update_user($id, $data, $updated_by);

        redirect('auth/admin_home');
    }

    public function delete_user($id){
        if($this->session->userdata('is_admin') != STATUS_ACTIVE){
            show_error('Access Denied');
        }
        $this->user_model->delete_user($id);
        echo json_encode(['status'=>true]);
    }

    public function fetch_users(){
        if($this->session->userdata('is_admin') != STATUS_ACTIVE){
            show_error('Access Denied');
        }

        $users = $this->user_model->get_all_users();
        echo json_encode($users);
    }

    public function about(){
        if(!$this->session->userdata('logged_in')){
            redirect('auth/login');
        }
        $this->load->view('include/header');
        $this->load->view('about');
        $this->load->view('include/footer');
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
