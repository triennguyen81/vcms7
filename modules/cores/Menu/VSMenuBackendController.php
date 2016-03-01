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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function index()
    {
        $list = $this->model->getTree();
        //s($list);exit;
        $levels = $this->model->getLevels();
        //s($levels);exit;
        $this->view->make(array(
            'list'   => $list,
            'levels' => $levels,
        ));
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
            $msg = $this->lang->t('menus_add_success', "Thêm menu mới thành công!");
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

            $this->view->render('menu/index', array(
                'list'   => $list,
                'levels' => $levels,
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

        $id    = $this->request->post('menus_id');
        $title = $this->request->post('menus_title');

        try {
            $this->model->updateMenu($id, $data);
            $msg = sprintf($this->lang->t('menus_edit_success', "Menu %s (#%d) được cập nhật thành công!"), $title, $id);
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

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        return $this->model->updateField($id, $name, $value);
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->model->getMenu($id);
            $this->model->deleteMenu($id);
            $msg = sprintf($this->lang->t('menus_delete_success', "Menu %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('menu');
    }

    public function disable()
    {
        $this->__setStatus();
    }

    public function enable()
    {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0)
    {
        $id = $this->request->get('item_id');

        try {
            $this->model->setStatus($id, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

}
