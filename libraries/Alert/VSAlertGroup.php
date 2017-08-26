<?php
/**
 * Class VSAlertGroup
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Alert 1.1
 */

class VSAlertGroup {
    protected $_id = null;
    protected $_title = null;
    protected $_messages = array();

    public function id() {
        return $this->_id;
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

    public function setTitle($title = '') {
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
    }
}
