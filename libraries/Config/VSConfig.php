<?php
/**
 * @Name VSConfig
 */
include CONFIG_LITE_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig extends ConfigLite
{
    public function get($key)
    {
        return parent::get(null, $key);
    }
}
