<?php
/**
 * Class VSHospitalPublicController
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

require_once __DIR__.DS.'Type'.DS.'autoload'.PHP_EXT;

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

    public function postBooking() {
        ddd($this->request->post());
        $this->validate->run($this->request->post(), [

        ]);
    }

    public function postSendCode() {
        VSJson::process(function(){
            $data = $this->validate->run($this->request->post(), [
                'email' => 'required|valid_email'
            ]);

            $errors = $this->validate->getErrors($this);
            if(!empty($errors)) {
                throw new VSException(VSString::implode('<br />', $errors));
            }

            // Create authentication code
            $data['code'] = VSString::random(6);
            // Currently fixed type
            $data['type'] = VSHospitalAuthType::EMAIL;

            $modelAuth = VSModel::load($this->model, 'Auth');
            $modelAuth->start();
            $modelAuth->add($data);
            $modelAuth->end();

            $mail = VSMail::getInstance();
            $mail->addTo($data['email']);
            $mail->setSubject(
                '['.VSSetting::s('global_website_name', 'Viet Solution').'] '.
                $this->lang->t('hospital_auth_email_title', 'Xác thực thông tin')
            );

            $mail->setMessage($this->view->render('Hospital/booking.auth.email', $data, false));
            $mail->send();

            $result['code'] = $data['code'];

            return $result;
        });
    }

    public function doctorDetail() {
        $doctorId = $this->request->vs(2);

        try {
            $doctor = $this->modelDoctor->getItem($doctorId);
            VSFileHandler::requestFeatured('Hospital_doctor', [ $doctor->getId() ]);

            $this->view->render('Hospital/doctor', [
                'doctor' => $doctor
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }

    public function doctorSearch() {
        $name = $this->request->get('name');

        $categories = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $doctors = $this->modelDoctor->getAll([
            'name' => $name,
        ]);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->view->render('Hospital/doctors', [
            'categories' => $categories,
            'doctors' => $doctors
        ]);
    }

    public function postDoctorSearch() {
        $params = VSArray::removeEmpty($this->request->post());
        VSRedirect::to('hospital/doctorsearch?' . VSURL::serialize($params));
    }

    public function category() {
        $categoryId = intval($this->request->vs(2));
        $category   = $this->modelCategory->getItem($categoryId);

        // Load attribute for this category
        if (isset($this->modelAttribute) && VSSetting::s('hospital_category_allow_select_attribute', 0)) {
            $this->modelAttribute->loadByObjects([
                $category->getId() => $category
            ]);
        }

        $subCategories = $this->modelCategory->getDescendants($category->getId());

        $services = [];
        if(!empty($subCategories)) {
            $limit = VSSetting::s('hospital_category_service_public_limit', 10);
            $services = $this->modelService->loadByCategories($subCategories, $limit);
        } else {
            $services = $this->modelService->getByCategories([$category->getId()], [
                'object' => 'HospitalService'
            ]);
        }
        VSFileHandler::requestFeatured('Article', VSArray::keys($services));

        $doctors = $this->modelDoctor->getByCategory($category, [
            'load_category' => true
        ]);
        VSFileHandler::requestFeatured('Hospital_doctor', VSArray::keys($doctors));

        $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');
        $this->view->addNav($category->getTitle(), $category->getItemSlug());

        $this->view->render('Hospital/category', [
            'category' => $category,
            'subCategories' => $subCategories,
            'doctors' => $doctors,
            'services' => $services
        ]);
    }

    public function doctorFilter() {
        $filters = $this->_buildFiltersFromUrl(2);

        $categories = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $doctors = $this->modelDoctor->getAll($filters);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->view->render('Hospital/doctors', [
            'categories' => $categories,
            'doctors' => $doctors,
            'filterItems' => $filters
        ]);
    }

    public function postDoctorFilter() {
        $data = $this->request->post();

        $filters = $this->_buildFiltersFromUrl(2);
        $filters = VSArray::add($filters, $data);
        $filters = VSArray::removeNull($filters, true);

        $filterPath = $this->_buildFilterPath($filters, [
            'sort', 'limit','paging'
        ]);

        VSRedirect::to('hospital/doctorfilter' . $filterPath);
    }

    public function doctors() {
        $categories = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $doctors = $this->modelDoctor->getAll([
            'paging' => true
        ]);

        VSFileHandler::requestFeatured('Hospital_doctor', VSarray::keys($doctors));

        $this->model = $this->modelDoctor;

        $this->view->addNav($this->lang->t('hospital_nav_doctors', 'Danh sách bác sĩ'), 'hospital/doctors');

        $this->view->make([
            'categories' => $categories,
            'doctors' => $doctors
        ]);
    }

    public function serviceDetail() {
        $serviceId = $this->request->vs(2);

        try {
            $service = $this->modelService->getItem($serviceId);

            // Add navigation
            $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');
            foreach($service->parents() as $category) {
                $this->view->addNav($category->getTitle(), $category->getItemSlug());
            }

            $this->view->addNav($service->getTitle(), $service->getItemSlug());

            $this->view->render('Hospital/service', [
                'service' => $service
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }

    public function services() {
        $categories = $this->modelCategory->getByModule('Hospital');
        $rootCategory = VSArray::shift($categories);

        $totalFirstLevelCategory = $this->modelCategory->countChildren($rootCategory->getId());

        $limit = VSSetting::s('hospital_service_public_limit', 5);
        $services = $this->modelService->loadByCategories($categories, $limit);

        $this->view->addNav($this->lang->t('hospital_nav_services', 'Dịch vụ y khoa'), 'hospital/services');

        $this->view->render('Hospital/services', [
            'categories' => $categories,
            'services' => $services,
            'totalFirstLevelCategory' => $totalFirstLevelCategory
        ]);
    }
}
