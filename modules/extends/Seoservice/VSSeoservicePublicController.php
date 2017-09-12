<?php
/**
 * Class VSSeoservicePublicController
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Seoservice 1.0.1
 */

require_once __DIR__ . DS . "autoload" . PHP_EXT;

class VSSeoservicePublicController extends VSControllerPublic
{
    private $__instance = null;
    public $admin       = null;

    /**
     * getInstance
     * @return $instance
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

        $this->model             = VSModel::getInstance()->load($this);
    }

    public function achieve() {
        // Get achievements
        $modelLabel = VSModel::getInstance()->load('Label');
        $categories = $modelLabel->getByModule('seocategory');
        VSArray::shift($categories);

        $modelSeoService = VSModel::getInstance()->load('Seoservice');
        $modelSeoAchieve = VSModel::getInstance()->load($modelSeoService,'Achieve/');
        $modelSeoAchieve->modelKeyword = VSModel::getInstance()->load($modelSeoService,'Keyword');

        $modelSeoAchieve->loadByCategories($categories);

        $this->view->make(array(
            'categories' => $categories
        ));
    }
}
