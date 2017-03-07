<?php
/**
 * Class VSRedirect
 * Simple abstraction for redirecting the user to a certain page.
 * @category Library
 * @package Redirect
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSRedirect
{
    /**
     * Home
     */
    public static function home()
    {
        header("location: " . VSUrl::base());
    }

    /**
     * Admin
     */
    public static function admin()
    {
        header("location: " . BASE_ADMIN);
    }

    /**
     * 301 Redirect (Moved Parmanently)
     * @param $path (string) - path to redirect.
     */
    public static function r301($path)
    {
        header("HTTP/1.1 301 Moved Permanently");
        self::to($path);
    }

    /**
     * Normal redirect to a page (302 Moved Temporary)
     * @param $path (string) - path to redirect.
     */
    public static function to($path)
    {
        // Checking for virtual module
        $path = VSVirtual::getInstance()->translatePath($path);

        // Inject final process
        if(defined('VS_VCMS')) {
            $controllerName = VSController::parse(VSVirtual::getInstance()->translatePath(VSRequest::vs(0)));
            $controller = VSLoad::getInstance()->get($controllerName);
            if($controller instanceof VSControllerPublic) $controller->finalize();
        }

        if (strpos($path, VSRequest::scheme(), 0) !== false) {
            header("location: " . $path);
            exit();
        }
        if (defined('VS_ADMIN')) {
            if ($path != '/') {
                $uri = VSModule::getURI($path);
            }
            header("location: " . VSUrl::base() . BASE_ADMIN . $uri);
        } else {
            if ($path == '/') {
                header("location: " . VSUrl::base());
            } else {
                header("location: " . VSUrl::base() . $path);
            }
        }
        exit();
    }
}
