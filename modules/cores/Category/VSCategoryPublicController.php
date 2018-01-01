<?php
/**
 * Class VSCategoryPublicController
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCategoryPublicController extends VSControllerPublic
{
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
        $this->model = VSModel::load($this);
    }

    private function __validateModule($moduleName = '')
    {
        // Check if module is installed
        $moduleModel  = VSModel::load('Module');
        $virtualModel = VSModel::load('Virtual');

        return $moduleModel->checkInstall($moduleName)
        || $virtualModel->hasModule($moduleName);
    }

    public function rss()
    {
        $modulePath = strtolower($this->request->vs(2));
        $categoryId = intval($this->request->vs(3));

        try {
            // Validate module
            if (empty($modulePath) || !$this->__validateModule($modulePath)) {
                throw new VSException(__METHOD__ . ' - Module or category is invalid');
            }

            $rssLimit   = VSSetting::s($modulePath . '_category_rss_limit', 20);
            $moduleName = ucfirst($modulePath);
            $model      = VSModel::load($moduleName);
            if (!method_exists($model, 'getCategoryRss')) {
                throw new VSException(__METHOD__ . ' - The model of module ' . $moduleName . ' doesn\'t have method getCategoryRss');
            }

            $category = $this->model->getItem($categoryId);
            $items    = $model->getCategoryRss($category, $rssLimit);
            VSFileHandler::requestFeatured($moduleName, VSArray::keys($items));

            $this->view->setMetaDescription($this->lang->t('home_meta_description', 'Viet Solution CMS'));

            $this->view->render('Category/rss', array(
                'items' => $items,
            ));
        } catch (VSExeption $e) {
            $this->error404();
        }
    }

    public function postChildren()
    {
        $id     = $this->request->vs(2);
        $result = array('status' => true, 'message' => '');
        try {
            $categories = $this->model->getChildren($id);

            $data  = array();
            $count = 0;
            foreach ($categories as $category) {
                $data[$count++] = array(
                    'id'    => $category->getId(),
                    'title' => $category->getTitle(),
                );
            }

            $result['categories'] = $data;
            VSJson::response($result);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }
    }
}
