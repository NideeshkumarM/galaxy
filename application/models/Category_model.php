<?php
class Category_model extends CI_Model{

    public function get_all_categories(){
        $this->db->where('status!=',STATUS_DELETED);
        return $this->db->get('category')->result();
    }
    public function insert_category($data){
        return $this->db->insert('category',$data);
    }

    public function update_category($id,$data){
        $this->db->where('id',$id);
        return $this->db->update('category',$data);
    }

    public function delete_category($id){
        $this->db->where('id',$id);
        return $this->db->update('category',['status'=>STATUS_DELETED]);
        
    }

    public function get_category($id){
        return $this->db->where('id',$id)->get('category')->row();
    }
}
