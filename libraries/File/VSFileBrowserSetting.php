<?php
/**
 * Class VSFileSetting
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMs 7.5, File 1.1
 */

class VSFileBrowserSetting
{
    private $__object    = 'File';
    private $__objectId  = null;
    private $__group     = 'image';
    private $__alternate = null;
    private $__key       = null;

    private $__limit      = null;
    private $__responsive = true;

    public function toURL()
    {
        return 'browser[object]=' . $this->__object . '&browser[object_id]=' . $this->__objectId .
        '&browser[group]=' . $this->__group . '&browser[responsive]=' . $this->__responsive;
    }

    public function responsive() {
        return $this->__responsive;
    }

    public function alternate()
    {
        return $this->__alternate;
    }

    public function setAlternate($alternate = '')
    {
        $this->__alternate = $alternate;
        return $this;
    }

    public function group()
    {
        return $this->__group;
    }

    public function setGroup($group = 'image')
    {
        $this->__group = strtolower($group);

        return $this;
    }

    public function objectId()
    {
        return $this->__objectId;
    }

    public function setObjectId($objectId = 0)
    {
        $this->__objectId = intval($objectId);
        return $this;
    }

    public function object()
    {
        return $this->__object;
    }

    public function setObject($object = 'File')
    {
        $this->__object = ucfirst($object);

        return $this;
    }

    public function key()
    {
        return $this->__key;
    }

    public function setKey($key = null)
    {
        $this->__key = $key;

        return $this;
    }

    /**
     * Just php magic method.
     * @param  string $method - Name of called method.
     * @param  array $args   - List of arguments.
     * @return mixed
     */
    public function __call($method, $args)
    {
        return $this->__processCall($method, $args);
    }

    private function __processCall($method, $args)
    {
        // Identify the declared property in child class
        $methodType = substr($method, 0, 3);

        if ($methodType == 'set') {
            // Set code
            return $this;
        }

        if (null === $this->__object || null === $this->__group) {
            throw new VSException(__METHOD__ . ' - Object and Group properties of this class has not been set to use this class');
        }

        if (!isset($this->$method)) {
            $moduleSettingKey = $this->__object . '_file';
            $settingPrefix    = '';
            if (!empty($this->__alternate)) {
                $moduleSettingKey = $this->__alternate . '_file';
                $settingPrefix    = '_' . $this->__object;
            }

            $settingKey    = strtolower($moduleSettingKey . $settingPrefix . '_' . $this->__group . '_' . $method);
            $this->$method = VSSetting::s($settingKey, $args[0]);
        }

        return $this->$method;
    }

    public function __construct($properties = array())
    {
        if (isset($properties['object'])) {
            $this->setObject($properties['object']);
        }

        if (isset($properties['object_id'])) {
            $this->setObjectId($properties['object_id']);
        }

        if (isset($properties['group'])) {
            $this->setGroup($properties['group']);
        }

        if (isset($properties['alternate'])) {
            $this->setAlternate($properties['alternate']);
        }

        if (isset($properties['limit'])) {
            $this->__limit = $properties['limit'];
        }

        if (isset($properties['responsive'])) {
            $this->__responsive = $properties['responsive'];
        }

        if (isset($properties['key'])) {
            $this->setKey($properties['key']);
        }
    }
}
