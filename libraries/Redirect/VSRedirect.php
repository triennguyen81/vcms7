<?php

/**
 * Class VSRedirect
 *
 * Simple abstraction for redirecting the user to a certain page
 */
class VSRedirect
{
    /**
     * Home
     */
    public static function home()
    {
        header("location: " . BASE_URL);
    }

    /**
     * Admin
     */
    public static function admin()
    {
        header("location: " . BASE_ADMIN);
    }

    /**
     * Just 301 redirect
     */
    public static function r301($path)
    {
        header("HTTP/1.1 301 Moved Permanently");
        self::to($path);
    }

    /**
     * To the defined page
     *
     * @param $path
     */
    public static function to($path)
    {
        // Checking for virtual module
        $virtualModel = VSModel::getInstance()->load('Virtual');
        $replace = VSRequest::vs(0);
        if($virtualModel->hasModule($replace)) {
            $moduleName = VSString::getFirstElement($path);
            if($replace != $moduleName && !empty($replace)) {
                $path = str_replace($moduleName,$replace,$path);
            }
        }

        if (strpos($path, VSRequest::scheme(), 0)) {
            header("location: " . $path);
            exit();
        }
        if (defined('VS_ADMIN')) {
            if ($path != '/') {
                $uri = VSString::getModuleURI($path);
            }
            header("location: " . BASE_URL . BASE_ADMIN . $uri);
        } else {
            if ($path == '/') {
                header("location: " . BASE_URL);
            } else {
                header("location: " . BASE_URL . $path);
            }
        }
        exit();
    }
}
