<?php
/**
 * Interface for Library class.
 * @category Library
 * @package Interface
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */
// namespace Library;

 interface VSInterfaceLibrary {
     /**
      * All library implement this interface must have autoLoader method. This
      * is for saving resource.
      * @author BabyWolf (Tony Nguyen)
      */
     public function autoLoader();
 }
