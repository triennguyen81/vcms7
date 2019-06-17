<?php
/**
 * Class VSSeoservicePublicController
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

        $this->model             = VSModel::load($this);
        // Module breadcrumb
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    public function achieve() {
        $this->view->addNav($this->lang->t('seoservice_achieve_nav', 'Thành tích SEO'), 'seoservice/achieve');
        // Get achievements
        $modelCategory = VSModel::load($this->model,'SeoserviceCategory');
        $categories = $modelCategory->getChildren();

        $modelSeoService = VSModel::load('Seoservice');
        $modelSeoAchieve = VSModel::load($modelSeoService,'Achieve');
        $modelSeoAchieve->modelKeyword = VSModel::load($modelSeoService,'Keyword');

        $modelSeoAchieve->loadByCategories($categories);

        $this->view->setTitleTag($this->lang->t('seoservice_achieve_title','Thành tích Dịch vụ SEO'));
        $this->view->setMetaDescription($this->lang->t('seoservice_achieve_description',''));
        // Set canonical URL
        $canonical = VSURL::base().VSPath::getInstance()->getAlias('seoservice/achieve',1);
        $this->view->setCanonical($canonical);

        $this->view->make(array(
            'categories' => $categories
        ));
    }
}
