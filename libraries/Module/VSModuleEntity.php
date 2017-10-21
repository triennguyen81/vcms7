<?php
/**
 * Class VSModuleEntity
 * @category Library
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Module 1.0
 */

class VSModuleEntity extends VSEntity
{
    private $__upToDate;
    private $__installer;
    private $__updateType = 'NONE';

    protected $_class;

    private $__corePath   = VS_CORE_PATH;
    private $__extendPath = VS_EXTEND_PATH;

    /**
     * VSModel could not initialize VSLanguage in its constructor because VSLanguage extends this class.
     * Initialize in constructor will make error because of overload by recursion.
     * This why we declare private property here without double low hyphen and use get magic method to initialize it.
     * @var VSLanguage
     */
    private $lang = null;
    /**
     * Get magic method.
     * @param  string $name - Name of inaccessible property.
     * @return mixed
     */
    public function __get($name = '')
    {
        if ($name === 'lang') {
            if (null === $this->lang) {
                if (defined('VS_ADMIN')) {
                    $this->lang = VSLanguageBackend::getInstance();
                } else {
                    $this->lang = VSLanguagePublic::getInstance();
                }
            }
            return $this->lang;
        }
    }

    public function __construct()
    {
    }

    public function getSettingURL()
    {
        $settingURI = VSModule::getURI('Setting');
        return VSURL::base() . BASE_ADMIN . $settingURI . '/group/' . strtolower($this->getClass());
    }

    public function isUpToDate()
    {
        return $this->__upToDate;
    }

    private function __getInstallerClass()
    {
        return VS . ucfirst($this->getClass()) . INSTALL;
    }

    public function isCore()
    {
        $coreModules = VSModule::getCores();

        if (in_array($this->getClass(), $coreModules)) {
            return true;
        }

        return false;
    }

    private function __getInstallerPath()
    {
        $moduleName     = ucfirst($this->getClass());
        $installerClass = $this->__getInstallerClass();

        if ($this->isCore()) {
            return $this->__corePath . $moduleName . DS . $installerClass . PHP_EXT;
        }

        return $this->__extendPath . $moduleName . DS . $installerClass . PHP_EXT;
    }

    /**
     * Check if this module is up to date and set its status.
     * @return $this (VSModuleEntity) - Module entity.
     */
    public function checkUpdate()
    {
        // Checking update from REST
        $data               = array('version' => $this->getVersion());

        // try {
        //     $response           = VSRequest::getInstance()->rest('module',$data);
        //     $resultREST         = json_decode($response->body, true)['up_to_date'];
        // }
        // catch(VSException $e) {
        //     $resultREST = true;
        // }
        //
        // $this->__updateType = 'REST';

        // Checking update from module source
        $installerClass = $this->__getInstallerClass();
        $installerPath  = $this->__getInstallerPath();
        $resultSource   = false;
        if (file_exists($installerPath)) {
            $installer = VSInstaller::getInstance()->load($installerClass);

            $currentVersion = VSVersion::create($this->getVersion());
            $installerVersion = VSVersion::create($installer->getVersion());
            if ($installerVersion->isEarlier($currentVersion)) {
                $resultSource = true;
            }
        }

        if ($resultSource === false) {
            $this->__updateType = 'SOURCE';
        }

        $this->__upToDate = $resultSource;//($resultREST && $resultSource);

        return $this;
    }

    public function isAdmin()
    {
        return $this->getIsAdmin();
    }

    public function isPublic()
    {
        return $this->getIsPublic();
    }

    public function isActive()
    {
        return $this->getStatus();
    }

    public function setClass($class = "")
    {
        $this->_class = preg_replace('~[^a-z0-9]+~i', '', $class);
    }

    public function removeTitle()
    {
        return $this->lang->remove('module_' . $this->getClass() . '_description');
    }

    public function removeDescription()
    {
        return $this->lang->remove('module_' . $this->getClass() . '_title');
    }

    public function setTitle($title = "")
    {
        if (!$this->getClass()) {
            throw new VSException(
                "Không xác định được class để thiết lập title module",
                'module_set_title_no_class'
            );
        }

        $this->lang->set('module_' . $this->getClass() . '_title', $title);
        return true;
    }

    public function setDescription($description = "")
    {
        if (!$this->getClass()) {
            VSDebug::logError(__CLASS__ . "::" . __FUNCTION__ . " - Class must be set before setting description: " . __LINE__);
            return;
        }

        $this->lang->set('module_' . $this->getClass() . '_description', $description);
        return true;
    }

    public function getTitle()
    {
        if (!$this->getClass()) {
            throw new Exception("Getting title of undefined module's class.");
        }
        return $this->lang->t('module_' . $this->getClass() . '_title', "Module " . $this->getClass());
    }

    public function getDescription()
    {
        if (!$this->getClass()) {
            throw new Exception("Getting description of undefined module's class.");
        }
        return $this->lang->t('module_' . $this->getClass() . '_description', "Description of " . $this->getClass());
    }
}
