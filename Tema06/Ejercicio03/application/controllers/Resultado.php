<?php
class Resultado extends CI_Controller {
    function __construct() {
        parent::__construct();

        $this->load->model('Resultado_model');
    }

    function list() {
        frame($this, 'resultado/list');
    }
}
?>