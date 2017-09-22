<?php
/**
 * Class VSAttributeBackendController
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.3, Attribute 1.0
 */

class VSAttributeBackendController extends VSControllerBackend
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
        $this->modelItem  = VSModel::getInstance()->load($this->model, "AttributeItem");
        $this->modelGroup = VSModel::getInstance()->load($this->model, "AttributeGroup");
        $this->modelFile  = VSFile::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý thuộc tính'), $link);
    }

    /**
     * Remove group from an attribute.
     */
    public function removeGroup()
    {
        $id      = $this->request->get('id');
        $groupId = $this->request->get('groupId');
        $data    = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $this->model->removeGroup($id, $groupId);
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    /**
     * Add an attribute to a group.
     */
    public function addGroup()
    {
        $id      = $this->request->get('id');
        $groupId = $this->request->get('groupId');
        $data    = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $this->model->addGroups($id, array($groupId));
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    /**
     * Add new group to database.
     */
    public function createGroup()
    {
        $modelModule  = VSModel::getInstance()->load('Module');
        $modelVirtual = VSModel::getInstance()->load('Virtual');

        $this->view->addNav($this->lang->t('attribute_add_group_title', 'Thêm nhóm thuộc tính'));

        $this->view->render('Attribute/form.group', array(
            'attributes' => $this->model->getAll(array('unlimit' => true)),
            'modules'    => $modelModule->getPublic(),
            'virtuals'   => $modelVirtual->getAll(true, true),
        ));
    }

    private function __checkRequestId()
    {
        $id = intval($this->request->vs(2));
        if (empty($id)) {
            return false;
        }

        try {
            $attribute = $this->model->getItem($id);
            $this->modelGroup->loadForAttribute($attribute);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('attribute_edit_view_error', 'Không thể vào chế độ chỉnh sửa thuộc tính #%d'), $id));

            VSRedirect::to('attribute');
        }

        return $attribute;
    }

    private function __checkGroupId()
    {
        $id = intval($this->request->vs(2));

        if (empty($id)) {
            return false;
        }

        try {
            $group = $this->modelGroup->getItem($id);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('attribute_edit_view_error', 'Không thể vào chế độ chỉnh sửa nhóm thuộc tính #%d'), $id));

            VSRedirect::to('attribute/group');
        }

        return $group;
    }

    public function index()
    {
        $list = $this->model->getAll();

        $this->view->make(array(
            'list'      => $list,
            'listType'  => $this->model->getTypes(),
            'listFiles' => $this->modelFile->getRepresentative('attribute', array_keys($list)),
        ));
    }

    public function add()
    {
        // Make select group while adding attribute, easier for users
        $groups = $this->modelGroup->getAll();

        $this->view->addNav($this->lang->t('attribute_create_title', 'Tạo thuộc tính mới'));
        $this->view->renderWithFile('Attribute/form', array(
            'groups' => $groups,
        ));
    }

    public function edit()
    {
        $attribute = $this->__checkRequestId();
        // Make select group while adding attribute, easier for users
        $groups = $this->modelGroup->getAll();

        $listFiles = $this->modelFile->getDataByListIds('Attribute', $attribute->getId());

        $this->view->addNav($this->lang->t('attribute_create_title', 'Sửa thuộc tính') . ' ' . $attribute->getTitle());
        $this->view->renderWithFile('Attribute/form', array(
            'attribute'          => $attribute,
            'listType'           => $this->model->getTypes(),
            'items'              => $this->modelItem->getByAttributeId($attribute->getId()),
            'groups'             => $groups,
            'listFiles'          => $listFiles,
            'showFileResponsive' => true,
        ), $attribute->getId());
    }

    /**
     * Just an override method of postSaveValue but doing pre-processing for datetime type.
     * @see self::postSaveValue
     */
    public function postSaveDatetime()
    {
        $datetime = $this->request->post('value');
        $dt       = VSDatetime::createFromFormat('d/m/Y H:i:s', $datetime);
        $this->request->setPost('value', $dt->format('Y-m-d H:i:s'));
        $this->postSaveValue();
    }

    /**
     * Process saving attribute value by ajax.
     */
    public function postSaveValue()
    {
        $objectType = $this->request->post('objectType');
        $objectId   = $this->request->post('objectId');
        $id         = $this->request->post('id');
        $value      = $this->request->post('value');

        try {
            $this->model->editValue($id, $objectType, $objectId, $value);
            VSJson::response(array('status' => true));
        } catch (VSException $e) {
            VSJson::response(array(
                'status'  => false,
                'message' => $e->message(),
            ));
        }
    }

    public function postSave()
    {
        $attribute = $this->__checkRequestId();

        $this->validate->filterRules(array(
            'title' => 'sanitize_string',
        ));

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        $itemTitle = $this->request->post('item_title');
        $itemValue = $this->request->post('item_value');
        $itemOrder = $this->request->post('item_order');
        // $data['value'] = $this->request->post('field');

        if (empty($errors)) {
            try {
                if ($attribute) {
                    $this->model->edit($attribute->getId(), $data);
                    $this->setMessage($this->lang->t('attribute_edit_success', "Sửa thuộc tính thành công!"));
                } else {
                    $attributeId = $this->model->add($data);
                    $this->setMessage($this->lang->t('attribute_add_success', "Thêm thuộc tính mới thành công!"));
                }

                if (!$attribute && $attributeId && $listFileIds = VSRequest::post('hd_file_attribute_ids')) {
                    try {
                        $this->modelFile->addData($listFileIds, 'attribute', $attributeId);
                    } catch (VSException $e) {
                        VSDebug::logError($e->message());
                    }
                }
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);

            if ($attribute) {
                $this->view->addNav($this->lang->t('attribute_edit_title', 'Sửa thuộc tính') . ' ' . $attribute->getTitle());
                $this->view->renderWithFile('Attribute/form', array(
                    'attribute' => $attribute,
                    'listType'  => $this->model->getTypes(),
                    'item'      => $this->modelItem->getByAttributeId($attribute->getId()),
                ), $attribute->getId());
            } else {
                $this->view->addNav($this->lang->t('attribute_create_title', 'Tạo thuộc tính mới'));
                $this->view->renderWithFile('Attribute/form', array(
                    'attribute' => $this->model->parseEntity($this->request->post()),
                    'listType'  => $this->model->getTypes(),
                ));
            }

            return;
        }

        VSRedirect::to('attribute');
    }

    public function postSearch()
    {
        $kw = $this->request->post('kw');

        VSSession::set('attribute_search_keyword', $kw);

        VSRedirect::to('attribute/searching');
    }

    public function searching()
    {
        $searchKw = VSSession::get('attribute_search_keyword');

        try {
            $list = $this->model->searchTitle($searchKw);

            if (count($list) > 0) {
                $this->setMessage(sprintf($this->lang->t('attribute_search_success', 'Tìm được %d thuộc tính.'), count($list)));
            } else {
                $this->setMessage($this->lang->t('attribute_find_not_found', 'Không có thuộc tính nào phù hợp với tiêu đề tìm kiếm.'));
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->renderWithFile('Attribute/index', array(
            'list'          => $list,
            'searchKeyword' => $searchKw,
            'listFiles'     => $this->modelFile->getRepresentative('product', array_keys($list)),
        ));
    }

    public function group()
    {
        $this->view->addNav($this->lang->t('attribute_group_title', 'Nhóm thuộc tính'));
        $this->view->make(array(
            'groups' => $this->modelGroup->getAll(),
        ));
    }

    public function editGroup()
    {
        $group = $this->__checkGroupId();
        $group->addAttributes($this->model->getByGroupId($group->getId()));
        $group->addModuleClasses($this->modelGroup->getModuleClasses($group->getId()));
        $group->addGroups($this->modelGroup->getChildren($group->getId()));

        $modelModule  = VSModel::getInstance()->load('Module');
        $modelVirtual = VSModel::getInstance()->load('Virtual');

        $this->view->addNav($this->lang->t('attribute_group_title', 'Nhóm thuộc tính'), 'attribute/group');
        $this->view->addNav($this->lang->t('attribute_group_edit_title', 'Sửa nhóm thuộc tính') . ' ' . $group->getTitle());
        $this->view->render('Attribute/form.group', array(
            'group'      => $group,
            'groups'     => $group->children(),
            'attributes' => $this->model->getAll(array('unlimit' => true)),
            'modules'    => $modelModule->getAll(false),
            'virtuals'   => $modelVirtual->all(),
        ));
    }

    /**
     * Ajax calling for select group.
     */
    public function selectGroup()
    {
        // $moduleName = $this->request->vs(2);

        $groupId      = $this->request->get('groupId');
        $templateName = $this->request->get('tmpl');
        if (empty($templateName)) {
            $templateName = 'Attribute/form.input.items';
        }

        $attributes = $this->model->getByGroupId($groupId);

        $this->view->render($templateName, array(
            'attributes' => $attributes,
            'types'      => $this->model->getTypes(),
            'callByAjax' => true,
        ));
    }

    public function postRemoveModule()
    {
        $groupId     = $this->request->post('groupId');
        $moduleClass = $this->request->post('moduleClass');

        try {
            $this->modelGroup->removeModules($groupId, array($moduleClass));
            VSJson::response(array('status' => true));
        } catch (VSException $e) {
            VSJson::response(array(
                'status'  => false,
                'message' => $e->message(),
            ));
        }
    }

    /**
     * Add modules to group action.
     */
    public function postAddModule()
    {
        $groupId     = $this->request->post('groupId');
        $moduleClass = $this->request->post('moduleClass');

        try {
            $this->modelGroup->addModules($groupId, array($moduleClass));
            VSJson::response(array('status' => true));
        } catch (VSException $e) {
            VSJson::response(array(
                'status'  => false,
                'message' => $e->message(),
            ));
        }
    }

    public function postUnplugGroup()
    {
        $groupId    = $this->request->post('groupId');
        $objectType = $this->request->post('objectType');
        $objectId   = $this->request->post('objectId');

        $result = array('status' => true, 'message' => '');

        try {
            $this->modelGroup->unplug($groupId, $objectType, $objectId);

            $attributeGroups = $this->modelGroup->getByModule($objectType);

            $result['html'] = $this->view->render('Attribute/form.input', array(
                'attributeSets' => $attributeGroups,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
    /**
     * Save group action.
     */
    public function postSaveGroup()
    {
        $group = $this->__checkGroupId();

        // $listAttributeIds = VSRequest::post('attribute_ids');
        $moduleClasses = $this->request->post('modules');

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($group) {
                    $this->modelGroup->edit($group->getId(), $data);
                    $this->setMessage($this->lang->t('attribute_group_edit_success', "Sửa nhóm thuộc tính thành công!"));
                } else {
                    $attributeGroupId = $this->modelGroup->add($data);
                    $this->setMessage($this->lang->t('attribute_group_add_success', "Thêm nhóm thuộc tính mới thành công!"));
                }

                VSRedirect::to('attribute/group');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $modelModule  = VSModel::getInstance()->load('Module');
            $modelVirtual = VSModel::getInstance()->load('Virtual');

            $this->setErrors($errors);

            $childGroupTitles = $this->request->post('child_title');
            $childGroupKeys   = $this->request->post('child_key');
            $groups           = array();
            foreach ($childGroupTitles as $key => $title) {
                $gData['title'] = $title;
                $gData['key']   = $childGroupKeys[$key];
                $groups[]       = $this->modelGroup->parseEntity($gData);
            }

            $this->view->render('Attribute/form.group', array(
                'group'      => $this->modelGroup->parseEntity($this->request->post()),
                'groups'     => $groups,
                'attributes' => $this->model->getAll(),
                'modules'    => $modelModule->getPublic(),
                'virtuals'   => $modelVirtual->all(),
            ));
        }
    }

    public function postUpdateGroupField()
    {
        $this->postUpdateField($this->modelGroup);
    }

    public function deleteGroup()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->modelGroup->getItem($id);
            $this->modelGroup->remove($id);
            $msg = sprintf($this->lang->t('attribute_group_delete_success', "Nhóm thuộc tính %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('attribute/group');
    }

    public function postDeleteItem()
    {
        $itemId = intval($this->request->post('itemId'));
        $result = array(
            'error_msg' => '',
        );

        try {
            $item = $this->modelItem->getItem($itemId);
            $this->modelItem->delete($item->getId());
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $result['error_msg'] = $this->lang->t('attribute_delete_item_fail', 'Xóa giá trị của thuộc tính thất bại.');
        }

        VSJson::response($result);
    }

    public function postUpdateItemField()
    {
        $id    = $this->request->post('id');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        $result = array('status' => true, 'message' => "");
        try {
            $newValue        = $this->modelItem->updateField($id, $name, $value);
            $result['value'] = $newValue;
        } catch (VSException $e) {
            $result['message'] = $e->message();
            $result['status']  = false;
        }

        VSJson::response($result);
    }
}
