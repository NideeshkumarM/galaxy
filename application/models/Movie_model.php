<?php
class Movie_model extends CI_Model {

    public function get_all_movies(){
        $this->db->select("m.id, m.movie_name, m.actor_name, m.director_name, m.description, m.status, m.category_id, c.movie_category, c.language");
        $this->db->from("movies m");
        $this->db->join("category c", "m.category_id = c.id", "left");
        $this->db->where("m.status !=", STATUS_DELETED);
        return $this->db->get()->result();
    }

    public function insert_movie($data){
        return $this->db->insert('movies', $data);
    }

    public function update_movie($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('movies', $data);
    }

    public function delete_movie($id){
        $this->db->where('id', $id);
        return $this->db->update('movies', ['status'=>STATUS_DELETED]);
    }

    public function get_categories(){
        $this->db->where('status !=', STATUS_DELETED);
        return $this->db->get('category')->result();
    }
}
