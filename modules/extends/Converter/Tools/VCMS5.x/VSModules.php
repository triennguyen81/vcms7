<?php
/**
 * Class VSConverterModule
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

require_once __DIR__ . DS . 'VSConverterDB' . PHP_EXT;

class VSConverterModule
{
    const LIST = array(
        'advisory' => array('Contact'),
        'contact'  => array('Contact'),
        'news'     => array('Article'),
        'product'  => array('Article', 'Product'),
        'page'     => array('Article'),
        'file'     => array('File')
    );
}
