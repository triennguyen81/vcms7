<?php
/**
 * Class VSHospitalPublicController
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

require_once __DIR__ . DS . 'Type' . DS . 'autoload' . PHP_EXT;

class VSHospitalPublicController extends VSControllerPublic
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

        // Load attribute model
        if (VSModule::checkInstall('Attribute')
            && (VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)
                || VSSetting::s(VSRequest::vs(0) . '_category_allow_select_attribute', 0))) {
            $this->modelAttribute = VSModel::load('Attribute');
        }

        // Module breadcrumb
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    public function downloadExamReport()
    {
        $examReportId = $this->request->vs(2);

        try {
            $modelUser = VSModel::load('User');
            $user      = $modelUser->getLoggedIn();
            if (null === $user) {
                VSAlert::setError($this->lang->t('hospital_view_exam_report_require_login', 'Bạn phải đăng nhập để xem kết quả xét nghiệm'));
                VSSession::set('login_return', 'hospital/examreports');
                VSRedirect::to('user/login');
            }

            $modelExamReport = VSModel::load($this->model, 'ExamReport');
            $examReport      = $modelExamReport->getItem($examReportId);
            if ($examReport->patient()->getUserId() != $user->getId()) {
                throw new VSException(
                    'Bạn đang tải file không được phép truy cập đối với tài khoản của mình',
                    'hospital_exam_report_download_wrong_user'
                );
            }

            // Preparing path
            $cachePath = 'examreports' . DS . $examReport->date()->format('Y' . DS . 'm');
            VSZip::createFolders($cachePath);
            // Preparing file name
            $zipFileName = VSString::slugify(
                $examReport->patient()->getCode() . ' ' .
                $examReport->getTitle() . ' ' . $examReport->getDate()
            ) . '.zip';

            $zipCacheFilePath = $cachePath . DS . $zipFileName;

            // Gathering report files
            $modelFile = VSModel::load('File');
            $dataFiles = $modelFile->loadData('hospital_exam_report', $examReport->getId(), 'document');

            $files = [];
            foreach ($dataFiles as $dataFile) {
                $files[] = $dataFile->getURL();
            }

            $downloadPath = VSZip::compress($zipCacheFilePath, $files, true);
            VSFile::download($downloadPath);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Hospital/exam.report.download.error');
        }
    }

    public function examReports()
    {
        $examReports = [];
        $patient     = null;
        try {
            if (!VSModule::publicCheck('User')) {
                throw new VSException(__METHOD__ . ' - User module has not been installed or active for public');
            }

            $modelUser = VSModel::load('User');
            $user      = $modelUser->getLoggedIn();
            if (null === $user) {
                VSAlert::setError($this->lang->t('hospital_view_exam_report_require_login', 'Bạn phải đăng nhập để xem kết quả xét nghiệm'));
                VSSession::set('login_return', 'hospital/examreports');
                VSRedirect::to('user/login');
            }

            $modelPatient = VSModel::load($this->model, 'Patient');
            $patient      = $modelPatient->getByUser($user);

            $modalExamReport = VSModel::load($this->model, 'ExamReport');
            $examReports     = $modalExamReport->getByPatient($patient, [
                'paging' => true,
            ]);
            if (empty($patient)) {
                $patient['user'] = $user;
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('Hospital/exam.reports', [
            'patient'     => $patient,
            'examReports' => $examReports,
        ]);
    }

    public function bookingSuccess()
    {
        $bookingId = VSSession::get(VSHospital::SESSION_KEY.'booked_id');

        $booking = null;
        try {
            $modelBooking = VSModel::load($this->model, 'Booking');
            $booking      = $modelBooking->getItem($bookingId);
        } catch (VSException $e) {
            VSAlert::setError($this->lang->t('hospital_booking_no_booking', 'Thông tin đặt lịch không tồn tại'));
        }

        $this->view->render('Hospital/booking.success', [
            'booking' => $booking,
        ]);
    }

    public function postBooking()
    {
        $postData = $this->request->post();
        $valids   = [
            'first_name' => 'required',
            'birthday'   => 'required',
            'gender'     => 'required',
            'phone'      => 'required',
            'email'      => 'required|valid_email',
            'time'       => 'required',
            'auth_code'  => 'required',
        ];

        if (VSSetting::s('hospital_booking_require_lastname', 0)) {
            $valid['last_name'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valids);

        $errors = $this->validate->getErrors($this);

        try {
            $date        = VSDateTime::createFromFormat('d/m/Y', $this->request->post('time'));
            $currentTime = VSDateTime::create();
            if ($date->isEarlier($currentTime)) {
                $errors[] = $this->lang->t('hospital_booking_time_earlier', 'Ngày đặt lịch sớm hơn hiện tại');
            }
        } catch (InvalidArgumentException $e) {
            $errors[] = $this->lang->t('hospital_invalid_date', 'Định dạng ngày không đúng');
        }

        $modelAuth    = VSModel::load($this->model, 'Auth');
        $modelBooking = VSModel::load($this->model, 'Booking');

        if (empty($errors)) {
            try {
                // First authenticate code
                $modelAuth->validate($data['email'], $data['auth_code']);

                $modelUser = VSModel::load('User');
                $user      = $modelUser->getLoggedIn();
                if (null !== $user) {
                    $data['user_id'] = $user->getId();
                }

                // Convert datetime
                $data['birthday'] = VSDateTime::createFromFormat('d/m/Y', $data['birthday'])
                    ->format(VSDateTime::DB_DATE);
                $data['time'] = $date->format(VSDateTime::DB_DATETIME);

                $modelBooking->start();
                $data['status'] = VSBookingStatus::NOT_VIEWED;
                $bookingId      = $modelBooking->add($data);
                $modelBooking->end();

                if (VSSetting::s('hospital_booking_notify_admin_by_email', 1)) {
                    $this->_notifyAdmin($bookingId);
                }

                // Store booking id to session
                VSSession::set(VSHospital::SESSION_KEY.'booked_id', $bookingId);
                VSAlert::setSuccess($this->lang->t('hospital_booking_success', 'Đặt lịch khám thành công'));
                VSRedirect::to('hospital/bookingsuccess');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('Hospital/booking.form', [
                'booking' => $modelBooking->parseInput($postData),
                'auth'    => $modelAuth->parseInput($postData),
            ]);
        }
    }

    public function _notifyAdmin($bookingId)
    {
        if (empty($bookingId)) {
            return;
        }

        $modelBooking = VSModel::load($this->model, 'Booking');
        $booking      = $modelBooking->getItem($bookingId);

        // Send notification to admin email
        $mail = VSMail::getInstance();
        // This for make custom sender for specific module
        if (!empty(VSSetting::s('hospital_booking_admin_email', ''))) {
            $toEmail = VSSetting::s('hospital_booking_admin_email', '');

            $toName = '';
            if (!empty(VSSetting::s('hospital_booking_admin_name', ''))) {
                $toName = VSSetting::s('hospital_booking_admin_name', '');
            }
        } else {
            $toEmail = VSSetting::s('email_admin_address', 'tech@vietsol.net');
            $toName  = VSSetting::s('email_admin_name', 'VS System Adminstrator');
        }

        $mail->addTo($toEmail, $toName);
        // Just for developer debug
        if (DEBUG) {
            $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
            $toDevName  = VSSetting::s('email_dev_name', 'VS System Adminstrator');
            $mail->addCc($toDevEmail, $toDevName);
        }

        $subject = $this->lang->t('hospital_booking_email_notify_subject', 'Đặt lịch khám từ website') . ' ' . VSSetting::s('global_website_name', 'Viet Solution');
        $mail->setSubject($subject);
        $mail->setMessage($this->view->render('Hospital/booking.email.notify.admin', [
            'booking' => $booking,
        ], false));

        return $mail->send();
    }

    public function postSendCode()
    {
        VSJson::process(function () {
            $data = $this->validate->run($this->request->post(), [
                'email' => 'required|valid_email',
            ]);

            $errors = $this->validate->getErrors($this);
            if (!empty($errors)) {
                throw new VSException(VSString::implode('<br />', $errors));
            }

            // Create authentication code
            $data['code'] = VSString::random(6);
            // Currently fixed type
            $data['type'] = VSHospitalAuthType::EMAIL;

            $modelAuth = VSModel::load($this->model, 'Auth');
            $modelAuth->start();
            $modelAuth->cleanExpire()->removeByEmail($data['email'])->add($data);
            $modelAuth->end();

            $mail = VSMail::getInstance();
            $mail->addTo($data['email']);
            $mail->setSubject(
                '[' . VSSetting::s('global_website_name', 'Viet Solution') . '] ' .
                $this->lang->t('hospital_auth_email_title', 'Xác thực thông tin')
            );

            $mail->setMessage($this->view->render('Hospital/booking.auth.email', $data, false));
            $mail->send();

            $result['code']    = $data['code'];
            $result['message'] = $this->lang->t('hospital_send_code_success', 'Email xác nhận mã code đã được gửi thành công!');

            return $result;
        });
    }

    public function doctorDetail()
    {
        $doctorId = $this->request->vs(2);

        try {
            $doctor = $this->modelDoctor->getItem($doctorId);
            VSFileHandler::requestFeatured('Hospital_doctor', [$doctor->getId()])
                ->request('Hospital_doctor', [$doctor->getId()]);

            $this->view->render('Hospital/doctor', [
                'doctor' => $doctor,
            ]);
        } catch (VSException $e) {
            $this->error404();
        }
    }

    public function doctorSearch()
    {
        $name = $this->request->get('name');

        $categories   = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $doctors = $this->modelDoctor->getAll([
            'name'   => $name,
            'paging' => true,
        ]);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->view->render('Hospital/doctors', [
            'categories' => $categories,
            'doctors'    => $doctors,
            'name'       => $name,
        ]);
    }

    public function postDoctorSearch()
    {
        $params = VSArray::removeEmpty($this->request->post());
        VSRedirect::to('hospital/doctorsearch?' . VSURL::serialize($params));
    }

    public function category()
    {
        $categoryId = intval($this->request->vs(2));
        $category   = $this->modelCategory->getItem($categoryId);

        // Load attribute for this category
        if (isset($this->modelAttribute) && VSSetting::s('hospital_category_allow_select_attribute', 0)) {
            $this->modelAttribute->loadByObjects([
                $category->getId() => $category,
            ]);
        }

        $subCategories = $this->modelCategory->getDescendants($category->getId());

        $services = [];
        if (!empty($subCategories)) {
            $limit    = VSSetting::s('hospital_category_service_public_limit', 10);
            $services = $this->modelService->loadByCategories($subCategories, $limit);
        } else {
            $services = $this->modelService->getByCategories([$category->getId()], [
                'object' => 'HospitalService',
            ]);
        }
        VSFileHandler::requestFeatured('Article', VSArray::keys($services));

        $doctors = $this->modelDoctor->getByCategory($category, [
            'load_category' => true,
        ]);
        VSFileHandler::requestFeatured('Hospital_doctor', VSArray::keys($doctors));

        $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');
        $this->view->addNav($category->getTitle(), $category->getItemSlug());

        $this->view->render('Hospital/category', [
            'category'      => $category,
            'subCategories' => $subCategories,
            'doctors'       => $doctors,
            'services'      => $services,
        ]);
    }

    public function doctorFilter()
    {
        $filters = $this->_buildFiltersFromUrl(2);

        $categories   = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $filters['paging'] = true;
        $doctors           = $this->modelDoctor->getAll($filters);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->view->render('Hospital/doctors', [
            'categories'  => $categories,
            'doctors'     => $doctors,
            'filterItems' => $filters,
        ]);
    }

    public function postDoctorFilter()
    {
        $data = $this->request->post();

        $filters = $this->_buildFiltersFromUrl(2);
        $filters = VSArray::add($filters, $data);
        $filters = VSArray::removeNull($filters, true);

        $filterPath = $this->_buildFilterPath($filters, [
            'sort', 'limit', 'paging',
        ]);

        VSRedirect::to('hospital/doctorfilter' . $filterPath);
    }

    public function doctors()
    {
        $categories   = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $doctors = $this->modelDoctor->getAll([
            'paging' => true,
        ]);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->model = $this->modelDoctor;

        $this->view->addNav($this->lang->t('hospital_nav_doctors', 'Danh sách bác sĩ'), 'hospital/doctors');

        $this->view->make([
            'categories' => $categories,
            'doctors'    => $doctors,
        ]);
    }

    public function serviceDetail()
    {
        $serviceId = $this->request->vs(2);

        try {
            $service = $this->modelService->getItem($serviceId);

            // Add navigation
            $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');
            foreach ($service->parents() as $category) {
                $this->view->addNav($category->getTitle(), $category->getItemSlug());
            }

            $this->view->addNav($service->getTitle(), $service->getItemSlug());

            $this->view->render('Hospital/service', [
                'service' => $service,
            ]);
        } catch (VSException $e) {
            $this->error404();
        }
    }

    public function services()
    {
        $categories   = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $totalFirstLevelCategory = $this->modelCategory->countChildren($rootCategory->getId());

        $limit    = VSSetting::s('hospital_service_public_limit', 5);
        $services = $this->modelService->loadByCategories($categories, $limit);

        $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');

        $this->view->render('Hospital/services', [
            'categories'              => $categories,
            'services'                => $services,
            'totalFirstLevelCategory' => $totalFirstLevelCategory,
        ]);
    }
}
