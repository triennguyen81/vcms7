<?php
/**
 * Class VSHospitalBackendController
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

class VSHospitalBackendController extends VSControllerBackend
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
        $this->modelCategory = VSModel::load('Category');
        $this->modelService  = VSModel::load($this->model, 'Service');
        $this->modelDoctor   = VSModel::load($this->model, 'Doctor');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_service_header', 'Quản lý dịch vụ'), $link);
    }

    public function postBookingReply()
    {
        VSJson::process(function () {
            $data = $this->request->post();

            if(empty(trim($data['content']))) {
                throw new VSException('Nội dung không được để trống', 'hospital_booking_reply_content_empty');
            }

            $booking = VSModel::load($this->model, 'Booking')->getItem($data['booking_id']);
            // If title is empty set to default
            $title = $data['title'];
            if (empty($data['title'])) {
                $title = $this->lang->t('hospital_booking_reply_default_title',
                    '[' . VSSetting::s('global_website_name', 'Viet Solution') . '] Phản hồi thông tin đặt lịch khám #' .
                    $booking->getId()
                );
            }

            // Send notification to admin email
            $mail = VSMail::getInstance();
            $mail->addReplyTo($data['from']);
            $mail->addTo($booking->getEmail(), $booking->getName());
            $ccs = explode(';', $data['cc']);
            foreach($ccs as $cc) {
                $mail->addCc($cc);
            }

            // Just for developer debug
            if(DEBUG) {
                $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
                $toDevName = VSSetting::s('email_dev_name', 'VS System Adminstrator');
                $mail->addCc($toDevEmail, $toDevName);
            }

            $mail->setSubject($title);
            $mail->setMessage($data['content']);

            $mail->send();

            $result['message'] = $this->lang->t('hospital_booking_reply_success', 'Email phản hồi đã được gửi thành công!');

            return $result;
        });
    }

    public function viewBooking()
    {
        $bookingId = $this->request->vs(2);

        try {
            $booking = VSModel::load($this->model, 'Booking')->getItem($bookingId);
            $this->view->render('Hospital/booking.view', [
                'booking' => $booking,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('hospital/booking');
        }
    }

    public function deleteBooking()
    {
        $bookingId = $this->request->vs(2);
        $this->delete(VSModel::load($this->model, 'Booking'));
    }

    public function booking()
    {
        $modelBooking = VSModel::load($this->model, 'Booking');
        $bookings     = $modelBooking->getAll([
            'paging' => true,
        ]);

        $this->view->render('Hospital/booking.list', [
            'bookings' => $bookings,
        ]);
    }

    public function postSaveDoctor()
    {
        $doctor = $this->_checkRequestId($this->modelDoctor);

        $data = $this->validate->run($this->request->post(), [
            'first_name' => 'required',
            'slug'       => 'required',
        ], false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->modelDoctor->start();
                if (false === $doctor) {
                    $doctor = $this->modelDoctor->add($data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('hospital_doctor_add_success', 'Thêm thông tin bác sĩ <b>%s</b> (#%d) thành công!'),
                        $doctor->fullname(), $doctor->getId()
                    ));
                } else {
                    $doctor = $this->modelDoctor->edit($doctor->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('hospital_doctor_edit_success', 'Chỉnh sửa thông tin bác sĩ <b>%s</b> (#%d) thành công!'),
                        $doctor->fullname(), $doctor->getId()
                    ));
                }
                $this->modelDoctor->end();

                VSRedirect::to('hospital/doctor');
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }

        VSAlert::setError($errors);
        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        $categories   = $this->modelCategory->getChildren($rootCategory->getId());

        $this->view->render('Hospital/doctor.form', [
            'doctor'     => $this->modelDoctor->parseInput($this->request->post()),
            'categories' => $categories,
        ]);
    }

    public function editDoctor()
    {
        $doctor = $this->_checkRequestId($this->modelDoctor);

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        $categories   = $this->modelCategory->getChildren($rootCategory->getId());
        // ddd($categories);
        $this->view->render('Hospital/doctor.form', [
            'doctor'     => $doctor,
            'categories' => $categories,
        ]);
    }

    public function createDoctor()
    {
        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        $categories   = $this->modelCategory->getChildren($rootCategory->getId());
        // ddd($categories);
        $this->view->render('Hospital/doctor.form', [
            'categories' => $categories,
        ]);
    }

    public function doctor()
    {
        // Permission checking
        $admin = VSAdmin::getAuthenticated();
        if (!$admin->hasPermission(VSRequest::vs(0) . '/doctor/all')) {
            VSRedirect::to('permission/denied');
        }

        $filters = [
            // 'author'   => $this->request->get('author'),
            'sort'     => [
                $this->request->get('sort') => $this->request->get('order'),
            ],
            'category' => $this->request->get('category'),
            'paging'   => true,
        ];

        if (VSRequest::get('status') != '') {
            $filters['status'] = intval(VSRequest::get('status'));
        }

        $list = $this->modelDoctor->getAll($filters);

        // $authorIds = [];
        // foreach ($list as $article) {
        //     $authorIds[] = intval($article->getAuthorId());
        // }
        // $authorIds  = array_unique($authorIds);
        // $modelAdmin = VSModel::load('Admin');
        // $authors    = $modelAdmin->getAdmins($authorIds);
        // $users      = $modelAdmin->getAll(array(
        //     'active' => true,
        //     'paging' => false,
        // ));

        VSFileHandler::requestFeatured('Hospital_doctor', VSArray::keys($list));

        $this->view->make([
            'list'         => $list,
            // 'authors'      => $authors,
            // 'users'        => $users,
            'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), array('page'))), 'vs=', 'return='),
        ]);
    }

    public function editService()
    {
        $article = $this->_checkRequestId($this->modelService);

        try {
            // Permission checking
            $admin = VSAdmin::getAuthenticated();
            if (!$admin->hasPermission(VSRequest::vs(0) . '/editAll') && $admin->getId() != $article->getAuthorId()) {
                VSRedirect::to('permission/denied');
            }

            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $arrData = array(
                'categories' => $categories,
                'article'    => $article,
            );

            if (!empty(VSRequest::get('return'))) {
                $arrData['paramsReturn'] = VSURL::serialize(VSArray::removeKeys($this->request->get(), array('vs', 'page')));
            }

            if (VSSetting::s('seo_enable_hreflang', 0)) {
                $modelSEO             = VSModel::load('Seo');
                $arrData['hreflangs'] = $modelSEO->getHrefLang($article);
            }

            VSFileHandler::request('Article', $article->getId());
            VSFileHandler::requestFeatured('Product', VSArray::keys($article->products()));

            $this->view->render('Hospital/service.form', $arrData);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    /**
     * Save article (add & edit).
     */
    public function postSaveService()
    {
        $article = $this->_checkRequestId($this->modelService);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'slug'  => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->modelService->start();

                $language     = $this->lang->getContentLanguage();
                $languageCode = '';
                if (!$language->isDefault()) {
                    $languageCode = $language->getCode() . '/';
                }

                if (false !== $article) {
                    // Assign for later use
                    $articleId      = $article->getId();
                    $updatedArticle = $this->modelService->edit($articleId, $data);
                    // Set real path of article
                    $realPath = $this->request->vs(0) . '/detail/' . $articleId;
                    // Deleting cache
                    VSCache::delete($realPath);
                    // Get public URL
                    $publicURL = $languageCode . VSPath::getAlias($realPath, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('article_edit_success', 'Bài viết <b>%s (#%d)</b> được cập nhật thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $article->getTitle(), $articleId, $publicURL
                    ));

                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($article, $updatedArticle);
                    }
                } else {
                    $articleId = $this->modelService->add($data);

                    $publicURL = $languageCode . VSPath::getAlias($this->request->vs(0) . '/detail/' . $articleId, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('article_add_success', 'Thêm bài viết mới <b>%s (#%d)</b> thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $data['title'], $articleId, $publicURL
                    ));

                    // Add article path
                    if (VSSetting::s('path_auto_add', 1)) {
                        $article = $this->modelService->getItem($articleId);

                        $modelPath = VSModel::load('Path');
                        $modelPath->addPath($article);
                    }
                }

                // Add & edit both adding new hreflangs if specified
                if (VSSetting::s('seo_enable_hreflang', 0)) {
                    $modelSEO = VSModel::load('Seo');
                    $modelSEO->addHrefLang('Article', $articleId, $data);
                }

                $this->modelService->end();

                if (!empty(VSRequest::get('return'))) {
                    VSRedirect::to(VSURL::base() . VSString::replace(VSURL::serialize(VSArray::removeKeys(VSRequest::get(), array('vs'))), 'return=', ''));
                }

                VSRedirect::to(VSRequest::vs(0) . '/service' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $this->modelService->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            VSFileHandler::request('Article', $this->request->post('id'));
            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $this->view->render('Hospital/service.form', array(
                'article'    => $this->modelService->parseInput($this->request->post()),
                'categories' => $categories,
            ));
        }
    }

    public function createService()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));

        $this->view->render('Hospital/service.form', [
            'categories' => $categories,
        ]);
    }

    public function service()
    {
        // Permission checking
        $admin = VSAdmin::getAuthenticated();
        if (!$admin->hasPermission(VSRequest::vs(0) . '/all')) {
            VSRedirect::to('permission/denied');
        }

        $filters = [
            'author'   => $this->request->get('author'),
            'sort'     => [
                $this->request->get('sort') => $this->request->get('order'),
            ],
            'category' => $this->request->get('category'),
            'paging'   => true,
        ];

        if (VSRequest::get('status') != '') {
            $filters['status'] = intval(VSRequest::get('status'));
        }

        $list = $this->modelService->getAll($filters);

        $authorIds = [];
        foreach ($list as $article) {
            $authorIds[] = intval($article->getAuthorId());
        }
        $authorIds  = array_unique($authorIds);
        $modelAdmin = VSModel::load('Admin');
        $authors    = $modelAdmin->getAdmins($authorIds);
        $users      = $modelAdmin->getAll(array(
            'active' => true,
            'paging' => false,
        ));

        VSFileHandler::requestFeatured('Article', VSArray::keys($list));

        $this->view->make([
            'list'         => $list,
            'authors'      => $authors,
            'users'        => $users,
            'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), array('page'))), 'vs=', 'return='),
        ]);
    }
}
