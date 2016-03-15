<?php
/**
 * Class VSMenuBackendController
 */

class VSMenuBackendController extends VSControllerBackend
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
        $this->model     = VSModel::getInstance()->load($this);
    }

    public function postMove() {
        $data = $this->request->post();
        try {
            $this->model->move($data['item_id'],$data['parent_id'],$data['order']);
        }
        catch(VSException $e) {
            echo $e->message();
        }
    }

    public function postCustomLink() {
        $data = $this->validate->run($this->request->post(), array(
            'menus_title'   => 'required',
            'menus_custom_links_url'     => 'required'
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            $data['menus_parent_id'] = $this->__getChosenMenuId();
            $menuId = $this->model->addCustomLink($data);
            $msg = $this->lang->t('menu_add_customlink_success', "Thêm liên kết tuỳ chỉnh thành công vào menu!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function postArticle() {
        $articleIds = $this->request->post('chkIdArt');
        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->addArticles($menuId,$articleIds);
            $msg = $this->lang->t('menu_add_article_success',"Thêm bài viết vào menu thành công!");
            $this->setMessage($msg);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function postCategory() {
        $categoryIds = $this->request->post('chkIdCat');
        try {
            $menuId = $this->__getChosenMenuId();
            $this->model->addCategories($menuId,$categoryIds);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function category() {
        $key = $this->request->get('key');

        try {
            $categoryModel = VSModel::getInstance()->load("VSCategoryModel");
            $moduleCategories = $categoryModel->getModuleCategories($key);

            if(count($moduleCategories) < 2) {
                throw new VSException("Module %s không có danh mục nào",
                    'menu_no_categories', ucfirst($key)
                );
            }

            $this->view->render('Menu/category',array(
                'categories' => $moduleCategories,
                'ajax'       => true
            ));
        }
        catch(VSException $e) {
            echo $e->message();
        }
    }

    public function postAdd() {
        $data = $this->validate->run($this->request->post(), array(
            'menus_title'   => 'required',
            'menus_key'     => 'required'
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            $data['menus_parent_id'] = $this->model->getRootId();
            $menuId = $this->model->insertMenu($data);
            $msg = $this->lang->t('menu_add_success', "Thêm menu mới thành công!");
            $this->setMessage($msg);
            $this->__chooseMenu($menuId);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    private function __chooseMenu($menuId) {
        $mins = 24*60*30;
        VSCookie::make('chosen_menu',$menuId,$mins);
    }

    public function postChoose() {
        $menuId = $this->request->post('menu_id');
        $this->__chooseMenu($menuId);

        VSRedirect::to('menu');
    }

    private function __getChosenMenuId() {
        $menuId = VSCookie::get('chosen_menu');

        if(empty($menuId)) {
            $menuId = $this->model->getFirstMenuId();
            $this->__chooseMenu($menuId);
        }

        return $menuId;
    }

    private function __getData() {
        $menus = array();
        $chosenMenuId = 0;
        $menuItems = array();
        $paths = array();
        $recentArticles = array();
        $moduleCategories = array();
        $categories = array();

        try {
            // Getting list of menu
            $menus = $this->model->getMenus();
            // Getting chosen menu
            $chosenMenuId = $this->__getChosenMenuId();
            if(!empty($chosenMenuId)) {
                $menuItems   = $this->model->getMenuItems($chosenMenuId);
            }
            // Getting list of articles
            $articleModel = VSModel::getInstance()->load('VSArticleModel');
            $recentArticles = $articleModel->getRecent();
            // Getting module root categories
            $categoryModel = VSModel::getInstance()->load('VSCategoryModel');
            $moduleCategories = $categoryModel->getModuleRootCategories();
            // Getting categories of first module root category
            $firstModuleCategory = current($moduleCategories);
            $categories = $categoryModel->getModuleCategories($firstModuleCategory->getKey());
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            // Do nothing
        }

        $this->view->addGlobal('menus',$menus);
        $this->view->addGlobal('menuitems',$menuItems);
        $this->view->addGlobal('paths',$paths);
        $this->view->addGlobal('chosenid',$chosenMenuId);
        $this->view->addGlobal('recentarticles',$recentArticles);
        $this->view->addGlobal('modulecategories',$moduleCategories);
        $this->view->addGlobal('categories',$categories);
    }

    public function index()
    {
        $this->__getData();
        $this->view->make();
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'menus_title'     => 'required',
            'menus_parent_id' => 'required',
        ));

        $list = $this->model->getTree();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list' => $list,
            ));
            return;
        }

        try {
            $this->model->insertMenu($data);
            $msg = $this->lang->t('menu_add_success', "Thêm menu mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('menu');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->model->getEntity($data),
                'list' => $list,
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data   = $this->model->getItem($id);
            $list   = $this->model->getTree();
            $levels = $this->model->getLevels();
            $paths  = $this->modelMenu->getAll();

            $this->view->render('menu/index', array(
                'list'   => $list,
                'levels' => $levels,
                'paths'  => $paths,
                'data'   => $data,
                'edit'   => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('menu');
        }
    }

    public function postEdit()
    {
        $list   = $this->model->getTree();
        $levels = $this->model->getLevels();
        $data   = $this->validate->run($this->request->post(), array(
            'menus_title'     => 'required',
            'menus_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('menu/index', array(
                'data'   => $this->model->getEntity($this->request->post()),
                'list'   => $list,
                'levels' => $levels,
                'edit'   => true,
            ));
            return;
        }

        $id    = $this->request->post('menu_id');
        $title = $this->request->post('menu_title');

        try {
            $this->model->updateMenu($id, $data);
            $msg = sprintf($this->lang->t('menu_edit_success', "Menu %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('menu');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('menu/index', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }
}
