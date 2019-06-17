<?php
/**
 * Class VSConverterModule
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSConverterModule
{
    const LIST_MODS = array(
        'advisory' => ['Contact'],
        'contact'  => ['Contact'],
        'news'     => ['Article'],
        'product'  => ['Article', 'Product'],
        'page'     => ['Article'],
        'file'     => ['File'],
    );
}
