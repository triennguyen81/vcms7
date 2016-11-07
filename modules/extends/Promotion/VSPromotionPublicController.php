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
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode');
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelProduct = VSModel::getInstance()->load('Product');
        $this->modelFile     = VSFile::getInstance();
    }

    /**
     * List all products that have promotion.
     */
    public function index() {
        
        $promotions=$this->model->getAll();
        $promotionImgs = $this->modelFile->getRepresentative('article', array_keys($promotions));

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));
        
        $this->view->render('Promotion/home', array(
            "promotions"    => $promotions,
            "promotionImgs" => $promotionImgs,
            'paging'      => $this->model->getPagingElements(),
        ));
    }
    public function detail(){

        $this->view->make(array(
           
        ));
    }
}
