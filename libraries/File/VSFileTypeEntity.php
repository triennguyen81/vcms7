<?php
/**
 * Class VSFileTypeEntity
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeImage' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeObject' . PHP_EXT;

class VSFileTypeEntity extends VSEntity
{
    private $__class = null;

    public function object()
    {
        if (null === $this->__class) {
            $className     = 'VSFileType' . (empty($this->getObject()) ? 'Object' : $this->getObject());
            $this->__class = new $className;
        }

        return $this->__class;
    }

    public function getObject()
    {
        return VSString::toUpper(VSString::getFirst($this->getMimeType()), 'first');
    }
}
