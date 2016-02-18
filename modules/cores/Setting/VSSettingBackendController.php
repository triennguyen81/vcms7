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

        $this->model      = VSSettingBackend::getInstance();
        $this->groupModel = VSSettingGroupBackend::getInstance();
    }

    public function index()
    {
        $treeGroup = $this->groupModel->getTree();

        if ($firstGroup = reset($treeGroup)) {
            $firstGroup['list_settings'] = $this->model->getAll($firstGroup['setting_groups_id']);

            foreach ($firstGroup['list_groups_lv2'] as $k => $v) {
                $firstGroup['list_groups_lv2'][$k]['list_settings'] = $this->model->getAll($v['setting_groups_id']);
            }
        }

        $this->view->make(array(
            'treeGroup'  => $treeGroup,
            'firstGroup' => $firstGroup,
        ));
    }

    public function group()
    {
        $treeGroup  = $this->groupModel->getTree();
        $firstGroup = $treeGroup[intval(VSRequest::vs(2))];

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

    public function postMultiUpdate()
    {
        $postData = $this->request->post();

        // change group for multi settings
        if (isset($postData['list_setting_ids']) && !empty($postData['list_setting_ids']) && isset($postData['to_group_id']) && !empty($postData['to_group_id'])) {
            $groupId = intval($postData['to_group_id']);

            $this->model->changeGroup($groupId, $postData['list_setting_ids']);
        }

        $successMsg = $this->lang->t(VSRequest::vs(0) . '_change_group_success', "Chuyển nhóm cấu hình thành công");

        $this->setMessage($successMsg);

        if (VSRequest::vs(2) == 'group' && VSRequest::vs(3) > 0) {
            VSRedirect::to(VSRequest::vs(0) . '/' . VSRequest::vs(2) . '/' . VSRequest::vs(3));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    public function addGroup()
    {
        $id           = $this->request->vs(2);
        $listGroupLv1 = $this->groupModel->get(
            array(
                'setting_groups_id',
                'setting_groups_name',
            ),
            array('setting_groups_parent_id' => '0')
        );

        $this->view->render('Setting/group', array(
            'listGroupLv1' => $listGroupLv1,
            'addGroupId'   => $id,
        ));
    }

    public function editGroup()
    {
        $id           = $this->request->vs(2);
        $group        = $this->groupModel->find($id);
        $listGroupLv1 = $this->groupModel->get(
            array(
                'setting_groups_id',
                'setting_groups_name',
            ),
            array('setting_groups_parent_id' => '0')
        );

        $this->view->render('Setting/group', array(
            'group'        => $group,
            'listGroupLv1' => $listGroupLv1,
        ));
    }

    public function postSaveGroup()
    {
        $id  = $this->request->vs(2);
        $url = VSRequest::vs(0) . ($id ? '/edit' : '/add') . 'Group' . ($id ? "/$id" : '');

        $groupData = $this->validate->run($this->request->post(), array(
            'setting_groups_key'  => 'required',
            'setting_groups_name' => 'required',
        ));

        $listGroupLv1 = $this->groupModel->get(
            array(
                'setting_groups_id',
                'setting_groups_name',
            ),
            array('setting_groups_parent_id' => '0')
        );

        if ($groupData === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->render('Setting/group', array(
                'group'        => $groupData,
                'listGroupLv1' => $listGroupLv1,
            ));

            return;
        }

        if ($id) {
            // Save edit form

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_groups_edit_success', "Sửa nhóm cấu hình thành công");
        } else {
            // Save create form
            if ($this->groupModel->checkKeyExist($groupData['setting_groups_key'])) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_groups_error_key_exist', "Khóa đã tồn tại");
                $this->setErrors($errorMsg);
                $this->view->render('Setting/group', array(
                    'group'        => $groupData,
                    'listGroupLv1' => $listGroupLv1,
                ));

                return;
            }

            if (!$this->groupModel->insert($groupData)) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_groups_insert_error', "Có lỗi xảy ra trong quá trình thêm nhóm cấu hình");
                $this->setErrors($errorMsg);
                $this->view->render('Setting/group', array(
                    'group'        => $groupData,
                    'listGroupLv1' => $listGroupLv1,
                ));

                return;
            }

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_groups_add_success', "Thêm nhóm cấu hình thành công");
        }

        $this->setMessage($successMsg);

        VSRedirect::to(VSRequest::vs(0));
    }

    public function postUpdateSingle()
    {
        $key   = $this->request->post('key');
        $value = $this->request->post('value');

        $this->model->update(
            array('settings_value' => $value),
            array('settings_key' => $key)
        );

        $this->model->updateCacheFile($key, $value);

        echo $this->lang->t(VSRequest::vs(0) . '_update_success', "Cập nhật cấu hình thành công");
    }

    public function postDeleteSingle()
    {
        $key = $this->request->post('key');

        $this->model->deleteByWhere(
            array('settings_key' => $key)
        );

        $this->model->removeCacheFile($key);

        echo $this->lang->t(VSRequest::vs(0) . '_delete_success', "Xóa cấu hình thành công");
    }
}
