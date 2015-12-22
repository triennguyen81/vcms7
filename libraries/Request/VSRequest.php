<?php

/**
 * This is under development. Expect changes!
 * Class VSRequest
 * Abstracts the access to $_GET, $_POST and $_COOKIE, preventing direct access to these super-globals.
 * This makes PHP code quality analyzer tools very happy.
 * @see http://php.net/manual/en/reserved.variables.request.php
 */
class VSRequest
{
    private static $requestData = array();
    private static $isParse     = 'no';

    public static function isImage($keyName)
    {
        if (preg_match('/(\w+)\.(\d+)/i', $keyName, $match)) {
            if (isset($_FILES[$match[1]][$match[2]]) && preg_match('/.*?\.\w+$/i', $_FILES[$match[1]][$match[2]]['name'])) {
                return true;
            }
        } else {
            if (isset($_FILES[$keyName]) && preg_match('/.*?\.\w+$/i', $_FILES[$keyName]['name'])) {
                return true;
            }
        }

        return false;
    }

    public static function hasFile($keyName)
    {
        if (preg_match('/(\w+)\.(\d+)/i', $keyName, $match)) {
            return true;
        } elseif (preg_match('/(\w+)/i', $keyName, $match)) {
            return true;
        }

        return false;
    }

    public static function parseGetData()
    {

        if (self::$isParse == 'yes') {
            return true;
        }

        $uri = trim($_SERVER['REQUEST_URI']);

        if (preg_match('/\?(.*?)$/i', $uri, $match)) {
            self::$isParse = 'yes';

            $listData = array();

            parse_str($match[1], $listData);

            self::$requestData = $listData;

            $total = count($listData);

            $listKey = array_keys($listData);

            for ($i = 0; $i < $total; $i++) {

                $key = $listKey[$i];

                $_GET[$key] = $listData[$key];

                $_REQUEST[$key] = $listData[$key];

            }
        }

    }

    public static function post($keyName = '')
    {
        if (!isset($_POST[$keyName])) {
            return false;
        }

        return $_POST[$keyName];
    }

    public static function get($reqName = '', $reqValue = false)
    {
        self::parseGetData();

        $result = '';

        if (!preg_match('/(\w+)\.(\w+)/i', $reqName, $matchesName)) {
            $result = isset($_REQUEST[$reqName]) ? $_REQUEST[$reqName] : $reqValue;

        } else {
            $reqName = $matchesName[1];
            $postion = $matchesName[2];

            $result = isset($_REQUEST[$reqName][$postion]) ? $_REQUEST[$reqName][$postion] : $reqValue;
        }

        return $result;

    }

    public static function forget($reqName = '', $reqValue = '')
    {
        $result = '';

        if (!preg_match('/(\w+)\.(\w+)/i', $reqName, $matchesName)) {
            unset($_REQUEST[$reqName]);

        } else {
            $reqName = $matchesName[1];
            $postion = $matchesName[2];

            unset($_REQUEST[$reqName][$postion]);
        }

        return $result;

    }

    public static function getPost($reqName = '', $reqValue = '')
    {
        if (!isset($reqName[1])) {
            return $_POST;
        }

        $result = '';

        if (!preg_match('/(\w+)\.(\w+)/i', $reqName, $matchesName)) {
            $result = isset($_POST[$reqName]) ? $_POST[$reqName] : $reqValue;

        } else {
            $reqName = $matchesName[1];
            $postion = $matchesName[2];

            $result = isset($_POST[$reqName][$postion]) ? $_POST[$reqName][$postion] : $reqValue;
        }

        return $result;

    }

    public static function isPost($reqKey)
    {
        if (!isset($reqKey[0])) {
            return false;
        }

        if (!isset($_POST[$reqKey])) {
            return false;
        }

        return true;
    }
    public static function isGet($reqKey)
    {
        if (!isset($reqKey[0])) {
            return false;
        }

        if (!isset($_GET[$reqKey])) {
            return false;
        }

        return true;
    }
    public static function isFile($reqKey)
    {
        if (!isset($reqKey[0])) {
            return false;
        }

        if (!isset($_FILES[$reqKey]['tmp_name'])) {
            return false;
        }

        return true;
    }

    public static function make($reqName = '', $reqValue = '')
    {
        if (!preg_match('/(\w+)\.(\w+)/i', $reqName, $matchesName)) {

            $_REQUEST[$reqName] = $reqValue;

        } else {
            $reqName = $matchesName[1];
            $postion = $matchesName[2];

            $_REQUEST[$reqName][$postion] = $reqValue;
        }
    }

    public static function hasElement($reqName = '')
    {
        if (!preg_match('/(\w+)\.(\w+)/i', $reqName, $matchesName)) {
            if (!isset($_REQUEST[$reqName])) {
                return false;
            }

            return true;
        } else {
            $reqName = $matchesName[1];
            $postion = $matchesName[2];

            if (!isset($_REQUEST[$reqName][$postion])) {
                return false;
            }
            return true;
        }
    }

    public static function has($reqName = '')
    {
        self::parseGetData();

        if (!is_array($reqName)) {
            $result = self::hasElement($reqName);

            return $result;
        } else {
            $total = count($reqName);

            for ($i = 0; $i < $total; $i++) {

                $result = self::hasElement($reqName[$i]);

                if (!$result) {
                    return false;
                }
            }

            return true;
        }

    }

    public static function all()
    {
        if (isset($_REQUEST['load'])) {
            unset($_REQUEST['load']);
        }

        return $_REQUEST;
    }

    public static function only($reqName = '')
    {
        if (isset($_REQUEST['load'])) {
            unset($_REQUEST['load']);
        }

        if (is_array($reqName)) {
            $totalName = count($reqName);
            $totalReq  = count($_REQUEST);

            if ($totalName > 0 && $totalReq > 0) {

                $data = array();

                foreach ($reqName as $value) {

                    if (isset($_REQUEST[$value])) {
                        $data[$value] = $_REQUEST[$value];
                    }

                }

                return $data;

            }

        }

        if (isset($_REQUEST[$reqName])) {
            return $_REQUEST[$reqName];
        }

    }

    public static function except($reqName = array())
    {
        if (isset($_REQUEST['load'])) {
            unset($_REQUEST['load']);
        }

        $totalName = count($reqName);

        for ($i = 0; $i < $totalName; $i++) {
            $keyName = $reqName[$i];

            if (!preg_match('/(\w+)\.(\w+)/i', $keyName, $matchesName)) {
                if (isset($_REQUEST[$keyName])) {
                    unset($_REQUEST[$keyName]);
                }
            } else {
                $keyName = $matchesName[1];
                $postion = $matchesName[2];

                // print_r($_REQUEST[$keyName][$postion]);die();

                if (isset($_REQUEST[$keyName][$postion])) {

                    unset($_REQUEST[$keyName][$postion]);
                }
            }
        }

        return $_REQUEST;

    }

    /**
     * Gets/returns the value of a specific key of the POST super-global.
     * When using just VSRequest::post('x') it will return the raw and untouched $_POST['x'], when using it like
     * VSRequest::post('x', true) then it will return a trimmed and stripped $_POST['x'] !
     *
     * @param mixed $key key
     * @param bool $clean marker for optional cleaning of the var
     * @return mixed the key's value or nothing
     */
    /*public static function post($key, $clean = false)
    {
    if (isset($_POST[$key])) {
    // we use the Ternary Operator here which saves the if/else block
    // @see http://davidwalsh.name/php-shorthand-if-else-ternary-operators
    return ($clean) ? trim(strip_tags($_POST[$key])) : $_POST[$key];
    }
    }*/

    /**
     * Returns the state of a checkbox.
     *
     * @param mixed $key key
     * @return mixed state of the checkbox
     */
    public static function postCheckbox($key)
    {
        return isset($_POST[$key]) ? 1 : null;
    }

    /**
     * gets/returns the value of a specific key of the GET super-global
     * @param mixed $key key
     * @return mixed the key's value or nothing
     */
    /*public static function get($key)
    {
    if (isset($_GET[$key])) {
    return $_GET[$key];
    }
    }*/

    /**
     * gets/returns the value of a specific key of the COOKIE super-global
     * @param mixed $key key
     * @return mixed the key's value or nothing
     */
    public static function cookie($key)
    {
        if (isset($_COOKIE[$key])) {
            return $_COOKIE[$key];
        }
    }

}
