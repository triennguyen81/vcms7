<?php
/**
 * Class VSLabelPublicModel
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */

class VSLabelPublicModel extends VSBinaryTree {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'labels';
     protected $_primaryKey     = 'labels_id';
     protected $_fieldPrefix    = 'labels_';
     protected $_keyField    = 'labels_key';
     protected $_multipleCategory = true;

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

     /**
      * Getting root label of a module.
      * @return VSLabelEntity - root label of module.
      */
     public function getModuleRootLabel($moduleName = "")
     {
         $moduleName = ucfirst($moduleName);

         if (isset($this->_rootModules[$moduleName])) {
             return $this->_rootModules[$moduleName];
         }

         $key    = strtolower($moduleName);
         $rootId = $this->_getRoot();
         $data   = $this->get(array(), array(
             $this->_fieldPrefix . 'parent_id' => $rootId,
             $this->_keyField                  => $key,
         ));

         if (!empty($data)) {
             $node                            = clone $this->_entity->init(current($data));
             $this->_items[$node->getId()]    = $node;
             $this->_rootModules[$moduleName] = $node;
             return $node;
         }

         // Root label doesn't existed?
         $data = array(
             $this->_keyField              => $key,
             $this->_fieldPrefix . 'title' => $moduleName,
         );
         $itemId                          = $this->_appendChild($rootId, $data);
         $node                            = $this->_getNode($itemId);
         $this->_rootModules[$moduleName] = $node;

         return $node;
     }

     /**
      * Getting all module labels.
      * @return array - all labels entity of module
      */
     public function getModuleLabels($arg = null)
     {
         if (empty($arg)) {
             throw new VSException("Argument must be specified to get labels");
         }

         // Identify class name
         if (is_object($arg)) {
             $className = get_class($arg);
         } else {
             $className = $arg;
         }

         $moduleName = ucfirst(VSModule::parse($className));
         // First getting root module label
         $rootLabel = $this->getModuleRootLabel($moduleName);
         $rootLabel->setKey('@' . $moduleName);
         $levels = $this->_getLevels($rootLabel->getId());

         $labels = array();
         foreach ($levels as $id => $level) {
             $node = $this->_items[$id];
             if($node->isRoot()) continue;
             $node->setLevel($level - 1);
             $labels[$id] = $this->_items[$id];
         }

         return $labels;
     }
}
