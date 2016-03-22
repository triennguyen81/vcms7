<?php
/**
 * Class VSPathModel
 * @author BabyWolf (Tony Nguyen)
 */

class VSPathModel extends VSPath
{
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
        parent::__construct();
    }

    /**
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function editField($itemId = 0, $field = '', $value = '')
    {
        $data = array($field => $value);
        $this->edit($itemId,$data);
        $item = $this->getItem($itemId,true);
        if($field == $this->_fieldPrefix.'alias')
            return $item->getAlias();

        return $item->getReal();
    }

    private function __doInputSlug(&$slug = "") {
        $slug = trim($slug,"/");
        $parts = explode("/",$slug);
        foreach($parts as $k => $v) {
            $parts[$k] = VSString::slugify($v);
        }

        $slug = implode("/",$parts);

        return $slug;
    }

    public function edit($pathId=0,$data=array()) {
        $pathId = intval($pathId);
        if(empty($pathId) || empty($data)) {
            throw new VSException(
                "Không thể xác định đường dẫn hoặc dữ liệu cần update rỗng",
                'path_update_null'
            );
        }
        // Building real and make sure it must be slugify

        $real = $this->__doInputSlug($data[$this->_fieldPrefix.'real']);
        if($this->__realExist($real,$pathId)) {
            throw new VSException(
                "Đường dẫn thực bị trùng lặp với đường dẫn khác đang có",
                'path_edit_real_duplicate'
            );
        }

        $path = $this->getItem($pathId);
        $oldAlias = $path->getAlias();
        $alias = $this->__doInputSlug($data[$this->_fieldPrefix.'alias']);
        if($oldAlias != $alias) {
            $itemSlug = VSString::getLastElement($alias);
            $data[$this->_fieldPrefix.'item_slug'] = $itemSlug;
            $duplicatedCount = $this->getDuplicatedCount($itemSlug);
            $data[$this->_fieldPrefix.'duplicated_count'] = $duplicatedCount+1;

            if($this->__aliasExist($alias,$pathId)) {
                if(substr_count($alias,"/") < 1) {
                    $alias = $itemSlug."-".($duplicatedCount);
                }
                else {
                    $slashPos = intval(strrpos($alias,"/"));
                    $alias = substr($alias,0,$slashPos+1);
                    $alias .= $itemSlug."-".$duplicatedCount;
                }
                $data[$this->_fieldPrefix.'alias'] = $alias;
            }
        }

        parent::edit($pathId, $data);
    }

    private function __realExist($real="",$ignoreId=0) {
        if(!empty($ignoreId)) $extraSql = " AND ".$this->_primaryKey." <> ".intval($ignoreId);

        $result = $this->count($this->_fieldPrefix."real='".$real."'".$extraSql);
        if($result > 0) return true;

        return false;
    }

    private function __aliasExist($alias="",$ignoreId=0) {
        if(!empty($ignoreId)) $extraSql = " AND ".$this->_primaryKey." <> ".intval($ignoreId);
        $result = $this->count($this->_fieldPrefix."alias='".$alias."'".$extraSql);
        if($result > 0) return true;

        return false;
    }

    public function add($data=array()) {
        $data[$this->_fieldPrefix.'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $alias = $this->__doInputSlug($data[$this->_fieldPrefix.'alias']);

        // Identify item slug field if this field value not passed
        if(empty($data[$this->_fieldPrefix.'item_slug'])) {
            $data[$this->_fieldPrefix.'item_slug'] = VSString::getLastElement($alias);
        }

        // Get duplicated count for item slug
        $itemSlug = $data[$this->_fieldPrefix.'item_slug'];
        $duplicatedCount = $this->getDuplicatedCount($itemSlug);
        $data[$this->_fieldPrefix.'duplicated_count'] = $duplicatedCount+1;

        // Check if real path is already existed
        $real = $this->__doInputSlug($data[$this->_fieldPrefix.'real']);
        if($this->__realExist($real)) {
            throw new VSException(
                "Đường dẫn thực này đã tồn tại, vui lòng tìm kiếm và chỉnh sửa",
                'path_real_add_exist'
            );
        }

        // Check if alias path is already existed
        if($this->__aliasExist($alias)) {
            if(substr_count($alias,"/") < 1) {
                $alias = $itemSlug."-".($duplicatedCount);
            }
            else {
                $slashPos = intval(strrpos($alias,"/"));
                $alias = substr($alias,0,$slashPos+1);
                $alias .= $itemSlug."-".$duplicatedCount;
            }
            $data[$this->_fieldPrefix.'alias'] = $alias;
        }

        return parent::add($data);
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'][$this->_fieldPrefix.'status'] = 1;
        }
        $elms['where'][$this->_fieldPrefix.'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $elms['order'] = $this->_fieldPrefix.'alias';

        $pathData = $this->getPaging($elms);
        $paths = array();
        foreach ($pathData as $k => $v) {
            $path = clone $this->_entity->init($v);
            $paths[$path->getId()] = $path;
        }

        $this->_items = array_merge($paths,$this->_items);

        return $paths;
    }
}
