<?php
/**
 * Class VSAttributeBackendController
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
        $this->model          = VSModel::getInstance()->load($this);
        $this->modelType      = VSModel::getInstance()->load($this->model, "VSAttributeTypeModel");
        $this->modelItem      = VSModel::getInstance()->load($this->model, "VSAttributeItemModel");
        $this->modelGroup     = VSModel::getInstance()->load($this->model, "VSAttributeGroupModel");
        $this->modelGroupData = VSModel::getInstance()->load($this->model, "VSAttributeGroupDataModel");
        $this->modelLabel     = VSModel::getInstance()->load('Label');
        $this->modelFile      = VSFile::getInstance();
    }
    private function __checkEditId()
    {
        $id = intval($this->request->vs(2));
        if (empty($id)) {
            return false;
        }

        try {
            $attribute = $this->model->getItem($id);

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

        $list       = $this->model->getAll();
        $outputData = array(
            'list'      => $list,
            'listFiles' => $this->modelFile->getRepresentative('attribute', array_keys($list)),
        );
        $this->view->make($outputData);
    }
    public function add()
    {
        $listType = $this->modelType->getAll();
        $this->view->addNav($this->lang->t('attribute_create_title', 'Tạo thuộc tính mới'));
        $this->view->renderWithFile('Attribute/form', array(
            'type' => $listType,
        ));
    }
    public function edit()
    {
        $attribute     = $this->__checkEditId();

        $listType      = $this->modelType->getAll();
        $itemAttribute = $this->modelItem->getByIdAttribute($attribute->getId());
        $this->view->addNav($this->lang->t('attribute_create_title', 'Sửa thuộc tính'));
        if (empty($itemAttribute)) {
            $this->view->renderWithFile('Attribute/form', array(
                'attribute' => $attribute,
                'type'      => $listType,
            ), $attribute->getId());
            return;

        }

        $count = count($itemAttribute);
        $this->view->renderWithFile('Attribute/form', array(
            'attribute' => $attribute,
            'type'      => $listType,
            'item'      => $itemAttribute,
            'count'     => $count,
        ), $attribute->getId());
    }
    public function postSave()
    {

        $attribute   = $this->__checkEditId();
        $listFileIds = $this->request->post('hd_file_attribute_ids');
        $listFiles   = $this->modelFile->getByListIds($listFileIds);
        // $listLabel   = $this->modelLabel->getModuleLabels($this->__labelKey);
        // ddd($this->request->post());
        // array_shift($listLabel); // remove root label

        $this->validate->filterRules(array(
            'attribute_title' => 'sanitize_string',

        ));

        $data = $this->validate->run($this->request->post(), array(
            'attribute_title' => 'required',
        ), false);

        if ($attribute) {
            $this->view->addNav($this->lang->t('attribute_create_title', $attribute->getTitle()));
        } else {
            $this->view->addNav($this->lang->t('attribute_create_title', 'Tạo thuộc tính mới'));
        }

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Attribute/form', array(
                'listFiles' => $listFiles,
            ));
            return;
        }
        $listItem                        = $this->request->post('fieldlist_item');
        $data['attribute_value_default'] = $this->request->post('field');
        $data['attribute_lang']          = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        try {

            if ($attribute) {
                $this->model->edit($attribute->getId(), $data);
            } else {
                $attributeId = $this->model->add($data);

            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'attribute' => $this->model->getEntity($this->request->post()),
                'listFiles' => $listFiles,
            ));
            return;
        }

        if ($attribute) {
            $this->setMessage($this->lang->t('attribute_edit_success', "Sửa thuộc tính thành công!"));
        } else {
            $this->setMessage($this->lang->t('attribute_add_success', "Thêm thuộc tính mới thành công!"));
        }
        if ($attribute) {
           $this->modelItem->addData($listItem,$attribute->getId());
           }
        else{
            $this->modelItem->addData($listItem,$attributeId);
           } 

        if (!$attribute && $attributeId) {

            try {
                $this->modelFile->addData($listFileIds, 'attribute', $attributeId);
                
            } catch (VSException $e) {
                VSDebug::logError($e->message());
                $this->setErrors(sprintf($this->lang->t('attribute_add_file_image_error', 'Thêm file hình vào thuộc tính #%d không thành công'), $attributeId));
            }
        }

        VSRedirect::to('attribute');
    }
    //Attribute Group
    public function group()
    {

        $list       = $this->modelGroup->getAll();
        $outputData = array(
            'list' => $list,
        );
        $this->view->make($outputData);
    }
    public function addgroup()
    {
        $listAttribute = $this->model->getAllItem();
        $this->view->addNav($this->lang->t('attribute_create_title_group', 'Tạo nhóm thuộc tính mới'));
        $this->view->renderWithFile('Attribute/formgroup', array(
            'list' => $listAttribute,
        ));
    }
    
    public  function editGroup(){
        $id = $this->request->vs(2);
        $item = $this->modelGroup->getItem($id);
        $listAttribute = $this->model->getAllItem();
        $listAttriByGroup = $this->modelGroupData->getListByIdGroup($id);
        $listIdAttri=array();
        foreach($listAttriByGroup as $ar){
            $listIdAttri[] = $ar->getIdAttribute();
        }

        $this->view->render('Attribute/formgroup', array(
            'attribute' => $item,
            'list' => $listAttribute,
            'listData'=>$listIdAttri,
            ));
    }
    public function postSaveGroup()
    {
        $group = $this->__checkGroupId();
        
        $listAttributeId = $this->request->post('attribute_id');

        $data            = array();

        $data = $this->validate->run($this->request->post(), array(
            'attribute_group_title' => 'required',
        ), false);
        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Attribute/formgroup', array(
            ));
            return;
        }
        $data['attribute_group_title']  = $this->request->post('attribute_group_title');
        $data['attribute_group_status'] = $this->request->post('attribute_group_status');
        try {

            if ($group) {
                $this->modelGroup->edit($group->getId(), $data);
                $this->modelGroupData->addData($listAttributeId,$group->getId());
            } else {
                $attributeGroupId = $this->modelGroup->add($data);
                $this->modelGroupData->addData($listAttributeId,$attributeGroupId);
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
            return;
        }

        if ($group) {
            $this->setMessage($this->lang->t('attribute_group_edit_success', "Sửa nhóm thuộc tính thành công!"));
        } else {
            $this->setMessage($this->lang->t('attribute_group_add_success', "Thêm nhóm thuộc tính mới thành công!"));
        }

        VSRedirect::to('attribute/group');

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
}
