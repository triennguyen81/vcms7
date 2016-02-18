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
        $id         = intval(VSRequest::vs(2));
        $treeGroup  = $this->groupModel->getTree();
        $firstGroup = $treeGroup[$id];

        if (isset($firstGroup['setting_groups_id']) && !empty($firstGroup['setting_groups_id'])) {
            $firstGroup['list_settings'] = $this->model->getAll($firstGroup['setting_groups_id']);

            foreach ($firstGroup['list_groups_lv2'] as $k => $v) {
                $firstGroup['list_groups_lv2'][$k]['list_settings'] = $this->model->getAll($v['setting_groups_id']);
            }
        }

        $this->view->render('Setting/index', array(
            'treeGroup'   => $treeGroup,
            'firstGroup'  => $firstGroup,
            'actionGroup' => $id,
        ));
    }

    public function postMultiUpdate()
    {
        $postData = $this->request->post();

        // change group for multi settings
        if (isset($postData['action_change_group'])) {
            if (isset($postData['list_setting_ids']) && !empty($postData['list_setting_ids']) && isset($postData['to_group_id']) && !empty($postData['to_group_id'])) {
                $groupId                      = intval($postData['to_group_id']);
                $postData['list_setting_ids'] = array_map('intval', $postData['list_setting_ids']);

                if (!$this->model->changeGroup($groupId, $postData['list_setting_ids'])) {
                    $this->setErrors($this->lang->t(VSRequest::vs(0) . '_change_group_error', "Không chuyển nhóm được hết tất cả các cấu hình đã chọn."));
                } else {
                    $successMsg = $this->lang->t(VSRequest::vs(0) . '_change_group_success', "Chuyển nhóm cấu hình thành công");
                }
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_change_group_no_check', "Không có cấu hình nào được chọn để chuyển nhóm."));
            }
        } elseif (isset($postData['action_delete_multi_setting'])) {
            if (isset($postData['list_setting_ids']) && !empty($postData['list_setting_ids'])) {
                $postData['list_setting_ids'] = array_map('intval', $postData['list_setting_ids']);

                if (!$this->model->multiDelete($postData['list_setting_ids'])) {
                    $this->setErrors($this->lang->t(VSRequest::vs(0) . '_multi_delete_error', "Không xóa được tất cả các cấu hình đã chọn."));
                } else {
                    $successMsg = $this->lang->t(VSRequest::vs(0) . '_multi_delete_success', "Xóa nhiều cấu hình thành công");
                }
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_multi_delete_no_check', "Không có cấu hình nào được chọn để xóa."));
            }
        }

        if (!empty($successMsg)) {
            $this->setMessage($successMsg);
        }

        if (VSRequest::vs(2) == 'group' && VSRequest::vs(3) > 0) {
            VSRedirect::to(VSRequest::vs(0) . '/' . VSRequest::vs(2) . '/' . VSRequest::vs(3));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    public function addGroup()
    {
        $id           = intval(VSRequest::vs(2));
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
            'actionGroup'  => intval(VSRequest::vs(3)),
        ));
    }

    public function editGroup()
    {
        $id           = VSRequest::vs(2);
        $group        = $this->groupModel->findById($id);
        $listGroupLv1 = $this->groupModel->getByParentId(0);

        $this->view->render('Setting/group', array(
            'group'        => $group,
            'listGroupLv1' => $listGroupLv1,
            'actionGroup'  => intval(VSRequest::vs(3)),
        ));
    }

    public function postSaveGroup()
    {
        $id          = VSRequest::vs(2);
        $actionGroup = VSRequest::vs(3);
        $url         = VSRequest::vs(0) . ($id ? '/edit' : '/add') . 'Group' . ($id ? "/$id" : '');

        $groupData = $this->validate->run($this->request->post(), array(
            'setting_groups_key'  => 'required',
            'setting_groups_name' => 'required',
        ));

        $listGroupLv1 = $this->groupModel->getByParentId(0);

        if ($groupData === false) {
            $this->setErrors($this->validate->getErrors($this));

            VSRedirect::to($url);
        }

        if ($id) {
            $groupEditing = $this->groupModel->findById($id);

            if ($groupEditing['setting_groups_key'] != $groupData['setting_groups_key'] && $this->groupModel->checkKeyExist($groupData['setting_groups_key'])) {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_groups_error_key_exist', "Khóa đã tồn tại"));

                VSRedirect::to($url);
            }

            // Save edit form
            if ($this->groupModel->updateDataById($id, $groupData) === false) {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_groups_edit_error', "Có lỗi xảy ra trong quá trình sửa nhóm cấu hình"));

                VSRedirect::to($url);
            }

            $successMsg = $this->lang->t(VSRequest::vs(0) . '_groups_edit_success', "Sửa nhóm cấu hình thành công");
        } else {
            if ($this->groupModel->checkKeyExist($groupData['setting_groups_key'])) {
                $errorMsg = $this->lang->t(VSRequest::vs(0) . '_groups_error_key_exist', "Khóa đã tồn tại");
                $this->setErrors($errorMsg);
                $this->view->render('Setting/group', array(
                    'group'        => $groupData,
                    'listGroupLv1' => $listGroupLv1,
                ));

                return;
            }

            // Save create form
            if (!$this->groupModel->insertData($groupData)) {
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

        VSRedirect::to(VSRequest::vs(0) . ($actionGroup ? '/group/' . VSRequest::vs(3) : ''));
    }

    public function postUpdateSingle()
    {
        $key   = $this->request->post('key');
        $value = $this->request->post('value');

        if ($this->model->updateSingle($key, $value)) {
            $this->model->updateCacheFile($key, $value);

            echo $this->lang->t(VSRequest::vs(0) . '_update_success', "Cập nhật cấu hình thành công");

            return;
        }

        echo $this->lang->t(VSRequest::vs(0) . '_update_error', "Cập nhật cấu hình thất bại");
    }

    public function postDeleteSingle()
    {
        $key = VSSettingBackend::filterKey($this->request->post('key'));

        if ($this->model->deleteByKey($key)) {
            $this->model->removeCacheFile($key);

            echo $this->lang->t(VSRequest::vs(0) . '_delete_success', "Xóa cấu hình thành công");

            return;
        }

        echo $this->lang->t(VSRequest::vs(0) . '_delete_error', "Xóa cấu hình thất bại");
    }
}
