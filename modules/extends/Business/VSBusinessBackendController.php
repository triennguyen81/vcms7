<?php
/**
 * Class VSBusinessBackendController
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

        $this->model = VSModel::getInstance()->load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Doanh nghiệp/chi nhánh/văn phòng'), $link);
    }

    /**
     * Edit action.
     */
    public function edit() {
        $business   = $this->_checkRequestId();
        $this->view->render("Business/form",array('business'=>$business));
    }

    /**
     * Add action.
     */
    public function add() {
        $this->view->render("Business/form");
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
        if(!empty($data['email'])) $valid['email'] = 'valid_email';
        // If phone input
        if(!empty($data['phone'])) $valid['phone'] = 'phone_number';
        // Validate
        $data = $this->validate->run($data, $valid, false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($business) {
                    $this->model->edit($businessId, $data);
                    VSAlert::setSuccess($this->lang->t('business_edit_success', "Sửa doanh nghiệp thành công!"));
                } else {
                    $businessId = $this->model->add($data);
                    VSAlert::setSuccess($this->lang->t('business_add_success', "Thêm doanh nghiệp mới thành công!"));
                }

                VSRedirect::to("business");
            } catch (VSException $e) {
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
                'items' => $this->model->getAll(),
                'business'    => $this->model->parseEntity($this->request->post(),"businesses")
            ));

            return;
        }
    }
}
