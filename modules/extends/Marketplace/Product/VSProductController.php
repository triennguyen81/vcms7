<?php

class VSMarketplaceProductController {
    private static $__instance = null;
    public $model;
    public $view;

    /**
     * Display product search result pages.
     *
     * @return void
     */
    public function search():void {
        $this->view->render('Marketplace/Product/add.search.result');
    }

    /**
     * Perform searching product to start selling product.
     * This one just parse parameters and redirect to GET action to render search result pages.
     *
     * @return void
     */
    public function postSearch():void {
        // Remove empty value
        $params = VSArray::removeEmpty($this->request->post(), true);
        VSRedirect::to('marketplace/product/search?' . VSURL::serialize($params));
    }

    /**
     * Just display simple search form. Creating product first step.
     *
     * @return void
     */
    public function add():void {
        $modelCategory = VSModel::load('Category');
        $categories = $modelCategory->getTopLevelOfModule('Product');
        
        $this->view->render('Marketplace/Product/add.search.form', [
            'categories' => $categories
        ]);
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

    public function __construct() {

    }
}