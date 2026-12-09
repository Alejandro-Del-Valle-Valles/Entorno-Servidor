<?php
class Pokemon_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('Pokemon');
    }

    public function get_by_id($id) {
        return R::load('Pokemon', $id);
    }

    public function create($data) {

    }

    public function update($data) {
        
    }

    public function delete($id) {
        $pokemon = R::load('Pokemon', $id);
        return R::trash($pokemon);
    } 
}
?>