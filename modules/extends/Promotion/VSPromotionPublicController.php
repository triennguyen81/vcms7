<?php
/**
 * Class VSPromotionPublicController
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionPublicController extends VSControllerPublic
{
    private static $__instance = null;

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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode/');
        $this->modelUser = VSModel::getInstance()->load("User");
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelProduct = VSModel::getInstance()->load('Product');
        $this->modelFile     = VSFile::getInstance();
    }

    private function __checkLogin($return = "") {
        if(!($user = $this->modelUser->getLoggedIn())) {
            $this->setErrors($this->lang->t('coin_require_login', "Bạn cần phải đăng nhập để sử dụng chức năng mà bạn thao tác"));
            VSSession::set('login_return', $return);
            VSRedirect::to('user/login');
        }

        return $user;
    }

    public function account() {
        $user = $this->__checkLogin("promotion/account");
        $couponCodes = $this->modelCouponCode->getOnceTimeCodeByUser($user);

        $this->view->make(array(
            'user' => $user,
            'couponCodes' => $couponCodes,
        ));
    }

    /**
     * List all products that have promotion.
     */
    public function index() {

        $promotions=$this->model->getAll();
        $promotionImgs = $this->modelFile->getRepresentative('promotion', array_keys($promotions));

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));

        $this->view->render('Promotion/home', array(
            "promotions"    => $promotions,
            "promotionImgs" => $promotionImgs,
        ));
    }

    public function detail(){
        $id = intval($this->request->vs(2));

        try {
            // Getting item to view detail
            $promotion            = $this->model->getItem($id);

            $arrData = array(
                'promotion' => $promotion,
            );

            $arrData['listFiles']        = $this->modelFile->getRepresentative('article', $articleIds);
            $arrData['listArticleFiles'] = $this->modelFile->getDataByListIds('article', $promotion->getId());

            // Setting title & title tag
            $this->view->setTitle($promotion->getTitle());
            $this->view->setTitleTag($promotion->getTitleTag() ? $promotion->getTitleTag() : $promotion->getTitle());
            // $this->view->setMetaDescription($category->getDescription());
            // $this->view->setMetaKeyword($category->getKeyword());
            if ($articleCategory) {
                if (!$articleCategory->isRoot()) {
                    $this->view->addNav($articleCategory->getTitle(), $articleCategory->getItemSlug());
                }
            }

            // $this->view->addNav($data->getTitle(), $data->getItemSlug());

            $this->view->make($arrData);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }
}
