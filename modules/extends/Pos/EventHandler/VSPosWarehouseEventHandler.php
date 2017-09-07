<?php
/**
 * Class VSPosWarehouseEventHandler
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, 1.0
 */

 class VSPosWarehouseEventHandler extends VSEventHandler implements VSEventHandlerInterface {
     public function __construct() {
         parent::__construct();
     }

     public function init() {
         VSEvent::listen('admin/warehouse/list','VSPosWarehouseEventHandler::getWarehouseFilters');
     }

     /**
      * A trigger called when warehouse list page processing.
      */
     public static function getWarehouseFilters() {
         $modelPos = VSModel::getInstance()->load('Pos');
         $user = VSAdmin::getInstance()->getAuthenticated();

         $filters['ids'] = $modelPos->getWarehouseIdsByUser($user);

         return $filters;
     }
 }
