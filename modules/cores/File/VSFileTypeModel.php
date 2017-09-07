<?php
/**
 * Class VSFileTypeModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, File 1.1
 */

class VSFileTypeModel extends VSFileType {
    public function getAll()
    {
         $elements = array();
         $data     = $this->getPaging($elements);
         $types = $this->parseEntities($data);

         return $types;
    }
}
