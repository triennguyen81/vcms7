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

    public function postUpdateBookingStatus() {
        VSJson::process(function() {
            $bookingId = $this->request->post('booking_id');
            $status = $this->request->post('status');

            $modelBooking = VSModel::load($this->model, 'Booking');
            $modelBooking->edit($bookingId, [
                'status' => $status
            ]);
        });
    }

    public function getPatientDataByUserId()
    {
        VSJson::process(function () {
            $userId       = $this->request->get('user_id');
            $modelPatient = VSModel::load($this->model, 'Patient');
            $patient      = $modelPatient->getByUserId($userId);

            $result['patient'] = $patient->toArray();

            return $result;
        });
    }

    public function suggestPatient()
    {
        $keyword   = trim($this->request->get('keyword'));
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $modelPatient = VSModel::load($this->model, 'Patient');
        $patients     = $modelPatient->suggest($keyword, $ignoreIds);

        $result = [];
        foreach ($patients as $userId => $patient) {
            $a['id']   = $userId;
            $a['text'] = $patient->user()->name();
            $result[]  = $a;
        }

        // if (empty($result)) {
        //     if ($this->model->countByKeyword($keyword) > 0) {
        //         $result[] = array('hasSelected' => true);
        //     }
        // }

        VSJson::response($result);
    }

    public function postSaveExamReport()
    {
        $modelUser       = VSModel::load('User');
        $modelPatient    = VSModel::load($this->model, 'Patient');
        $modelExamReport = VSModel::load($this->model, 'ExamReport');
        $examReport      = $this->_checkRequestId($modelExamReport);

        $data = $this->validate->run($this->request->post(), [
            'title'         => 'required',
            'date'          => 'required',
            'patient_code'  => 'required',
            'patient_email' => 'required|valid_email',
        ]);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                // Checking if there is patient exist
                $isCreatedNewUser    = false;
                $isCreatedNewPatient = false;
                $patient             = $modelPatient->getByCode($data['patient_code']);
                // New patient
                if (null === $patient) {
                    $dataPatient['code'] = $data['patient_code'];
                    // Checking if there is user registered with input email
                    $user = $modelUser->getByEmail($data['patient_email']);
                    if (null === $user) {
                        // Creating new user
                        $modelUser->start();
                        $randomPassword = VSString::random(6);
                        $userId         = $modelUser->add([
                            'first_name' => $data['patient_code'],
                            'email'      => $data['patient_email'],
                            'password'   => VSPassword::hash($randomPassword),
                        ]);
                        $modelUser->end();

                        $isCreatedNewUser = true;
                        $user             = $modelUser->getItem($userId);
                        $user->setRawPassword($randomPassword);
                        VSAlert::setInfo(VSString::format(
                            $this->lang->t('hospital_exam_report_new_user_created', 'Tài khoản người dùng <b>%s</b> được khởi tạo trên hệ thống với email <b>%s</b>'),
                            $user->name(), $user->getEmail()
                        ));
                    }

                    // Checking if patient exist by user
                    $patient = $modelPatient->getByUser($user);
                    if (null === $patient) {
                        $modelPatient->start();
                        $patientId = $modelPatient->add([
                            'user_id' => $user->getId(),
                            'code'    => $data['patient_code'],
                        ]);
                        $modelPatient->start();

                        $isCreatedNewPatient = true;
                        $patient             = $modelPatient->getItem($patientId);
                        VSAlert::setInfo(VSString::format(
                            $this->lang->t('hospital_exam_report_new_patient_created', 'Thông tin bệnh nhân với mã <b>%s</b> được khởi tạo mới trên hệ thống'),
                            $patient->getCode()
                        ));
                    } elseif ($patient->getCode() != $data['patient_code']) {
                        VSAlert::setInfo(VSString::format(
                            $this->lang->t('hospital_exam_report_patient_info', 'Bệnh nhân có tài khoản email <b>%s</b> hiện đang có mã bệnh nhân là <b>%s</b>'),
                            $user->getEmail(), $patient->getCode()
                        ));
                        throw new VSException(
                            'Mã bệnh nhân <b>%s</b> mà bạn nhập không trùng khớp với tài khoản có email <b>%s</b>',
                            'hospital_exam_report_new_patient_wrong_code', $data['patient_code'], $user->getEmail()
                        );
                    }
                }

                $data['patient_id'] = $patient->getId();
                $data['date']       = VSDateTime::createFromFormat('d/m/Y', $data['date'])
                    ->format(VSDateTime::DB_DATE);

                $modelExamReport->start();
                if (false === $examReport) {
                    $examReportId = $modelExamReport->add($data);
                    $examReport   = $modelExamReport->getItem($examReportId);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('hospital_exam_add_success', 'Kết quả xét nghiệm <b>%s</b> cho bệnh nhân với mã <b>%s</b> được thêm thành công'),
                        $examReport->getTitle(), $examReport->getPatientCode()
                    ));

                    $mail = VSMail::getInstance();
                    $mail->addTo($user->getEmail(), $user->name());
                    $mail->setSubject(
                        '[' . VSSetting::s('global_website_name', 'Viet Solution') . '] ' .
                        $this->lang->t('hospital_exam_report_email_title', 'Kết quả xét nghiệm')
                    );

                    $mail->setMessage($this->view->render('Hospital/exam.report.notify.email', [
                        'user'    => $user,
                        'patient' => $patient,
                        'report'  => $examReport,
                    ], false));
                    $mail->send();
                } else {
                    $modelExamReport->edit($examReport->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('hospital_exam_edit_success', 'Kết quả xét nghiệm <b>%s</b> cho bệnh nhân với mã <b>%s</b> được cập nhật thành công'),
                        $examReport->getTitle(), $examReport->getPatientCode()
                    ));
                }
                $modelExamReport->end();

                VSRedirect::to('hospital/examreport');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('Hospital/exam.report.form', [
            'user'    => $modelUser->parseInput([
                'email' => $data['patient_email']
            ]),
            'patient' => $modelPatient->parseInput([
                'code' => $data['patient_code']
            ]),
            'report'  => $modelExamReport->parseInput($this->request->post()),
        ]);
    }

    public function createExamReport()
    {
        $this->view->render('Hospital/exam.report.form');
    }

    public function editExamReport()
    {
        $examReport = $this->_checkRequestId(VSModel::load($this->model, 'ExamReport'));

        $this->view->render('Hospital/exam.report.form', [
            'user' => $examReport->patient()->user(),
            'patient' => $examReport->patient(),
            'report' => $examReport
        ]);
    }

    public function deleteExamReport()
    {
        $this->delete(VSModel::load($this->model, 'ExamReport'));
    }

    public function examReport()
    {
        $modelExamReport = VSModel::load($this->model, 'ExamReport');
        $reports         = $modelExamReport->getAll([
            'paging' => true,
        ]);

        $this->view->render('Hospital/exam.reports', [
            'reports' => $reports,
        ]);
    }

    public function postBookingReply()
    {
        VSJson::process(function () {
            $data = $this->request->post();

            if (empty(trim($data['content']))) {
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
            foreach ($ccs as $cc) {
                $mail->addCc($cc);
            }

            // Just for developer debug
            if (DEBUG) {
                $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
                $toDevName  = VSSetting::s('email_dev_name', 'VS System Adminstrator');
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
        $this->model->setPaging($this->modelDoctor->getPaging());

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
