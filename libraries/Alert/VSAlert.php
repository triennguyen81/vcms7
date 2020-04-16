<?php
/**
 * Class VSAlert
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.4, Alert 1.0
 */

class VSAlert
{
    const ERROR   = 1;
    const WARNING = 2;
    const SUCCESS = 3;
    const INFO    = 4;

    const LABEL = [
        self::ERROR   => 'danger',
        self::WARNING => 'warning',
        self::SUCCESS => 'success',
        self::INFO    => 'info',
    ];

    const ICON = [
        self::ERROR   => 'ban',
        self::WARNING => 'warning',
        self::SUCCESS => 'check',
        self::INFO    => 'info-circle',
    ];

    const TITLE = [
        self::ERROR   => 'Có lỗi xảy ra',
        self::WARNING => 'Lưu ý',
        self::SUCCESS => '',
        self::INFO    => '',
    ];

    const SESSION_NAME = 'alert';

    /**
     * Load alert from session.
     * @return VSAlertHandler - Loaded handler.
     */
    public static function load():VSAlertHandler
    {
        // Retrieve data form session
        // This using session flash to remove data from session after loading
        $data  = VSSessionFlash::get(self::SESSION_NAME);
        // Loading handler
        $handler = VSAlertHandler::getInstance();
        if (empty($data)) {
            return $handler;
        }
        // Add data loaded from session to handler
        foreach ($data as $groupId => $dataGroup) {
            $handler->add($groupId, $dataGroup['messages'], $dataGroup['title']);
        }

        return $handler;
    }

    /**
     * Save alert to session.
     * @return VSAlertHandler - Saved handler.
     */
    public static function save()
    {
        $alert = VSAlertHandler::getInstance();
        // If alert is not empty
        if (!$alert->isEmpty()) {
            // Store it into session
            $alert->save();
        }

        return $alert;
    }

    /**
     * Reset all previous set messages.
     */
    public static function reset()
    {
        return VSAlertHandler::getInstance()->reset();
    }

    /**
     * Set info messages.
     * @param   mixed   $errorMessages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setInfo($messages = null, $title = null)
    {
        return VSAlertHandler::getInstance()->add(self::INFO, $messages, $title);
    }

    /**
     * Set warning messages.
     * @param   mixed   $errorMessages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setWarning($messages = null, $title = null)
    {
        return VSAlertHandler::getInstance()->add(self::WARNING, $messages, $title);
    }

    /**
     * Set success messages.
     * @param   mixed   $messages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setSuccess($messages = null, $title = null)
    {
        return VSAlertHandler::getInstance()->add(self::SUCCESS, $messages, $title);
    }

    /**
     * Set errors messages.
     * @param   mixed   $messages  - String of message or array contain list of messages.
     * @param   string  $title          - Title of alert group.
     * @return  VSAlertHandler
     */
    public static function setError($messages = null, $title = null)
    {
        return VSAlertHandler::getInstance()->add(self::ERROR, $messages, $title);
    }
}
