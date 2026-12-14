<?php
class Jornada_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    function get_all() {
        return R::findAll('jornada');
    }

    function create($data) {
        $id = $data['id'];
        if(R::find('jornada', $id)) return false;
        
    }
}
?>