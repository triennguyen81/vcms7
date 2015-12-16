<?php

/**
 * Class VSBackendController
 * The heart of the application
 */
class VSBackendController extends VSController
{
    /** @var mixed Instance of the controller */
    private $controller;

    /** @var array URL parameters, will be passed to used controller-method */
    private $parameters = array();

    /** @var string Just the name of the controller, useful for checks inside the view ("where am I ?") */
    private $controller_name;

    /** @var string Just the name of the controller's method, useful for checks inside the view ("where am I ?") */
    private $action_name;

    /**
     * Start the application, analyze URL elements, call according controller/method or relocate to fallback location
     */
    public function __construct()
    {
        parent::__construct();

        // create array with URL parts in $url
        $this->splitUrl();

        $default_controller = substr($_SERVER['REQUEST_URI'], -strlen(VSConfig::getAdmin('default_controller')));
        $base_uri           = substr($_SERVER['REQUEST_URI'], 0, strlen($_SERVER['REQUEST_URI']) - strlen($default_controller));
        if ($default_controller == VSConfig::getAdmin('default_controller')) {
            VSRedirect::to($base_uri . $default_controller . PHP_EXT);
        }

        // creates controller and action names (from URL input)
        $this->createControllerAndActionNames();

        $this->controller = new $this->controller_name();

        // check for method: does such a method exist in the controller ?
        if (method_exists($this->controller, $this->action_name)) {
            if (!empty($this->parameters)) {
                // call the method and pass arguments to it
                call_user_func_array(array($this->controller, $this->action_name), $this->parameters);
            } else {
                // if no parameters are given, just call the method without parameters, like $this->index->index();
                $this->controller->{$this->action_name}();
            }
        } else {
            // load 404 error page
            $this->controller = new VSErrorController();
            $this->controller->error404();
        }
    }

    /**
     * Get and split the URL
     */
    private function splitUrl()
    {
        // put URL parts into according properties
        $this->controller_name = !empty(VSUri::segment(1)) ? VSUri::segment(1) : null;
        $this->action_name     = !empty(VSUri::segment(2)) ? VSUri::segment(2) : null;

        // rebase array keys and store the URL parameters
        //$this->parameters = array_values($url);
    }

    /**
     * Checks if controller and action names are given. If not, default values are put into the properties.
     * Also renames controller to usable name.
     */
    private function createControllerAndActionNames()
    {
        // check for controller: no controller given ? then make controller = default controller (from config)
        if (!$this->controller_name) {
            $this->controller_name = VSConfig::getAdmin('default_controller');
        }

        // check for action: no action given ? then make action = default action (from config)
        if (!$this->action_name or (strlen($this->action_name) == 0)) {
            $this->action_name = VSConfig::getAdmin('default_action');
        }

        // rename controller name to real controller class/file name ("index" to "IndexController")
        $this->controller_name = VS . ucwords($this->controller_name) . 'Controller';
    }
}
