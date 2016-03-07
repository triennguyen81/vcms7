<?php
/**
 * Class VSValidate
 */

require_once VS_VENDOR_PATH . 'GUMP' . DS . 'gump.class' . PHP_EXT;

class VSValidate
{
    private static $__instance = null;
    private static $__validator;
    private static $__lang;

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

        if (defined('VS_ADMIN')) {
            self::$__lang = VSLanguageBackend::getInstance();
        } else {
            self::$__lang = VSLanguagePublic::getInstance();
        }

    }

    public static function filterRules($rules = array())
    {
        self::$__validator->filter_rules($rules);
    }

    public static function run($data, $rules, $sanitize = true)
    {
        if ($sanitize) {
            $data = self::$__validator->sanitize($data);
        }

        self::$__validator->validation_rules($rules);

        $validated = self::$__validator->run($data);

        return $validated;
    }

    public static function getErrors($object = null)
    {
        if (empty($object)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not identify class to get errors: " . __LINE__);
        }

        $className  = get_class($object);
        $moduleName = VSString::getModuleName($className);
        $langGroup  = strtolower($moduleName);

        // Added by Tony Nguyen so that error message can use multilingal
        $errors       = self::$__validator->get_errors_array();
        $errorsResult = array();

        foreach ($errors as $k => $v) {
            // $key            = $langGroup . "_" . str_replace($langGroup . 's', '', strtolower(str_replace(' ', '', $k))) . '_error';
            $key            = $langGroup . "_" . strtolower(str_replace(' ', '_', $v));
            $errorsResult[] = self::$__lang->t($key, $v);
        }
        // ddd($errorsResult);
        return $errorsResult;
    }

    public function getErrorFields()
    {
        return self::$__validator->errors();
    }
}
