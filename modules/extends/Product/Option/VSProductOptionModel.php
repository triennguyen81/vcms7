<?php
/**
 * Class VSProductOptionModel
 * @category Module
 * @package Prouduct
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 2.0
 * @since VCMS 7.1
 */

class VSProductOptionModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'product_options';
    protected $_primaryKey = 'product_options_id';
    protected $_fieldPrefix = 'product_options_';

    public $modelItem = null;
    //protected $_multipleCategory = true;

    /**
     * Add options to product or edit options of a product by specified product id.
     *
     * @param integer $productId
     * @param array $data
     * @return void
     */
    public function updateByProductId($productId = 0, $data = [])
    {
        if (empty($data) || empty($productId)) {
            return;
        }

        foreach ($data as $dataOption) {
            // Ignore adding option if title is empty
            if (empty($dataOption['title']) || empty($dataOption['type']) || empty($dataOption['items'])) {
                continue;
            }

            $dataOption['product_id'] = $productId;
            if(empty($dataOption['id'])) {
                $optionId = $this->add($dataOption);
            }
            else {
                $this->edit($dataOption['id'], $dataOption);
            }

            // Add items to option
            $itemOrder = 0;
            foreach ($dataOption['items'] as $dataOptionItem) {
                // Ignore duplicate product in option items
                $dataOptionItem['option_id'] = $optionId;
                $dataOptionItem['type'] = $dataOption['type'];
                $dataOptionItem['order'] = $itemOrder;

                if(empty($dataOptionItem['item_id'])) $this->modelItem->add($dataOptionItem);
                else $this->modelItem->edit($dataOptionItem['item_id'], $dataOptionItem);

                $itemOrder++;
            }
        }
    }

    /**
     * Get product options by product id.
     * @param  string $productId - Product id.
     * @return array            - List of VSProductOptionEntity
     */
    public function getByProductId($productId = '')
    {
        $data = $this->get([], [
            $this->_fieldPrefix . 'product_id' => intval($productId),
        ]);

        $options = $this->parseEntities($data);
        // Add items to options
        $this->modelItem->loadByOptions($options);

        return $options;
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

    public function getItemModel()
    {
        return $this->modelItem;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->modelItem = VSModel::load($this, 'OptionItem');
    }

    public function getAll($active = false)
    {
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
        //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
        //
        //  $this->_items = array_merge($items, $this->_items);
        //
        //  return $items;
    }
}
