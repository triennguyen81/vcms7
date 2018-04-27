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

            $result = array('status' => true, 'message' => '');

            $this->model->start();
            $this->model->deleteRelated($objectType, $objectId, array($relatedId));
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

        $this->view->render('Business/form', array(
            'business'   => $business,
            'categories' => $categories,
        ));
    }

    /**
     * Add action.
     */
    public function add()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));

        $this->view->render('Business/form', array(
            'categories' => $categories,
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
        $valid = array('name' => 'required');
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
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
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
                'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), array('page'))), 'vs=', 'return='),
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
}
