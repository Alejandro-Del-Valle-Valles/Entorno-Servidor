<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ejercicio03_model extends CI_Model {

    private $links = [
        'Google' => 'google.com',
        'Bing' => 'bing.com',
        'Yahoo' => 'yahoo.com'
    ];

   public  function getLinks() {
        return $this->links;
    }
}
?>