<?php
/**
 * Class VSCategoryBackendController
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Category 1.0
 */
class VSCategoryBackendController extends VSControllerBackend
{
    private static $__instance = null;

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
        $this->model = VSModel::getInstance()->load($this);
    }

    /**
     * Migrate a category and its children to another module.
     */
    public function postMigrate()
    {
        $categoryId = $this->request->post('migrate_category');
        $parentId = $this->request->post('to_module');

        try {
            $category = $this->model->getItem($categoryId);
            $moduleCategory = $this->model->getItem($parentId);

            $this->model->move($categoryId, $parentId, 0);

            $msg = sprintf($this->lang->t('category_migrate_to_module_success', 'Danh mục [%s] đã được chuyển sang module [%s] thành công!'),
                $category->getTitle(), $moduleCategory->getTitle());
            VSAlert::setSuccess($msg);
            VSRedirect::to('category/index/'.$moduleCategory->getKey());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    /**
     * Get list of category module.
     */
    public function modules()
    {
        $result = array('status' => true);

        try {
            $categories = $this->model->getModuleRootCategories();
            $modules = array();
            foreach ($categories as $id => $category) {
                $modules[$id] = $category->getTitle();
            }

            $result['data'] = $modules;
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveObject()
    {
        $type = $this->request->post('type');
        $categoryId = $this->request->post('categoryId');
        $id = $this->request->post('id');

        $result = array('status' => true);

        try {
            $modelCategoryObject = VSModel::getInstance()->load($this->model, 'Object');
            $modelCategoryObject->removeFromItem($type, $id, $categoryId);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postAddObject()
    {
        $type = $this->request->post('type');
        $categoryId = $this->request->post('categoryId');
        $id = $this->request->post('id');

        $result = array('status' => true);

        try {
            $modelCategoryObject = VSModel::getInstance()->load($this->model, 'Object');
            $modelCategoryObject->addToItem($type, $id, array($categoryId));
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function children()
    {
        $parentId = $this->request->get('id');
        $level = intval($this->request->get('level'))+1;
        $categoryIds = VSArray::parseInt($this->request->get('categoryIds'));
        $itemId = $this->request->get('itemId');
        $catPrefix = $this->request->get('catprefix');

        $result = array('status' => true);

        try {
            $categories = $this->model->getChildren($parentId);
            $result['html'] = $this->view->render('Category/checklist.children', array(
                'parentId' => $parentId,
                'catprefix' => $catPrefix,
                'categories' => $categories,
                'level' => $level,
                'categoryIds' => $categoryIds,
                'itemId' => $itemId
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function reset()
    {
        $result = true;
        try {
            $processedCount = $this->model->reset();
            $msg = sprintf(
                $this->lang->t('category_reset_success', '%d danh mục được thiết lập lại thành công!'),
                $processedCount
                );
            VSAlert::setSuccess($msg);

            if(false === $processedCount) VSRedirect::to('admin');

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $result = false;
        }

        $this->view->make(array(
            'processedCount' => $processedCount,
            'result' => $result
        ));
    }

    private function __validateModule($moduleName = '')
    {
        // Check if module is installed
        $moduleModel  = VSModel::getInstance()->load('Module');
        $virtualModel = VSModel::getInstance()->load('Virtual');
        if ($moduleModel->checkInstall($moduleName) === false
            && $virtualModel->hasModule($moduleName) === false) {
            $msg = sprintf(
                $this->lang->t('category_module_not_install', 'Module %s chưa được cài đặt để quản lý danh mục'),
                ucfirst($moduleName));
            VSAlert::setError($msg);
            VSRedirect::to('admin');
        }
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

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'Group');

        // In case the add form submited
        $data = $this->request->post();
        $groupSelectedId       = empty($data['attribute_group_select'])?0:$data['attribute_group_select'];

        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeGroups = $attributeGroupModel->getByModule($this->request->vs(2));
        foreach($attributeGroups as $groupId => $attributeGroup) {
            if(!in_array($groupId, $attributeCategoryGroupIds)) unset($attributeGroups[$groupId]);
        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        if(empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup = VSArray::first($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes = $attributeModel->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_'.$attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    /**
     * Index process.
     */
    public function index()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $this->__addInitAttribute();

        $categories = $this->model->getModuleCategories($moduleName);
        $this->view->renderWithFile('Category/index', array(
            'categories'        => $categories,
            'rootCategory'    => VSArray::first($categories),
            'module'      => $moduleName,
        ));
    }

    public function postIndex()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ), true);

        $list = $this->model->getModuleCategories($moduleName);

        if ($data === false) {
            $this->__addInitAttribute();
            VSAlert::setError($this->validate->getErrors($this));
            $item = $this->model->parseEntity($this->request->post());
            $this->view->render('Category/index', array(
                'data'   => $item,
                'list'   => $list,
                'module' => $moduleName,
            ));
            return;
        }

        try {
            $category = $this->model->add($data);

            if ($category instanceof VSCategoryEntity) {
                $listFileIds = $this->request->post('hd_file_category_ids');
                $listIconIds = $this->request->post('hd_file_category_icon_ids');
                $fileModel   = VSFile::getInstance();

                $fileModel->addData($listFileIds, 'category', $category->getId());
                $fileModel->addData($listIconIds, 'category_icon', $category->getId());
            }

            $msg = $this->lang->t('add_success', 'Thêm Danh mục mới thành công!');
            VSAlert::setSuccess($msg);
            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $this->__addInitAttribute();
            VSAlert::setError($e->message());
            $this->view->render('Category/index', array(
                'data'   => $this->model->parseEntity($data),
                'list'   => $list,
                'module' => $moduleName,
            ));
        }
    }

    private function __editInitAttribute($item = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        // On adding action, group have been selected
        $attributeGroup = $attributeGroupModel->getByObject($item);
        // ddd($attributeGroup);
        if ($attributeGroup instanceof VSAttributeGroupEntity) {
            $attributeGroup->setObject($item);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $attributeModel->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $attributeModel->getTypes());
            $this->view->addGlobal('attributeValues', $attributeModel->getObjectValues($item));
            return;
        }

        // Group haven't been selected on adding action
        // In case the add form submited
        $data = $this->request->post();
        $groupSelectedId       = isset($data['attribute_group_select'])?$data['attribute_group_select']:0;

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule($this->request->vs(2)));

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes = $attributeModel->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_'.$attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    public function edit()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $id = intval($this->request->vs(3));

        try {
            $category = $this->model->getItem($id);
            $this->__editInitAttribute($category);

            $categories = $this->model->getModuleCategories($moduleName);
            $this->view->renderWithFile('Category/index', array(
                'categories'    => $categories,
                'rootCategory'  => VSArray::first($categories),
                'category'      => $category,
                'module'        => $moduleName,
                'listFiles'     => VSFile::getInstance()->getDataByListIds('category', $id),
                'listFilesIcon' => VSFile::getInstance()->getDataByListIds('category_icon', $id),
            ), $id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('category/index/' . $moduleName);
        }
    }

    public function postEdit()
    {
        $moduleName = $this->request->vs(2);
        $fileModel  = VSFile::getInstance();

        $this->__validateModule($moduleName);

        $list = $this->model->getModuleCategories($moduleName);

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ), true);

        if ($data === false) {
            $category = $this->getItem($data['id']);
            $this->__editInitAttribute($category);
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->renderWithFile('category/index', array(
                'data'          => $this->model->parseEntity($this->request->post()),
                'list'          => $list,
                'edit'          => true,
                'module'        => $moduleName,
                'listFiles'     => $fileModel->getDataByListIds('category', intval(VSRequest::post('id'))),
                'listFilesIcon' => $fileModel->getDataByListIds('category_icon', intval(VSRequest::post('id'))),
            ));
            return;
        }

        $id    = $data['id'];
        $title = $data['title'];

        try {
            $this->model->edit($id, $data);

            // Insert images categories to file data
            $listFileIds = $this->request->post('hd_file_category_ids');
            $listIconIds = $this->request->post('hd_file_category_icon_ids');
            $fileModel->addData($listFileIds, 'category', $id);
            $fileModel->addData($listIconIds, 'category_icon', $id);

            $msg = sprintf($this->lang->t('edit_success', 'Danh mục %s (#%d) được cập nhật thành công!'), $title, $id);
            VSAlert::setSuccess($msg);

            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $category = $this->getItem($data['id']);
            $this->__editInitAttribute($category);
            VSAlert::setError($e->message());
            $this->view->renderWithFile('category/index', array(
                'data'          => $this->model->parseEntity($this->request->post()),
                'list'          => $list,
                'edit'          => true,
                'module'        => $moduleName,
                'listFiles'     => VSFile::getInstance()->getDataByListIds('category', $id),
                'listFilesIcon' => VSFile::getInstance()->getDataByListIds('category_icon', $id),
            ));
        }
    }

    public function delete()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);
        $id = $this->request->vs(3);

        try {
            $item  = $this->model->getItem($id);
            $title = $this->lang->t('global_object', 'Đối tượng');
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $this->model->remove($id);
            $msg = sprintf($this->lang->t('delete_success', 'Danh mục %s (#%d) được cập nhật thành công!'),
                $title, $item->getId());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('category/index/' . $moduleName);
    }

    public function categoryItem()
    {
        $id = $this->request->get('item_id');
        $module = $this->request->get('module');

        $result = array('status' => true, 'message' => '');
        try {
            $item = $this->model->getItem($id);

            $result['html'] = $this->view->render('Category/category', array(
                'item' => $item,
                'module' => $module
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function editItem()
    {
        $categoryId = $this->request->get('category_id');
        $result = array('status' => true, 'message' => '');

        try {
            $category = $this->model->getItem($categoryId);
            $result['html'] = $this->view->render('Category/category.form', array(
                'item' => $category,
                'module' => $this->request->get('module')
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postEditItem()
    {
        $result = array('status' => true, 'message' => '');
        try {
            $id    = $this->request->post('item_id');
            $value = $this->request->post('item_title');
            $module = $this->request->post('module');

            if (empty($value)) {
                throw new VSException('Tiêu đề danh mục không được rỗng', 'category_edit_title_empty');
            }

            $this->model->updateField($id, 'title', $value);
            $item   = $this->model->getItem($id);

            $result['message'] = $this->lang->t('category_title_save', 'Tiêu đề danh mục đã được lưu');
            $result['html'] = $this->view->render('Category/category', array(
                'item' => $item,
                'module' => $module
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postMove()
    {
        $data = $this->request->post();
        try {
            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
        } catch (VSException $e) {
            echo $e->message();
        }
    }
}
