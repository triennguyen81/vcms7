<?php
/**
 * Class VSAlertGroup
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Alert 1.1
 */

class VSAlertGroup {
    protected $_id = null;
    protected $_label = null;
    protected $_icon = null;
    protected $_title = null;
    protected $_messages = array();

    public function id() {
        return $this->_id;
    }

    public function label() {
        return $this->_label;
    }

    public function icon() {
        return $this->_icon;
    }

    public function messages() {
        return $this->_messages;
    }

    public function title() {
        return $this->_title;
    }

    public function toArray() {
        return array(
            'title' => $this->_title,
            'messages' => $this->_messages
        );
    }

    public function setTitle($title = null) {
        $this->_title = $title;
    }

    public function addMessages($messages = null) {
        if(is_array($messages)) {
            $this->_messages += $messages;
            return;
        }

        $this->_messages[] = (string) $messages;
    }

    public function __construct($groupId = 0) {
        $this->_id = $groupId;
        $this->_label = VSAlert::LABEL[$groupId];
        $this->_icon = VSAlert::ICON[$groupId];

        if(defined('VS_INSTALL')) return;

        $language = VSLanguage::loadLanguage();
        $this->_title = $language->t(
            'alert_default_title_'.VSAlert::LABEL[$groupId],
            VSAlert::TITLE[$groupId]
        );
    }
}
