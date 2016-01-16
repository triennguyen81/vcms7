<?php
/**
 * Class VSModuleEntity
 */

class VSModuleEntity extends VSEntity {
    protected $_title;
    protected $_description;
    protected $_lang;
    protected $_config;

    public function __construct()  {
        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function setTitle($title="") {
        if(!$this->getClass()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting title: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->getClass().'_title',$title);
        $this->__title = $title;
    }

    public function setDescription($description = "") {
        if(!$this->getClass()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting description: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->getClass().'_description',$description);
        $this->__description = $description;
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
