<?php
/**
 * Class VSBusinessBackendController
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 1.0
 */

class VSBusinessBackendController extends VSControllerBackend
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

        $this->model         = VSModel::load($this);
        $this->modelCategory = VSModel::load('Category');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Doanh nghiệp/chi nhánh/văn phòng'), $link);
    }

    /**
     * Delete a related article from an object.
     */
    public function postDeleteRelated()
    {
        VSJson::process(function () {
            $objectId   = $this->request->post('object_id');
            $objectType = $this->request->post('object_type');
            $relatedId  = $this->request->post('business_id');

            $result = ['status' => true, 'message' => ''];

            $this->model->start();
            $this->model->deleteRelated($objectType, $objectId, [$relatedId]);
            $this->model->end();
            // $response['message'] = $this->lang->t('article_delete_related_success', 'Xoá bài viết liên quan thành công!');
        });
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        $itemIds = $this->request->post('chkId');
        $items   = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if (empty($customTemplate)) {
            $template = 'Business/list.businesses';
        } else {
            $template = $customTemplate;
        }

        VSFileHandler::requestFeatured('Business', VSArray::keys($items));

        $this->view->render($template, array(
            'items' => $items,
            'ajax'  => true,
        ));
    }

    /**
     * Listing articles action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_business_ids');
        $filters['paging']     = true;

        try {
            $businesses = $this->model->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Business', VSArray::keys($businesses));

        $this->view->render('Business/list.select', array(
            'businesses'  => $businesses,
            'containerId' => $containerId,
            'filters'     => $filters,
        ));
    }

    /**
     * Edit action.
     */
    public function edit()
    {
        $business   = $this->_checkRequestId();
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $serviceModel = VSModel::load($this->model, 'Service');
        $services = $serviceModel->getAll(['type' => 1,'status' => 1]);
        $products = $serviceModel->getAll(['type' => 2,'status' => 1]);
        $this->view->render('Business/form', array(
            'business'   => $business,
            'categories' => $categories,
            'services' => $services,
            'products' => $products,
        ));
    }

    /**
     * Add action.
     */
    public function add()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $serviceModel = VSModel::load($this->model, 'Service');
        $services = $serviceModel->getAll(['type' => 1,'status' => 1]);
        $products = $serviceModel->getAll(['type' => 2,'status' => 1]);
        $this->view->render('Business/form', array(
            'categories' => $categories,
            'services' => $services,
            'products' => $products,
        ));
    }

    /**
     * Saving business information.
     */
    public function postSave()
    {
        $business   = $this->_checkRequestId();
        $businessId = 0;
        if ($business instanceof VSEntity) {
            $businessId = $business->getId();
        }

        $data = $this->request->post();
        $this->validate->filterRules(array(
            'name'         => 'sanitize_string',
            'short_name'   => 'sanitize_string',
            'english_name' => 'sanitize_string',
            'address'      => 'sanitize_string',
            'email'        => 'trim|sanitize_email',
            'status'       => 'sanitize_numbers',
        ));

        // Required validate
        $valid = ['name' => 'required'];
        // If email input
        if (!empty($data['email'])) {
            $valid['email'] = 'valid_email';
        }

        // Validate
        $data = $this->validate->run($data, $valid, false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();
                if ($business) {
                    $this->model->edit($businessId, $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('business_edit_success', 'Sửa doanh nghiệp <b>%s (#%d)</b> thành công!'),
                        $business->getName(), $business->getId()
                    ));
                } else {
                    $businessId = $this->model->add($data);
                    $business   = $this->model->getItem($businessId);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('business_add_success', 'Thêm doanh nghiệp mới <b>%s (#%d)</b> thành công!'),
                        $business->getName(), $business->getId()
                    ));
                }

                $this->model->end();

                VSRedirect::to('business');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        // Render form with errors
        if (!empty($errors)) {
            if ($business) {
                $this->view->addNav($this->lang->t('business_edit_title', 'Cập nhật doanh nghiệp'));
            } else {
                $this->view->addNav($this->lang->t('business_create_title', 'Tạo doanh nghiệp mới'));
            }

            VSAlert::setError($errors);
            $this->view->render('Business/form', array(
                'items'    => $this->model->getAll(),
                'business' => $this->model->parseInput($this->request->post()),
            ));

            return;
        }
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $title = VSRequest::get('title');

        try {

            $list = $this->model->getAll([
                'paging' => true,
                'search' => $title,
            ]);

            $this->view->render('Business/index', [
                'items'        => $list,
                'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), ['page'])), 'vs=', 'return='),
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function address()
    {
        $addressModel = VSModel::load($this->model, 'Address');
        $items = $addressModel->getAll();
        $this->view->render('Business/address',['items' => $items]);
    }
    public function editAddress()
    {
        $addressModel = VSModel::load($this->model, 'Address');
        $address = $this->_checkRequestId($addressModel);
        $items = $addressModel->getAll();
        $this->view->render('Business/address',['items' => $items, 'address' => $address]);
    }
    public function postSaveAddress()
    {
        $data = $this->request->post();
        $addressModel = VSModel::load($this->model, 'Address');
        $addressModel->add($data);
        VSRedirect::to('business/address');
    }
    public function deleteAddress()
    {
        $addressModel = VSModel::load($this->model, 'Address');
        $this->delete($addressModel);
    }
    public function service()
    {
        $serviceModel = VSModel::load($this->model,'Service');
        $services = $serviceModel->getAll(['type' => 1]);
        $this->view->render('Business/service',['services' => $services, 'type'=>1]);
    }
    public function product()
    {
        $serviceModel = VSModel::load($this->model,'Service');
        $services = $serviceModel->getAll(['type' => 2]);
        $this->view->render('Business/service',['services' => $services, 'type'=>2]);
    }
    public function addService()
    {
        $this->view->render('Business/service.form',['type' => 1]);
    }
    public function addProduct()
    {
        $this->view->render('Business/service.form',['type' => 2]);
    }
    public function editService()
    {
        $serviceModel = VSModel::load($this->model, 'Service');
        $service = $this->_checkRequestId($serviceModel);
        if ($service->getType() == 2) {
            VSRedirect::to('business/editproduct/'. $service->getId());
        }
        $this->view->render('Business/service.form',['type' => 1, 'item' => $service]);
    }
    public function editProduct()
    {
        $serviceModel = VSModel::load($this->model, 'Service');
        $service = $this->_checkRequestId($serviceModel);
        $this->view->render('Business/service.form',['type' => 2, 'item'=>$service]);
    }
    public function postSaveService()
    {
        $serviceModel = VSModel::load($this->model, 'Service');
        $service = $this->_checkRequestId($serviceModel);
        $data = $this->request->post();
        if ($data['type'] == 1) {
            $typeText = 'service';
        }
        else{
            $typeText = 'product';
        }
        try {
            if ($service == false) {
                $serviceId = $serviceModel->add($data);
                $service   = $serviceModel->getItem($serviceId);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('business_add_service_success', 'Thêm dịch vụ mới <b>%s (#%d)</b> thành công!'),
                        $service->getName(), $service->getId()
                    ));
                
            }
            else {
                $serviceModel->edit($service->getId(), $data);
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('business_edit_service_success', 'Sửa dịch vụ  <b>%s (#%d)</b> thành công!'),
                    $service->getName(), $service->getId()
                ));
            }
            VSRedirect::to('business/' . $typeText);
        } catch (VSException $e) {
            $errors[] = $e->message();
        }
        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('Business/service.form', ['item' => $serviceModel->parseInput($this->request->post()), 'type'=>$data['type']]);
        }
    }
    public function deleteService()
    {
        $serviceModel = VSModel::load($this->model,'Service');
        $this->delete($serviceModel);
    }
    public function postRemoveObject()
    {
        VSJson::process(function() {
            $object     = $this->request->post('object');
            $businessId = $this->request->post('businessId');
            $objectId         = $this->request->post('objectId');

            $this->model->removeObject($object, $objectId, $businessId);
        });
    }

    public function postAddObject()
    {
        VSJson::process(function () {
            $object     = $this->request->post('object');
            $businessId = $this->request->post('businessId');
            $objectId         = $this->request->post('objectId');
            $this->model->addToObject($object, $objectId, [$businessId]);
        });
    }
    public function postImportService()
    {
        // Getting submit data
        $file = $this->request->files('import_file');
        $modelService = VSModel::load($this->model, 'Service');
        try {
            $excel = VSFileTypeSpreadsheet::read($file['tmp_name']);
            $excel->setActiveSheetIndex(0);
            $currentRow              = 0;
            $processedRow            = 0;
            foreach ($excel->getWorksheetIterator() as $worksheet) {
                foreach ($worksheet->getRowIterator() as $row) {
                    $currentRow++;
                    // Ignore first row
                    if ($currentRow === 1) {
                        continue;
                    }
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set
                    $currentCell = 1;
                    $rowData = [];
                    //$rowData['admin_id'] = $seller->getId();
                    foreach ($cellIterator as $cell) {
                        if ($currentCell == 1) {
                            $rowData['name'] = trim($cell->getCalculatedValue());
                        }
                        if ($currentCell == 2) {
                            $rowData['type'] = intval($cell->getCalculatedValue());
                        }
                        if ($currentCell == 3) {
                            $rowData['year'] = intval($cell->getCalculatedValue());
                        }
                        if ($currentCell == 4) {
                            $rowData['market'] = intval($cell->getCalculatedValue());
                        }
                        if ($currentCell == 5) {
                            $rowData['description'] = trim($cell->getCalculatedValue());
                        }
                        if ($currentCell == 6) {
                            $rowData['customer'] = trim($cell->getCalculatedValue());
                            break;
                        }
                        $currentCell++;
                        if ($currentCell > 6) {
                            break;
                        }
                    }

                    if (empty($rowData)) {
                        break;
                    }
                    $modelService->add($rowData);

                    $processedRow++;
                }
                // Just process first sheet
                break;
            }

            $msg = $this->lang->t('business_import_success', 'Cập nhật dữ liệu thành công');
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('business/service');
    }
    public function test()
    {
        $url = 'https://price-cmc-04.vndirect.com.vn/realtime/websocket';
        $t = VSRequest::doGet($url,[],['transport' => VSRequest::TRANSPORT_SOCKET]);
        ddd($t);
    }
}
