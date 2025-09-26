<?php
class User_model extends CI_Model{

    public function check_login($email,$password){
        $this->db->where('email',$email);
        $this->db->where('password',$password); 
        return $this->db->get('users')->row();
    }

    public function get_all_users(){
        $this->db->where('status !=', STATUS_DELETED);
        return $this->db->get('users')->result();
    }

    public function insert_user($data){
        return $this->db->insert('users',$data);
    }

    public function update_user($id, $data, $updated_by = null){
        $this->db->where('id',$id);
        if($updated_by !== null){
            $data['updated_by'] = $updated_by;
        }
        return $this->db->update('users',$data);
    }

    public function delete_user($id){
        $this->db->where('id',$id);
        return $this->db->update('users', ['status'=>STATUS_DELETED]);
    }

}

