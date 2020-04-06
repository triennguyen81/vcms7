<?php
/**
 * Class VSUserRegisterHandler
 * Handling data and state of register process.
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4
 */

class VSUserRegisterHandler
{
    private static $__instance = null;

    /**
     * Key to store session of register data
     */
    const SESSION_KEY = 'user_register';

    /**
     * Input register data from user
     *
     * @var array
     */
    private $__data = [
        'is_error' => null,
        'is_success' => null,
    ];

    /**
     * Flush all register error state
     *
     * @return void
     */
    public static function flush()
    {
        $instance = self::getInstance();
        $instance->__data = [];

        VSSession::forget(self::SESSION_KEY);

        return $instance;
    }

    /**
     * Save all data to session.
     *
     * @return self
     */
    public static function save():self
    {
        $instance = self::getInstance();

        VSSession::set(self::SESSION_KEY, $instance->__data);

        return $instance;
    }

    /**
     * Check if there is error state.
     *
     * @return boolean
     */
    public static function hasError():bool
    {
        $instance = self::getInstance();

        return true === $instance->__data['is_error'];
    }

    /**
     * Remove success state.
     *
     * @return self
     */
    public static function removeSuccessState(): self
    {
        $instance = self::getInstance();
        $instance->__data['is_success'] = null;
        self::save();

        return $instance;
    }

    /**
     * Check if register is success.
     *
     * @return boolean
     */
    public static function isSuccess(): boolean
    {
        $instance = self::getInstance();
        return true === $instance->__data['is_success'];
    }

    /**
     * Flag success state.
     *
     * @return self
     */
    public static function flagSuccess(): self
    {
        $instance = self::getInstance();
        // Error and register data should be empty
        self::flush();

        $instance->__data['is_error'] = false;
        $instance->__data['is_success'] = true;
        self::save();

        return $instance;
    }

    /**
     * Flag error state of register proccess.
     *
     * @return self
     */
    public static function flagError(): self
    {
        $instance = self::getInstance();
        $instance->__data['is_error'] = true;
        $instance->__data['is_success'] = false;
        
        self::save();

        return $instance;
    }

    /**
     * Get all register data or by specifed key.
     *
     * @return mixed
     */
    public static function getData($key = '')
    {
        $instance = self::getInstance();

        if(empty($key)) return $instance->__data['data'];

        return $instance->__data['data'][$key];
    }

    /**
     * Set register input data
     *
     * @param string $key
     * @param string $value
     * @return self
     */
    public static function setData($key = '', $value = ''):self {
        $instance = self::getInstance();

        if (empty($key)) {
            return $instance;
        }

        $instance->__data['data'][$key] = $value;
        self::save();

        return $instance;
    }

    /**
     * Retrieve register data by specified key.
     *
     * @param string $key
     * @return mixed
     */
    public static function get($key = ''): ?mixed
    {
        $instance = self::getInstance();

        return $instance->__data[$key];
    }

    /**
     * Set register data by specified key.
     *
     * @param string $key
     * @param string $value
     * @return self
     */
    public static function set($key = '', $value = ''): self
    {
        $instance = self::getInstance();

        if (empty($key)) {
            return $instance;
        }

        $instance->__data[$key] = $value;
        self::save();

        return $instance;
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

    public function loadData()
    {
        $this->__data = VSSession::get(self::SESSION_KEY);
    }

    public function __toString()
    {
        return '';
    }

    private function __construct()
    {
        $this->loadData();
    }
}
