<?php
/**
 * Class VSShippingBackendController
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Shipping 1.4.2
 */

class VSShippingBackendController extends VSControllerBackend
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
        $this->model         = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý phí $'), $link);
    }

    public function postRemoveFromArea() {
        VSJson::process(function(){
            $areaId = $this->request->post('area_id');
            $shippingId = $this->request->post('shipping_id');

            $modelArea = VSModel::load($this->model, 'Area');
            $modelArea->removeShippingId($areaId, $shippingId);
        });
    }

    public function postAddToArea() {
        VSJson::process(function(){
            $areaId = $this->request->post('area_id');
            $shippingId = $this->request->post('shipping_id');

            $modelArea = VSModel::load($this->model, 'Area');
            $modelArea->add([
                'shipping_id' => $shippingId,
                'area_id' => $areaId
            ]);
        });
    }

    private function __suggestShipping($keyword, $ignoreIds)
    {
        $shippings = $this->model->suggest($keyword, $ignoreIds);

        $result = array();
        foreach ($shippings as $shipping) {
            $a['id']   = $shipping->getId();
            $a['text'] = $shipping->getTitle();
            $result[]  = $a;
        }

        if (empty($result)) {
            if ($this->model->countByKeyword($keyword) > 0) {
                $result[] = array('hasSelected' => true);
            }
        }

        return $result;
    }

    /**
     * Suggest a Shipping for auto complete form.
     */
    public function suggest()
    {
        $keyword   = $this->request->get('keyword');
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');
        $type      = $this->request->vs(2);

        if (strlen($keyword) < 3) {
            return VSJson::response(array());
        }

        switch ($type) {
            case 'unit':
                $result = $this->__suggestUnit($keyword);
                break;
            default:
                $result = $this->__suggestShipping($keyword, $ignoreIds);
                break;
        }

        VSJson::response($result);
    }

    public function postDeleteTierPrice()
    {
        $id     = $this->request->post('id');
        $result = array('status' => true);
        try {
            $modelTierPrice = VSModel::load($this->model, 'TierPrice/');
            $modelTierPrice->deleteItem($id);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function index()
    {
        $filters    = $this->request->get();

        try {
            if (!empty($filters['sort'])) {
                $filters['sort'] = array($filters['sort'] => empty($filters['order']) ? 'asc' : $filters['order']);
            }

            $shippings = $this->model->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $shippings = array();
        }

        $this->view->render('Shipping/index', array(
            'shippings'   => $shippings,
            'paging'     => $this->model->getPagingElements(),
        ));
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
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup');

        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeGroups = $attributeGroupModel->getByModule($this->request->vs(0));
        $this->view->addGlobal('attributeSets', $attributeGroups);

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $modelAttribute->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $modelAttribute->getTypes());
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    /**
     * Add a Shipping form.
     */
    public function add()
    {
        /**
         * Shipping is a virtual product
         */
        $this->view->addNav($this->lang->t('shipping_create_title', 'Tạo phí ship mới'));

        // Load areas
        $modelLocation = VSModel::load('Location');
        $modelArea = VSModel::load($modelLocation, 'Area');
        $areas = $modelArea->getChildren();

        $this->view->render('Shipping/form', [
            'areas' => $areas
        ]);
    }

    private function __editInitAttribute($shipping = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($modelAttribute, 'AttributeItem');

        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($shipping)) {
            $attributeGroup->setObject($shipping);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $modelAttribute->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $modelAttribute->getTypes());
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($shipping));
            // ddd('go here');
            // $this->view->addGlobal('listAttributeItems', $attributeItemModel->getIdsByObject($this, $shipping->getId()));
            // $this->view->addGlobal('listAttributeItemValues', $attributeItemModel->getValuesByObject($this, $shipping->getId()));
            return;
        }

        // Group haven't been selected on adding action
        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = isset($data['attribute_group_select']) ? $data['attribute_group_select'] : 0;

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $modelAttribute->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $modelAttribute->getTypes());
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    public function edit()
    {
        $shipping = $this->_checkRequestId();

        // $this->__editInitAttribute($shipping);

        // Load areas
        $modelLocation = VSModel::load('Location');
        $modelArea = VSModel::load($modelLocation, 'Area');
        $areas = $modelArea->getChildren();

        $this->view->addNav($this->lang->t('shipping_create_title', 'Tạo Sản phẩm mới'));

        $vars = array(
            'areas'      => $areas,
            'shipping'         => $shipping
        );

        $this->view->render('Shipping/form', $vars);
    }

    /**
     * Check duplicated sku action.
     */
    public function checkSku()
    {
        $message = 'true';
        if (VSSetting::s('shipping_check_duplicate_sku', 0)) {
            $shippingId  = $this->request->vs(2);
            $shippingSKU = $this->request->get('sku');

            $result = $this->model->hasSKU($shippingSKU, $shippingId);
            if ($result === true) {
                $message = $this->lang->t('shipping_duplicated_sku', 'Mã sản phẩm bị trùng lặp');
            }

        }

        VSJson::response($message);
    }

    public function postQuickSave()
    {
        $result = array('status' => true, 'message' => '');

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        if ($rootCategory->size() > 100) {
            $categories = $this->modelCategory->getChildren($rootCategory->getId());
        } else {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        $this->validate->filterRules(array(
            'title'            => 'sanitize_string',
            'sku'              => 'sanitize_string',
            'slug'             => 'sanitize_string',
            'title_tag'        => 'sanitize_string',
            'meta_keyword'     => 'sanitize_string',
            'meta_description' => 'sanitize_string',
            'status'           => 'sanitize_numbers',
        ));

        $valid = array(
            'title' => 'required',
            'sku'   => 'required',
        );

        if (VSSetting::s(VSRequest::vs(0) . '_use_slug', 1)) {
            $valid['slug'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        if (VSSetting::s('shipping_check_duplicate_sku', 0)
            && $this->model->hasSKU($this->request->post('sku'))) {
            $errors['sku'] = $this->lang->t('shipping_duplicated_sku', 'Mã sản phẩm bị trùng lặp');
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $shippingId = $this->model->add($data);
                $this->model->end();

                VSAlert::setSuccess($this->lang->t('shipping_add_success', 'Thêm Sản phẩm mới thành công!'));

                $data['id']        = $shippingId;
                $result['shipping'] = $data;
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $result['status']  = false;
            $result['message'] = VSString::implode('<br />', $errors);
        }

        VSJson::response($result);
    }

    public function postSave()
    {
        $shipping   = $this->_checkRequestId();
        $shippingId = 0;
        if ($shipping instanceof VSShippingEntity) {
            $shippingId = $shipping->getId();
        }
ddd($shipping);
        $this->validate->filterRules(array(
            'title'            => 'sanitize_string',
            'sku'              => 'sanitize_string',
            'status'           => 'sanitize_numbers',
        ));

        $valid = array(
            'title' => 'required',
            'sku'   => 'required',
        );

        // Hijack auto random slug
        VSSetting::s(VSRequest::vs(0) . '_use_slug', 0);

        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        if (VSSetting::s('shipping_check_duplicate_sku', 0) && $this->model->hasSKU($data['sku'], $shippingId)) {
            $errors['sku'] = $this->lang->t('shipping_duplicated_sku', 'Mã ship đã tồn tại, vui lòng nhập lại mã khác');
        }

        if (empty($errors)) {
            try {
                // Get back some lost data after validated
                $data['tier_quantities'] = $this->request->post('tier_quantities');
                $data['tier_prices']     = $this->request->post('tier_prices');

                // Converting date
                $data['new_from']     = empty($data['new_from']) ? '0000-00-00' : VSDateTime::parseInputDate($data['new_from']);
                $data['new_to']       = empty($data['new_to']) ? '0000-00-00' : VSDateTime::parseInputDate($data['new_to']);
                $data['special_from'] = empty($data['special_from']) ? '0000-00-00 00:00:00' : VSDateTime::parseInputDate($data['special_from']);
                $data['special_to']   = empty($data['special_to']) ? '0000-00-00 00:00:00' : VSDateTime::parseInputDate($data['special_to']);

                $this->model->start();
                if (false !== $shipping) {
                    $updatedShipping = $this->model->edit($shippingId, $data);
                    // Set real path of Shipping
                    $realPath = $this->request->vs(0) . '/detail/' . $shipping->getId();
                    // Deleting cache
                    VSCache::delete($realPath);
                    // Get public URL
                    $publicURL = VSPath::getAlias($realPath, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('shipping_edit_success', 'Phí ship <b>%s (#%d)</b> được cập nhật thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $shipping->getTitle(), $shipping->getId(), $publicURL
                    ));

                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($shipping, $updatedShipping);
                    }
                } else {
                    $shippingId = $this->model->add($data);
                    $shipping   = $this->model->getItem($shippingId);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('shipping_add_success', 'Thêm phí ship mới <b>%s (#%d)</b> thành công!'),
                        $shipping->getTitle(), $shipping->getId()
                    ));
                }

                $this->model->end();
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            if ($shipping) {
                $this->view->addNav($this->lang->t('shipping_edit_title', 'Cập nhật sản phẩm'));
            } else {
                $this->view->addNav($this->lang->t('shipping_create_title', 'Tạo sản phẩm mới'));
            }

            VSAlert::setError($errors);
            $this->view->render('Shipping/form', array(
                'shipping'      => $this->model->parseInput($this->request->post()),
            ));
            return;
        }

        if (VSRequest::get('back')) {
            VSRedirect::to(VSRequest::get('back') . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        }

        // Identify submit routing
        $submitType = $this->request->post('submit');
        $path       = '';

        VSRedirect::to(VSRequest::vs(0) . $path . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));

        VSRedirect::to(VSRequest::vs(0) . '&' . $paramsString);
    }

    /**
     * apply for ajax call
     * @return json array of Shippings include id, title and image
     */
    public function searchByTitle()
    {
        $kw   = $this->request->get('kw');
        $data = array();

        try {
            $listShippings = $this->model->searchAdvanced($kw, '', '', true);
        } catch (VSException $e) {
            $data['error'] = $e->message();
        }

        if (isset($listShippings['list']) && !empty($listShippings['list'])) {
            VSFileHandler::requestFeatured('shipping', VSArray::keys($listShippings['list']));
            $fileHandler = VSFileHandler::load();

            foreach ($listShippings['list'] as $k => $v) {
                $tmp = array(
                    'id'    => $v->getId(),
                    'title' => $v->getTitle(),
                );

                if (!empty($fileHandler->getFeatured($v))) {
                    $tmp['image'] = $fileHandler->getFeatured($v)->getThumbURL(60, 60);
                }

                $data[] = $tmp;
            }
        }

        VSJson::response($data);
    }
}
