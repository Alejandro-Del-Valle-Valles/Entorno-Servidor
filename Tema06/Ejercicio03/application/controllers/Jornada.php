<?php
class Jornada extends CI_Controller {
    function __construct() {
        parent::__construct();

        $this->load->model('Jornada_model');
    }

    function list() {
        frame($this, 'jornada/list');
    }
}
?>