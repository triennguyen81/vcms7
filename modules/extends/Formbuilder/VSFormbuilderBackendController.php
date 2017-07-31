<?php
/**
 * Class VSFormbuilderBackendController
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

require_once __DIR__.DS."Type".DS."VSFormbuilder".PHP_EXT;

class VSFormbuilderBackendController extends VSControllerBackend {
    private static $__instance = null;

    public function add() {
        $this->view->render('Formbuilder/form');
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
        $this->modelGroup = VSModel::getInstance()->load($this->model,"Group");
    }
}
