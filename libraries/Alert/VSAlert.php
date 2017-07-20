<?php
/**
 * Class VSAlert
 * @category Library
 * @package Alert
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAlert
{
    public static function getMessages() {
        $storedMessages = VSSessionFlash::get('messages');
        if (empty($storedMessages)) {
            $storedMessages = array();
        }

        return $storedMessages;
    }

    /**
     * Set a successfull message.
     * @param  string $msg   - Message.
     * @param  string $title - Title.
     */
    public static function setMessages($messages = null, $title = "")
    {
        if (empty($messages)) {
            return;
        }

        $storedMessages = self::getMessages();
        if (is_array($messages)) {
            array_map('addslashes', $messages);
            $storedMessages += $messages;
        } else {
            // Not an array
            $storedMessages[] = (string) addslashes($messages);
        }

        VSSessionFlash::set('messages', $storedMessages);

        if(!empty($title)) VSSessionFlash::set('messageTitle', $title);
    }


    public static function getErrors() {
        $storedMessages = VSSessionFlash::get('errors');
        if (empty($storedMessages)) {
            $storedMessages = array();
        }

        return $storedMessages;
    }

    /**
     * Set errors messages.
     * @param  mixed $errorMsgs - String of message or array contain list of messages.
     */
    public static function setErrors($errorMessages = null)
    {
        if (empty($errorMessages)) {
            return;
        }

        $storedMessages = self::getErrors();

        if (is_array($errorMessages)) {
            array_map('addslashes', $errorMessages);
            $storedMessages += $errorMessages;
        } else {
            // Not an array
            $storedMessages[] = (string) addslashes($errorMessages);
        }

        VSSessionFlash::set('errors', $storedMessages);
    }
}
