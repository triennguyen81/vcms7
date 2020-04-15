<?php
/**
 * Class VSUserBackendController
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSUserBackendController extends VSControllerBackend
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

        $this->model      = VSModel::load($this);
        $this->modelGroup = VSModel::load($this->model, 'Group');

        $this->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
        $this->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);
    }

    public function postGetData()
    {
        VSJson::process(function () {
            $userId = $this->request->post('user_id');
            $user   = $this->model->getItem($userId);

            $result['user'] = $user->toArray();

            return $result;
        });
    }

    public function suggest()
    {
        $keyword   = trim($this->request->get('keyword'));
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $users = $this->model->suggest($keyword, $ignoreIds);

        $result = [];
        foreach ($users as $user) {
            $a['id']   = $user->getId();
            $a['text'] = $user->getFirstName() . ' ' . $user->getLastName();
            $result[]  = $a;
        }

        // if (empty($result)) {
        //     if ($this->model->countByKeyword($keyword) > 0) {
        //         $result[] = ['hasSelected' => true];
        //     }
        // }

        VSJson::response($result);
    }

    /**
     * View user detail in admin.
     */
    public function detail()
    {
        $user = $this->_checkRequestId();

        $this->view->make(array(
            'user' => $user,
        ));
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        VSJson::process(function () {
            $itemIds = $this->request->post('chkId');
            $items   = $this->model->getByIds($itemIds);

            $customTemplate = $this->request->post('template');
            if (empty($customTemplate)) {
                $template = 'User/list.users';
            } else {
                $template = $customTemplate;
            }

            $result['html'] = $this->view->render($template, [
                'listUsers' => $items,
                'ajax'      => true
            ], false);

            return $result;
        });
    }

    public function selectList()
    {
        $userContainerId       = $this->request->get('userContainerId');
        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_user_ids');
        $filters['paging']     = true;

        try {
            $users = $this->model->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('User/list.select', [
            'users'           => $users,
            'userContainerId' => $userContainerId,
            'filters'         => $filters,
        ]);
    }

    public function removeUserFromGroup()
    {
        $result  = ['status' => true, 'message' => ''];
        $id      = $this->request->get('id');
        $groupId = $this->request->get('groupId');

        try {
            $this->model->removeGroups($id, [$groupId]);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function addUserToGroup()
    {
        $result  = ['status' => true, 'message' => ''];
        $id      = $this->request->get('id');
        $groupId = $this->request->get('groupId');

        try {
            $this->model->addGroups($id, [$groupId]);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function deleteGroup()
    {
        $this->delete($this->modelGroup);
    }

    public function disableGroup()
    {
        $this->_setStatus(0, $this->modelGroup);
    }

    public function enableGroup()
    {
        $this->_setStatus(1, $this->modelGroup);
    }

    public function editGroup()
    {
        $id = intval(VSRequest::vs(2));

        try {
            $group = $this->modelGroup->getItem($id);
            $this->view->render('User/group', array(
                'groupdata' => $group,
                'groups'    => $this->modelGroup->getAll(),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($this->request->vs(0) . '/group');
        }
    }

    public function postSaveGroup()
    {
        $id    = intval(VSRequest::vs(2));
        $group = false;

        if (!empty($id)) {
            try {
                $group = $this->modelGroup->getItem($id);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                VSRedirect::to(VSRequest::vs(0) . '/group');
            }
        }

        $postData = $this->request->post();

        $condValid = array(
            'title' => 'required',
        );

        $postData = $this->validate->run($postData, $condValid);
        $errors   = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($group) {
                    $groupId = $this->modelGroup->edit($group->getId(), $postData);
                    VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_edit_group_success', 'Sửa nhóm thành viên thành công.'));
                } else {
                    $this->modelGroup->add($postData);
                    VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_add_group_success', 'Thêm nhóm thành viên thành công.'));
                }

                VSRedirect::to(VSRequest::vs(0) . '/group');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('User/group', array(
                'groupdata' => $this->modelGroup->parseEntity(VSRequest::post()),
                'groups'    => $this->modelGroup->getAll(),
            ));
            return;
        }
    }

    public function group()
    {
        $groups = $this->modelGroup->getAll();

        $this->view->make(array(
            'groups' => $groups,
        ));
    }

    public function add()
    {
        $provinces = [];
        if (VSModule::checkInstall('Location')) {
            // Get location
            $modelLocation = VSModel::load('Location');
            $locController = $modelLocation->getAPIController();
            $provinces     = $locController->getProvinces();
            // $districts = $locController->getAreas($user->getProvince(), 'district');
            // $wards = $locController->getAreas($user->getDistrict(), 'ward');
        }

        $groups = $this->modelGroup->getAll([
            'status' => 1,
        ]);

        $this->view->render('User/form', array(
            'groups'    => $groups,
            'provinces' => $provinces,
        ));
    }

    public function edit()
    {
        try {
            $user = $this->model->getItem(intval(VSRequest::vs(2)));
            $this->modelGroup->loadForUsers([$user->getId() => $user]);

            $groups = $this->modelGroup->getAll([
                'status' => 1,
            ]);

            $viewData = array(
                'data'   => $user,
                'groups' => $groups,
            );

            if (VSModule::checkInstall('Location')) {
                // Get location
                $modelLocation = VSModel::load('Location');
                $locController = $modelLocation->getAPIController();
                $provinces     = $locController->getProvinces();
                $districts     = $locController->getAreas($user->getProvince(), 'district');
                $wards         = $locController->getAreas($user->getDistrict(), 'ward');

                $viewData['provinces'] = $provinces;
                $viewData['districts'] = $districts;
                $viewData['wards']     = $wards;
            }

            $this->view->render('User/form', $viewData);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('user');
        }
    }

    public function postSave()
    {
        $id   = intval(VSRequest::vs(2));
        $user = false;

        if (!empty($id)) {
            try {
                $user = $this->model->getItem($id);
            } catch (VSException $e) {
                VSDebug::logError('Edit user error: ' . $e->message());
                VSRedirect::to(VSRequest::vs(0));
            }
        }

        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = '0' . $postData['day'];
            }

            if ($postData['month'] < 10) {
                $postData['month'] = '0' . $postData['month'];
            }

            $postData['birthday'] = $postData['year'] . '-' . $postData['month'] . '-' . $postData['day'];
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
            // 'password' => 'password_encode',
            // 'confirm_password' => 'password_encode'
        ));

        $condValid = array(
            'first_name' => 'required',
            'email'      => 'required|valid_email',
            'birthday'   => 'date',
        );

        if ($user) {
            // Editing account
            // Just check when user input password
            if (!empty(VSRequest::post('password'))) {
                $condValid['password']         = 'min_len,6';
                $condValid['confirm_password'] = 'equalsfield,password';
            }
        } else {
            // Creating new account
            $condValid['password']         = 'required|min_len,6';
            $condValid['confirm_password'] = 'equalsfield,password';
        }

        // Phone number checking
        // if (!empty(VSRequest::post('phone'))) {
        //     $condValid['phone'] = 'phone_number';
        // }

        $postData   = $this->validate->run($postData, $condValid);
        $listErrors = $this->validate->getErrors($this);

        if ($user) {
            if ($user->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $user->getEmail())) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        } else {
            if ($this->model->checkExistEmail(VSRequest::post('email'))) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        }

        if (!empty($listErrors)) {
            VSAlert::setError($listErrors);
            $this->view->render('User/form', array(
                'data' => $this->model->parseEntity(VSRequest::post()),
            ));
            return;
        }
        if (empty($postData['password'])) {
            unset($postData['password']);
        } else {
            $postData['password'] = VSPassword::hash($postData['password']);
        }
        if ($user) {

            try {

                $userId = $this->model->edit($user->getId(), $postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_edit_success', 'Sửa tài khoản thành viên thành công.'));
        } else {
            try {
                $postData['user_groups'] = $this->request->post('user_groups');
                $userId                  = $this->model->add($postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            if (VSModule::checkInstall('Coin')) {
                $user      = $this->model->getItem($userId);
                $modelCoin = VSModel::load('Coin');
                $modelCoin->addAccount($user);
            }

            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản thành viên thành công.'));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    private function __exportToExcel($data = [])
    {
        // Creating excel file
        $excel = VSFileTypeSpreadsheet::create([
            'author' => $this->admin->getName(),
            'title'  => 'User Data (VCMS v' . VERSION . ')',
        ]);

        // Retrieve column name by fetching keys of first record
        $first   = VSArray::first($data);
        $columns = VSArray::keys($first);
        // Creating header
        $i           = 0;
        $columnRange = range('A', 'Z');
        foreach ($columns as $key => $column) {
            // Ignore Id and password
            if (VSString::has($column, 'users_id') || VSString::has($column, 'password')) {
                continue;
            }
            // Make column name prettier from database field name
            // Remove table prefix
            $columnName = VSString::replace($column, 'users_');
            // Convert underscore to space
            $columnName = ucwords(VSString::replace($columnName, '_', ' '));
            // Set column name to excel file
            $excel->setActiveSheetIndex(0)->setCellValue($columnRange[$i] . '1', $columnName);
            $i++;
        }

        // Fill data
        $rowIndex = 2;
        $gender   = [1 => 'Nam', 2 => 'Nữ', 3 => 'Khác'];
        foreach ($data as $row) {
            $columnIndex = 0;
            foreach ($row as $key => $cellValue) {
                // Ignore Id and password
                if (VSString::has($key, 'users_id') || VSString::has($key, 'password')) {
                    continue;
                }
                // Convert gender
                if (VSString::has($key, 'gender')) {
                    $cellValue = $gender[$cellValue];
                }

                $excel->setActiveSheetIndex(0)->setCellValue($columnRange[$columnIndex] . $rowIndex, $cellValue);
                $columnIndex++;
            }

            $rowIndex++;
        }

        // Start exporting
        $excel->getActiveSheet()->setTitle($this->lang->t('user_list_excel_title', 'Danh sách thành viên'))
            ->getStyle('C2:J' . ($rowIndex - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $fileName = $_SERVER['HTTP_HOST'] . ' - ' . $this->lang->t('user_list_excel_filename', 'Danh sách thành viên') . ' ' . date('Y-m-d');
        VSFileTypeSpreadsheet::download($fileName, $excel);
    }

    public function export()
    {
        if (VSSetting::s('user_allow_excel_export', 0) == 0) {
            VSAlert::setError($this->lang->t('user_not_allow_export', 'Hệ thống không hỗ trợ chức năng xuất dữ liệu thành viên'));
            VSRedirect::to('user');
        }

        $filters            = $this->request->get();
        $filters['all']     = true;
        $filters['unlimit'] = true;

        $data = $this->model->getAll($filters);
        if (!empty($data)) {
            $this->__exportToExcel($data);
        }

        VSAlert::setError($this->lang->t('user_export_empty', 'Không có dữ liệu để tải về'));
        VSRedirect::to('user');
    }

    public function postIndex()
    {
        $filters = VSArray::removeEmpty($this->request->post());
        VSRedirect::to('user&' . VSURL::serialize($filters));
    }

    /**
     * Rendering index page.
     */
    public function all()
    {
        $filters           = $this->request->get();
        $filters['paging'] = true;
        // Get list of users
        $users = $this->model->getAll($filters);

        $hasCoinFilters = false;
        if (VSModule::checkInstall('Coin')) {
            $hasCoinFilters = true;
        }

        $this->view->render('User/all',[
            'items'          => $users,
            'hasCoinFilters' => $hasCoinFilters,
            'exportVars'     => VSURL::serialize(VSArray::removeKeys($filters, ['vs', 'page'])),
        ]);
    }
}
