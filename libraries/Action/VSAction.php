<?php
/**
 * Class VSAction
 * This class for handle action tracking.
 * @category Library
 * @package Action
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1
 */

class VSAction {
    const SAVE_PATH = VS_CACHE_PATH . 'actions' . DS;

    public static function removeById($moduleName, $id = 0) {
        $savePath = self::SAVE_PATH.$moduleName.'.json';
        $data = VSJson::decodeFile($savePath);
        if(isset($data[$id])) {
            unset($data[$id]);

            VSJson::encodeFile($savePath, $data);
            return true;
        }

        return false;
    }

    public static function load($moduleName) {
        $savePath = self::SAVE_PATH.$moduleName.'.json';
        if(!VSFile::exists($savePath)) return [];

        $data = VSJson::decodeFile($savePath);
        if(is_array($data)) return $data;

        return [];
    }

    public static function save($moduleName, $data = []) {
        $savePath = self::SAVE_PATH.$moduleName.'.json';

        $data = $data+self::load($moduleName);
        // Make sure empty key will not be saved
        unset($data['']);

        VSJson::encodeFile($savePath, $data);
    }
}
