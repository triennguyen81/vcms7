<?php
/**
 * Class VSMenuBackendController
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Menu 1.0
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
        $this->model = VSModel::load($this);
        $this->view->addNav($this->lang->t('menu_nav', 'Quản lý menu'));
    }

    public function postSaveImage() {
        VSJson::process(function() {
            $data = $this->request->post();
            $menu = $this->model->getItem($data['id']);

            $modelFile = VSModel::load('File');
            $modelFile->addData($menu, $data['files']);
        });
    }

    public function image() {
        $menuId = $this->request->vs(2);

        $menu = $this->model->getItem($menuId);
        VSFileHandler::request('Menu', $menuId);

        $this->view->render('Menu/menuitem.image', [
            'menu' => $menu
        ]);
    }

    public function reset()
    {
        $result = true;
        try {
            $this->model->start();
            $processedCount = $this->model->reset();
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('menu_reset_success', '%d danh mục được thiết lập lại thành công!'),
                $processedCount
            ));

            if (false === $processedCount) {
                VSRedirect::to('menu');
            }

        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
            $result = false;
        }

        $this->view->make([
            'processedCount' => $processedCount,
            'result'         => $result,
        ]);
    }

    private function __deleteCache()
    {
        if (!file_exists(VSMenu::CACHE_PATH)) {
            return;
        }

        VSDir::remove(VSMenu::CACHE_PATH);
    }

    public function delete()
    {
        $itemId       = $this->request->vs(2);
        $chosenMenuId = VSCookie::get('chosen_menu');
        if ($itemId == $chosenMenuId) {
            VSCookie::destroy('chosen_menu');
        }

        parent::delete();
    }

    public function __call($fname, $args)
    {
        $this->__deleteCache();
        call_user_func_array([$this, $fname], $args);
    }

    private function postVisible()
    {
        VSJson::process(function () {
            $menuId  = $this->request->post('menu_id');
            $visible = $this->request->post('visible');

            $menu = $this->model->getItem($menuId);

            $this->model->start();
            $this->model->updateField($menuId, 'visible', $visible);
            $this->model->end();

            $result['message'] = VSString::format(
                $this->lang->t('menu_update_visible_success', 'Menu <b>%s</b> được chuyển sang chế độ hiển thị <b>%s</b> thành công'),
                $menu->getTitle(), $this->lang->t('menu_visible_' . $visible, VSMenuVisible::TYPE[$visible])
            );

            return $result;
        });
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
            $data['target'] = $this->request->post('type');
            $this->model->edit($id, $data);
        } catch (VSException $e) {
            $result['error_msg'] = $e->message();
        }

        $result['success_msg'] = $this->lang->t('menu_target_save', 'Cách mở đã được chỉnh sang kiểu: ') . $this->request->post('type');

        VSJson::response($result);
    }

    public function menuItem()
    {
        $result = ['status' => true];
        $id     = $this->request->get('item_id');

        try {
            $item           = $this->model->getItem($id);
            $result['html'] = $this->view->render('Menu/menuitem.html', array(
                'item' => $item,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
    /**
     * Edit title of menu item. This function is private to trigger recaching.
     */
    private function postEditItem()
    {
        VSJson::process(function () {
            $menuId   = $this->request->post('menu_id');
            $title    = $this->request->post('title');
            $objectId = $this->request->post('object_id');

            if (empty($title)) {
                throw new VSException('Tiêu đề menu không được rỗng', 'menu_edit_title_empty');
            }

            $menu = $this->model->getItem($menuId);

            $this->model->start();
            $this->model->edit($menuId, array(
                'title'     => $title,
                'object_id' => $objectId,
            ));

            if ($menu->getObjectType() == 'CustomLink') {
                $modelCustomLink = VSModel::load($this->model, 'CustomLink');
                $url             = $this->request->post('url');
                $modelCustomLink->updateField($menu->getObjectId(), 'Url', $url);
            }
            $this->model->end();

            $result['message'] = VSString::format(
                $this->lang->t('menu_item_edit_success', 'Menu <b>%s (#%d)</b> đã được chỉnh sửa thành công'),
                $menu->getTitle(), $menu->getId()
            );

            $result['html'] = $this->view->render('Menu/menuitem.html', array(
                'item' => $menu,
            ), false);

            return $result;
        });
    }

    public function editItem()
    {
        VSJson::process(function () {
            $menuId = $this->request->get('menu_id');

            $menu           = $this->model->getItem($menuId);
            $result['html'] = $this->view->render('Menu/menuitem.form', ['menuItem' => $menu], false);

            return $result;
        });
    }

    /**
     * Add article to menu. This function is private to trigger recaching.
     */
    private function postMove()
    {
        VSJson::process(function () {
            $data = $this->request->post();

            if (empty($data['parent_id'])) {
                $data['parent_id'] = $this->__getChosenMenu()->getId();
            }

            $this->model->start();
            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
            $this->model->end();

            $result['message'] = $this->lang->t('menu_move_success', 'Vị trí mới đã được lưu');
            $result['data'] = $data;
            return $result;
        });
    }

    /**
     * Add custom link to menu. This function is private to trigger recaching.
     */
    private function postCustomLink()
    {
        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'url'   => 'required',
        ));

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            $menu = $this->__getChosenMenu();
            if (false === $menu) {
                throw new VSException(
                    'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                    'menu_chosen_not_exist'
                );
            }

            $this->model->start();
            $menuItem = $this->model->addCustomLink($menu->getId(), $data);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('menu_add_customlink_success', 'Thêm liên kết tuỳ chỉnh <b>%s</b> thành công vào menu <b>%s</b>!'),
                $menuItem->getTitle(), $menu->getTitle()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to('menu');
    }

    public function postSearchArticle()
    {
        VSJson::process(function () {
            $title = $this->request->post('keywords');

            $modelArticle = VSModel::load('Article');
            $articles     = $modelArticle->search($title, [], ['virtual' => '']);

            $result['html'] = $this->view->render('Menu/list.articles', array(
                'articles'   => $articles,
                'loadScript' => true,
            ), false);

            return $result;
        });
    }

    /**
     * Add articles to menu. This function is private to trigger recaching.
     */
    private function postArticle()
    {
        $articleIds = $this->request->post('chkIdArt');

        try {
            $menu = $this->__getChosenMenu();
            if (false === $menu) {
                throw new VSException(
                    'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                    'menu_chosen_not_exist'
                );
            }

            $this->model->start();
            $this->model->addArticles($menu->getId(), $articleIds);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('menu_add_article_success', 'Bài viết được thêm vào menu <b>%s</b> thành công!'),
                $menu->getTitle()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('menu');
    }

    /**
     * Add categories to menu. This function is private to trigger recaching.
     */
    private function postCategory()
    {
        $categoryIds = $this->request->post('chkIdCat');
        try {
            $menu = $this->__getChosenMenu();
            if (false === $menu) {
                throw new VSException(
                    'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                    'menu_chosen_not_exist'
                );
            }

            $this->model->start();
            $this->model->addCategories($menu->getId(), $categoryIds);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('menu_add_category_success', 'Bài viết được thêm vào menu <b>%s</b> thành công!'),
                $menu->getTitle()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('menu');
    }

    public function category()
    {
        VSJson::process(function () {
            $key = $this->request->get('key');

            $modelCategory    = VSModel::load('Category');
            $moduleCategories = $modelCategory->getByModule($key);

            VSArray::shift($moduleCategories);
            if (empty($moduleCategories)) {
                throw new VSException('Module %s không có danh mục nào',
                    'menu_no_categories', ucfirst($key)
                );
            }

            $result['html'] = $this->view->render('Menu/list.categories', array(
                'categories' => $moduleCategories,
                'loadScript' => true,
            ), false);

            return $result;
        });
    }

    public function postEdit()
    {
        $menuId = $this->request->vs(2);
        $data   = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ));

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            // Auto generate key & identify parent id
            $this->model->edit($menuId, $data);
            $msg = $this->lang->t('menu_edit_success', 'Sửa tên menu thành công!');
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to('menu');
    }
    /**
     * Add new top level menu.
     */
    public function postAdd()
    {
        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ));

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            VSRedirect::to('menu');
        }

        try {
            // Auto generate key & identify parent id
            $data['key']       = preg_replace('~[^a-z0-9]+~i', '', $data['title']);
            $rootMenu          = $this->model->getRoot();
            $data['parent_id'] = $rootMenu->getId();
            $menuId            = $this->model->add($data);
            $msg               = $this->lang->t('menu_add_success', 'Thêm menu mới thành công!');
            VSAlert::setSuccess($msg);
            $this->__chooseMenuId($menuId);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to('menu');
    }

    /**
     * Set chosen menu to cookie.
     */
    private function __chooseMenuId($menuId)
    {
        $mins = 24 * 60 * 30;
        VSCookie::set('chosen_menu', $menuId, $mins);
    }

    /**
     * Choose menu with get method.
     */
    public function choose()
    {
        $menuId = $this->request->vs('2');
        $this->__chooseMenuId($menuId);

        VSRedirect::to('menu');
    }

    /**
     * Process call when menu is chosen.
     */
    public function postChoose()
    {
        $menuId = $this->request->post('id');
        $this->__chooseMenuId($menuId);

        VSRedirect::to('menu');
    }

    /**
     * Get chosen menu id.
     * @return integer - The menu id.
     */
    private function __getChosenMenu()
    {
        $menuId     = VSCookie::get('chosen_menu');
        $menuReload = false;

        try {
            // Check if chosen menu is empty
            if (empty($menuId)) {
                $menuReload = true;
            } else {
                // Check if chosen menu is appropriate with languages
                $menu       = $this->model->getItem($menuId);
                $parentMenu = $this->model->getItem($menu->getParentId());
                if ($parentMenu->getKey() != '@' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) {
                    $menuReload = true;
                }
            }
        } catch (VSException $e) {
            $menuReload = true;
        }

        if ($menuReload) {
            $menu = $this->model->getFirstMenu();
            if (false !== $menu) {
                $this->__chooseMenuId($menu->getId());
            }
        }

        return $menu;
    }

    private function __getData()
    {
        $vars = [];
        try {
            // Getting list of menu
            $vars['menus'] = $this->model->getMenus();
            // Getting chosen menu
            $chosenMenu = $this->__getChosenMenu();
            if (false !== $chosenMenu) {
                $vars['menuItems']  = $this->model->getMenuItems($chosenMenu->getId());
                $vars['chosenMenu'] = $chosenMenu;
            }
            // Getting list of articles
            $modelArticle     = VSModel::load('Article');
            $modelArticle->virtualFilter = false;
            $vars['articles'] = $modelArticle->getRecent();
            // Getting module root categories
            $modelCategory    = VSModel::load('Category');
            $moduleCategories = $modelCategory->getModuleRootCategories();

            // Getting categories of first module root category
            if (!empty($moduleCategories)) {
                $firstModuleCategory = VSArray::first($moduleCategories);
                $vars['categories'] = $modelCategory->getByModule($firstModuleCategory->getKey());
            }

            $vars['moduleCategories'] = $moduleCategories;
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Do nothing
        }

        return $vars;
    }

    /**
     * Render index page.
     */
    public function index()
    {
        $vars = $this->__getData();
        $this->view->make($vars);
    }
}
