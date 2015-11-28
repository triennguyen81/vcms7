<?php
/**
 * @Name VSConfig
 */
include CONFIG_LITE_PATH;

class VSConfig extends ConfigLite
{
    public function get($key)
    {
        return parent::get(null, $key);
    }
}
