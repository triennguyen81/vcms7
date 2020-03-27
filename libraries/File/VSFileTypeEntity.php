<?php
/**
 * Class VSFileTypeEntity
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

require_once __DIR__ . DS . 'Format' . DS . 'VSFileTypeImage' . PHP_EXT;
require_once __DIR__ . DS . 'Format' . DS . 'VSFileTypeObject' . PHP_EXT;

class VSFileTypeEntity extends VSEntity
{
    private $__class = null;

    public function canCreateThumb() {
        return $this->object()->canCreateThumb();
    }

    public function object()
    {
        if (null === $this->__class) {
            $className     = 'VSFileType' . (empty($this->getObject()) ? 'Object' : $this->getObject());
            // Fix error when admin insert file type with control class not existed
            if(!VSSystem::hasClass($className)) $className = 'VSFileTypeObject';

            $this->__class = new $className;
        }

        return $this->__class;
    }
}
