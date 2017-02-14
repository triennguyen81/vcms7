<?php
/**
 * Class VSCategoryBackendController
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
    public function postMigrate() {
        $categoryId = $this->request->post('migrate_category');
        $parentId = $this->request->post('to_module');

        try {
            $category = $this->model->getItem($categoryId);
            $moduleCategory = $this->model->getItem($parentId);

            $this->model->move($categoryId, $parentId, 0);

            $msg = sprintf($this->lang->t('category_migrate_to_module_success',"Danh mục [%s] đã được chuyển sang module [%s] thành công!"),
                $category->getTitle(),$moduleCategory->getTitle());
            $this->setMessage($msg);
            VSRedirect::to("category/index/".$moduleCategory->getKey());
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    /**
     * Get list of category module.
     */
    public function modules() {
        $result = array('status' => true);

        try {
            $categories = $this->model->getModuleRootCategories();
            $modules = array();
            foreach($categories as $id => $category) {
                $modules[$id] = $category->getTitle();
            }

            $result['data'] = $modules;
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveObject() {
        $type = $this->request->post('type');
        $categoryId = $this->request->post('categoryId');
        $id = $this->request->post('id');

        $result = array('status' => true);

        try {
            $modelCategoryObject = VSModel::getInstance()->load($this->model,"Object");
            $modelCategoryObject->removeFromItem($type,$id,$categoryId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postAddObject() {
        $type = $this->request->post('type');
        $categoryId = $this->request->post('categoryId');
        $id = $this->request->post('id');

        $result = array('status' => true);

        try {
            $modelCategoryObject = VSModel::getInstance()->load($this->model,"Object");
            $modelCategoryObject->addToItems($type,$id,array($categoryId));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function children() {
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
            ),false);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function reset()
    {
        $moduleName = $this->request->vs(2);
        try {
            $this->model->reset($moduleName);
            $msg = $this->lang->t('reset_success', "Danh mục được thiết lập lại thành công!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('category/index/' . $moduleName);
    }

    private function __saveAttributeGroup($cateId)
    {
        if (VSModule::checkInstall('Attribute')) {
            $attributeModel      = VSModel::getInstance()->load('Attribute');
            $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
            $groupPosted         = intval(VSRequest::post('attribute_group'));

            if ($groupPosted) {
                $attributeGroupModel->addObject($this, $cateId, $groupPosted);
            }
        }
    }

    private function __validateModule($moduleName = "")
    {
        // Check if module is installed
        $moduleModel  = VSModel::getInstance()->load('Module');
        $virtualModel = VSModel::getInstance()->load('Virtual');
        if ($moduleModel->checkInstall($moduleName) === false
            && $virtualModel->hasModule($moduleName) === false) {
            $msg = sprintf(
                $this->lang->t('category_module_not_install', "Module %s chưa được cài đặt để quản lý danh mục"),
                ucfirst($moduleName));
            $this->setErrors($msg);
            VSRedirect::to('admin');
        }

        $this->__dataSetting = VSSetting::s($moduleName . '_category_data');
        $this->model->setDataSetting($this->__dataSetting);
    }

    public function index()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        if (VSModule::checkInstall('Attribute')) {
            $attributeModel      = VSModel::getInstance()->load('Attribute');
            $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
            $this->view->addGlobal('listAttributeGroups', $attributeGroupModel->getAll());
        }

        $list = $this->model->getModuleCategories($moduleName);
        $this->view->renderWithFile('Category/index', array(
            'list'        => $list,
            'cateRoot'    => reset($list),
            'module'      => $moduleName,
            'datasetting' => $this->__dataSetting,
        ));
    }

    public function postIndex()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $san = true;

        if ($this->__dataSetting) {
            $this->validate->filterRules(array(
                'category_data_content' => 'html_purifier',
            ));
            $san = false;
        }

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ), $san);

        $list = $this->model->getModuleCategories($moduleName);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->parseEntity($this->request->post());
            $this->view->render('Category/index', array(
                'data'   => $item,
                'list'   => $list,
                'module' => $moduleName,
            ));
            return;
        }

        try {
            $id = $this->model->add($data);

            if ($id) {
                $listFileIds = $this->request->post('hd_file_category_ids');
                $listIconIds = $this->request->post('hd_file_category_icon_ids');
                $fileModel   = VSFile::getInstance();

                $fileModel->addData($listFileIds, 'category', $id);
                $fileModel->addData($listIconIds, 'category_icon', $id);

                // Link attribute group to category
                $this->__saveAttributeGroup($id);
            }

            $msg = $this->lang->t('add_success', "Thêm Danh mục mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Category/index', array(
                'data'   => $this->model->parseEntity($data),
                'list'   => $list,
                'module' => $moduleName,
            ));
        }
    }

    public function edit()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $id = intval($this->request->vs(3));

        try {
            $data = $this->model->getItem($id);

            if (VSModule::checkInstall('Attribute')) {
                $attributeModel      = VSModel::getInstance()->load('Attribute');
                $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
                $this->view->addGlobal('listAttributeGroups', $attributeGroupModel->getAll());
                $this->view->addGlobal('attributeGroupSelected', $attributeGroupModel->getByObject($this, $data->getId()));
            }

            $list = $this->model->getModuleCategories($moduleName);
            $this->view->renderWithFile('Category/index', array(
                'list'          => $list,
                'cateRoot'      => reset($list),
                'data'          => $data,
                'module'        => $moduleName,
                'edit'          => true,
                'datasetting'   => $this->__dataSetting,
                'listFiles'     => VSFile::getInstance()->getDataByListIds('category', $id),
                'listFilesIcon' => VSFile::getInstance()->getDataByListIds('category_icon', $id),
            ), $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category/index/' . $moduleName);
        }
    }

    public function postEdit()
    {
        $moduleName = $this->request->vs(2);
        $fileModel  = VSFile::getInstance();

        $this->__validateModule($moduleName);

        $list = $this->model->getModuleCategories($moduleName);
        $san  = true;

        if ($this->__dataSetting) {
            $this->validate->filterRules(array(
                'category_data_content' => 'html_purifier',
            ));
            $san = false;
        }

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'slug'      => 'required',
            'parent_id' => 'required',
        ), $san);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('category/index', array(
                'data'          => $this->model->parseEntity($this->request->post()),
                'list'          => $list,
                'edit'          => true,
                'module'        => $moduleName,
                'datasetting'   => $this->__dataSetting,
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

            // Link attribute group to category
            $this->__saveAttributeGroup($id);

            $msg = sprintf($this->lang->t('edit_success', "Danh mục %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);

            VSRedirect::to('category/index/' . $moduleName);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('category/index', array(
                'data'          => $this->model->parseEntity($this->request->post()),
                'list'          => $list,
                'edit'          => true,
                'module'        => $moduleName,
                'datasetting'   => $this->__dataSetting,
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
            $title = $this->lang->t('global_object', "Đối tượng");
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $this->model->remove($id);
            $msg = sprintf($this->lang->t('delete_success', "Danh mục %s (#%d) được cập nhật thành công!"),
                $title, $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('category/index/' . $moduleName);
    }

    public function menuItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Category/item.html', array('item' => $item));
        } catch (VSException $e) {

        }
    }

    public function editItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Category/item.form', array('item' => $item));
        } catch (VSException $e) {

        }
    }

    public function postEditItem()
    {
        try {
            $id    = $this->request->post('item_id');
            $value = $this->request->post('item_title');
            if (empty($value)) {
                throw new VSException("Tiêu đề Danh mục không được rỗng", 'edit_title_empty');
            }

            $result = $this->model->updateField($id, 'title', $value);
            $item   = $this->model->getItem($id);
            $this->view->render('Category/item.html', array('item' => $item));
        } catch (VSException $e) {
            echo 'false';
        }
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
