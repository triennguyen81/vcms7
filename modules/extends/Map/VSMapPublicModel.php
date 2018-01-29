<?php
/**
 * Class VSMapPublicModel
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSMap' . PHP_EXT;

class VSMapPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'maps';
    protected $_primaryKey     = 'maps_id';
    protected $_fieldPrefix    = 'maps_';
    //protected $_multipleCategory = true;

    /**
     * get 1 map with key
     * @param  string $key key of map, key allow a-z, A-Z, 0-9 and underscore (_)
     * @return array|object return object map entity if key exist, otherwise an empty array
     */
    public function getByKey($key = '', $autoCreate = false)
    {
        if (empty($key)) {
            VSDebug::logError('Get banner fail because key is empty');
            return false;
        }

        $key      = VSString::filterDataKey($key);
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'lang' => $langCode,
            $this->_fieldPrefix . 'key'  => $key,
        ));

        if (empty($data)) {
            if (false === $autoCreate) {
                return false;
            }

            try {
                // Use parent method to avoid auto language code from backend
                $newMapId = parent::add(array(
                    'key'    => $key,
                    'lang'   => $langCode,
                    'title'  => VSString::convertDataKey2Humanize($key),
                    'status' => 1,
                ));

                $map = $this->getItem($newMapId);
            } catch (VSException $e) {
                VSDebug::logError('Add map in public error: ' . $e->message());
                return false;
            }
        } else {
            $map = $this->parseEntity(current($data));
            if (!$map->getStatus()) {
                return false;
            }

        }

        return $map;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
