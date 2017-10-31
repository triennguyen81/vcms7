<?php
/**
 * Class VSBusinessPublicController
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Business 1.0.1
 */

class VSBusinessPublicController extends VSControllerPublic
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

        $this->model = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Doanh nghiệp/chi nhánh/văn phòng'), $link);
    }

    public function postSearchByLocation() {
        $areas = $this->request->post('areas');
        $isAjax = empty($this->request->post('ajax'))?false:true;

        $businesses = $this->model->getAll(array(
            'areas' => $areas
        ));

        if($isAjax) {
            VSJson::process(function() use ($businesses){
                $result['html'] = $this->view->render('Business/search', array(
                    'businesses' => $businesses
                ), false);

                return $result;
            });
        }
    }

    public function index() {
        $businesses = $this->model->getAll();
        VSFileHandler::requestFeatured('Business',VSArray::keys($businesses));

        $provinces = [];
        if(VSSetting::s('business_public_index_load_provinces', 0)) {
            $modelLocation = VSModel::load("Location");
            // Get location
            $locationController = $modelLocation->getAPIController();
            $provinces = $locationController->getProvinces();
        }

        $this->view->make(array(
            'businesses' => $businesses,
            'provinces' => $provinces
        ));
    }
}
