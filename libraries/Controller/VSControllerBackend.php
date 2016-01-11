<?php
/**
 * Class VSControllerBackend
 */

class VSControllerBackend extends VSController {
	private static $__instance = null;

	/**
	 * GetInstance
	 * @return $instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
		parent::__construct();
		$this->lang = VSLanguageBackend::getInstance();
		//s($this->lang);exit;
		$this->view = VSView::getInstance($this);
		$this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
		$this->view->addGlobal('LANG', $this->lang);
	}

	public function start() {
		$this->load('VSSettingBackendController');
		//$this->load('VSPathBackendController');
		//$this->load('VSModuleBackendController');

		$controllerName = $this->request->getControllerName();
		$actionName = $this->request->getActionName();

		$controllerName = $controllerName ? $controllerName : 'VSAdminBackendController';
		$actionName = $actionName ? $actionName : 'index';
		//echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();

		if (empty(VSSession::adminIsLoggedIn()) && ($actionName != 'postLogin')) {
			$controllerName = 'VSAdminBackendController';
			$actionName = 'login';
		}
		$this->load($controllerName, $actionName);
	}
}
