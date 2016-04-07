<?php
/**
 * Class VSProductPublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSProductPublicController extends VSControllerPublic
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
        $this->model         = VSModel::getInstance()->load("Product");
        $this->modelCategory = VSModel::getInstance()->load("Category");
    }
    public function index()
    {
       
        $products = $this->model->getAll();
        $this->view->make(array(
            'list' => $products
        ));

    }
    public function category()
    {
        $slug = $this->request->vs(2);

        $products = $this->modelCategory->getItemsBySlug("Product", $slug);
        $items    = array();

        foreach ($products as $key => $row) {
            $items[] = $row['categories_objects_item_id'];
        }

        $products = array();
        foreach ($items as $key => $row) {
            $products[] = $this->model->getItem($row);
        }

        $this->view->make(array(
            'list' => $products,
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
    public function getRecent($categoryId = 0, $limit = 15)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('product_recent_limit', 15);
        }

        $limit = intval($limit);

        $where = array(
            $this->_fieldPrefix . 'lang'   => $this->__lang->getLanguage()->getCode(),
            $this->_fieldPrefix . 'status' => 1,
        );

        // $categoryId = intval($categoryId);
        // if(!empty($categoryId)) {
        //     $where[$this->_fieldPrefix.'categories_id'] = $categoryId;
        // }

        $data     = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);
        $products = array();
        foreach ($data as $k => $v) {
            $item                     = clone $this->_entity->init($v);
            $products[$item->getId()] = $item;
        }

        $this->_items = array_merge($products, $this->_items);

        return $products;
    }
}
