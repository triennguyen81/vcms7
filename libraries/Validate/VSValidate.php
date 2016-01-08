<?php
/**
 * Class VSValidate
 */

require_once VALIDATE_LIBS_PATH;

class VSValidate
{
    private static $__instance = null;
    private static $__validator;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        self::$__validator = new GUMP();
    }

    public static function run($data, $rules)
    {
        $data = self::$__validator->sanitize($data);

        self::$__validator->validation_rules($rules);

        $validated = self::$__validator->run($data);

        return $validated;
    }

    public static function getErrors()
    {
        return self::$__validator->get_errors_array();
    }
}
