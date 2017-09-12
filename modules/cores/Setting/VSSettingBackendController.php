<?php
/**
 * Class VSSettingBackendController
 */

class VSSettingBackendController extends VSControllerBackend
{
    private static $__instance = null;
    public $model;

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

        $this->model      = VSSetting::getInstance();
        $this->groupModel = VSSettingGroup::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý cấu hình'), $link);
    }

    public function dev()
    {
        VSRequest::saveVSBack();

        $treeGroup = $this->groupModel->getTree();

        if ($firstGroup = reset($treeGroup)) {
            $firstGroup['list_settings'] = $this->model->getAll($firstGroup['setting_groups_id']);

            foreach ($firstGroup['list_groups_lv2'] as $k => $v) {
                $firstGroup['list_groups_lv2'][$k]['list_settings'] = $this->model->getAll($v['setting_groups_id']);
            }
        }

        $this->view->render('Setting/index', array(
            'treeGroup'  => $treeGroup,
            'firstGroup' => $firstGroup,
        ));
    }

    public function index()
    {
        VSRedirect::to(VSRequest::vs(0) . '/' . 'dev');
    }

    public function add()
    {
        $this->view->render('Setting/form_setting', array(
            'groupId'   => intval(VSRequest::vs(2)),
            'treeGroup' => $this->groupModel->getTree(),
            'typeRoot'  => VSSetting::TYPE_ROOT,
            'typeAdmin' => VSSetting::TYPE_ADMIN,
        ));
    }

    public function edit()
    {
        $id = intval(VSRequest::vs(2));

        $this->view->render('Setting/form_setting', array(
            'setting'   => $this->model->findById($id),
            'treeGroup' => $this->groupModel->getTree(),
            'typeRoot'  => VSSetting::TYPE_ROOT,
            'typeAdmin' => VSSetting::TYPE_ADMIN,
        ));
    }

    public function group()
    {
        VSRequest::saveVSBack();

        $key   = VSString::filterDataKey(VSRequest::vs(2));
        $group = $this->groupModel->checkKeyExist($key);

        $id         = isset($group['setting_groups_id']) ? $group['setting_groups_id'] : '';
        $treeGroup  = $this->groupModel->getTree();
        $firstGroup = $treeGroup[$id];

        if (isset($firstGroup['setting_groups_id']) && !empty($firstGroup['setting_groups_id'])) {
            $firstGroup['list_settings'] = $this->model->getAll($firstGroup['setting_groups_id']);

            foreach ($firstGroup['list_groups_lv2'] as $k => $v) {
                $firstGroup['list_groups_lv2'][$k]['list_settings'] = $this->model->getAll($v['setting_groups_id']);
            }
        }

        $this->view->render('Setting/index', array(
            'treeGroup'  => $treeGroup,
            'firstGroup' => $firstGroup,
        ));
    }

    public function addGroup()
    {
        $id           = intval(VSRequest::vs(2));
        $listGroupLv1 = $this->groupModel->getByParentId(0);

        $this->view->render('Setting/form_group', array(
            'listGroupLv1' => $listGroupLv1,
            'addGroupId'   => $id,
        ));
    }

    public function editGroup()
    {
        $group        = $this->groupModel->findById(intval(VSRequest::vs(2)));
        $listGroupLv1 = $this->groupModel->getByParentId(0);

        $this->view->render('Setting/form_group', array(
            'group'        => $group,
            'listGroupLv1' => $listGroupLv1,
        ));
    }

    public function postSave()
    {
        $id  = VSRequest::vs(2);
        $url = VSRequest::vs(0) . ($id ? '/edit/$id' : '/add');

        // $this->validate->filterRules(array(
        //     'settings_value' => 'html_purifier',
        // ));

        $postData = $this->validate->run($this->request->post(), array(
            'settings_key'   => 'required',
            // 'settings_value' => 'required',
            'settings_title' => 'required',
        ), false);

        if ($postData === false) {
            VSAlert::setError($this->validate->getErrors($this));

            VSRedirect::to(VSRequest::getVSBack());
        }

        if ($id) {
            $postData['settings_value'] = htmlentities($postData['settings_value']);
            $settingEditing = $this->model->findById($id);

            if ($settingEditing['settings_key'] != $postData['settings_key'] && $this->model->checkKeyExist($postData['settings_key'])) {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_error_key_exist', 'Khóa đã tồn tại'));

                VSRedirect::to($url);
            }

            // Save edit form
            if ($this->model->updateDataById($id, $postData) === false) {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_edit_error', 'Có lỗi xảy ra trong quá trình chỉnh sửa cấu hình'));

                VSRedirect::to($url);
            }

            $this->model->updateCacheFile($postData['settings_key'], $postData['settings_value']);

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_edit_success', 'Sửa cấu hình thành công');
        } else {
            $treeGroup = $this->groupModel->getTree();

            if ($this->model->checkKeyExist($postData['settings_key'])) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_error_key_exist', 'Khóa đã tồn tại');
                VSAlert::setError($errorMsg);
                $this->view->render('Setting/form_group', array(
                    'setting'   => $postData,
                    'treeGroup' => $treeGroup,
                ));

                return;
            }

            // Save create form
            if (!$this->model->insertData($postData)) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_insert_error', 'Có lỗi xảy ra trong quá trình thêm cấu hình');
                VSAlert::setError($errorMsg);
                $this->view->render('Setting/form_group', array(
                    'setting'   => $postData,
                    'treeGroup' => $treeGroup,
                ));

                return;
            }

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm cấu hình thành công');
        }

        VSAlert::setSuccess($successMsg);

        VSRedirect::to(VSRequest::getVSBack());
    }

    public function postSaveGroup()
    {
        $id  = VSRequest::vs(2);
        $url = VSRequest::vs(0) . ($id ? '/edit' : '/add') . 'Group' . ($id ? '/$id' : '');

        $groupData = $this->validate->run($this->request->post(), array(
            'setting_groups_key'  => 'required',
            'setting_groups_name' => 'required',
        ));

        $listGroupLv1 = $this->groupModel->getByParentId(0);

        if ($groupData === false) {
            VSAlert::setError($this->validate->getErrors($this));

            VSRedirect::to($url);
        }

        if ($id) {
            $groupEditing = $this->groupModel->findById($id);

            if ($groupEditing['setting_groups_key'] != $groupData['setting_groups_key'] && $this->groupModel->checkKeyExist($groupData['setting_groups_key'])) {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_groups_error_key_exist', 'Khóa đã tồn tại'));

                VSRedirect::to($url);
            }

            // Save edit form
            if ($this->groupModel->updateDataById($id, $groupData) === false) {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_groups_edit_error', 'Có lỗi xảy ra trong quá trình sửa nhóm cấu hình'));

                VSRedirect::to($url);
            }

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_groups_edit_success', 'Sửa nhóm cấu hình thành công');
        } else {
            if ($this->groupModel->checkKeyExist($groupData['setting_groups_key'])) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_groups_error_key_exist', 'Khóa đã tồn tại');
                VSAlert::setError($errorMsg);
                $this->view->render('Setting/form_group', array(
                    'group'        => $groupData,
                    'listGroupLv1' => $listGroupLv1,
                ));

                return;
            }

            // Save create form
            if (!$this->groupModel->insertData($groupData)) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_groups_insert_error', 'Có lỗi xảy ra trong quá trình thêm nhóm cấu hình');
                VSAlert::setError($errorMsg);
                $this->view->render('Setting/form_group', array(
                    'group'        => $groupData,
                    'listGroupLv1' => $listGroupLv1,
                ));

                return;
            }

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_groups_add_success', 'Thêm nhóm cấu hình thành công');
        }

        VSAlert::setSuccess($successMsg);

        VSRedirect::to(VSRequest::getVSBack());
    }

    public function postMultiUpdateSettings()
    {
        $postData = $this->request->post();

        // change group for multi settings
        if (isset($postData['action_change_group'])) {
            if (isset($postData['list_setting_ids']) && !empty($postData['list_setting_ids']) && isset($postData['to_group_id']) && !empty($postData['to_group_id'])) {
                $groupId                      = intval($postData['to_group_id']);
                $postData['list_setting_ids'] = array_map('intval', $postData['list_setting_ids']);

                if (!$this->model->changeGroup($groupId, $postData['list_setting_ids'])) {
                    VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_change_group_error', 'Không chuyển nhóm được hết tất cả các cấu hình đã chọn.'));
                } else {
                    $successMsg = $this->lang->t(VSRequest::vs(0) . '_change_group_success', 'Chuyển nhóm cấu hình thành công');
                }
            } else {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_change_group_no_check', 'Không có cấu hình nào được chọn để chuyển nhóm.'));
            }
        } elseif (isset($postData['action_delete_multi_setting'])) {
            if (isset($postData['list_setting_ids']) && !empty($postData['list_setting_ids'])) {
                $postData['list_setting_ids'] = array_map('intval', $postData['list_setting_ids']);

                if (!$this->model->multiDelete($postData['list_setting_ids'])) {
                    VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_multi_delete_error', 'Không xóa được tất cả các cấu hình đã chọn.'));
                } else {
                    $successMsg = $this->lang->t(VSRequest::vs(0) . '_multi_delete_success', 'Xóa nhiều cấu hình thành công');
                }
            } else {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_multi_delete_no_check', 'Không có cấu hình nào được chọn để xóa.'));
            }
        }

        if (!empty($successMsg)) {
            VSAlert::setSuccess($successMsg);
        }

        if (VSRequest::vs(2) == 'group' && !empty(VSRequest::vs(3))) {
            VSRedirect::to(VSRequest::vs(0) . '/' . VSRequest::vs(2) . '/' . VSRequest::vs(3));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    public function postUpdate()
    {
        $group = $this->groupModel->getByKey(VSString::filterDataKey(VSRequest::vs(2)));

        if ($group === false) {
            parent::processCall($method, $args);
            return;
        }

        foreach (VSRequest::post() as $key => $value) {
            if ($item = $this->model->getByKey($key)) {
                switch ($item->getFieldType()) {
                    case 'rte':
                        $value = VSString::htmlEncode(VSValidate::filterHTML($value));
                        break;
                    case 'textarea':
                        $value = VSString::htmlEncode($value);
                        break;
                    case 'number':
                    case 'boolean':
                        $value = intval($value);
                        break;
                    default:
                        $value = strip_tags($value);
                }

                if ($this->model->updateSingle($key, $value)) {
                    $this->model->updateCacheFile($key, $value);
                }
            }
        }

        VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_update_success', 'Cập nhật cấu hình thành công'));

        VSRedirect::to(VSRequest::vs(0) . '/' . $group->getKey());
    }

    public function postUpdateSingle()
    {
        $key   = $this->request->post('key');
        $value = $this->request->post('value');

        if ($this->model->updateSingle($key, $value)) {
            $this->model->updateCacheFile($key, $value);
            VSJson::response(array(
                'result' => 1,
                'msg'    => $this->lang->t(VSRequest::vs(0) . '_update_success', 'Cập nhật cấu hình thành công'),
            ));
        } else {
            VSJson::response(array(
                'result' => 0,
                'msg'    => $this->lang->t(VSRequest::vs(0) . '_update_error', 'Cập nhật cấu hình thất bại'),
            ));
        }
    }

    public function postDeleteSingle()
    {
        $key = VSString::filterDataKey($this->request->post('key'));

        if ($this->model->deleteByKey($key)) {
            $this->model->removeCacheFile($key);

            echo $this->lang->t(VSRequest::vs(0) . '_delete_success', 'Xóa cấu hình thành công');

            return;
        }

        echo $this->lang->t(VSRequest::vs(0) . '_delete_error', 'Xóa cấu hình thất bại');
    }

    public function deleteGroup()
    {
        $id = intval(VSRequest::vs(2));

        if ($this->groupModel->deleteById($id)) {
            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_groups_delete_success', 'Xóa nhóm cấu hình thành công'));
        } else {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_groups_delete_error', 'Xóa nhóm cấu hình thất bại'));
        }

        VSRedirect::to(VSRequest::getVSBack());
    }

    public function processCall($method, $args)
    {
        $key   = VSString::filterDataKey($method);
        $group = $this->groupModel->getByKey($key);

        if ($group === false) {
            parent::processCall($method, $args);
            return;
        }

        $treeGroup  = $this->groupModel->getTree();
        $firstGroup = $treeGroup[$group->getId()];

        if (isset($firstGroup['setting_groups_id']) && !empty($firstGroup['setting_groups_id'])) {
            $firstGroup['list_settings'] = $this->model->getByGroup($firstGroup['setting_groups_id']);

            foreach ($firstGroup['list_groups_lv2'] as $k => $v) {
                $firstGroup['list_groups_lv2'][$k]['list_settings'] = $this->model->getByGroup($v['setting_groups_id']);
            }
        }

        $this->view->clearNav();

        // Check if module is installed
        $moduleModel  = VSModel::getInstance()->load('Module');
        $virtualModel = VSModel::getInstance()->load('Virtual');
        if ($moduleModel->checkInstall($key) || $virtualModel->hasModule($key)) {
            $this->view->addNav($this->lang->t($key.'_setting_header', 'Quản lý '.$key), $key);
            $this->view->addNav($this->lang->t('global_setting', 'Cấu hình'));
        }

        $this->view->render('Setting/group', array(
            'firstGroup' => $firstGroup,
        ));
    }
}
