<?php
/**
 * Class VSControllerPublic
 * An library class extends from VSController. This contain pool method that
 * common used of Public controller. Any Public controller should be inherited
 * by this class.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSControllerPublic extends VSController
{
    private static $__instance = null;
    public $admin;

    /**
     * GetInstance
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

        $this->module = VSModel::load('Module');
        $this->lang   = VSLanguagePublic::getInstance();

        $publicTheme = $this->setting->s('global_public_theme', 'public');
        require_once VS_THEME_PATH . $publicTheme . DS . 'VSThemeLoader' . PHP_EXT;
        $publicThemePath = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl  = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view      = VSView::getInstance($this, $publicThemePath, VS_THEMES_CACHE_PATH . $publicTheme);
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        // Global assets URL
        $globalAssetsURL = BASE_URL . 'themes/global/';
        $this->view->addGlobal('GLOBAL_ASSETS_URL', $globalAssetsURL);

        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('FILE', VSFileHandler::getInstance());
        $this->view->addGlobal('PATH', VSPath::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());

        $this->admin = VSAdmin::getInstance()->getAuthenticated();
        $this->view->addGlobal('ADMIN', $this->admin);

        $aliasPath = VSPath::getInstance()->getByReal(VSRequest::vs(), VSPath::NON_REDIRECT);
        if ($aliasPath instanceof VSPathEntity) {
            $aliasPath = $aliasPath->getAlias();
        } else {
            $vs = VSRequest::vs();
            if (!empty(VSRequest::vs(2))) {
                $aliasPath = VSString::removeLast($vs, '/') . '/' . intval(VSRequest::vs(2));
            } else {
                $aliasPath = $vs;
            }
        }

        $this->view->setCanonical(VSURL::base() . $aliasPath);
        // Adding breadcrumb
        $this->view->addNav($this->lang->t('home_page_link_title', 'Trang chủ'), '');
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

        $attributeModel      = VSModel::load('Attribute', '', true);
        $attributeGroupModel = VSModel::load($attributeModel, 'Group', true);
        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeGroups           = $attributeGroupModel->getByModule($this->request->vs(0));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }
        // ddd($attributeGroups);
        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = current($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $attributeModel->getByGroupId($groupSelected->getId());
                $keyAttributes = array();

                foreach ($attributes as $a) {
                    $keyAttributes[$a->getKey()] = $a;
                }

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = isset($data['attribute_' . $attribute->getId()]) ? $data['attribute_' . $attribute->getId()] : '';
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('keyAttributes', $keyAttributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    private function __editInitAttribute($item = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        if ($this->request->vs(0) === 'category') {
            return;
        }

        $attributeModel      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($attributeModel, 'AttributeItem');

        $attributeGroup = $attributeGroupModel->getByObject($item);
        // On adding action, group have been selected
        if (false !== $attributeGroup) {
            $attributeGroup->setObject($item);
            $attributes = $attributeModel->getByGroupId($attributeGroup->getId());
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $attributes);
            $this->view->addGlobal('types', $attributeModel->getTypes());
            $this->view->addGlobal('attributeValues', $attributeModel->getObjectValues($item));
            return;
        }

        // Group hasn't been selected on adding action
        // In case the add form submited
        $data                      = $this->request->post();
        $groupSelectedId           = isset($data['attribute_group_select']) ? $data['attribute_group_select'] : 0;
        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeGroups           = $attributeGroupModel->getByModule($this->request->vs(0));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }
        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = current($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $attributeModel->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    if (!isset($data['attribute_' . $attribute->getId()])) {
                        continue;
                    }

                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    private function __addProcess()
    {
        if (VSModule::checkInstall('Attribute')) {
            $this->__addInitAttribute();
        }

    }

    private function __editProcess()
    {
        $item = $this->_checkRequestId();

        if (VSModule::checkInstall('Attribute')) {
            $this->__editInitAttribute($item);
        }

    }

    /**
     * Initialize for public processing.
     */
    public function init()
    {
        $action = $this->request->vs(1);
        $id     = $this->request->vs(2);

        switch ($action) {
            case 'create':
            case 'new':
            case 'add':
            case 'index':
                $this->__addProcess();
                break;
            case 'edit':
                $this->__editProcess();
                break;
            case 'save':
            case 'send':
                empty($id) ? $this->__addProcess() : $this->__editProcess();
                break;
        }

        // Add menu variable to view
        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);
        // Just for debuging
        // $this->menu->render('main');
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
        $moduleName   = VSModule::parseName($this);
        $methodAction = 'init' . ucfirst($actionName) . $moduleName;
        $methodModule = 'init' . $moduleName;
        // Load all global processing
        $publicLoader->globalLoad($this);
        // Calling module custom hook
        if (method_exists($publicLoader, $methodModule)) {
            $publicLoader->$methodModule($this);
        }

        // Calling action custom hook
        if (method_exists($publicLoader, $methodAction)) {
            $publicLoader->$methodAction($this);
        }
    }

    public function finalize()
    {
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
        $moduleName   = VSModule::parseName($this);
        $methodAction = 'final' . ucfirst($actionName) . $moduleName;
        $methodModule = 'final' . $moduleName;

        // Calling custom action hook
        if (method_exists($publicLoader, $methodAction)) {
            $publicLoader->$methodAction($this);
        }

        // Calling custom module hook
        if (method_exists($publicLoader, $methodModule)) {
            $publicLoader->$methodModule($this);
        }

        // Call final loading for global
        if (method_exists($publicLoader, 'finalGlobalLoad')) {
            $publicLoader->finalGlobalLoad($this);
        }

        if (!empty($this->model) && method_exists($this->model, 'getPagingElements') && $paging = $this->model->getPagingElements()) {
            $this->view->addGlobal('paging', $paging);
            $this->view->addGlobal('paramString', VSURL::serialize(VSArray::removeKeys($this->request->get(), array('vs', 'page'))));
        }

        // Load all requested files
        $fileHandler = VSFileHandler::load();
    }

    /**
     * Use this when something is not found. Gives back a proper 404 header response plus a normal page (where you could
     * show a well-designed error message or something more useful for your users).
     * You can see this in action in action in /core/Application.php -> __construct
     */
    public function error404($message = '')
    {
        if (!$this instanceof VSVirtualPublicController) {
            // Find down the reason
            // Check if module is installed
            // $reason = $this->__get404ReasonCode();
            // ddd($reason);
            header('HTTP/1.0 404 Not Found', true, 404);
            $this->view->render('Error/404', array(
                'message' => $message,
            ));
            exit;
        }
    }

    // private function __get404ReasonCode() {
    //     $moduleName = ucfirst(VSRequest::vs(0));
    //     $className = get_class($this);
    //     // Error from main routing, no alias, no item, module or action
    //     if($className == 'VSControllerPublic') return 100;
    //     // Module checking
    //     $virtual = VSVirtual::getInstance();
    //     $realModuleName = $virtual->revertPath($moduleName);
    //     if(!VSModule::checkInstall($realModuleName)) return 110; // Module not installed
    //     if(!VSModule::publicCheck($realModuleName)) return 111; // Module is not enabled for public
    //
    //     $action = VSRequest::vs(1);
    //     if($action == 'category') {
    //         $categoryId = VSRequest::vs(2);
    //         $modelCategory = VSModel::load('Category');
    //         try {
    //             $category = $modelCategory->getItem($categoryId);
    //         }
    //         catch(VSException $e) { return 110; } // Category does not existed
    //
    //         if($category->getStatus() < 1) return 111; // Category is not enabled
    //     }
    //
    //     if($action == 'detail') {
    //         $model = VSModel::load($realModuleName);
    //         try {
    //             $item = $model->getItem($item);
    //         } catch(VSException $e) { return 120; } // Item not existed
    //
    //         if($item->getStatus() < 1) return 121; // Item does not enabled
    //     }
    // }

    public function __call($method, $args)
    {
        return $this->processCall($method, $args);
    }

    public function processCall($method, $args)
    {
        if (!method_exists($this, $method)) {
            $this->error404();
        }
    }
}
