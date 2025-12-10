<?php

namespace controllers;

use View;
use models\Model;

use Exception;


abstract class Controller {
    

    public $route = [];

    public $view;
    
    public $layout;
    
    public $vars = [];
	
    public function __construct($route) {
		Model::instance(); 
		
		
		$this->route = $route;
		$this->view = $route['action'];
    }
    

    public function getView(){
        $vObj = new View($this->route, $this->layout, $this->view);
        $vObj->render($this->vars);
    }
    
    public function set($vars){
        $this->vars = $vars;
    }
    
    public function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
    }
	
	public function loadView($view, $vars = []){
        extract($vars);
        require ROOT . "/views/{$this->route['prefix']}{$this->route['controller']}/{$view}.php";
    }
	
 


	


}
