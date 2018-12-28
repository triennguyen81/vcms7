<?php
/**
 * Class VSEnvironmentPublicController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Contact 1.0
 */

class VSEnvironmentPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);

        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'Contact'));
        }

        $this->view->addNav($this->lang->t($moduleName . '_nav', ucfirst($moduleName)), $moduleName);
    }

    public function postWasteWater() {
        $apiControllerName = VSSetting::s('environment_waste_water_api', 'Qtsc');
        $apiController = $this->model->getAPIController($apiControllerName, $this);

        $requestAction = $this->request->vs(2);
        if(empty($requestAction)) $requestAction = 'index';

        $requestAction = 'postWasteWater'.VSString::toTitle($requestAction);
        if(!VSSystem::hasMethod($apiController, $requestAction)) {
            throw new VSException(__METHOD__.' - Request method `'.$requestAction.'` not found');
        }

        $apiController->$requestAction();
    }

    public function wasteWater() {
        $this->view->addNav($this->lang->t('environment_wastewater_nav', 'Quản lý nước thải'), 'environment/wastewater');

        $apiControllerName = VSSetting::s('environment_waste_water_api', 'Qtsc');
        $apiController = $this->model->getAPIController($apiControllerName, $this);

        $requestAction = $this->request->vs(2);
        if(empty($requestAction)) $requestAction = 'index';

        $requestAction = 'wasteWater'.VSString::toTitle($requestAction);
        if(!VSSystem::hasMethod($apiController, $requestAction)) {
            throw new VSException(__METHOD__.' - Request method `'.$requestAction.'` not found');
        }

        $apiController->$requestAction();
    }

    public function postLightening() {
        $apiControllerName = VSSetting::s('environment_lightening_api', 'Qtsc');
        $apiController = $this->model->getAPIController($apiControllerName, $this);

        $requestAction = $this->request->vs(2);
        if(empty($requestAction)) $requestAction = 'index';

        $requestAction = 'postLightening'.VSString::toTitle($requestAction);
        if(!VSSystem::hasMethod($apiController, $requestAction)) {
            throw new VSException(__METHOD__.' - Request method `'.$requestAction.'` not found');
        }

        $apiController->$requestAction();
    }

    public function lightening() {
        $this->view->addNav($this->lang->t('environment_lightening_nav', 'Quản lý chiếu sáng'), 'environment/lightening');

        $apiControllerName = VSSetting::s('environment_lightening_api', 'Qtsc');
        $apiController = $this->model->getAPIController($apiControllerName, $this);

        $requestAction = $this->request->vs(2);
        if(empty($requestAction)) $requestAction = 'index';

        $requestAction = 'lightening'.VSString::toTitle($requestAction);
        if(!VSSystem::hasMethod($apiController, $requestAction)) {
            throw new VSException(__METHOD__.' - Request method `'.$requestAction.'` not found');
        }

        $apiController->$requestAction();
    }

    public function index()
    {
        $apiControllerName = VSSetting::s('environment_lightening_api', 'Qtsc');
        $apiController = $this->model->getAPIController($apiControllerName, $this);

        if(!VSSystem::hasMethod($apiController, 'index')) {
            throw new VSException(__METHOD__.' - Request method `index` not found');
        }

        $apiController->index();
    }
}
