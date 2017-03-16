<?php
/**
 * Class VSCategoryPublicController
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCategoryPublicController extends VSControllerPublic {
    private static $__instance = null;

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

    public function postChildren() {
        $id = $this->request->vs(2);
        $result = array('status' => true, 'message' => '');
        try {
            $categories = $this->model->getChildren($id);

            $data = array();
            $count = 0;
            foreach($categories as $category) {
                $data[$count++] = array(
                    'id' => $category->getId(),
                    'title' => $category->getTitle()
                );
            }

            $result['categories'] = $data;
            VSJson::response($result);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }
    }
}
