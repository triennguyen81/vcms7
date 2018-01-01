<?php
/**
 * Class VSAlertHandler
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Alert 1.1
 */

class VSAlertHandler {
    private static $__instance = null;
    protected $_groups = array();

    public function reset() {
        $this->_groups = array();
    }
    
    public function groups($sort = false) {
        $groups = $this->_groups;
        if($sort) ksort($groups);

        return $groups;
    }

    public function hasInfo() {
        return isset($this->_groups[VSAlert::INFO]);
    }

    public function hasWarning() {
        return isset($this->_groups[VSAlert::WARNING]);
    }

    public function hasSuccess() {
        return isset($this->_groups[VSAlert::SUCCESS]);
    }

    public function hasError() {
        return isset($this->_groups[VSAlert::ERROR]);
    }

    public function save() {
        $data = array();
        foreach($this->_groups as $group) {
            $data[$group->id()] = $group->toArray();
        }

        VSSessionFlash::set(VSAlert::SESSION_NAME, $data);
    }

    public function isEmpty() {
        return empty($this->_groups);
    }

    /**
     * Get info alert group.
     * @return VSAlertGroup
     */
    public function getInfo() {
        return $this->get(VSAlert::INFO);
    }

    /**
     * Get warning alert group.
     * @return VSAlertGroup
     */
    public function getWarning() {
        return $this->get(VSAlert::WARNING);
    }

    /**
     * Get success alert group.
     * @return VSAlertGroup
     */
    public function getSuccess() {
        return $this->get(VSAlert::SUCCESS);
    }

    /**
     * Get error alert group.
     * @return VSAlertGroup
     */
    public function getError() {
        return $this->get(VSAlert::ERROR);
    }

    /**
     * Get an alert group by its id.
     * @param  integer $groupId - See list of id in VSAlert's constant.
     * @return VSAlertGroup
     */
    public function get($groupId = null) {
        if(isset($this->_groups[$groupId])) return $this->_groups[$groupId];

        $group = new VSAlertGroup($groupId);
        $this->_groups[$groupId] = $group;

        return $group;
    }

    /**
     * Add a message to VSAlertGroup.
     * @param  integer  $groupId    - See list of id in VSAlert's constant.
     * @param  mixed    $messages   - String or array of messages.
     * @param  string   $title      - Group title.
     * @return VSAlertHandler
     */
    public function add($groupId = 0, $messages = null, $title = null) {
        $group = $this->get($groupId);
        $group->addMessages($messages);
        // Prevent title overwrite null or empty setting
        if(null !== $title) $group->setTitle($title);

        return $this;
    }

    public function __clone() {
        VSAlertHandler::getInstance()->destroy();
    }

    /**
     * Destructing
     */
    public function destroy() {
        self::$__instance = null;
    }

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

    private function __construct() {
    }
}
