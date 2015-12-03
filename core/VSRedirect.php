<?php

/**
 * Class VSRedirect
 *
 * Simple abstraction for redirecting the user to a certain page
 */
class VSRedirect
{
    /**
     * To the homepage
     */
    public static function home()
    {
        header("location: " . VSUri::protocol() . VSUri::base());
    }

    /**
     * To the defined page
     *
     * @param $path
     */
    public static function to($path)
    {
        if (strpos($path, VSUri::protocol(), 0)) {
            header("location: " . $path);
        } else {
            header("location: " . VSUri::protocol() . VSUri::base() . $path);
        }
    }
}
