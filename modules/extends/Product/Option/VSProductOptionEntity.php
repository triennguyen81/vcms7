<?php
/**
 * Class VSProductOptionEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

 class VSProductOptionEntity extends VSEntity
 {
     private static $__instance     = null;
     private $__optionItems = array();

     public function getItems() {
         return $this->__optionItems;
     }

     public function addItem(VSProductOptionItemEntity $item) {
         // Don't add if items isn't array
         $this->__optionItems[$item->getId()] = $item;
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
