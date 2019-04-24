<?php
/**
 * Class VSFrontpagePublicController
 * @category Module
 * @package Frontpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSFrontpagePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
    }

    public function home()
    {
        // Make sure there is no parameters on URL of home page
        if(!empty(VSArray::remove('vs',VSRequest::get()))) {
            VSRedirect::r301('');
        }

        $this->view->setTitle($this->lang->t('home_public_title', 'Viet Solution'));
        $this->view->setTitleTag($this->lang->t('home_title_tag', 'Viet Solution'));
        $this->view->setMetaDescription($this->lang->t('home_meta_description', 'Bằng những nỗ lực không ngừng, chúng tôi đã nhận được sự tin tưởng rất lớn của hàng trăm doanh nghiệp trong các năm qua và vươn lên thành một trong những công ty thiết kế website hàng đầu tại Việt Nam'));
        $publicLoader = VSThemeLoader::getInstance();
        $publicLoader->home($this);
    }
}
