<?php
/**
 * Class VSModuleEntity
 */

class VSModuleEntity extends VSEntity {
    private $__lang;
    private $__upToDate;
    protected $_class;

    public function __construct()  {
        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function getSettingURL() {
        $settingURI = VSString::getModuleURI('Setting');
        return BASE_URL . BASE_ADMIN . $settingURI . SLASH . strtolower($this->getClass());
    }

    public function isUpToDate() {
        return $this->__upToDate;
    }

    /**
     * Check if this module is up to date and set its status.
     * @return $this (VSModuleEntity) - Module entity.
     */
    public function checkUpdate() {
        $data = array('version' => $this->getVersion());
		$response = VSRequest::getInstance()->doPost($data, VS_REST_URL . 'module/');
		$result = json_decode($response->body, true)['up_to_date'];

        $this->__upToDate = $result;

        return $this;
    }

    public function isAdmin() {
        return $this->getIsAdmin();
    }

    public function isPublic() {
        return $this->getIsPublic();
    }

    public function isActive() {
        return $this->getStatus();
    }

    public function setClass($class="") {
        $class = preg_replace('~[^a-z0-9]+~i', '', $class);
        $this->_class = ucfirst(strtolower($class));
    }

    public function removeTitle() {
        return $this->__lang->remove('module_'.$this->getClass().'_description');
    }

    public function removeDescription() {
        return $this->__lang->remove('module_'.$this->getClass().'_title');
    }

    public function setTitle($title="") {
        if(!$this->getClass()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting title: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->getClass().'_title',$title);
        return true;
    }

    public function setDescription($description = "") {
        if(!$this->getClass()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting description: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->getClass().'_description',$description);
        return true;
    }

    public function getTitle() {
        if(!$this->getClass()) {
            throw new Exception("Getting title of undefined module's class.");
        }
        return $this->__lang->t('module_'.$this->getClass().'_title',"Module ".$this->getClass());
    }

    public function getDescription() {
        if(!$this->getClass()) {
            throw new Exception("Getting description of undefined module's class.");
        }
        return $this->__lang->t('module_'.$this->getClass().'_description',"Description of ".$this->getClass());
    }
}
