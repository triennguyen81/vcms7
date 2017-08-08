<?php
/**
 * Class VSFile
 * @since 7.0
 */

class VSFile extends VSModelBackend implements VSInterfaceLibrary
{
    protected $_tableName        = TABLE_PREFIX . "files";
    protected $_dataTableName    = TABLE_PREFIX . "file_data";
    protected $_primaryKey       = "files_id";
    protected $_fieldPrefix      = "files_";
    protected $_dataFieldPrefix  = "file_data_";
    private static $__instance   = null;
    protected $_entityHasParents = true;

    public function folderHasFile(VSCategoryEntity $folder) {
        $result = $this->count($this->_fieldPrefix.'categories_id='.$folder->getId());

        return $result > 0;
    }

    /**
     * Put content to a file.
     * @param  string $path    - Path to file to put content.
     * @param  string $content
     * @return integer - Can be boolean in some case.
     * @author BabyWolf (Tony Nguyen)
     * @see http://php.net/manual/en/function.file-put-contents.php
     */
    public static function createContent($path, $content = "") {
        return file_put_contents($path, $content);
    }

    /**
     * Get content of file.
     * @param  string $path - Path go get file content.
     * @return string       - File content.
     * @author BabyWolf (Tony Nguyen)
     * @see http://php.net/manual/en/function.file-get-contents.php
     */
    public static function getContent($path) {
        return file_get_contents($path);
    }

    /**
     * Write content to a file with specific path.
     * @param  string $path
     * @param  string $content
     * @return boolean
     * @author BabyWolf (Tony Nguyen)
     */
    public static function write($path = "", $content = "") {
        if(empty($path)) return false;

        $fp = fopen($path, 'w');
        fwrite($fp, $content);
        fclose($fp);
        chmod($path, 0644);

        return true;
    }

    public static function unlink($path) {
        return unlink($path);
    }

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

        $this->autoLoader();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Autoloader implement. @see VSInterfaceLibrary
     * @author BabyWolf (Tony Nguyen)
     */
    public function autoLoader()
    {
        $vendors = array(
            'PHPExcel' => VS_VENDOR_PATH . 'Excel' . DS . 'PHPExcel' . PHP_EXT,
            'FS'       => VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'FS' . PHP_EXT,
        );

        spl_autoload_register(function ($name) use ($vendors) {
            if (isset($vendors[$name])) {
                require_once $vendors[$name];
            }
        });
    }

    private function __checkDataExist($filesId, $objectType, $itemId)
    {
        $filesId    = intval($filesId);
        $objectType = $this->__filterObjectType($objectType);
        $itemId     = intval($itemId);
        $file       = $this->getItem($filesId);

        if (!$file) {
            throw new VSException(sprintf('File #%d không tồn tại', $filesId), 'file_not_exist');
        }

        $fileData = $this->get(
            array(
                $this->_dataFieldPrefix . $this->_primaryKey,
            ),
            array(
                $this->_dataFieldPrefix . $this->_primaryKey => $filesId,
                $this->_dataFieldPrefix . 'object_type'      => $this->__filterObjectType($objectType),
                $this->_dataFieldPrefix . 'item_id'          => intval($itemId),
            ),
            '', $this->_dataTableName
        );

        if (!$fileData) {
            throw new VSException('File [%s] chưa được kết nối với đối tượng [%s#%d]', 'file_data_representative_not_exist', $file->getFileName(), $objectType, $itemId);
        }
    }
    private function __getStringDataFields()
    {
        $dataFiledsSelect = array(
            // $this->_dataTableName . '.' . $this->_dataFieldPrefix . $this->_primaryKey,
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'item_id',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'order',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'representative',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'title',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'description',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'alt',
            $this->_dataTableName . '.' . $this->_dataFieldPrefix . 'url',
        );
        return implode(',', $dataFiledsSelect);
    }

    private function __getJoinOn()
    {
        return $this->_tableName . '.' . $this->_primaryKey . '=' . $this->_dataTableName . '.' . $this->_dataFieldPrefix . $this->_primaryKey;
    }

    private function __filterObjectType($objectType)
    {
        return preg_replace("/[^a-zA-Z0-9_]+/", '', $objectType);
    }

    public function getAll($cateId)
    {
        $list = $this->get(
            array(),
            array($this->_fieldPrefix . 'categories_id' => $cateId),
            'ORDER BY ' . $this->_primaryKey . ' DESC'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }

    public function getByListIds($listIds)
    {
        if (empty($listIds)) {
            return array();
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName
        . ' WHERE `' . $this->_primaryKey . '` IN (' . implode(',', $listIds) . ')'
        . ' ORDER BY ' . $this->_fieldPrefix . 'name';

        $list = $this->query($selectQuery);
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }

    public function getFileIdByData($objectType, $itemId)
    {
        if (empty($objectType) || empty($itemId)) {
            return array();
        }

        $selectQuery = 'SELECT ' . $this->_dataFieldPrefix . $this->_primaryKey . ' FROM ' . $this->_dataTableName
        . ' WHERE ' . $this->_dataFieldPrefix . 'object_type=\'' . $this->__filterObjectType($objectType) . '\''
        . ' AND ' . $this->_dataFieldPrefix . 'item_id=' . intval($itemId);

        $list = $this->query($selectQuery);
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_dataFieldPrefix . $this->_primaryKey];
        }

        return $data;
    }

    public function getDataByListIds($objectType, $itemId, $listIds = array())
    {
        if (empty($listIds) && empty($itemId)) {
            return array();
        }

        $dataWhere = '';
        if (!empty($itemId)) {
            $arrWhere[] = $this->_dataFieldPrefix . 'object_type=\'' . $this->__filterObjectType($objectType) . '\''
            . ' AND ' . $this->_dataFieldPrefix . 'item_id=' . intval($itemId);
        }

        $listIdWhere = '';
        if (!empty($listIds)) {
            $arrWhere[] = '`' . $this->_primaryKey . '` IN (' . implode(',', $listIds) . ')';
        }

        $selectQuery = 'SELECT ' . $this->_tableName . '.*,' . $this->__getStringDataFields() . ' FROM ' . $this->_tableName
        . ' LEFT JOIN ' . $this->_dataTableName . ' ON ' . $this->__getJoinOn()
        . ' WHERE ' . implode(' AND ', $arrWhere)
        . ' ORDER BY ' . $this->_dataFieldPrefix . 'order DESC';

        $list = $this->query($selectQuery);
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v, "", $this->_dataFieldPrefix);
        }

        return $data;
    }

    public function getRepresentative($objectType, $listItemIds)
    {
        if (empty($listItemIds)) {
            return array();
        }

        $selectQuery = 'SELECT ' . $this->_tableName . '.*,' . $this->__getStringDataFields() . ' FROM ' . $this->_tableName
        . ' LEFT JOIN ' . $this->_dataTableName . ' ON ' . $this->__getJoinOn()
        . ' WHERE ' . $this->_dataFieldPrefix . 'object_type=\'' . $this->__filterObjectType($objectType) . '\''
        . ' AND ' . $this->_dataFieldPrefix . 'item_id IN (' . implode(',', $listItemIds) . ')'
        . ' AND ' . $this->_dataFieldPrefix . 'representative=2'
        . ' ORDER BY ' . $this->_dataFieldPrefix . 'order DESC';

        $list = $this->query($selectQuery);
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_dataFieldPrefix . 'item_id']] = clone $this->_entity->init($v, "", $this->_dataFieldPrefix);
        }

        return $data;
    }

    public function getAllGroupByObject($objectType, $listItemIds)
    {
        if (empty($listItemIds)) {
            return array();
        }

        $selectQuery = 'SELECT ' . $this->_tableName . '.*,' . $this->__getStringDataFields() . ' FROM ' . $this->_tableName
        . ' LEFT JOIN ' . $this->_dataTableName . ' ON ' . $this->__getJoinOn()
        . ' WHERE ' . $this->_dataFieldPrefix . 'object_type=\'' . $this->__filterObjectType($objectType) . '\''
        . ' AND ' . $this->_dataFieldPrefix . 'item_id IN (' . implode(',', $listItemIds) . ')'
        . ' ORDER BY ' . $this->_dataFieldPrefix . 'order DESC';

        $list = $this->query($selectQuery);
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_dataFieldPrefix . 'item_id']][] = clone $this->_entity->init($v, "", $this->_dataFieldPrefix);
        }

        return $data;
    }

    public function getByExt($cateId, $listExts)
    {
        $orList = array();
        foreach ($listExts as $v) {
            $orList[] = $this->_fieldPrefix . "extension = ?";
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName . ' WHERE '
        . $this->_fieldPrefix . 'categories_id = ? '
        . 'AND (' . implode(' OR ', $orList) . ') ' . 'ORDER BY ' . $this->_primaryKey . ' DESC';

        array_unshift($listExts, $cateId);

        $list = $this->query($selectQuery, $listExts);
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        // Get categories
        $categoryModel       = VSModel::getInstance()->load('Category');
        $modelCategoryObject = VSModel::getInstance()->load($categoryModel, "Object");
        $modelCategoryObject->mapItems($data, $categoryModel->getModuleCategories('file'));

        return $data;
    }

    public function searchByAll($keyword)
    {
        $cleanKeyword = $this->filterFileName($keyword);
        if (strlen($cleanKeyword) < 3) {
            throw new VSException(
                "Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt",
                'search_keyword_length_error'
            );
        }

        // Prepare query for counting & search
        $searchSql = 'SELECT * FROM `' . $this->_tableName . '` WHERE '
        . $this->_fieldPrefix . 'name LIKE ? '
        . 'ORDER BY ' . $this->_primaryKey . ' DESC';

        $list = $this->query($searchSql, array("%$cleanKeyword%"));
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }

    public function searchByExt($keyword, $listExts)
    {
        $cleanKeyword = $this->filterFileName($keyword);
        if (strlen($cleanKeyword) < 3) {
            throw new VSException(
                "Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt",
                'search_keyword_length_error'
            );
        }

        $orList = array();
        foreach ($listExts as $v) {
            $orList[] = $this->_fieldPrefix . "extension = ?";
        }

        // Prepare query for counting & search
        $searchSql = 'SELECT * FROM `' . $this->_tableName . '` WHERE '
        . $this->_fieldPrefix . 'name LIKE ? '
        . 'AND (' . implode(' OR ', $orList) . ') '
        . 'ORDER BY ' . $this->_primaryKey . ' DESC';

        array_unshift($listExts, "%$cleanKeyword%");

        $list = $this->query($searchSql, $listExts);
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }

    public function addData($listFileIds, $objectType, $itemId)
    {
        $listFids = $this->getFileIdByData($objectType, $itemId);

        if (empty($listFids)) {
            $this->insertDataInfo($listFileIds, $objectType, $itemId);
        } elseif ($listFileIds != $listFids) {
            $listFidNew = array_diff($listFileIds, $listFids);
            $this->insertDataInfo($listFidNew, $objectType, $itemId);
        }
    }

    public function insertDataInfo($listFileIds, $objectType, $itemId)
    {
        if(empty($listFileIds)) return;

        foreach ($listFileIds as $fid) {

            try {
                $fileExist = $this->getItem($fid);
            } catch (VSException $e) {
                VSDebug::logError(sprintf('File có "#%d" không tồn tại.', $fid));
                continue;
            }

            $order = $representative = 1;
            if (VSRequest::post("file_{$objectType}_order_$fid")) {
                $order = VSRequest::post("file_{$objectType}_order_$fid");
            }
            if (VSRequest::post("file_{$objectType}_representative") == $fid) {
                $representative = 2;
            }

            $data = array(
                $this->_dataFieldPrefix . $this->_primaryKey => intval($fid),
                $this->_dataFieldPrefix . 'object_type'      => $this->__filterObjectType($objectType),
                $this->_dataFieldPrefix . 'item_id'          => intval($itemId),
                $this->_dataFieldPrefix . 'order'            => $order,
                $this->_dataFieldPrefix . 'representative'   => $representative,
            );

            if (VSRequest::post("file_{$objectType}_title_$fid")) {
                $data[$this->_dataFieldPrefix . 'title'] = VSRequest::post("file_{$objectType}_title_$fid");
            }
            if (VSRequest::post("file_{$objectType}_desc_$fid")) {
                $data[$this->_dataFieldPrefix . 'description'] = VSRequest::post("file_{$objectType}_desc_$fid");
            }
            if (VSRequest::post("file_{$objectType}_alt_$fid")) {
                $data[$this->_dataFieldPrefix . 'alt'] = VSRequest::post("file_{$objectType}_alt_$fid");
            }
            if (VSRequest::post("file_{$objectType}_url_$fid")) {
                $data[$this->_dataFieldPrefix . 'url'] = VSRequest::post("file_{$objectType}_url_$fid");
            }

            try {
                $this->insert($data, $this->_dataTableName);
            } catch (VSException $e) {
                VSDebug::logError(sprintf('Thêm file "%s" vào đối tượng "%s#%d" thất bại', $fileExist->getFileName(), $objectType, $itemId));
            }
        }
    }

    public function setRepresentative($filesId, $objectType, $itemId)
    {
        $this->__checkDataExist($filesId, $objectType, $itemId);

        $this->update(
            array(
                $this->_dataFieldPrefix . 'representative' => 1,
            ),
            array(
                $this->_dataFieldPrefix . 'object_type' => $objectType,
                $this->_dataFieldPrefix . 'item_id'     => $itemId,
            ),
            '', $this->_dataTableName
        );

        $this->update(
            array(
                $this->_dataFieldPrefix . 'representative' => 2,
            ),
            array(
                $this->_dataFieldPrefix . $this->_primaryKey => $filesId,
                $this->_dataFieldPrefix . 'object_type'      => $objectType,
                $this->_dataFieldPrefix . 'item_id'          => $itemId,
            ),
            '', $this->_dataTableName
        );
    }

    public function updateData($filesId, $objectType, $itemId, $data = array())
    {
        $this->__checkDataExist($filesId, $objectType, $itemId);

        $updateData = array();

        foreach ($data as $k => $v) {
            $updateData[$this->_dataFieldPrefix . $k] = $v;
        }

        $this->update(
            $updateData,
            array(
                $this->_dataFieldPrefix . $this->_primaryKey => $filesId,
                $this->_dataFieldPrefix . 'object_type'      => $objectType,
                $this->_dataFieldPrefix . 'item_id'          => $itemId,
            ),
            '', $this->_dataTableName
        );
    }

    public function deleteData($filesId, $objectType, $itemId)
    {
        $this->__checkDataExist($filesId, $objectType, $itemId);

        $this->massDelete(
            array(
                $this->_dataFieldPrefix . $this->_primaryKey => $filesId,
                $this->_dataFieldPrefix . 'object_type'      => $objectType,
                $this->_dataFieldPrefix . 'item_id'          => $itemId,
            ),
            $this->_dataTableName
        );
    }

    public function deleteMultiData($objectType, $itemId)
    {
        $this->massDelete(
            array(
                $this->_dataFieldPrefix . 'object_type' => $this->__filterObjectType($objectType),
                $this->_dataFieldPrefix . 'item_id'     => intval($itemId),
            ),
            $this->_dataTableName
        );
    }

    /**
     * Get path of a class name.
     * @param $className (string) - Class name want to get path.
     * @return string - path to file name hold the class.
     * @author BabyWolf (Tony Nguyen)
     */
    public static function getClassPath($className = "")
    {
        if (empty($className)) {
            return "";
        }

        $reflector = new ReflectionClass($className);
        return $reflector->getFileName();
    }

    /**
     * Filter file name
     * @param  string $fileName file name
     * @return string return file name safe
     */
    public static function filterFileName($fileName)
    {
        $fileNameSafe = preg_replace('/[^a-zA-Z0-9_\.]+/', '-', $fileName);
        $ext          = "." . self::getExtension($fileNameSafe);

        if ($fileNameSafe === "-$ext") {
            return md5($fileName) . $ext;
        }

        if (strlen($fileNameSafe) > 255) {
            $name = self::getName($fileNameSafe);

            return substr($name, 0, (250 - strlen($ext))) . $ext;
        }

        return $fileNameSafe;
    }

    /**
     * Formats the value like a 'human-readable' file size (i.e. '13 KB', '4.1 MB', '102 bytes', etc).
     *
     * @param     $bytes
     * @param int $decimalPlaces
     * @param int $bytesInKB
     * @return string
     */
    public static function formatSize($bytes, $decimalPlaces = 0, $bytesInKB = 1024)
    {
        $bytesInTB = $bytesInKB * $bytesInKB * $bytesInKB * $bytesInKB;
        $bytesInGB = $bytesInKB * $bytesInKB * $bytesInKB;
        $bytesInMB = $bytesInKB * $bytesInKB;

        if ($bytes >= $bytesInTB) {
            $bytes = number_format($bytes / $bytesInTB, $decimalPlaces) . ' TB';
        } elseif ($bytes >= $bytesInGB) {
            $bytes = number_format($bytes / $bytesInGB, $decimalPlaces) . ' GB';
        } elseif ($bytes >= $bytesInMB) {
            $bytes = number_format($bytes / $bytesInMB, $decimalPlaces) . ' MB';
        } elseif ($bytes >= $bytesInKB) {
            $bytes = number_format($bytes / $bytesInKB, $decimalPlaces) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }

    /**
     * Exists
     * @param  string $filePath
     * @return boolean
     */
    public static function exists($filePath = '')
    {
        return file_exists($filePath);
    }

    /**
     * Read description
     * @param  string $file
     * @return file
     */
    public static function read($file)
    {
        if (($handle = fopen($file, 'r')) == false) {
            return false;
        }

        if (($contents = fread($handle, filesize($file))) == false) {
            return false;
        }

        fclose($handle);
        return $contents;
    }

    /**
     * Get name of file name (no include extension)
     * @param  string $fileName file name
     * @return string|bool return string name or false if file name empty
     * @author asmking <nguyen.nd@vietsol.net>
     */
    public static function getName($fileName = '')
    {
        if (!empty($fileName)) {
            return VSString::removeLast($fileName);
        }

        return false;
    }

    /**
     * Get extension of file name (ex: jpg, gif, png, pdf).
     * @param  string $fileName - File name to get extension.
     * @return string|bool - Return extension of false if file name not valid.
     */
    public static function getExtension($fileName = '')
    {
        return VSString::getLast($fileName, ".");
    }

    /**
     * [downloadExcel description]
     * @param  [type] $emails [description]
     * @return [type]         [description]
     * @author Le Cao Thanh Tung <tung.lct@vietsol.net>
     */
    public static function downloadExcel($emails)
    {
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Viet Solution")
            ->setLastModifiedBy("Viet Solution")
            ->setTitle("Office 2007 XLSX Test Document")
            ->setSubject("Office 2007 XLSX Test Document")
            ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
            ->setKeywords("office 2007 openxml php")
            ->setCategory("Test result file");

        // Add header comlum
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Tên khách hàng')
            ->setCellValue('B1', 'Email')
        ;

        //

        //Set name of sheet
        $objPHPExcel->getActiveSheet()->setTitle('Report_Email_' . date("Y-m-d"));
        $i = 2;
        foreach ($emails as $key => $value) {
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $value->getTitle())
                ->setCellValue('B' . $i, $value->getEmail())
            ;
            $i++;
        }

        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);

        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        //Set File name
        header('Content-Disposition: attachment;filename="Report_Email_' . date("Y-m-d") . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit;

    }

    public static function loadExcel($file = "") {
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        return PHPExcel_IOFactory::load($file);
    }

    public static function exportExcel($data = array(),$columns = array()) {
        if(empty($data)) return true;

        if(empty($columns)) {
            // Getting columns
            $first = current($data);
            $columns = VSArray::keys($first);
        }

        // Initialize Excel file
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Viet Solution")
            ->setLastModifiedBy("Viet Solution")
            ->setTitle("Office 2007 XLSX Test Document")
            ->setSubject("Office 2007 XLSX Test Document")
            ->setDescription("User's list Office 2007 XLSX, generated using PHP classes.")
            ->setKeywords("office 2007 openxml php")
            ->setCategory("User list");

        // Add header column
        $objPHPExcel->setActiveSheetIndex(0);

        $columnRange = range('A','Z');
        $i = 0;
        foreach($columns as $column) {
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue($columnRange[$i]."1",$column);
            $i++;
        }

        $i = 2;
        foreach($data as $row) {
            $j = 0;
            foreach($row as $cell) {
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($columnRange[$j].$i,$cell);
                $j++;
            }
            $i++;
        }
        // Set name of sheet
        $objPHPExcel->getActiveSheet()->setTitle('Products');

        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        //Set File name
        header('Content-Disposition: attachment;filename="Report_Data_' . date("Y-m-d") . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit;
    }

    public static function exportUsers($columns = array(),$data = array()) {
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Viet Solution")
            ->setLastModifiedBy("Viet Solution")
            ->setTitle("Office 2007 XLSX Test Document")
            ->setSubject("Office 2007 XLSX Test Document")
            ->setDescription("User's list Office 2007 XLSX, generated using PHP classes.")
            ->setKeywords("office 2007 openxml php")
            ->setCategory("User list");

        // Add header column
        $objPHPExcel->setActiveSheetIndex(0);
        $columnRange = range('A','Z');
        $i = 0;
        foreach($columns as $key => $column) {
            if(VSString::has($column,'user_id') || VSString::has($column,'password')) continue;
            $columnName = VSString::replace($column,'users_');
            $columnName = VSString::replace($columnName,"_"," ");
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue($columnRange[$i]."1",ucwords($columnName));
            $i++;
        }

        $i = 2;
        $gender = array(1 => 'Nam',2 => 'Nữ',3=>'Khác');
        foreach($data as $row) {
            $j = 0;
            foreach($row as $key => $cell) {
                if(VSString::has($key,'user_id') || VSString::has($key,'password')) continue;
                if(VSString::has($key,'gender')) $cell = $gender[$cell];
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($columnRange[$j].$i,$cell);
                $j++;
            }
            $i++;
        }
        // Set name of sheet
        $objPHPExcel->getActiveSheet()->setTitle('Users');

        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        //Set File name
        header('Content-Disposition: attachment;filename="Report_User_' . date("Y-m-d") . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit;
    }

    /**
     * [downloadExcel description]
     * @param  [type] $emails [description]
     * @return [type]         [description]
     * @author Le Cao Thanh Tung <tung.lct@vietsol.net>
     */
    public static function exportUserPromotion($users,$code)
    {
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Viet Solution")
            ->setLastModifiedBy("Viet Solution")
            ->setTitle("Office 2007 XLSX Test Document")
            ->setSubject("Office 2007 XLSX Test Document")
            ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
            ->setKeywords("office 2007 openxml php")
            ->setCategory("Test result file");

        // Add header comlum
         $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', $code)
        ;

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A2', 'Tên Thành viên')
            ->setCellValue('B2', 'Email')
        ;

        //Set name of sheet
        $objPHPExcel->getActiveSheet()->setTitle('Report_User_' . date("Y-m-d"));
        $i = 3;
        foreach ($users as $key => $value) {
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $value->getName())
                ->setCellValue('B' . $i, $value->getEmail())
            ;
            $i++;
        }

        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);

        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        //Set File name
        header('Content-Disposition: attachment;filename="Report_User_' . date("Y-m-d") . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit;

    }
    public function insertOneDataInfo($fileId, $objectType, $itemId)
    {
        try {
            $fileExist = $this->getItem($fileId);
        } catch (VSException $e) {
            VSDebug::logError(sprintf('File có "#%d" không tồn tại.', $fileId));
            return;
        }

        $data = array(
            $this->_dataFieldPrefix . $this->_primaryKey => intval($fileId),
            $this->_dataFieldPrefix . 'object_type'      => $this->__filterObjectType($objectType),
            $this->_dataFieldPrefix . 'item_id'          => intval($itemId),
            $this->_dataFieldPrefix . 'representative'   => 2,
        );

        try {
            $this->insert($data, $this->_dataTableName);
        } catch (VSException $e) {
            VSDebug::logError(sprintf('Thêm file "%s" vào đối tượng "%s#%d" thất bại', $fileExist->getFileName(), $objectType, $itemId));
        }
    }
}
