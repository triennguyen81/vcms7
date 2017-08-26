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
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($moduleName . '/index');
    }

    public function index()
    {
        $moduleName = $this->__getModuleName();
        $module     = VSVirtual::getInstance()->getByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);
        $this->view->renderWithFile('Label/index', array(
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
        $module     = VSVirtual::getInstance()->getByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);
        $listErrors = $this->validate->getErrors($this);

        if ($this->model->checkExistKey($this->request->post('key'))) {
            $listErrors[] = $this->lang->t('label_key_error_duplicated', 'Khóa này đã được sử dụng.');
        }

        if (empty($listErrors)) {
            if (!VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
                $labelRoot                = reset($list);
                $data['parent_id'] = $labelRoot->getId();
            }

            try {
                $id = $this->model->add($data);

                $fileIds = $this->request->post('hd_file_category_ids');
                VSFile::getInstance()->addData($fileIds, 'Label', $id);;
            } catch (VSException $e) {
                $listErrors[] = $e->message();
            }
        }

        if (empty($listErrors)) {
            $msg = sprintf($this->lang->t('label_add_success', "Thêm %s mới thành công!"), $module->getName());
            VSAlert::setSuccess($msg);
            VSRedirect::to($moduleName . '/index');
        }

        VSAlert::setError($listErrors);
        $this->view->render($moduleName . '/index', array(
            'data'   => $this->model->parseEntity($this->request->post()),
            'list'   => $list,
            'module' => $module,
        ));
    }

    public function edit()
    {
        $moduleName = $this->__getModuleName();
        $module     = VSVirtual::getInstance()->getByClass($moduleName);
        $id         = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getModuleLabels($moduleName);

            $files = VSFile::getInstance()->getDataByListIds('Label', $id);
            $this->view->renderWithFile('Label/index', array(
                'list'   => $list,
                'data'   => $data,
                'module' => $module,
                'edit'   => true,
                'listFiles' => $files
            ),$id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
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
        $module     = VSVirtual::getInstance()->getByClass($moduleName);
        $list       = $this->model->getModuleLabels($moduleName);

        $arrValidate = array(
            'labels_id'    => 'required',
            'labels_title' => 'required',
        );

        if (VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
            $arrValidate['labels_parent_id'] = 'required';
        }

        $data       = $this->validate->run(VSRequest::post(), $arrValidate);
        $listErrors = $this->validate->getErrors($this);
        if (empty($listErrors)) {
            if (!VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
                $labelRoot                = reset($list);
                $data['labels_parent_id'] = $labelRoot->getId();
            }

            try {
                $label = $this->model->getItem($data['labels_id']);
            } catch (VSException $e) {
                $listErrors[] = $e->message();
            }
        }

        if (empty($listErrors)) {
            if ($this->model->checkExistKey(VSRequest::post('key'), $label->getKey())) {
                $listErrors[] = $this->lang->t('label_key_error_duplicated', 'Khóa này đã được sử dụng.');
            }
        }

        if (empty($listErrors)) {
            $title = $data['labels_title'];

            try {
                $this->model->edit($label->getId(), $data);
                // Insert images categories to file data
                $fileIds = $this->request->post('hd_file_label_ids');
                VSFile::getInstance()->addData($fileIds, 'Label', $label->getId());
            } catch (VSException $e) {
                $listErrors[] = $e->message();
            }
        }

        if (empty($listErrors)) {
            $msg = sprintf($this->lang->t('label_edit_success', "%s %s (#%d) được cập nhật thành công!"), $module->getName(), $title, $label->getId());
            VSAlert::setSuccess($msg);
            VSRedirect::to($moduleName . '/index');
        }

        VSAlert::setError($listErrors);
        $this->view->render('Label/index', array(
            'data'   => $this->model->parseEntity($this->request->post()),
            'list'   => $list,
            'edit'   => true,
            'module' => $module,
        ));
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
            $module     = VSVirtual::getInstance()->getByClass($moduleName);

            $id    = $this->request->post('item_id');
            $value = $this->request->post('item_title');
            if (empty($value)) {
                throw new VSException("Tiêu đề %s không được rỗng", 'edit_title_empty', $module->getName());
            }

            $result = $this->model->updateField($id, 'title', $value);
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
