<?php
/**
 * Class VSJsonPublicController
 * @category Module
 * @package Json
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSJsonPublicController extends VSControllerPublic
{
    private static $__instance = null;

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
        // $this->model = VSModel::load($this);

        $this->__run();
    }

    private function __getJsonController($module = '')
    {
        if (empty($module)) {
            throw new VSException(__METHOD__ . ' - Rest module is empty');
        }

        $path       = VS_EXTEND_PATH;
        $moduleName = ucfirst($module);
        $className   = VS . $moduleName.'PublicJson';

        $jsonModulePath = VSModule::getPath($moduleName) . DS . 'Json' . DS . $className . PHP_EXT;

        if (!VSFile::exists($jsonModulePath)) {
            throw new VSException(__METHOD__ . ' - JSON Controller file not found: ' . $jsonModulePath);
        }

        require_once $jsonModulePath;

        $className = VS . $moduleName . 'PublicJson';
        if (!VSSystem::hasClass($className)) {
            throw new VSException(__METHOD__ . ' - Rest class does not exists: ' . $class);
        }

        $controller = new $className;

        return $controller;
    }

    /**
     * Get REST action name.
     * @return string - Action name or NULL.
     */
    private function __getAction($names = [])
    {
        if(!isset($names[1])) return 'index';

        return $names[1];
    }

    private function __run()
    {
        VSJson::process(function() {
            $fileName = $this->request->vs(1);
            // Identify module
            $names      = VSString::explode($fileName, '.');
            $moduleName = $names[0];

            $jsonController = $this->__getJsonController($moduleName);

            $action = $this->__getAction($names);
            if (!VSSystem::hasMethod($jsonController, $action)) {
                throw new VSException(__METHOD__ . ' - JSON file not found');
            }

            $result['data'] = $jsonController->$action();
            if(isset($result['data']['status'])) {
                $result['status'] = $result['data']['status'];
                unset($result['data']['status']);
            }

            if(isset($result['data']['message'])) {
                $result['message'] = $result['data']['message'];
                unset($result['data']['message']);
            }

            if(isset($result['data']['html'])) {
                $result['html'] = $result['data']['html'];
                unset($result['data']['html']);
            }

            return $result;
        });
    }
}
