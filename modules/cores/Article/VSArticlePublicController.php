<?php
/**
 * Class VSArticlePublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSArticlePublicController extends VSControllerPublic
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
        $this->model         = VSModel::getInstance()->load($this);
        $this->modelCategory = VSModel::getInstance()->load("VSCategoryModel");
    }

    public function home()
    {
        $this->view->render('article/home', array());
    }

    public function category()
    {
        $slug = $this->request->vs(2);

        $products = $this->modelCategory->getItemsBySlug("Article", $slug);
        $items    = array();

        foreach ($products as $key => $row) {
            $items[] = $row['categories_objects_item_id'];
        }

        $products = array();
        foreach ($items as $key => $row) {
            $products[] = $this->model->getItem($row);
        }

        $this->view->make(array(
            'list' => $products
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            //s($data);exit;

            $this->view->make(array(
                'data' => $data,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }
    }
}
