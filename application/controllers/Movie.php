<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Movie extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->model('Movie_model');
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')){
            redirect('auth/login');
        }
    }

    // Load movie list page with categories
    public function index(){
        $data['categories'] = $this->Movie_model->get_categories();
        $this->load->view('include/header');
        $this->load->view('movie_list', $data);
        $this->load->view('include/footer');
    }

    // Return all movies as JSON for DataTables
    public function get_all(){
        $movies = $this->Movie_model->get_all_movies();
        echo json_encode($movies);
    }

    // Add new movie
    public function add(){
        $data = [
            'category_id'   => $this->input->post('category_id'),
            'movie_name'    => $this->input->post('movie_name'),
            'actor_name'    => $this->input->post('actor_name'),
            'director_name' => $this->input->post('director_name'),
            'description'   => $this->input->post('description'),
            'status'        => 1
        ];
        $this->Movie_model->insert_movie($data);
        redirect('movie');
    }

    // Edit existing movie
    public function edit($id){
        $data = [
            'category_id'   => $this->input->post('category_id'),
            'movie_name'    => $this->input->post('movie_name'),
            'actor_name'    => $this->input->post('actor_name'),
            'director_name' => $this->input->post('director_name'),
            'description'   => $this->input->post('description'),
            'status'        => $this->input->post('status')
        ];
        $this->Movie_model->update_movie($id, $data);
        redirect('movie');
    }

    // Soft delete movie
    public function delete($id){
        $this->Movie_model->delete_movie($id);
        redirect('movie');
    }
}
