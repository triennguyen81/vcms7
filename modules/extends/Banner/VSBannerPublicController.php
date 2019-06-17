<?php
/**
 * Class VSBannerPublicController
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.0
 */

class VSBannerPublicController extends VSControllerPublic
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
        $this->model = VSModel::load('Banner');
        // Module breadcrumb
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    public function detail() {
        $bannerKey = trim($this->request->vs(2));

        try {
            if(!empty(intval($bannerKey))) {
                $banner = $this->model->getItem($bannerKey);
            }
            else {
                $banner = $this->model->publicGet($bannerKey);
            }

            VSFileHandler::request('Banner', $banner->getId());

            $titleTag = $banner->getTitleTag() ? $banner->getTitleTag() : $banner->getTitle();
            $this->view->setTitleTag($titleTag);
            // Set meta tag
            $this->view->setMetaDescription($banner->getMetaDescription());
            $this->view->setMetaKeyword($banner->getMetaDescription());
            // Set canonical URL
            $canonical = BASE_URL . $banner->getItemSlug();
            $this->view->setCanonical($canonical, false);
            $this->view->addNav($banner->getTitle(), 'banner/view/'.$bannerKey);
            $this->view->render('Banner/view', [
                'banner' => $banner
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }
}
