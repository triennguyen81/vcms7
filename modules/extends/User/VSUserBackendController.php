<?php
/**
 * Class VSUserBackendController
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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

        $this->model      = VSModel::getInstance()->load($this);
        $this->modelGroup = VSModel::getInstance()->load($this->model,"Group");

        $this->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
        $this->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        $itemIds  = $this->request->post('chkId');
        $items    = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if(empty($customTemplate)) $template = 'User/list.users';
        else $template = $customTemplate;

        // $optionId = $this->request->post('option_id');
        // $addType  = $this->request->post('add_type');

        // Add items to saved option
        // if ($addType == 'edit') {
        //     $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');
        //     $itemIds         = $optionItemModel->addByProducts($optionId, $items);
        //     $items           = $optionItemModel->getByIds($itemIds);
        // }

        $this->view->render($template, array(
            'items'    => $items,
            'ajax'     => true,
        ));
    }

    public function selectList() {
        $containerId = $this->request->get('containerId');
        $dataFilter = array();
        // // Adding type
        // $addType = $this->request->vs(2);
        // // Option id
        // $optionId = $this->request->vs(3);
        // if ($addType == 'new') {
        //     $dataFilter['ignore_ids'] = $this->request->get('option_item_' . $optionId);
        // } else {
        //     $dataFilter['ignore_ids'] = $this->request->get('option_item_saved_' . $optionId);
        // }

        try {
            $users = $this->model->getAll($dataFilter);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->render('User/list.select',array(
            'users'  => $users,
            'paging'    => $this->model->getPagingElements(),
            'containerId' => $containerId,
            // 'optionId'  => $optionId,
            // 'addType'   => $addType,
        ));
    }

    public function removeUserFromGroup() {
        $result = array('status' => true,'message' => '');
        $id = $this->request->get('id');
        $groupId = $this->request->get('groupId');

        try {
            $this->model->removeGroups($id,array($groupId));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function addUserToGroup() {
        $result = array('status' => true,'message' => '');
        $id = $this->request->get('id');
        $groupId = $this->request->get('groupId');

        try {
            $this->model->addGroups($id,array($groupId));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function deleteGroup() {
        $this->delete($this->modelGroup);
    }

    public function disableGroup()
    {
        $this->_setStatus(0,$this->modelGroup);
    }

    public function enableGroup()
    {
        $this->_setStatus(1,$this->modelGroup);
    }

    public function editGroup() {
        $id = intval(VSRequest::vs(2));

        try {
            $group = $this->modelGroup->getItem($id);
            $this->view->render('User/group',array(
                'groupdata' => $group,
                'groups'    => $this->modelGroup->getAll()
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($this->request->vs(0)."/group");
        }
    }

    public function postSaveGroup() {
        $id   = intval(VSRequest::vs(2));
        $group = false;

        if (!empty($id)) {
            try {
                $group = $this->modelGroup->getItem($id);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                VSRedirect::to(VSRequest::vs(0)."/group");
            }
        }

        $postData = $this->request->post();

        $condValid = array(
            'user_groups_title'     => 'required',
        );

        $postData   = $this->validate->run($postData, $condValid);
        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if ($group) {
                    $groupId = $this->modelGroup->edit($group->getId(), $postData);
                    $this->setMessage($this->lang->t(VSRequest::vs(0) . '_edit_group_success', 'Sửa nhóm thành viên thành công.'));
                } else {
                    $this->modelGroup->add($postData);
                    $this->setMessage($this->lang->t(VSRequest::vs(0) . '_add_group_success', 'Thêm nhóm thành viên thành công.'));
                }

                VSRedirect::to(VSRequest::vs(0)."/group");
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            $this->view->render('User/group', array(
                'groupdata' => $this->modelGroup->parseEntity(VSRequest::post()),
                'groups' => $this->modelGroup->getAll()
            ));
            return;
        }
    }

    public function group() {
        $groups = $this->modelGroup->getAll();

        $this->view->make(array(
            'groups' => $groups
        ));
    }

    public function add()
    {
        $this->view->renderWithFile('User/form', array(
            'groups' => $this->modelGroup->getAll(),
        ));
    }

    public function edit()
    {
        try {
            $user = $this->model->getItem(intval(VSRequest::vs(2)));
            $this->modelGroup->loadForUsers(array($user->getId() => $user));

            $this->view->render('User/form', array(
                'data'   => $user,
                'groups' => $this->modelGroup->getAll(),
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to("user");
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
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['users_birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        $this->validate->filterRules(array(
            'users_gender'   => 'sanitize_numbers',
            // 'users_password' => 'password_encode',
            // 'users_confirm_password' => 'password_encode'
        ));

        $condValid = array(
            'users_first_name'     => 'required',
            'users_email'    => 'required|valid_email',
            'users_birthday' => 'date',
        );

        if ($user) {// Editing account
            // Just check when user input password
            if (!empty(VSRequest::post('users_password'))) {
                $condValid['users_password']         = 'min_len,6';
                $condValid['users_confirm_password'] = 'equalsfield,users_password';
            }
        } else { // Creating new account
            $condValid['users_password']         = 'required|min_len,6';
            $condValid['users_confirm_password'] = 'equalsfield,users_password';
        }

        // Phone number checking
        if(!empty(VSRequest::post('users_phone'))) {
            $condValid['users_phone'] = 'phone_number';
        }

        $postData   = $this->validate->run($postData, $condValid);
        $listErrors = $this->validate->getErrors($this);

        if ($user) {
            if ($user->getEmail() != VSRequest::post('users_email') && $this->model->checkExistEmail(VSRequest::post('users_email'), $user->getEmail())) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        } else {
            if ($this->model->checkExistEmail(VSRequest::post('users_email'))) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            $this->view->render('User/form', array(
                'data' => $this->model->parseEntity(VSRequest::post()),
            ));
            return;
        }
        if (empty($postData['users_password'])) {
            unset($postData['users_password']);
        }else{
            $postData['users_password']=VSPassword::hash($postData['users_password']);
        }
        if ($user) {

            try {

                $userId = $this->model->edit($user->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_edit_success', 'Sửa tài khoản thành viên thành công.'));
        } else {
            try {
                $postData['user_groups'] = $this->request->post('user_groups');
                $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản thành viên thành công.'));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

}
