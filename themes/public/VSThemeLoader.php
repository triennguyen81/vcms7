<?php
/**
 * Class VSThemeLoader.
 * This class go together with themes to differentiate loading for global parts or home page.
 * @category Theme
 * @package Theme
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSThemeLoader
{
    private static $__instance;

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

    private function __construct()
    {
    }

    public function globalLoad($controller)
    {
    }

    public function home($controller)
    {
<<<<<<< HEAD
        if ($controller instanceof VSFrontpagePublicController) {
            $homeSlider         = $this->modelBanner->publicGet('home_slideshow');
            // $listRecentProducts = $this->modelProduct->getRecent();

            $controller->view->setTitle($controller->lang->t('home_title', 'VCMS 7.0'));
            $controller->view->setTitleTag($controller->lang->t('home_title_tag', 'VCMS 7.0'));
            $controller->view->setMetaDescription($controller->lang->t('home_meta_description', 'Viet Solution CMS'));
            $controller->view->setMetaKeyword($controller->lang->t('home_meta_keyword', 'viet solution, cms'));
            $controller->view->render('Frontpage/home', array(
                'banners'               => $this->modelFile->getDataByListIds('Banner', $homeSlider->getId()),
                'listRecentProducts'    => $listRecentProducts,
                'listRecentProductImgs' => $this->modelFile->getRepresentative('Product', array_keys($listRecentProducts)),
            ));
        } else {
            $controller->error404();
        }
    }

    private function __initProductIndex($controller)
    {

    }

    private function __initOrderIndex($controller)
    {

    }

    private function __initAboutIndex($controller)
    {
        if ($item = $this->modelArticle->getFirst(VSRequest::vs(0))) {
            VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        }

        VSRedirect::to('/');
    }

    public function index($controller)
    {
        if ($controller instanceof VSOrderPublicController) {
            $this->__initOrderIndex($controller);
        }

        if ($controller instanceof VSProductPublicController) {
            $this->__initProductIndex($controller);
        }


    }

    public function postIndex($controller)
    {
        if ($controller instanceof VSOrderPublicController) {
            $this->__initOrderIndex($controller);
        }
    }

    private function __initProductDetail($controller)
    {
        if ($user = $this->modelUser->getLoggedIn()) {
            $id              = intval(VSRequest::vs(2));
            $listProductLike = $this->modelProduct->getByObject('User', $user->getId());

            if (!array_key_exists($id, $listProductLike)) {
                $controller->view->addGlobal('productNotLike', 1);
            }
        }
    }

    public function detail($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductDetail($controller);
        }
=======
>>>>>>> 0f1c61e79f723069ca7f7102acd0fe1c878f4e51
    }
}
