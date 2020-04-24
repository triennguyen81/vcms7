<?php
/**
 * Class VSJson
 * @category Library
 * @package Json
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.1
 */

class VSJson
{
    /**
     * Max depth of json encode/decode.
     */
    const MAX_DEPTH = 512;
    /**
     * Json default decode type (true), return array.
     */
    const DEFAULT_TYPE = true;
    /**
     * Json default options.
     */
    const DEFAULT_OPTIONS = 0;

    private static $__instance = null;
    private static $__decoded  = [];
    /**
     * Path to json folder of VCMS.
     * @var string
     */
    private static $__path = VS_CONFIG_PATH . 'json' . DS;

    /**
     * Function to handler callback process that will response JSON.
     * @param  string $callback - Callback function for the process.
     * @param  object $model    - A model to handle transaction.
     */
    public static function process($callback, $model = null)
    {
        $result = ['status' => true, 'message' => ''];

        try {
            $data = $callback($result);
            if (null !== $data) {
                if (is_array($data)) {
                    $result = VSArray::merge($result, $data);
                } else {
                    throw new VSException(__METHOD__ . ' - Return data is not valid');
                }

            }
        } catch (VSException $e) {
            if (!empty($model) && $model instanceof VSModel) {
                $model->back();
            }

            $result['status']  = false;
            $result['message'] = $e->message();
        }

        self::response($result);
    }

    public static function inputFile($path) {
        return file_get_contents($path);
    }

    /**
     * Get JSON input data.
     * @param  string or integer $key - Key to fetch data.
     * @return mixed
     */
    public static function input($key = null)
    {
        $data = self::decode(VSRequest::body(), true);

        if (null !== $key) {
            return $data[$key];
        }

        return $data;
    }

    /**
     * Get the json error type.
     * @return array - Json error type with index is error code, value is error constant.
     */
    private static function __getError()
    {
        $constants   = get_defined_constants(true);
        $json_errors = array();
        foreach ($constants['json'] as $name => $value) {
            if (!strncmp($name, 'JSON_ERROR_', 11)) {
                $json_errors[$value] = $name;
            }
        }

        return $json_errors;
    }

    /**
     * Decode a json data, default decode type is to array.
     * @param  string $json    - String of json data. {'a': 1, 'b': 2}
     * @param  boolean $type    - TRUE if not specified.
     * @param  integer $depth   - Depth to decode of recursive limit.
     * @param  integer $options - Bitmask of JSON decode options. @see http://php.net/manual/en/function.json-decode.php
     * @return value of encoded in json.
     */
    public static function decode($json = '', $type = null, $depth = null, $options = null)
    {
        if (empty($json)) {
            return false;
        }

        $type    = is_null($type) ? (self::DEFAULT_TYPE) : $type;
        $depth   = is_null($depth) ? (self::MAX_DEPTH) : $depth;
        $options = is_null($options) ? (self::DEFAULT_OPTIONS) : $options;

        $result = json_decode($json, $type, $depth, $options);
        if ($result === null) {
            $error = self::__getError()[json_last_error()];
            throw new VSException(__METHOD__ . ' - Json decode error: ' . $error);
        }

        return $result;
    }

    /**
     * Get the internal path folder contain json files in VCMS.
     * @param  string $name - Name of file without extension.
     * @return string       - Full path to json file.
     */
    private static function __getInternalPath($name = '')
    {
        return self::$__path . $name . JSON_EXT;
    }

    /**
     * Validate json file path to determine automatically of specified name or full path.
     * @param  string $path - Path to validate.
     * @return string       - Path after complied.
     */
    public static function __pathValidate($path = '')
    {
        if (empty($path)) {
            return false;
        }

        // First checking if path is full path
        $isFullPath = strpos($path, DS);

        if ($isFullPath === false) {
            $path = self::__getInternalPath($path);
        }

        $ext = VSString::getLast($path, '.');
        if ($ext != substr(JSON_EXT, 1)) {
            $path .= JSON_EXT;
        }

        if (!file_exists($path)) {
            throw new VSException(__METHOD__ . ' - The file does not exist: ' . $path);
        }

        return $path;
    }

    /**
     * Decode json file, default decode type is to array.
     * @param  string $path    - Path of file to decode.
     * @param  boolean $type    - TRUE if not specified.
     * @param  integer $depth   - Depth to decode of recursive limit.
     * @param  integer $options - Bitmask of JSON decode options. @see http://php.net/manual/en/function.json-decode.php
     * @return value of encoded in json.
     */
    public static function decodeFile($path = '', $type = null, $depth = null, $options = null)
    {
        if (empty($path)) {
            throw new VSException(__METHOD__ . ' - Path is empty!');
        }

        $path = self::__pathValidate($path);

        // Make caching array
        $key = VSString::getLast($path);
        if (isset(self::$__decoded[$key])) {
            return self::$__decoded[$key];
        }

        set_error_handler(function ($errno, $errstr) use (&$errorMessage, &$errorCode) {
            $errorMessage = $errstr;
            $errorCode    = $errno;
        });

        $content = file_get_contents($path);

        restore_error_handler();

        if (null !== $errorMessage) {
            throw new VSException(__METHOD__ . ' - Json decode file error: ' . $errorMessage . ' (' . $errorCode . ')');
        }

        $result = self::decode($content, $type, $depth, $options);

        self::$__decoded[$key] = $result;

        return $result;
    }

    /**
     * HTTP response a jason data. This function will exit application.
     * @param  array $data - Array of data to return to jason type.
     */
    public static function response($data)
    {
        $jsonString = is_array($data)?self::encode($data):$data;

        header('Content-Type: application/json');
        echo $jsonString;
        exit();
    }

    /**
     * Encode data to jason data type.
     * @param  mixed $data    - Data to encode.
     * @param  integer $options - Bitmask of JSON decode options. @see http://php.net/manual/en/function.json-encode.php
     * @param  integer $depth   - Depth to decode of recursive limit.
     * @return string          - String of jason data type.
     */
    public static function encode($data, $options = null, $depth = null)
    {
        if (empty($data)) {
            return false;
        }

        $depth   = is_null($depth) ? (self::MAX_DEPTH) : $depth;
        $options = is_null($options) ? (self::DEFAULT_OPTIONS) : $options;

        $result = json_encode($data, $options, $depth);
        if ($result === false) {
            $error = self::__getError()[json_last_error()];
            throw new VSException(__METHOD__ . ' - Json encode error: ' . $error);
        }

        return $result;
    }

    /**
     * Encode data to jason file.
     * @param  mixed $data    - Data to encode file.
     * @param  string $path    - Path to file.
     * @param  integer $options - Bitmask of JSON decode options. @see http://php.net/manual/en/function.json-encode.php
     * @param  integer $depth   - Depth to decode of recursive limit.
     * @return boolean          - return true if success, false ortherwise
     */
    public static function encodeFile($path, $data, $options = null, $depth = null)
    {
        if (empty($path)) {
            throw new VSException(__METHOD__ . ' - Path is empty!');
        }

        if (!file_exists($dir = dirname($path))) {
            mkdir($dir, 0777, true);
        }

        $content = self::encode($data);

        $errorMessage = null;
        $errorCode    = 0;

        set_error_handler(function ($errno, $errstr) use (&$errorMessage, &$errorCode) {
            $errorMessage = $errstr;
            $errorCode    = $errno;
        });

        file_put_contents($path, $content);

        restore_error_handler();

        if (null !== $errorMessage) {
            throw new VSException(__METHOD__ . ' - Json encode file error: ' . $errorMessage . ' (' . $errorCode . ')');
        }

        return true;
    }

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

    }

}
