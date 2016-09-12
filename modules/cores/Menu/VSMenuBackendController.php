<?php
/**
 * Class VSMenuBackendController
 */

class VSMenuBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__menuCachePath   = VS_CACHE_PATH . "menus" . DS;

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
        $this->view->addNav($this->lang->t('menu_nav', "Quản lý menu"));
    }

    public function reset() {
        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->reset($menuId);
            $msg = $this->lang->t('menu_reset_success', "Menu được thiết lập lại thành công!");
            $this->setMessage($msg);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('menu');
    }

    private function __deleteCache()
    {
        if (!file_exists($this->__menuCachePath)) {
            return;
        }

        VSDir::remove($this->__menuCachePath);
    }

    public function __call($fname, $args)
    {
        $this->__deleteCache();
        call_user_func_array(array($this, $fname), $args);
    }

    /**
     * Set menu item target. This function is private to trigger recaching.
     */
    private function postTarget()
    {
        try {
            $id     = $this->request->post('item_id');
            $result = array(
                'error_msg'   => '',
                'success_msg' => '',
            );
            $data['menus_target'] = $this->request->post('type');
            $this->model->edit($id, $data);
        } catch (VSException $e) {
            $result['error_msg'] = $e->message();
        }

        $result['success_msg'] = $this->lang->t('menu_target_save', 'Cách mở đã được chỉnh sang kiểu: ') . $this->request->post('type');

        VSJson::response($result);
    }

    public function menuItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Menu/menuitemhtml', array('item' => $item, 'ajax' => true));
        } catch (VSException $e) {

        }
    }
    /**
     * Edit title of menu item. This function is private to trigger recaching.
     */
    private function postEditItem()
    {
        try {
            $id                  = $this->request->post('menus_id');
            $data['menus_title'] = $this->request->post('menus_title');
            if (empty($data['menus_title'])) {
                throw new VSException("Tiêu đề menu không được rỗng", 'menu_edit_title_empty');
            }

            $this->model->edit($id, $data);
            $item = $this->model->getItem($id);
            $this->view->render('Menu/menuitemhtml', array('item' => $item, 'ajax' => true));
        } catch (VSException $e) {
            echo 'false';
        }
    }

    public function editItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Menu/menuitemform', array('menuitem' => $item));
        } catch (VSException $e) {

        }
    }

    /**
     * Add article to menu. This function is private to trigger recaching.
     */
    private function postMove()
    {
        $data = $this->request->post();
        try {
            if (empty($data['parent_id'])) {
                $data['parent_id'] = $this->__getChosenMenuId();
            }

            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    /**
     * Add custom link to menu. This function is private to trigger recaching.
     */
    private function postCustomLink()
    {
        $data = $this->validate->run($this->request->post(), array(
            'menus_title'            => 'required',
            'menus_custom_links_url' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->addCustomLink($menuId, $data);
            $msg = $this->lang->t('menu_add_customlink_success', "Thêm liên kết tuỳ chỉnh thành công vào menu!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function postSearchArticle()
    {
        $title = $this->request->post('keywords');
        try {
            $articleModel = VSModel::getInstance()->load('Article');
            $list         = $articleModel->search($title,array(),array('virtual' => ''));
            $this->view->render("Menu/searchArticle", array(
                'articleSearchResults' => $list,
            ));
        } catch (VSException $e) {
            $this->view->render("Menu/responseFail", array('errormsg' => $e->message()));
        }
    }
    /**
     * Add article to menu. This function is private to trigger recaching.
     */
    private function postArticle()
    {
        $articleIds = $this->request->post('chkIdArt');
        $articleIds = empty($articleIds) ? $this->request->post('chksIdArt') : $articleIds;

        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->addArticles($menuId, $articleIds);
            $msg = $this->lang->t('menu_add_article_success', "Thêm bài viết vào menu thành công!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    private function postCategory()
    {
        $categoryIds = $this->request->post('chkIdCat');
        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->addCategories($menuId, $categoryIds);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function category()
    {
        $key = $this->request->get('key');

        try {
            $categoryModel    = VSModel::getInstance()->load("VSCategoryModel");
            $moduleCategories = $categoryModel->getModuleCategories($key);

            if (count($moduleCategories) < 2) {
                throw new VSException("Module %s không có danh mục nào",
                    'menu_no_categories', ucfirst($key)
                );
            }

            $this->view->render('Menu/category', array(
                'categories' => $moduleCategories,
                'ajax'       => true,
            ));
        } catch (VSException $e) {
            $this->view->render("Menu/responseFail", array("errormsg" => $e->message()));
        }
    }

    /**
     * Add new top level menu. This function is private to trigger recaching.
     */
    private function postAdd()
    {
        $data = $this->validate->run($this->request->post(), array(
            'menus_title' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            // Auto generate key & identify parent id
            $data['menus_key']       = preg_replace('~[^a-z0-9]+~i', '', $data['menus_title']);
            $data['menus_parent_id'] = $this->model->getRootId();
            $menuId                  = $this->model->add($data);
            $msg                     = $this->lang->t('menu_add_success', "Thêm menu mới thành công!");
            $this->setMessage($msg);
            $this->__chooseMenu($menuId);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    private function __chooseMenu($menuId)
    {
        $mins = 24 * 60 * 30;
        VSCookie::make('chosen_menu', $menuId, $mins);
    }

    public function postChoose()
    {
        $menuId = $this->request->post('menus_id');
        $this->__chooseMenu($menuId);

        VSRedirect::to('menu');
    }

    private function __getChosenMenuId()
    {
        $menuId = VSCookie::get('chosen_menu');

        try {
            $menuReload = false;
            // Check if chosen menu is empty
            if (empty($menuId)) {
                $menuReload = true;
            }
            else { // Check if chosen menu is appropriate with languages
                $menu = $this->model->getItem($menuId);
                $parentMenu = $this->model->getItem($menu->getParentId());
                if($parentMenu->getKey() != '@'.VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) {
                    $menuReload = true;
                }
            }

            if($menuReload) {
                $menuId = $this->model->getFirstMenuId();
                $this->__chooseMenu($menuId);
            }
        } catch (VSException $e) {}

        return $menuId;
    }

    private function __getData()
    {
        $menus            = array();
        $chosenMenuId     = 0;
        $menuItems        = array();
        $recentArticles   = array();
        $moduleCategories = array();
        $categories       = array();

        try {
            // Getting list of menu
            $menus = $this->model->getMenus();
            // Getting chosen menu
            $chosenMenuId = $this->__getChosenMenuId();
            if (!empty($chosenMenuId)) {
                $menuItems = $this->model->getMenuItems($chosenMenuId);
            }
            // Getting list of articles
            $articleModel   = VSModel::getInstance()->load('VSArticleModel');
            $recentArticles = $articleModel->getRecent();
            // Getting module root categories
            $categoryModel    = VSModel::getInstance()->load('VSCategoryModel');
            $moduleCategories = $categoryModel->getModuleRootCategories();
            // Getting categories of first module root category
            if (!empty($moduleCategories)) {
                $firstModuleCategory = current($moduleCategories);
                $categories          = $categoryModel->getModuleCategories($firstModuleCategory->getKey());
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
            // Do nothing
        }

        $this->view->addGlobal('menus', $menus);
        $this->view->addGlobal('menuitems', $menuItems);
        $this->view->addGlobal('chosenid', $chosenMenuId);
        $this->view->addGlobal('recentarticles', $recentArticles);
        $this->view->addGlobal('modulecategories', $moduleCategories);
        $this->view->addGlobal('categories', $categories);
    }

    public function index()
    {
        // ddd($_COOKIE, $_SERVER);
        $this->__getData();
        $this->view->make();
    }
}
