<?php
/**
 * Class VSAlert
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.4, Alert 1.0
 */

class VSAlert
{
    const ERROR = 1;
    const WARNING = 2;
    const SUCCESS = 3;
    const INFO = 4;

    const SESSION_NAME = 'alert';

    /**
     * Load alert from session.
     * @return VSAlertHandler - Loaded handler.
     */
    public static function load() {
        $data = VSSessionFlash::get(self::SESSION_NAME);
        $alert = VSAlertHandler::getInstance();
        foreach($data as $groupId => $dataGroup) {
            $alert->add($groupId, $dataGroup['messages'], $dataGroup['title']);
        }

        return $alert;
    }

    /**
     * Save alert to session.
     * @return VSAlertHandler - Saved handler.
     */
    public static function save() {
        $alert = VSAlertHandler::getInstance();
        // If alert is not empty
        if(!$alert->isEmpty()) {
            // Store it into session
            $alert->save();
        }

        return $alert;
    }

    /**
     * Get info alert group.
     * @return VSAlertGroup
     */
    public static function getInfo() {
        return VSAlertHandler::getInstance()->getInfo();
    }

    /**
     * Get warning alert group.
     * @return VSAlertGroup
     */
    public static function getWarning() {
        return VSAlertHandler::getInstance()->getWarning();
    }

    /**
     * Get success alert group.
     * @return VSAlertGroup
     */
    public static function getSuccess() {
        return VSAlertHandler::getInstance()->getSuccess();
    }

    /**
     * Get error alert group.
     * @return VSAlertGroup
     */
    public static function getError() {
        return VSAlertHandler::getInstance()->getError();
    }

    /**
     * Set info messages.
     * @param   mixed   $errorMessages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setInfo($messages = null, $title = '') {
        return VSAlertHandler::getInstance()->add(self::INFO, $messages, $title);
    }

    /**
     * Set warning messages.
     * @param   mixed   $errorMessages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setWarning($messages = null, $title = '') {
        return VSAlertHandler::getInstance()->add(self::WARNING, $messages, $title);
    }

    /**
     * Set success messages.
     * @param   mixed   $messages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setSuccess($messages = null, $title = '')
    {
        return VSAlertHandler::getInstance()->add(self::SUCCESS, $messages, $title);
    }

    /**
     * Set errors messages.
     * @param   mixed   $messages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setError($messages = null, $title = '')
    {
        return VSAlertHandler::getInstance()->add(self::ERROR, $messages, $title);
    }
}
