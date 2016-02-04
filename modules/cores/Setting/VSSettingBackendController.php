<?php
/**
 * Class VSSettingBackendController
 */

class VSSettingBackendController extends VSControllerBackend {
	private static $__instance = null;
	public $model;

	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
		parent::__construct();

		$this->model      = VSSettingBackend::getInstance();
		$this->groupModel = VSSettingGroupBackend::getInstance();
	}

	public function index() {
		$this->groupModel->getAllABC();

		$data = $this->model->get(array(
			'settings_id',
			'settings_key',
			'settings_value',
			'settings_description',
		));
		$listGroupLv1 = $this->groupModel->get(
			array(
				'setting_groups_id',
				'setting_groups_name',
			),
			array('setting_groups_parent_id' => '0')
		);

		$listGroupLv2 = array();
		if (!empty($listGroupLv1)) {
			$listGroupLv2 = $this->groupModel->get(
				array(
					'setting_groups_id',
					'setting_groups_name',
				),
				array('setting_groups_parent_id' => $listGroupLv1[0]['setting_groups_id'])
			);
		}

		$arrSelect = array(
			'settings_id',
			'settings_field_type',
			'settings_type',
			'settings_key',
			'settings_value',
			'settings_description',
		);
		if (empty($listGroupLv2) && !empty($listGroupLv1)) {
			$listSetting = $this->model->get(
				$arrSelect,
				array('settings_setting_groups_id' => $listGroupLv1[0]['setting_groups_id'])
			);
		} else {
			foreach ($listGroupLv2 as $k => $v) {
				$listGroupLv2[$k]['listSetting'] = $this->model->get(
					$arrSelect,
					array('settings_setting_groups_id' => $v['setting_groups_id'])
				);
			}
		}

		$this->view->make(array(
			'listGroupLv1' => $listGroupLv1,
			'listGroupLv2' => $listGroupLv2,
			'listSetting'  => $listSetting,
		));
	}

	public function group() {
		$id = VSRequest::vs(2);

		$data = $this->model->get(array(
			'settings_id',
			'settings_key',
			'settings_value',
			'settings_description',
		));
		$listGroupLv1 = $this->groupModel->get(
			array(
				'setting_groups_id',
				'setting_groups_name',
			),
			array('setting_groups_parent_id' => '0')
		);

		$listGroupLv2 = array();
		if (!empty($listGroupLv1)) {
			$listGroupLv2 = $this->groupModel->get(
				array(
					'setting_groups_id',
					'setting_groups_name',
				),
				array('setting_groups_parent_id' => $id)
			);
		}

		$arrSelect = array(
			'settings_id',
			'settings_field_type',
			// 'settings_type',
			'settings_key',
			'settings_value',
			'settings_description',
		);
		if (empty($listGroupLv2) && !empty($listGroupLv1)) {
			$listSetting = $this->model->get(
				$arrSelect,
				array('settings_setting_groups_id' => $id)
			);
		} else {
			foreach ($listGroupLv2 as $k => $v) {
				$listGroupLv2[$k]['listSetting'] = $this->model->get(
					$arrSelect,
					array('settings_setting_groups_id' => $v['setting_groups_id'])
				);
			}
		}

		$this->view->render('Setting/index', array(
			'listGroupLv1' => $listGroupLv1,
			'listGroupLv2' => $listGroupLv2,
			'listSetting'  => $listSetting,
		));
	}

	public function postIndex() {
		// $this->saveGroup();
	}

	public function addGroup() {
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

	public function editGroup() {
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

	public function postSaveGroup() {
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

	public function postUpdateSingle() {
		$key   = $this->request->post('key');
		$value = $this->request->post('value');

		$this->model->update(
			array('settings_value' => $value),
			array('settings_key' => $key)
		);

		$this->model->updateCacheFile($key, $value);

		echo $this->lang->t(VSRequest::vs(0) . '_update_success', "Cập nhật cấu hình thành công");
	}

	public function postDeleteSingle() {
		$key = $this->request->post('key');

		$this->model->deleteByWhere(
			array('settings_key' => $key)
		);

		$this->model->removeCacheFile($key);

		echo $this->lang->t(VSRequest::vs(0) . '_delete_success', "Xóa cấu hình thành công");
	}
}
