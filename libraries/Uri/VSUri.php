<?php
/**
 * Class VSUri
 */

require_once URI_LIBS_PATH;
require_once UTILITIES_LIBS_PATH;
use utilphp\util as util;

class VSUri
{
    private static $segment  = array();
    private static $segments = 0;

    public function __construct()
    {
    }

    /**
     * Protocol function
     * @return string
     */
    public static function protocol()
    {
        return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != "off") ? "https://" : "http://";
    }

    /**
     * Base function
     * @return string
     */
    public static function base()
    {
        return $_SERVER['HTTP_HOST'];
    }

    /**
     * Current function
     * @return string
     */
    public static function current()
    {
        return $_SERVER['REQUEST_URI'];
    }

    /**
     * currentUrl function
     * @return string
     */
    public static function currentUrl()
    {
        util::get_current_url();
    }

    /**
     * Full function
     * @return string
     */
    public static function full()
    {
        return static::protocol() .
        static::base() .
        static::current();
    }

    /**
     * toArray function
     * @return array
     */
    public static function toArray()
    {
        $segements = explode('/', static::current());
        array_shift($segements);

        $segements2[] = static::protocol();
        $segements2[] = static::base();

        return array_merge($segements2, $segements);
    }

    /**
     * segmentExists
     * @param  integer $id
     * @return boolean
     */
    public static function segmentExists($id)
    {
        $id = $id;
        if (isset(static::$segment[$id])) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Get and split the URL
     */
    private static function splitUrl()
    {
        $segment_temp     = array();
        $server_path_info = preg_replace("/\?/", "", @$_SERVER["PATH_INFO"]);
        $server_path_info = filter_var($server_path_info, FILTER_SANITIZE_URL);
        $segment_temp     = explode("/", $server_path_info);
        foreach ($segment_temp as $key => $seg) {
            if (!preg_match("/([a-zA-Z0-9\.\_\-]+)/", $seg) || empty($seg)) {
                unset($segment_temp[$key]);
            }

        }
        foreach ($segment_temp as $k => $value) {
            static::$segment[] = $value;
        }
        unset($segment_temp);
        static::$segments = count(static::$segment);
    }

    /**
     * Segment function
     * @param  integer $id
     * @return string
     */
    public static function segment($id)
    {
        static::splitUrl();

        $id = $id - 1;
        if (static::segmentExists($id) === true) {
            return static::$segment[$id];
        } else {
            return false;
        }
    }

    public static function get()
    {
        $uri = VSSystem::getUri();

        return $uri;
    }

    public static function isNull()
    {
        $null = isset($_GET['load']) ? true : false;

        return $null;
    }

    public static function getNext($uriName)
    {
        $uri = VSSystem::getUri();

        if (!isset($uri[1])) {
            return false;
        }

        $uri = explode('/', $uri);

        if (isset($uriName[1])) {

            $position = array_search($uriName, $uri);

            $position++;

            if (isset($uri[$position])) {
                return $uri[$position];
            } else {
                return false;
            }

        } else {
            return false;
        }

    }
    public static function has($uriName)
    {
        $uri = VSSystem::getUri();

        if (!isset($uri[1])) {
            return false;
        }

        if (preg_match('/' . $uriName . '/i', $uri)) {
            return true;
        }

        return false;
    }

    public static function match($uriName)
    {
        $uri = VSSystem::getUri();

        if (!isset($uri[1])) {
            return false;
        }

        if (preg_match('/' . $uriName . '/i', $uri, $matches)) {
            return $matches;
        }

        return false;
    }
    public static function matchOnly($uriName)
    {
        $uri = VSSystem::getUri();

        if (!isset($uri[1])) {
            return false;
        }

        if (preg_match('/' . $uriName . '/i', $uri, $matches)) {
            return $matches[1];
        }

        return false;
    }
    public static function allow($uriName)
    {
        $uri = VSSystem::getUri();

        if (!isset($uri[1])) {
            return false;
        }

        if (!preg_match('/' . $uriName . '/i', $uri, $matches)) {
            Alert::make('Page not found');

        }

    }

    public static function pattern($reGex)
    {
        if (!isset($_GET['load'])) {
            return false;
        }

        $uri = $_GET['load'];

        if (preg_match($reGex, $uri)) {
            return true;
        }

        return false;
    }

    public static function length()
    {
        global $cmsUri;

        $total = strlen($cmsUri);

        return $total;
    }

    public static function maxLength($maxLen = 100)
    {
        global $cmsUri;

        $total = strlen($cmsUri);

        $total++;

        if (isset($total)) {
            Alert::make('Page not found');
        }

    }

    public static function onlyWord()
    {
        global $cmsUri;

//        echo $cmsUri;
        //        die();

        if (preg_match('/[\<\>\$]/i', $cmsUri)) {
            Alert::make('Page not found');
        }

    }
}
