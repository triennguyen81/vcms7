<?php
/**
 * Class VSControllerBackend
 * An library class extends from VSController. This contain pool method that
 * common used of Back end controller. Any Back-end controller should be inherited
 * by this class.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2
 * @since 7.0, Controller 1.0
 */

class VSControllerBackend extends VSController
{
    private static $__instance = null;
    public $admin;
    public $helper;

    /**
     * GetInstance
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

        $this->admin = VSAdmin::getAuthenticated();
        $this->lang  = VSLanguageBackend::getInstance();

        $this->view = VSView::getInstance($this, VS_ADMIN_THEME_PATH, VS_ADMIN_CACHE_PATH);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
        $this->view->addGlobal('ADMIN_THEME_URL', BASE_URL . 'themes/admin/');
        // Public theme url
        $publicTheme    = $this->setting->s('global_public_theme', 'public');
        $publicThemeUrl = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        // Make editor auto load if editor style existed
        $editorCSSPath = VS_ROOT_PATH.'themes'.DS.$publicTheme .DS.'assets'.DS.'css'.DS.'dist'.DS;
        $editorFilename = 'editor';
        if(!empty(VSSetting::s('global_public_style'))) {
            $editorFilename .= '.'.VSSetting::s('global_public_style');
        }
        
        $editorFilename .= '.css';
        if(VSFile::isValid($editorCSSPath.$editorFilename)) {
            $this->view->addGlobal('EDITOR_CSS_URL','/themes/' . $publicTheme .'/assets/css/dist/'.$editorFilename);
        }

        // Global assets URL
        // $globalAssetsURL = BASE_URL . 'themes/global/';
        $this->view->addGlobal('GLOBAL_ASSETS_URL', VS_GLOBAL_THEME_URL);

        $this->view->addGlobal('LANG', $this->lang);
        // Get all enabled languages
        $languages = $this->__checkLanguagePermission($this->lang->getContentLanguage());
        $this->view->addGlobal('LANGUAGES', $languages);

        $this->view->addGlobal('FILE', VSFileHandler::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());
        $this->view->addGlobal('HTML', VSHTML::getInstance());
        $this->view->addGlobal('ADMIN', $this->admin);

        // Load helper
        if (VSModule::checkInstall('Helper')) {
            $this->helper = VSModel::load('Helper');
            $this->view->addGlobal('HELPER', $this->helper);
        }

        // Load admin menu
        $adminMenus = VSModel::load('Adminmenu')->getAll(true, true);
        $this->view->addGlobal('MENU', $adminMenus);

        // Load count contact info new
        $totalNewContacts = [];
        if (VSModule::checkInstall('Contact')) {
            $modelContact     = VSModel::load('Contact');
            $totalNewContacts = $modelContact->countByStatus();
        }

        if (VSModule::checkInstall('Booking')) {
            $modelBooking = VSModel::load('Booking');
            $totalNewContacts += $modelBooking->countByStatus();
        }

        if (VSModule::checkInstall('Hospital')) {
            $modelHospital = VSModel::load('Hospital');
            $modelHospitalBooking = VSModel::load($modelHospital, 'Booking');

            $totalNewContacts += $modelHospitalBooking->countByStatus();
        }

        if (VSSetting::s('banner_show_not_approved', 0)) {
            // Load count banner's image that not approved yet
            $totalNewContacts['banner'] = VSModel::load('File')->countNotApproved('Banner');
        }

        $this->view->addGlobal('totalNewContact', $totalNewContacts);
    }

    private function __checkLanguagePermission(VSLanguageEntity $contentLanguage) {
        $languages = $this->lang->getAll(true);
        if(empty(VSSetting::s('permission_enable_by_language', 0))) return $languages;

        $admin = VSAdmin::getAuthenticated();
        if(null === $admin || $admin->hasPermission('language-permission/all')) return $languages;

        $hasLanguagePermission = false;
        foreach($languages as $language) {
            if(!$admin->hasPermission('language-permission/'.$language->getId())) {
                unset($languages[$language->getId()]);
                continue;
            }

            $hasLanguagePermission = true;
            if($admin->hasPermission('language-permission/'.$contentLanguage->getId())) {
                break;
            }

            $contentLanguage = $language;
            VSSession::set('content_language_code', $contentLanguage->getCode());
        }

        if(!$hasLanguagePermission && VSRequest::vs() != 'permission/denied') VSRedirect::to('permission/denied');

        $this->lang->setContentLanguage($contentLanguage);
        return $languages;
    }

    private function __attributeInit()
    {
        if (!VSModule::checkInstall('Attribute')) {
            return false;
        }

        if (!VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 1)) {
            return false;
        }

        return true;
    }

    private function __addInitAttribute()
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');

        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeCategoryGroupIds = VSArray::keys($modelAttributeGroup->getByModule('Category'));
        $attributeGroups           = $modelAttributeGroup->getByModule(VSRequest::vs(0));

        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = current($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $modelAttributeGroup->getItem($groupSelectedId);
                $attributes    = $modelAttribute->getByGroupId($groupSelected->getId());

                $attributeValues = [];
                foreach ($attributes as $attribute) {
                    if (!isset($data['attribute_' . $attribute->getId()])) {
                        continue;
                    }

                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    private function __editInitAttribute($item = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        // Category use its own init, or attribute won't need this process
        if (in_array($this->request->vs(0), ['category','attribute'])) {
            return;
        }

        $modelAttribute      = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($modelAttribute, 'AttributeGroup');
        $modelAttributeItem  = VSModel::load($modelAttribute, 'AttributeItem');

        $attributeGroup = $modelAttributeGroup->getByObject($item);
        
        // On adding action, group have been selected
        if (null !== $attributeGroup) {
            $attributeGroup->setObject($item);
            $attributes = $modelAttribute->getByGroupId($attributeGroup->getId());
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $attributes);
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($item));

            return;
        }

        // Group hasn't been selected on adding action
        // In case the add form submited
        $data                      = $this->request->post();
        $groupSelectedId           = isset($data['attribute_group_select']) ? $data['attribute_group_select'] : 0;
        $attributeCategoryGroupIds = VSArray::keys($modelAttributeGroup->getByModule('Category'));
        $attributeGroups           = $modelAttributeGroup->getByModule($this->request->vs(0));

        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = current($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();

            $attributeGroup->setObject($item);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected   = $modelAttributeGroup->getItem($groupSelectedId);
                $attributes      = $modelAttribute->getByGroupId($groupSelected->getId());
                $attributeValues = [];

                // process post edit
                if (VSRequest::isPOST()) {
                    foreach ($attributes as $attribute) {
                        if (!isset($data['attribute_' . $attribute->getId()])) {
                            continue;
                        }

                        $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                    }
                } else {
                    $attributeValues = $modelAttribute->getObjectValues($item);
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    private function __addProcess()
    {
        if (VSModule::checkInstall('Attribute')) {
            $this->__addInitAttribute();
        }

    }

    private function __editProcess()
    {
        $item = $this->_checkRequestId();

        if (VSModule::checkInstall('Attribute')) {
            $this->__editInitAttribute($item);
        }

    }

    public function init()
    {
        $action = $this->request->vs(1);
        $id     = $this->request->vs(2);

        switch ($action) {
            case 'create':
            case 'new':
            case 'add':
            case 'view':
            case 'duplicate':
                $this->__addProcess();
                break;
            case 'edit':
                $this->__editProcess();
                break;
            case 'save':
                empty($id) ? $this->__addProcess() : $this->__editProcess();
                break;
        }
    }

    /**
     * The final process of any controller.
     */
    public function finalize()
    {

        if (VSString::has($this->request->vs(1), 'post')) {
            $item = $this->_checkRequestId();

            if (VSModule::checkInstall('Attribute')) {
                if ($item === false) {
                    $this->__addInitAttribute();
                } else {
                    $this->__editInitAttribute($item);
                }
            }

        }
    }

    /**
     * Delete an item action.
     * @param VSModel $model - Extends model to delete its item.
     */
    public function delete()
    {
        $itemId      = $this->request->vs(2);
        $callerClass = get_class($this);
        $moduleName  = strtolower(VSModule::parse($callerClass));

        // Getting function arguments
        $args = func_get_args();
        if (empty($args)) {
            $model = $this->model;
        } else {
            $model = current($args);
        }

        if (!VSNumber::valid($itemId)) {
            $itemId       = $this->request->vs(3);
            $extendMethod = $this->request->vs(2);

            if (!empty($extendMethod)) {
                $model = VSModel::load($this->model, $extendMethod);
            }
        }
        
        try {
            $item  = $model->getItem($itemId);
            $title = $this->lang->t('global_object', 'Đối tượng');
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $model->start();
            $model->remove($itemId);
            $model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t($moduleName . '_delete_success', '<b>%s</b> (#%d) đã được xoá thành công'),
                $title, $item->getId()
            ));
        } catch (VSException $e) {
            $model->back();
            VSAlert::setError($e->message());
        }

        if(!empty(VSRequest::get('return'))) {
            VSRedirect::to(VSRequest::get('return'));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function postMultiUpdate($urlSuffix = '', $model = '')
    {
        $postData     = $this->request->post();
        $extendMethod = $this->request->vs(2);

        if (empty($model) || !($model instanceof VSModelBackend)) {
            $model = $this->model;
        }

        if (!empty($extendMethod)) {
            $model = VSModel::load($this->model, $extendMethod);
        }

        if (isset($postData['action_multi_change_order'])) {
            if (isset($postData['hdId']) && !empty($postData['hdId'])) {
                foreach ($postData['hdId'] as $k => $v) {
                    $model->updateOrder(intval($v), intval($postData['chkOrder'][$k]));
                }

                VSAlert::setSuccess($this->lang->t('global_multi_change_order_success', 'Cập nhập thứ tự thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_change_order_empty', 'Không có đối tượng nào được chọn để cập nhật thứ tự.'));
            }
        }

        if (!empty($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                foreach ($postData['chkId'] as $k => $v) {
                    $model->remove($v);
                }

                VSAlert::setSuccess($this->lang->t('global_multi_delete_success', 'Xóa các đối tượng đã chọn thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_delete_empty', 'Không có đối tượng nào được chọn để xóa.'));
            }
        }

        if (!empty($postData['action_multi_change_status'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                if (!isset($postData['status'])) {
                    VSAlert::setError($this->lang->t('global_multi_change_status_empty_status', 'Không có trạng thái nào được chọn để thay đổi.'));
                } else {
                    foreach ($postData['chkId'] as $k => $v) {
                        $model->updateStatus($v, intval($postData['status']));
                    }

                    VSAlert::setSuccess($this->lang->t('global_multi_change_status_success', 'Thay đổi trạng thái các đối tượng đã chọn thành công.'));
                }
            } else {
                VSAlert::setError($this->lang->t('global_multi_change_status_empty', 'Không có đối tượng nào được chọn để thay đổi trạng thái.'));
            }
        }

        if (!empty($postData['action_multi_add_cates'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                if (empty($postData['categories'])) {
                    VSAlert::setError($this->lang->t('global_multi_add_cates_empty_cate', 'Không có danh mục nào được chọn để thêm.'));
                } else {
                    $modelCategory       = VSModel::load('Category');
                    $modelCategoryObject = VSModel::load($modelCategory, 'Object');
                    $objects             = $model->getByIds($postData['chkId']);

                    foreach ($objects as $obj) {
                        foreach ($postData['categories'] as $cateId) {
                            $modelCategoryObject->removeFromItem($obj, $obj->getId(), $cateId);
                        }

                        $modelCategoryObject->addItems($postData['categories'], $obj);
                    }

                    VSAlert::setSuccess($this->lang->t('global_multi_add_cates_success', 'Thêm danh mục vào các đối tượng thành công.'));
                }
            } else {
                VSAlert::setError($this->lang->t('global_multi_add_cates_empty', 'Không có đối tượng nào được chọn để thêm danh mục.'));
            }
        }

        if (!empty($postData['action_multi_edit_cates'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                if (empty($postData['categories'])) {
                    VSAlert::setError($this->lang->t('global_multi_edit_cates_empty_cate', 'Không có danh mục nào được chọn để thay đổi.'));
                } else {
                    $modelCategory       = VSModel::load('Category');
                    $modelCategoryObject = VSModel::load($modelCategory, 'Object');
                    $objects             = $model->getByIds($postData['chkId']);

                    if ($modelCategoryObject->removeObjects($objects)) {
                        foreach ($objects as $obj) {
                            $modelCategoryObject->addItems($postData['categories'], $obj);
                        }

                        VSAlert::setSuccess($this->lang->t('global_multi_edit_cates_success', 'Thay đổi danh mục của các đối tượng đã chọn thành công.'));
                    }
                }
            } else {
                VSAlert::setError($this->lang->t('global_multi_edit_cates_empty', 'Không có đối tượng nào được chọn để thay đổi danh mục.'));
            }
        }

        if (!empty(VSRequest::get('return'))) {
            VSRedirect::to(VSRequest::get('return'));
        }

        VSRedirect::to(VSRequest::vs(0) . $urlSuffix . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function disable()
    {
        $this->_setStatus();
    }

    public function enable()
    {
        $this->_setStatus(1);
    }

    protected function _setStatus($status = 0, $model = null)
    {
        $itemId       = $this->request->get('item_id');
        $extendMethod = $this->request->vs(2);

        if (!empty($extendMethod)) {
            $model = VSModel::load($this->model, $extendMethod);
        }

        $result = array(
            'status'  => true,
            'message' => $this->lang->t('global_disable_success', 'Chuyển sang trạng thái vô hiệu hóa thành công'),
        );

        if (empty($model)) {
            $model = $this->model;
        }

        try {
            $model->start();
            $model->updateField($itemId, 'status', $status);
            $model->end();

            if ($status == 1) {
                $result['message'] = $this->lang->t('global_enable_success', 'Chuyển sang trạng thái kích hoạt thành công');
            }
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Check if requested of object id for editing existed.
     *
     * @param VSModel $model Custom model. If not specified use module default model.
     * @param integer $requestVS
     * @return VSEntity|null
     */
    protected function _checkRequestId($model = null, $requestVS = 2):?VSEntity
    {
        $requestVS = intval($requestVS);
        $id        = intval($this->request->vs($requestVS));

        if (empty($id)) {
            return null;
        }

        if (null === $model) {
            $model = $this->model;
        }

        try {
            $item = $model->getItem($id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::referrer());
        }

        if ($item->hasField('lang')) {
            // if access object wrong lang
            if ($item->getLang() != $this->lang->getContentLanguage()->getCode()) {
                VSRedirect::to(VSRequest::referrer());
            }
        }

        return $item;
    }

    /**
     * Default controller index action. You can override in this child class.
     */
    public function index()
    {
        // Get the module name
        $moduleName = VSModule::parseName($this);
        // Get all items for index listing
        $items = $this->model->getAll([
            'paging' => true,
        ]);

        $this->view->render($moduleName . '/index', [
            'items' => $items,
        ]);
    }

    public function postUpdateField($model = '')
    {
        $id           = $this->request->post('pk');
        $name         = $this->request->post('name');
        $value        = $this->request->post('value');
        $extendMethod = $this->request->vs(2);

        if (!empty($extendMethod)) {
            $model = VSModel::load($this->model, $extendMethod);
        }

        if (empty($model) || !($model instanceof VSModelBackend)) {
            $model = $this->model;
        }

        try {
            $newValue = $model->updateField($id, $name, $value);
            VSJson::response(array('status' => true, 'value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'message' => $e->message(),
                'status'  => false,
            ));
        }
    }

    /**
     * Make a string become slug.
     */
    public function doSlug()
    {
        $slug = $this->request->get('slug');

        $newSlug = VSPath::getInstance()->doSlug($slug);

        echo $newSlug;
        exit;
    }

    /**
     * PHP magic __call method.
     * @param  string $method - Name of called method.
     * @param  mixed $args   - Argument passed to called method.
     * @return mixed - Result from processCall method.
     */
    public function __call($method, $args)
    {
        return $this->processCall($method, $args);
    }

    /**
     * Process method calling for magic method.
     * @param  string $method - Name of called method.
     * @param  mixed $args   - Argument passed to called method.
     */
    public function processCall($method, $args)
    {
        // Display error 404 page content if method controller of method does not exist
        if (!method_exists($this, $method)) {
            if (DEBUG && DEBUG_TRACE) {
                try {
                    throw new VSException(__METHOD__.' - The called method '.$method.' does not exist');
                } catch (VSException $e) {
                    VSAlert::setError($e->message());
                }
            }

            $this->view->render('Error/404');
        }
    }

    /**
     * Perform post search action.
     */
    public function postSearch()
    {
        $action = $this->request->vs(2);
        if (empty($action)) {
            $action = 'search';
        }

        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/' . $action . '&' . $paramsString);
    }
}
