<?php
/**
 * Class VSCategoryBackendController
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
        $this->model = VSModel::load($this);
    }

    /**
     * Parsing a category to tag.
     *
     * @return void
     */
    public function toTag() {
        $categoryId = $this->request->vs(2);

        try {
            $category = $this->model->getItem($categoryId);
            $this->model->start();
            $this->model->toTag($category);
            $this->model->end();
            
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('category_convert_to_tag_success', 'Chuyển danh mục <b>%s</b> sang Tag thành công'),
                $category->getTitle()
            ));
        }
        catch(VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function suggest()
    {
        $keyword = $this->request->get('keyword');
        $page    = $this->request->get('page');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $rootCategory = $this->model->getRoot();
        $categories   = $this->model->suggest($keyword);

        $result = [];
        foreach ($categories as $category) {
            if ($category->getParentId() == $rootCategory->getId()) {
                continue;
            }

            $a['id']   = $category->getId();
            $a['text'] = $category->getTitle();
            $result[]  = $a;
        }

        VSJson::response($result);
    }

    /**
     * Migrate a category and its children to another module.
     */
    public function postMigrate()
    {
        $categoryId = $this->request->post('migrate_category');
        $parentId   = $this->request->post('to_module');

        try {
            $category       = $this->model->getItem($categoryId);
            $moduleCategory = $this->model->getItem($parentId);

            $this->model->move($categoryId, $parentId, 0);

            $msg = sprintf($this->lang->t('category_migrate_to_module_success', 'Danh mục [%s] đã được chuyển sang module [%s] thành công!'),
                $category->getTitle(), $moduleCategory->getTitle());
            VSAlert::setSuccess($msg);
            VSRedirect::to('category/index/' . $moduleCategory->getKey());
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
        VSJson::process(function () {
            $categories = $this->model->getModuleRootCategories();
            $modules    = [];
            foreach ($categories as $id => $category) {
                $modules[$id] = $category->getTitle();
            }

            $result['data'] = $modules;

            return $result;
        });
    }

    public function postRemoveObject()
    {
        VSJson::process(function() {
            $object     = $this->request->post('object');
            $categoryId = $this->request->post('category_id');
            $id         = $this->request->post('id');

            $modelCategoryObject = VSModel::load($this->model, 'Object');
            $modelCategoryObject->removeFromItem($object, $id, $categoryId);
        });
    }

    public function postAddObject()
    {
        VSJson::process(function () {
            $categoryId = $this->request->post('category_id');
            $object     = $this->request->post('object');
            $objectId   = $this->request->post('id');

            $modelCategoryObject = VSModel::load($this->model, 'Object');
            $modelCategoryObject->addItems([$categoryId], $object, $objectId);
        });
    }

    public function children()
    {
        $parentId    = $this->request->get('id');
        $level       = intval($this->request->get('level')) + 1;
        $categoryIds = VSArray::parseInt($this->request->get('categoryIds'));
        $objectType = $this->request->get('objectType');
        $itemId      = $this->request->get('itemId');
        $catPrefix   = $this->request->get('catprefix');

        $result = ['status' => true];

        try {
            $categories     = $this->model->getChildren($parentId);
            $result['html'] = $this->view->render('Category/checklist.children', array(
                'parentId'    => $parentId,
                'catprefix'   => $catPrefix,
                'categories'  => $categories,
                'level'       => $level,
                'categoryIds' => $categoryIds,
                'objectType'    => $objectType,
                'itemId'      => $itemId,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function reset()
    {
        $result = true;
        try {
            $this->model->start();
            $processedCount = $this->model->reset();
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('category_reset_success', '%d danh mục được thiết lập lại thành công!'),
                $processedCount
            ));

            if (false === $processedCount) {
                VSRedirect::to('admin');
            }

        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
            $result = false;
        }

        $this->view->make(array(
            'processedCount' => $processedCount,
            'result'         => $result,
        ));
    }

    private function __validateModule($moduleName = '')
    {
        // Check if module is installed
        $moduleModel  = VSModel::load('Module');
        $virtualModel = VSModel::load('Virtual');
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

        $attributeModel      = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($attributeModel, 'Group');

        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeCategoryGroupIds = VSArray::keys($modelAttributeGroup->getByModule('Category'));
        $attributeGroups           = $modelAttributeGroup->getByModule($this->request->vs(2));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (!in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = VSArray::first($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $modelAttributeGroup->getItem($groupSelectedId);
                $attributes    = $attributeModel->getByGroupId($groupSelected->getId());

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

    /**
     * Index process.
     */
    public function index()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $this->__addInitAttribute();

        $categories = $this->model->getByModule($moduleName, true);
        $selectedCategoryId = VSSession::get('category_selected_id');

        $this->view->render('Category/index', [
            'selectedCategoryId' => $selectedCategoryId,
            'categories'   => $categories,
            'rootCategory' => VSArray::first($categories),
            'module'       => $moduleName,
        ]);
    }

    public function postIndex()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        // Save selected category id
        VSSession::set('category_selected_id', $this->request->post('parent_id'));

        $data = $this->validate->run($this->request->post(), [
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ], false);

        $list = $this->model->getByModule($moduleName, true);

        if ($data === false) {
            $this->__addInitAttribute();
            VSAlert::setError($this->validate->getErrors($this));
            $item = $this->model->parseInput($this->request->post());
            $this->view->render('Category/index', array(
                'data'   => $item,
                'list'   => $list,
                'module' => $moduleName,
            ));
            return;
        }

        try {
            $this->model->start();
            $category = $this->model->add($data);
            $this->model->end();

            VSModel::load('Path')->addPath($category);

            $msg = $this->lang->t('category_add_success', 'Thêm Danh mục mới thành công!');
            VSAlert::setSuccess($msg);
            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $this->model->back();
            $this->__addInitAttribute();
            VSAlert::setError($e->message());
            $this->view->render('Category/index', array(
                'data'   => $this->model->parseInput($data),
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

        $attributeModel      = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($attributeModel, 'AttributeItem');

        // On adding action, group have been selected
        $attributeGroup = $modelAttributeGroup->getByObject($item);
        // ddd($attributeGroup);
        if ($attributeGroup instanceof VSAttributeGroupEntity) {
            $attributeGroup->setObject($item);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $attributeModel->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('attributeValues', $attributeModel->getObjectValues($item));
            return;
        }

        // Group haven't been selected on adding action
        // In case the add form submited
        $data                      = $this->request->post();
        $groupSelectedId           = isset($data['attribute_group_select']) ? $data['attribute_group_select'] : 0;
        $attributeCategoryGroupIds = VSArray::keys($modelAttributeGroup->getByModule('Category'));
        $attributeGroups           = $modelAttributeGroup->getByModule($this->request->vs(2));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (!VSArray::has($groupId, $attributeCategoryGroupIds)) {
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
                $attributes      = $attributeModel->getByGroupId($groupSelected->getId());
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
                    $attributeValues = $attributeModel->getObjectValues($item);
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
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

            $categories = $this->model->getByModule($moduleName, true);
            $this->view->render('Category/index', array(
                'categories'   => $categories,
                'rootCategory' => VSArray::first($categories),
                'category'     => $category,
                'module'       => $moduleName,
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

        $list = $this->model->getByModule($moduleName, true);

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ), false);

        if ($data === false) {
            if (!empty($data['id'])) {
                $category = $this->model->getItem($data['id']);
                $this->__editInitAttribute($category);
            }

            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('category/index', array(
                'data'   => $this->model->parseInput($this->request->post()),
                'list'   => $list,
                'edit'   => true,
                'module' => $moduleName,
            ));
            return;
        }

        $id    = $data['id'];
        $title = $data['title'];

        try {
            $this->model->start();
            $this->model->edit($id, $data);
            $this->model->end();

            // Set real path of product
            $realPath = $moduleName . '/category/' . $id;
            // Deleting cache
            VSCache::delete($realPath);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('edit_success', 'Danh mục <b>%s (#%d)</b> được cập nhật thành công!'),
                $title, $id
            ));

            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $this->model->back();

            $category = $this->model->getItem($data['id']);
            $this->__editInitAttribute($category);
            VSAlert::setError($e->message());
            $this->view->render('category/index', array(
                'data'   => $this->model->parseInput($this->request->post()),
                'list'   => $list,
                'module' => $moduleName,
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
        $id     = $this->request->get('item_id');
        $module = $this->request->get('module');

        $result = ['status' => true, 'message' => ''];
        try {
            $item = $this->model->getItem($id);

            $result['html'] = $this->view->render('Category/category', array(
                'item'   => $item,
                'module' => $module,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function editItem()
    {
        $categoryId = $this->request->get('category_id');
        $result     = ['status' => true, 'message' => ''];

        try {
            $category       = $this->model->getItem($categoryId);
            $result['html'] = $this->view->render('Category/category.form', array(
                'item'   => $category,
                'module' => $this->request->get('module'),
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postEditItem()
    {
        $result = ['status' => true, 'message' => ''];
        try {
            $id     = $this->request->post('item_id');
            $value  = $this->request->post('item_title');
            $module = $this->request->post('module');

            if (empty($value)) {
                throw new VSException('Tiêu đề danh mục không được rỗng', 'category_edit_title_empty');
            }

            $this->model->updateField($id, 'title', $value);
            $item = $this->model->getItem($id);

            $result['message'] = $this->lang->t('category_title_save', 'Tiêu đề danh mục đã được lưu');
            $result['html']    = $this->view->render('Category/category', array(
                'item'   => $item,
                'module' => $module,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postMove()
    {
        VSJson::process(function(){
            $data = $this->request->post();

            $this->model->start();
            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
            $this->model->end();

            $result['message'] = $this->lang->t('category_move_success', 'Vị trí mới đã được lưu');

            return $result;
        });
    }
}
