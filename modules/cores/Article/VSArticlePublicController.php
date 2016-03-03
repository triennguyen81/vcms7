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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function home()
    {
        $this->view->render('article/home', array());
    }

    public function category()
    {
        $id = $this->request->vs(2);

        try {
            $list   = $this->model->getByCategory($id, 1);
            $paging = $this->model->getPagingElements();

            $this->view->render('article/article', array(
                'list'   => $list,
                'paging' => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }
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
