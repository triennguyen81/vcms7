<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'modules';
    protected $_primaryKey = 'modules_id';
    protected $_fieldPrefix = 'modules_';
    protected $_modules = array();
    private $__templateSource = VS_CORE_PATH.'Module'.DS.'Template';
    private $__rootPath = VS_ROOT_PATH;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSModuleEntity');
    }

    public function createModule($data = array()) {
        // Initalize module version
        $data['modules_version'] = "1.0.0";
        $this->_entity->init($data);

        if(!$this->_entity->setTitle($data['modules_title'])) return;
        if(!$this->_entity->setDescription($data['modules_description'])) {
            $this->_entity->removeTitle();
            return;
        }

        $moduleId = $this->insert($this->_entity->getMappingData());

        if(!$moduleId) {
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            return;
        }

        if(!$this->__createTemplate()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while creating template for module: ".$this->_entity->getClass());
        }

        return $moduleId;
    }

    /**
     * Creating menu for module
     */
    private function __creatMenu() {
        $menuName = $this->_entity->getTitle();
        $menuPath = strtolower($this->_entity->getClass());

        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        // First checking if there is parent menu
    }

    /**
     * Creating module template.
     */
    private function __createTemplate() {
        $moduleName = $this->_entity->getClass();
        $moduleTitle = $this->_entity->getTitle();

        if(empty($moduleName)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module's class name to create its template: ".__LINE__);
            return;
        }

        $this->__copy($moduleName,$moduleTitle,$this->__templateSource,$this->__rootPath);

        return true;
    }

    /**
     * Copy template folder & file for module
     * @param $moduleName (string) - Name of module or its class.
     * @param $moduleTitle (string) - Title of module.
     * @param $src (string) - path of template folder.
     * @param $dest (string) - path to copy to.
     */
    private function __copy($moduleName,$moduleTitle,$src,$dest) {
        $dir_handle = opendir($src);
        while ($file = readdir($dir_handle)) {
            if($file == "." || $file == ".." || $file == "readme.txt") continue;

            $srcFile = $file;
            $destFile = $file;
            if(strpos($file,"MN")!==false) $destFile = str_replace("MN",$moduleName,$destFile);

            if (is_dir($src . "/" . $srcFile)) {
                if (!is_dir($dest . "/" . $destFile))
                    mkdir($dest . "/" . $destFile);
                self::__copy($moduleName,$moduleTitle,$src . "/" . $srcFile, $dest . "/" . $destFile);
            } else {
                $fileContent = file_get_contents($src . "/" . $srcFile);
                $fileContent = str_replace('mnk',strtolower($moduleName),$fileContent);
                $fileContent = str_replace('Mnt',ucwords($moduleTitle),$fileContent);
                $fileContent = str_replace('MN',$moduleName,$fileContent);

                file_put_contents($dest. "/" . $destFile,$fileContent);
            }
        }
        closedir($dir_handle);
    }

    public function getModule($moduleId=0) {
        $moduleId = intval($moduleId);
        if(!$moduleId) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $moduleData = $this->get(array(),array($this->_primaryKey => $moduleId));
        if(empty($moduleData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $module = clone $this->_entity->init(current($moduleData));
        $this->_modules[$module->getId()] = $module;

        return $module;
    }

    /**
     * Update module status.
     * @param $field (string) - Field to update. Ex: is_admin,is_public,status.
     * @param $status (bool) - Status to update.
     * @param $moduleId (int) - Id of module want to update.
     * @return null or true.
     */
    public function updateStatus($field="",$status=false,$moduleId=0) {
        $moduleId = intval($moduleId);
        $result = $this->update(array($this->_fieldPrefix.$field => $status),array($this->_primaryKey => $moduleId));
        if($result === false) return;

        return true;
    }

    public function getAll() {
        $modulesData = $this->get(array(),array(),"ORDER BY modules_class");
        foreach($modulesData as $k => $v) {
            $moduleItem = clone $this->_entity->init($v);
            $moduleItem->checkUpdate();
            $this->_modules[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_modules;
    }
}
