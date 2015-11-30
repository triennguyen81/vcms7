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
        header("location: " . VSConfig::get('URL'));
    }

    /**
     * To the defined page
     *
     * @param $path
     */
    public static function to($path)
    {
        header("location: " . VSConfig::get('URL') . $path);
    }
}
