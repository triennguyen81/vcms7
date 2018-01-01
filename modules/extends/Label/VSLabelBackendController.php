<?php
/**
 * Class VSLabelBackendController
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 1.0, Label 1.0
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
        $this->model = VSModel::load($this);
        $moduleName  = $this->request->vs(0);
        if (strtolower($moduleName) == 'label') {
            VSRedirect::to('permission/denied');
        }
    }

    public function reset()
    {
        $moduleName = $this->request->vs(0);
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
        $moduleName = $this->request->vs(0);
        $module     = VSVirtual::getByClass($moduleName);

        $labels = $this->model->getByModule($moduleName);

        $this->view->render('Label/index', array(
            'labels' => $labels,
            'module' => $module,
        ));
    }

    public function postSave()
    {
        $label = $this->_checkRequestId();
        $moduleName = $this->request->vs(0);
        $module     = VSVirtual::getByClass($moduleName);

        $valid = array('title' => 'required');
        if (VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
            $valid['parent_id'] = 'required';
        }

        $data   = $this->validate->run($this->request->post(), $valid, false);
        $errors = $this->validate->getErrors($this);

        $labelId = 0;
        if(false !== $label) $labelId = $label->getId();

        if ($this->model->checkExistKey($this->request->post('key'), $labelId)) {
            $errors[] = $this->lang->t('label_key_error_duplicated', 'Khóa này đã được sử dụng.');
        }

        if (empty($errors)) {
            // If this module not use tree structure, the parent will be root of module.
            if (!VSSetting::s(VSRequest::vs(0) . '_show_parent', 1)) {
                $labelRoot         = $this->model->getModuleRoot($moduleName);
                $data['parent_id'] = $labelRoot->getId();
            }

            try {
                $this->model->start();
                if (false === $label) {
                    $label = $this->model->add($data);
                    $message = VSString::format(
                        $this->lang->t('label_add_success', "Thêm %s mới <b>%s (#%d)</b> thành công!"),
                        $module->getName(), $label->getTitle()
                    );
                } else {
                    $this->model->edit($label->getId(), $data);
                    $message = VSString::format(
                        $this->lang->t('label_edit_success', "%s %s (#%d) được cập nhật thành công!"),
                        $module->getName(), $label->getTitle(), $label->getId()
                    );
                }

                $this->model->end();
                VSAlert::setSuccess($message);
                VSRedirect::to($moduleName . '/index');

            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $labels = $this->model->getByModule($moduleName);
            $this->view->render('Label/index', array(
                'label'  => $this->model->parseInput($this->request->post()),
                'labels' => $labels,
                'module' => $module,
            ));
        }
    }

    public function edit()
    {
        $moduleName = $this->request->vs(0);
        $module     = VSVirtual::getByClass($moduleName);



        try {
            $labels = $this->model->getByModule($moduleName);
            $label         = $this->_checkRequestId();

            $this->view->render('Label/index', array(
                'labels'   => $labels,
                'label'   => $label,
                'module' => $module
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($moduleName . '/index');
        }
    }

    public function labelItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Label/label.html', array('item' => $item, 'ajax' => true));
        } catch (VSException $e) {

        }
    }

    public function editItem()
    {
        VSJson::process(function() {
            $labelId = $this->request->get('label_id');
            $label = $this->model->getItem($labelId);

            $result['html'] = $this->view->render('Label/item.form', array('item' => $label), false);

            return $result;
        });
    }

    public function postEditItem()
    {
        VSJson::process(function() {
            $moduleName = $this->request->vs(0);
            $module     = VSVirtual::getByClass($moduleName);

            $id    = $this->request->post('id');
            $title = $this->request->post('title');

            if (empty($title)) {
                throw new VSException("Tiêu đề %s không được rỗng", 'label_edit_title_empty', $module->getName());
            }

            $this->model->start();
            $this->model->updateField($id, 'title', $title);
            $this->model->end();

            $label   = $this->model->getItem($id);

            $result['message'] = $this->lang->t('label_title_save', 'Tiêu đề đã được lưu');
            $result['html'] = $this->view->render('Label/label.html', array('item' => $label), false);

            return $result;
        });
    }

    public function postMove()
    {
        $data       = $this->request->post();
        $moduleName = $this->request->vs(0);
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
