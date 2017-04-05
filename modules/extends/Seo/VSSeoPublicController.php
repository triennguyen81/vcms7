<?php
/**
 * Class VSSeoBackendController
 * @category Module
 * @package Seo
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSeoPublicController extends VSControllerPublic {
    private $__instance = null;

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

        $this->model         = VSModel::getInstance()->load($this);
    }

    public function sitemap() {
        $sitemapFile = $this->request->vs(2);
        $fileExtension = VSString::getLast($sitemapFile,".");

        $methodName = "__".$fileExtension."Sitemap";
        if(!method_exists($this, $methodName)) {
            $this->__sitemapError();
        }

        $fileName = VSString::getFirst($sitemapFile,".");
        $this->$methodName($fileName);
    }

    private function __sitemapError() {
        VSResponse::headerCode(415);
        $this->setErrors($this->lang->t('seo_sitemap_type_unsupported',"Hệ thống không hỗ trợ loại sitemap mà bạn yêu cầu"));
        $this->view->render('Seo/sitemap.error');
        exit();
    }

    private function __xmlSitemap($fileName = "") {
        $moduleName = ucfirst($fileName);
        if(!VSModule::checkInstall($moduleName)) {
            $this->__sitemapError();
        }
        
        $model = VSModel::getInstance()->load($moduleName);

        if(!method_exists($model, 'getForSitemap')) {
            $this->__sitemapError();
        }

        $items = $model->getForSitemap();

        $setPriority = false;
        if($fileName == 'menu') $setPriority = true;

        $xml = $this->view->render('Seo/sitemap.xml', array(
            'items' => $items,
            'setPriority' => $setPriority
        ), false);

        VSResponse::xml($xml);
    }
}
