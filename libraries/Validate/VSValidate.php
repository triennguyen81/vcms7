<?php
/**
 * Class VSValidate
 */

require_once VALIDATE_LIBS_PATH;

class VSValidate
{
    private $validator;

    public function __construct()
    {
        $validator = new GUMP();
    }
}
