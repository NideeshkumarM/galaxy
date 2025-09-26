<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->model('Category_model');
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')){
            redirect('auth/login');
        }
    }

    public function index(){
        $data['categories'] = $this->Category_model->get_all_categories();
        $this->load->view('include/header');
        $this->load->view('category_list',$data);
        $this->load->view('include/footer');
    }

    public function add(){
        $data = [
            'movie_category' => $this->input->post('movie_category'),
            'movie_name'     => $this->input->post('movie_name'),
            'language'       => $this->input->post('language'),
            'status'         => 1,
    
        ];
        $this->Category_model->insert_category($data);
        redirect('category');
    }
    public function get_all(){
        $categories = $this->Category_model->get_all_categories();
        echo json_encode($categories);
    }


    public function edit($id){
        $data = [
            'movie_category' => $this->input->post('movie_category'),
            'movie_name'     => $this->input->post('movie_name'),
            'language'       => $this->input->post('language'),
            'status'         => $this->input->post('status')
        ];
        $this->Category_model->update_category($id,$data);
        redirect('category');
    }

    public function delete($id){
        $this->Category_model->delete_category($id);
        redirect('category');
    }
}
