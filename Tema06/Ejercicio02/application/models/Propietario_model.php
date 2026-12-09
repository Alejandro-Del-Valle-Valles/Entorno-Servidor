<?php
class Propietario_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('Propietario');
    }

    public function get_by_id($id) {
        return R::load('Propietario', $id);
    }

    public function create($data) {

    }

    public function update($data) {
        
    }

    public function delete($id) {
        $propietario = R::load('Propietario', $id);
        return R::trash($propietario);
    } 
}
?>