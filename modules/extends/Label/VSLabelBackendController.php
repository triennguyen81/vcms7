<?php
/**
 * Class VSLabelBackendController
 */

class VSLabelBackendController extends VSControllerBackend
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
        $moduleName  = $this->__getModuleName();
        if (strtolower($moduleName) == 'label') {
            VSRedirect::to('permission/denied');
        }
    }

    public function reset()
    {
        $moduleName = $this->__getModuleName();
        try {
            $this->model->reset($moduleName);
            $msg = $this->lang->t('label_reset_success', "Cấu trúc các thành phần được thiết lập lại thành công!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to($moduleName . '/index');
    }

    public function index()
    {
        $moduleName = $this->__getModuleName();
        $module     = VSVirtual::getInstance()->getModuleByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);
        $this->view->render('Label/index', array(
            'list'   => $list,
            'module' => $module,
        ));
    }

    public function postIndex()
    {
        $arrValidate = array('labels_title' => 'required');

        if (VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
            $arrValidate['labels_parent_id'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $arrValidate);

        $moduleName = trim($this->request->vs(0), "/");
        $module     = VSVirtual::getInstance()->getModuleByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->getEntity($this->request->post());
            $this->view->render('Label/index', array(
                'data'   => $item,
                'list'   => $list,
                'module' => $module,
            ));
            return;
        }

        if (!VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
            $labelRoot                = reset($list);
            $data['labels_parent_id'] = $labelRoot->getId();
        }

        try {
            $id  = $this->model->add($data);
            $msg = sprintf($this->lang->t('label_add_success', "Thêm %s mới thành công!"), $module->getName());
            $this->setMessage($msg);
            VSRedirect::to($moduleName . '/index');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render($moduleName . '/index', array(
                'data'   => $this->model->getEntity($data),
                'list'   => $list,
                'module' => $module,
            ));
        }
    }

    public function edit()
    {
        $moduleName = $this->__getModuleName();
        $module     = VSVirtual::getInstance()->getModuleByClass($moduleName);
        $id         = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getModuleLabels($moduleName);
            $this->view->render('Label/index', array(
                'list'   => $list,
                'data'   => $data,
                'module' => $module,
                'edit'   => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($moduleName . '/index');
        }
    }

    private function __getModuleName()
    {
        return trim($this->request->vs(0), "/");
    }

    public function postEdit()
    {
        $moduleName = $this->__getModuleName();
        $module     = VSVirtual::getInstance()->getModuleByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);

        $data = $this->validate->run($this->request->post(), array(
            'labels_title'     => 'required',
            'labels_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Label/index', array(
                'data'   => $this->model->getEntity($this->request->post()),
                'list'   => $list,
                'edit'   => true,
                'module' => $module,
            ));
            return;
        }

        $id    = $data['labels_id'];
        $title = $data['labels_title'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('label_edit_success', "%s %s (#%d) được cập nhật thành công!"), $module->getName(), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to($moduleName . '/index');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Label/index', array(
                'data'   => $data,
                'list'   => $list,
                'edit'   => true,
                'module' => $module,
            ));
        }
    }

    public function labelItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Label/itemhtml', array('item' => $item, 'ajax' => true));
        } catch (VSException $e) {

        }
    }

    public function editItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Label/itemform', array('item' => $item));
        } catch (VSException $e) {

        }
    }

    public function postEditItem()
    {
        try {
            $moduleName = $this->__getModuleName();
            $module     = VSVirtual::getInstance()->getModuleByClass($moduleName);

            $id    = $this->request->post('item_id');
            $value = $this->request->post('item_title');
            if (empty($value)) {
                throw new VSException("Tiêu đề %s không được rỗng", 'labels_edit_title_empty', $module->getName());
            }

            $result = $this->model->updateField($id, 'labels_title', $value);
            $item   = $this->model->getItem($id);
            $this->view->render('Label/itemhtml', array('item' => $item, 'ajax' => true));
        } catch (VSException $e) {
            echo 'false';
        }
    }

    public function postMove()
    {
        $data       = $this->request->post();
        $moduleName = $this->__getModuleName();
        try {
            if (empty($data['parent_id'])) {
                $data['parent_id'] = $this->model->getModuleRootLabel($moduleName)->getId();
            }

            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

}
