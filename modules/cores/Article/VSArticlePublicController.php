<?php
/**
 * Class VSArticlePublicController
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
        $this->modelCategory = VSModel::getInstance()->load($this, "VSArticleCategoryModel");
    }

    public function home()
    {
        $this->view->render('article/home', array());
    }

    public function category()
    {
        $slug = $this->request->vs(2);

        $item   = $this->modelCategory->getCategoryBySlug($slug);
        $list   = $this->model->getByCategory($item->getId(), 1);
        $paging = $this->model->getPagingElements();

        $this->view->render('article/list', array(
            'list'   => $list,
            'paging' => $paging,
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            //s($data);exit;

            $this->view->render('article/detail', array(
                'data' => $data,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }
    }
}
