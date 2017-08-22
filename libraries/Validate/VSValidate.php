<?php
/**
 * Class VSValidate
 * VCMS Validator using GUMP vendor.
 * @category Library
 * @package Validate
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since 7.0
 */

class VSValidate implements VSInterfaceLibrary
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

    public function autoLoader()
    {
        $vendors = array(
            'GUMP' => VS_VENDOR_PATH . 'GUMP' . DS . 'gump.class' . PHP_EXT,
        );

        spl_autoload_register(function ($name) use ($vendors) {
            if (isset($vendors[$name])) {
                require_once $vendors[$name];
            }
        });
    }

    public function __construct()
    {
        $this->autoLoader();

        self::$__validator = new GUMP();

        GUMP::add_filter("html_purifier", function ($value, $params = null) {
            return self::filterHTML($value);
        });

        GUMP::add_filter("password_encode", function ($value, $params = null) {
            return VSPassword::hash($value);
        });

        if (defined('VS_ADMIN')) {
            self::$__lang = VSLanguageBackend::getInstance();
        } else {
            self::$__lang = VSLanguagePublic::getInstance();
        }

    }

    public static function isValid($data = array(), $rules = array())
    {
        return GUMP::is_valid($data, $rules);
    }

    public static function filterHTML($html)
    {
        require_once VS_VENDOR_PATH . 'htmlpurifier' . DS . 'library' . DS . 'HTMLPurifier.auto.php';

        $config = HTMLPurifier_Config::createDefault();

        $config->set('Core.Encoding', 'utf-8');
        $config->set('Attr.AllowedFrameTargets', array('_blank'));
        //$config->set('HTML.ForbiddenElements', array('div'));
        $config->set('HTML.SafeObject', 1);
        $config->set('HTML.SafeIframe', true);
        // Allow CSS in style properties of HTML code, example style="display:block"
        $config->set('CSS.AllowTricky', true);
        // Allow YouTube, Vimeo, Google maps, Google Forms
        $config->set('URI.SafeIframeRegexp', '%^(http:|https:|)//(www.|)(youtube(-nocookie|).com/embed/|player.vimeo.com/video/|google.com/maps/embed|maps.google.com/maps|docs.google.com/)%');

        $purifier = new HTMLPurifier($config);

        $cleanHTML = $purifier->purify($html);

        unset($config, $purifier);

        return $cleanHTML;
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

    /**
     * Get error result.
     * @param  VCMS Object $object - Object to identify module.
     * @return array         - Error message (can be translated).
     */
    public static function getErrors($object = null)
    {
        if (empty($object)) {
            throw new Exception(__METHOD__ . " - Could not identify class to get errors");
        }

        $langGroup = VSString::toLower(VSModule::parseModuleName($object));

        // Added by Tony Nguyen so that error message can use multilingal
        $errors    = self::$__validator->errors();
        $errorMsgs = self::$__validator->get_errors_array();

        $errorsResult = array();
        $count        = 0;
        foreach ($errorMsgs as $message) {
            $field          = VSString::removeFirst($errors[$count]['field'], "_", true);
            $key            = $langGroup . "_" . $field . "_" . $errors[$count]['rule'];
            $errorsResult[] = self::$__lang->t($key, $message);
            $count++;
        }

        return $errorsResult;
    }

    public function getErrorFields()
    {
        return self::$__validator->errors();
    }

    /**
     * Check if a variable is empty.
     * @param  mixed  $var
     * @return boolean
     */
    public static function isEmpty($var = null)
    {
        return empty($var);
    }

    /**
     * Check variable is null
     * @param  mixed  $var
     * @return boolean
     */
    public static function isNull($var = null)
    {
        return is_null($var);
    }
}
