<?php
/**
 * Class VSAdminBackendController
 */

class VSAdminBackendController extends VSControllerBackend {
	private static $__instance = null;

	/**
	 * GetInstance
	 * @return $instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
		parent::__construct();
		$this->model = VSModel::getInstance()->load($this, 'VSAdminModelBackend');
	}

	public function login() {
		$this->view->make(array());
	}

	public function postLogin() {
		$valid = $this->validate->run($this->request->post(), array(
			'email' => 'required|valid_email',
			'password' => 'required|max_len,100|min_len,6',
		));
		if ($valid === false) {
			$this->view->make(array('errors' => $this->validate->getErrors()));
		}
		if (VSAuth::checkRootAuth($this->request->post('email'), $this->request->post('password'))) {
			VSSession::adminLoggedIn();
			VSRedirect::to('admin');
		} else {
			VSRedirect::to('admin' . SLASH . 'login');
		}
	}

	public static function logout() {
		VSSession::adminLoggedOut();
		VSRedirect::to('admin' . SLASH . 'login');
	}

	public function index() {
		$list = $this->model->getAll();

		$this->view->make(array('list' => $list));
	}

	public function postIndex() {
		$data = $this->validate->run($this->request->post(), array(
			'admin_email' => 'required|valid_email',
		));

		$list = $this->model->getAll();

		if ($data === false) {
			$this->view->make(array(
				'errors' => $this->validate->getErrors('admin_', 'admin_'),
				'data' => $data,
				'list' => $list,
			));
			return;
		}

		if (!$this->model->create($data)) {
			$error = $this->lang->get('admin_create_error', "Có lỗi xảy ra trong quá trình thêm dữ liệu!");
			$this->view->make(array(
				'errors' => array($error),
				'data' => $data,
				'list' => $list,
			));
			return;
		}

		$msg = $this->lang->get('admin_create_success', "Thêm dữ liệu thành công!");
		$this->view->make(array('success' => $msg, 'list' => $list));
	}

	public function edit() {
		$id = $this->request->vs(2);
		$list = $this->model->getAll();
		$item = $this->model->getById($id);

		if (!$item) {
			$errorMsg = $this->lang->get('admin_not_exist', "Dữ liệu mà bạn thao tác không tồn tại");
			$this->view->render('admin/index', array(
				'errors' => array($errors),
				'list' => $list,
			));
			return;
		}

		$data = $item->getMappingData();
		$data['admin_id'] = $item->getId();
		$this->view->render('admin/index', array(
			'list' => $list,
			'data' => $data,
			'edit' => true,
		));
	}

	public function delete() {
		$id = $this->request->vs(2);
		$item = $this->model->getById($id);
		$list = $this->model->getAll();
		$this->model->delete($id);
		/*$errorMsg = "";
			if (!$item) {
				$errorMsg = $this->lang->get('admin_not_exist', "Admin mà bạn muốn thao tác không tồn tại");
				$this->view->render('admin/index', array('errors' => array($errorMsg), 'list' => $list));
				return;
			}

			$adminEmail = $item->getEmail();
			if (!$this->model->delete($id)) {
				$errorMsg = sprintf($this->lang->get('admin_delete_error', "Có lỗi xảy ra trong quá trình xoá menu %s (#%d)"),
					$adminEmail, $item->getId());
				$this->view->render('admin/index', array('errors' => array($errorMsg), 'list' => $list));
				return;
			}

			$list = $this->model->getAll();
			$msg = sprintf($this->lang->get('admin_delete_success', "Admin %s (#%d) đã được xoá thành công"),
				$adminEmail, $item->getId());
		*/
	}

}
