<?php
/**
 * Class VSSeoHreflangModel
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, SEO 1.1
 */

class VSSeoHreflangModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'seo_hreflangs';
    protected $_primaryKey     = 'seo_hreflangs_id';
    protected $_fieldPrefix    = 'seo_hreflangs_';

    /**
     * Change object id of hreflangs in same group.
     * @param  VSSeoHreflangEntity $hreflang - Hreflang to identify its group.
     * @param  integer $objectId - New id to change.
     */
    public function changeObjectId(VSSeoHreflangEntity $hreflang, $objectId = 0) {
        $objectId = intval($objectId);
        $sql = 'UPDATE '.$this->_tableName.'
            SET '.$this->_fieldPrefix.'object_id = ?
            WHERE '.$this->_fieldPrefix.'object_type = ?
            AND '.$this->_fieldPrefix.'object_id = ?';
        $this->query($sql, [$objectId, $hreflang->getObjectType(), $hreflang->getObjectId()]);

        $this->updateField($hreflang->getId(), 'alternative_id', $objectId);
    }

    /**
     * Get hreflang items by list of alternative id.
     * @param  array  $ids
     * @return array
     */
    public function getByAlternativeIds($ids = []) {
        $ids = VSArray::removeNull($ids);
        if(empty($ids)) return [];

        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'alternative_id IN ('.VSString::implode(',', $ids).')';
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get all alternative items by hreflang item.
     * @param  VSSeoHreflangEntity $item
     * @return array - List of hreflang alternative items.
     */
    public function getByItem(VSSeoHreflangEntity $item)
    {
        $modelObject = VSModel::load($item->getObjectType());

        $data = $this->get([], [
            $this->_fieldPrefix . 'object_type' => $item->getObjectType(),
            $this->_fieldPrefix . 'object_id'   => $item->getObjectId(),
        ]);

        $objectIds = [];
        $hreflangItems = [];
        foreach ($data as $row) {
            $hreflang                                    = $this->parseEntity($row);
            $hreflangItems[$hreflang->getAlternativeId()] = $hreflang;

            $objectIds[] = $hreflang->getAlternativeId();
        }

        $objects = $modelObject->getByIds($objectIds);
        foreach($objectIds as $objectId) {
            if(empty($hreflangItems[$objectId]) || empty($objects[$objectId])) continue;

            $hreflang = $hreflangItems[$objectId];
            $hreflang->setObject($objects[$objectId]);
            $hreflangItems[$hreflang->getLanguageCode()] = $hreflang;
        }

        return $hreflangItems;
    }

    /**
     * Get all alternative items of hreflang by specified object.
     * @param  VSEntity $object
     * @return array - List of hreflang alternative items.
     */
    public function getByObject(VSEntity $object)
    {
        $objectType = VSModule::parseName($object);
        $data       = $this->first([], [
            $this->_fieldPrefix . 'object_type'    => $objectType,
            $this->_fieldPrefix . 'alternative_id' => $object->getId(),
        ]);

        if(false === $data) return false;

        $hrefLangItem = $this->parseEntity($data);

        return $this->getByItem($hrefLangItem);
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

    public function getAll($active = false)
    {
        // $elements = array();
        // $where    = array($this->_fieldPrefix . '' => );
        // if ($active) {
        //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        // }
        // $elements['where'] = $where;
        // $elements['pagesize'] = ;
        //
        // $data     = $this->getPagingData($elements);
        // $items = array();
        // foreach ($data as $k => $v) {
        //     $item                     = clone $this->_entity->init($v);
        //     $items[$item->getId()] = $item;
        // }
        //
        // $this->_items = array_merge($items, $this->_items);
        //
        // return $items;
    }
}
