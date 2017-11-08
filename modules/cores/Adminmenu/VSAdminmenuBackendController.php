<?php
/**
 * Class VSAdminmenuBackendController
 * @category Module
 * @package Adminmenu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAdminmenuBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', 'Quản lý menu admin'), 'adminmenu');
    }

    public function index()
    {
        $items = $this->model->getAll();

        $this->view->render('Adminmenu/index', array(
            'items' => $items,
        ));
    }

    public function postEditTitle()
    {
        $name  = $this->request->post('name');
        $id    = $this->request->post('pk');
        $value = $this->request->post('value');

        try {
            $item = $this->model->getItem($id);
            $item->setTitle($value);
            VSJson::response(array('value' => $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function changeMethod()
    {
        $method = $this->request->get('method');
        $url    = $this->request->get('url');
        VSSession::set('adminmenu_method', $method);
        VSRedirect::to($url);
    }

    public function postMove()
    {
        $id       = $this->request->post('item_id');
        $order    = $this->request->post('order');
        $parentId = $this->request->post('parent_id');

        try {
            $this->model->move($id, $parentId, $order);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    /**
     * Edit action.
     */
    public function edit()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_edit', 'Chỉnh sửa menu'));

        $menuId = $this->request->vs(2);

        try {
            $menu  = $this->model->getItem($menuId);
            $menus = $this->model->getAll();

            $this->view->render('adminmenu/index', array(
                'items'     => $menus,
                'adminmenu' => $menu,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('adminmenu');
        }
    }

    /**
     * Saving process.
     */
    public function postSave()
    {
        $menu = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ));

        $errors = array();
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        } else {
            try {
                if ($menu === false) {
                    $this->model->add($data);
                    $msg = $this->lang->t('adminmenu_add_success', 'Thêm menu mới thành công');
                } else {
                    $this->model->edit($menu->getId(), $data);
                    $msg = sprintf($this->lang->t('adminmenu_edit_success', 'Menu %s (#%d) được cập nhật thành công'),
                        $menu->getTitle(), $menu->getId());
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('adminmenu');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $menus = $this->model->getAll();
            $menu  = $this->model->parseEntity($this->request->post());

            $this->view->render('Adminmenu/index', array(
                'adminmenu' => $menu,
                'items'     => $menus,
                'title'     => $this->request->post('title'),
            ));
        }
    }
}
