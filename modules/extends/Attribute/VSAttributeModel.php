<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';

    protected $_tableGroupData    = TABLE_PREFIX . 'attributes_groups_data';
    protected $_groupDataKey      = 'attributes_groups_data_id';
    protected $_fieldGroupDatafix = 'attributes_groups_data_';

    protected $_tableItem    = TABLE_PREFIX . 'attribute_items';
    protected $_itemKey      = 'attribute_items_id';
    protected $_fieldItemfix = 'attribute_items_';

    protected $_tableValue = TABLE_PREFIX . 'attributes_values_objects';
    protected $_fieldValue = 'attributes_values_objects_';

    protected $_tableDataName   = TABLE_PREFIX . 'attributes_items_objects';
    protected $_fieldDataPrefix = 'attributes_items_objects_';

    protected $_tableDataGroup       = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_fieldDataGroupPrefix = 'attributes_groups_objects_';

    const TYPE_TEXT     = 1;
    const TYPE_TEXTAREA = 2;
    const TYPE_WYSIWYG  = 3;
    const TYPE_LIST     = 4;
    const TYPE_RADIO    = 5;
    const TYPE_CHECKBOX = 6;
    const TYPE_COLOR    = 7;

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_modelItem = VSModel::getInstance()->load($this, "VSAttributeItemModel");
    }

    public function getListTypes()
    {
        return array(
            'text'     => self::TYPE_TEXT,
            'textarea' => self::TYPE_TEXTAREA,
            'wysiwyg'  => self::TYPE_WYSIWYG,
            'list'     => self::TYPE_LIST,
            'radio'    => self::TYPE_RADIO,
            'checkbox' => self::TYPE_CHECKBOX,
            'color'    => self::TYPE_COLOR,
        );
    }

    public function getAll()
    {
        $list = $this->get(array(), array(), "LIMIT 0,10");
        $data = array();

        foreach ($list as $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getAllItem($active = false)
    {

        $sqlString = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "lang = '" . VSLanguageBackend::getInstance()->getContentLanguage()->getCode() . "'" .
        " AND " . $this->_fieldPrefix . "status = 1";

        $data = $this->query($sqlString);

        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }

    public function getAttriByGroup($idGroup)
    {
        if (!$idGroup) {
            return;
        }
        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableGroupData . ' ON ' . $this->_tableName . "." . $this->_primaryKey . "=" . $this->_tableGroupData . "." . $this->_fieldGroupDatafix . "id_attribute" .
        " WHERE " . $this->_fieldGroupDatafix . "id_group = " . $idGroup;
        $data = $this->query($joinSql);
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;

    }

    public function displayHTML($item, $attributeItem = array(), $valueAttribute = array(), $listIdItem = array())
    {

        if (!$item) {
            return;
        }
        $valueDF = '';
        if (empty($valueAttribute)) {
            $valueDF = $item->getValueDefault();
        } else {
            $valueDF = $valueAttribute[$item->getId()];
        }
        // ddd($listIdItem);
        switch ($item->getIdType()) {

            case "1": # Textbox
                return '<label for="attribute_title">' . $item->getTitle() . '</label>
                        <input type="text" hidden="hidden" name="idvalue[]" value="' . $item->getId() . '" />
                        <input type="text" class="form-control inputSlug"  name="value[]" placeholder="" value="' . $valueDF . '"><br/>';
                break;
            case "2": # Textarea
                return '<label for="attribute_title">' . $item->getTitle() . '</label>
                        <input type="text" hidden="hidden" name="idvalue[]" value="' . $item->getId() . '" />
                        <textarea rows="3" class="form-control"  name="value[]" placeholder="">' . $valueDF . '</textarea><br/>';
                break;
            case "3": # WYSWYG
                return '<label for="attribute_WYS">' . $item->getTitle() . '</label>
                <input type="text" hidden="hidden" name="idvalue[]" value="' . $item->getId() . '" />
                <textarea rows="3" class="form-control vcms-rte"  name="value[]" placeholder="">' . $valueDF . '</textarea><br/>';
                break;
            case "4": # Listbox

                $html = '<label for="attribute_title">' . $item->getTitle() . '</label>
                <select name="item[]" class="form-control" size="8" multiple="multiple">';
                foreach ($attributeItem as $vl) {
                    $html .= '<option value="' . $vl->getId() . '" ';
                    if (in_array($vl->getId(), $listIdItem)) {
                        $html .= 'selected="selected"';
                    }

                    $html .= '>' . $vl->getTitle() . '</option>';
                }
                $html .= "</select><br/>";
                return $html;
                break;
            case "5": #Combobox
                $html = '<label for="attribute_title">' . $item->getTitle() . '</label>
                <select name="item[]"  class="form-control" >';
                foreach ($attributeItem as $vl) {
                    $html .= '<option value="' . $vl->getId() . '"';
                    if (in_array($vl->getId(), $listIdItem)) {
                        $html .= 'selected="selected"';
                    }

                    $html .= '>' . $vl->getTitle() . '</option>';
                }
                $html .= "</select><br/>";
                return $html;
                break;
            case "6": # Radio

                $html = '<label for="attribute_title">' . $item->getTitle() . '</label>';
                foreach ($attributeItem as $vl) {
                    $html .= ' <div class="radio">
                                <label class="no-padding">
                                    <input type="radio" name="item[]"';
                    if (in_array($vl->getId(), $listIdItem)) {
                        $html .= 'checked="checked"';
                    }

                    $html .= ' value="' . $vl->getId() . '" class="minimal" /> ' . $vl->getTitle() . '
                                </label>
                    </div>';
                }
                return $html . '<br/>';
                break;
            case "7": # Checkbox

                $html = '<label for="attribute_title">' . $item->getTitle() . '</label>';
                foreach ($attributeItem as $vl) {
                    $html .= '<div class="row"><div class="form-group col-md-4">
                        <label class="checkbox-inline"><input type="checkbox" value="' . $vl->getId() . '" name="item[]"';
                    if (in_array($vl->getId(), $listIdItem)) {
                        $html .= 'checked="checked"';
                    }

                    $html .= '>' . $vl->getTitle() . '</label></div></div>';
                }
                return $html . '<div style="clear:both;"></div>';
                break;
        }
    }

    public function buildHTML($listAttribute = array(), $valueAttribute = array(), $listIdItem = array())
    {
        if (empty($listAttribute)) {
            VSDebug::logError('Add listAttribute error: listAttribute is empty.');
            return;
        }
        //$list=array();
        $html = array();
        //ddd($this->_modelItem);
        // ddd($listAttribute);
        foreach ($listAttribute as $item) {
            $attributeItem = $this->_modelItem->getByIdAttribute($item->getId());
            $html[]        = $this->displayHTML($item, $attributeItem, $valueAttribute, $listIdItem);
        }
        return $html;
    }

    public function getValueAttri($idProduct, $listAttribute = array())
    {
        $sqlString = "SELECT * FROM " . $this->_tableValue;
        $where     = " WHERE " . $this->_fieldValue . "id_product = " . $idProduct;
        if (!empty($listAttribute)) {
            $where .= " AND " . $this->_fieldValue . "id_attribute IN (" . implode(',', $listAttribute) . ")";
        }
        $data   = $this->query($sqlString . $where);
        $values = array();
        foreach ($data as $k => $v) {
            $values[$v[$this->_fieldValue . "id_attribute"]] = $v[$this->_fieldValue . "value"];
        }
        return $values;

    }

    public function getItemAttri($idProduct)
    {
        $sqlString  = "SELECT * FROM " . $this->_tableDataName;
        $where      = "";
        $listIdItem = array();
        if ($idProduct) {
            $where = " WHERE " . $this->_fieldDataPrefix . "id_product = " . $idProduct;
        }

        $data = $this->query($sqlString . $where);
        foreach ($data as $k => $v) {
            $listIdItem[] = $v[$this->_fieldDataPrefix . "id_item"];
        }
        // ddd($listIdItem);
        return $listIdItem;
    }

    public function addItemWithProduct($idProduct, $idItems = array())
    {

        if (empty($idProduct)) {
            VSDebug::logError('Add listAttribute error: idProduct is empty.');
            return;
        }
        $idProduct = intval($idProduct);
        // Beginning transaction
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->_tableDataName . '` WHERE ' .
        $this->_fieldDataPrefix . 'id_product = ?';

        $result = $this->query($deleteSql, array($idProduct));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add item error : delete current relationship error. SQL: ' . $deleteSql);
            return;
        }
        if (!empty($idItems)) {
            // Start building mass insert query
            $data = array(
                $this->_fieldDataPrefix . 'id_product' => $idProduct,
            );
            $arrValues = $arrBind = array();
            foreach ($idItems as $id) {
                $data[$this->_fieldDataPrefix . 'id_item'] = intval($id);

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?)';
            }
            $insertSql = 'INSERT INTO `' . $this->_tableDataName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($idItems, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

    public function addAttriValue($idProduct, $idAttribute = array(), $value = array())
    {
        if (empty($idProduct)) {
            VSDebug::logError('Add product error: idProduct is empty.');
            return;
        }
        $idProduct = intval($idProduct);
        // Beginning transaction
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->_tableValue . '` WHERE ' .
        $this->_fieldValue . 'id_product = ?';

        $result = $this->query($deleteSql, array($idProduct));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add item error : delete current relationship error. SQL: ' . $deleteSql);
            return;
        }
        if (!empty($idAttribute) && !empty($value)) {
            // Start building mass insert query
            $data = array(
                $this->_fieldValue . 'id_product' => $idProduct,
            );
            $arrValues = $arrBind = array();
            foreach ($idAttribute as $key => $vl) {
                $data[$this->_fieldValue . 'id_attribute'] = intval($vl);
                $data[$this->_fieldValue . 'value']        = $value[$key];

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?)';
            }
            $insertSql = 'INSERT INTO `' . $this->_tableValue . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($idItems, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

    public function addGroupWithProduct($idProduct, $idGroup)
    {
        if (empty($idProduct) || empty($idGroup)) {
            VSDebug::logError('Add product error: idProduct is empty or idGroup empty.');
            return;
        }
        $idProduct = intval($idProduct);
        $idGroup   = intval($idGroup);
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->_tableDataGroup . '` WHERE ' .
        $this->_fieldDataGroupPrefix . 'id_product = ?';
        $result = $this->query($deleteSql, array($idProduct));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add item error : delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        // Start building mass insert query
        $data = array(
            $this->_fieldDataGroupPrefix . 'id_product' => $idProduct,
            $this->_fieldDataGroupPrefix . 'id_group'   => $idGroup,
        );
        $arrValues = $arrBind = array();
        $arrValues = array_merge(array_values($data), $arrValues);
        $arrBind[] = '(?,?)';

        $insertSql = 'INSERT INTO `' . $this->_tableDataGroup . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        // ddd($idItems, $data, $arrValues, $arrBind, $insertSql);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
            return;
        }

        $this->end();

        return true;
    }

    public function getIdGroupByProduct($idProduct)
    {
        if (!$idProduct) {
            VSDebug::logError('Add product error: idProduct is empty .');
            return;
        }
        $idProduct = intval($idProduct);
        $this->start();
        // First deleting current relationship
        $selectSql = 'SELECT ' . $this->_fieldDataGroupPrefix . 'id_group' . ' FROM `' . $this->_tableDataGroup . '` WHERE ' .
        $this->_fieldDataGroupPrefix . 'id_product = ?';
        //  ddd($se);
        $result = $this->query($selectSql, array($idProduct));
        foreach ($result as $item) {
            $idGroup = $item[$this->_fieldDataGroupPrefix . 'id_group'];
        }

        $this->end();

        return $idGroup;

    }

}
