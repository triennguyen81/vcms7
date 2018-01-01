<?php
/**
 * Class VSFileConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSFileConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vsf_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'files';
    protected $_sourcePrefix    = 'file';

    protected $_tableName   = TABLE_PREFIX . 'files';
    protected $_fieldPrefix = 'files_';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));
        $page = empty($page)?1:$page;

        $pageSize    = 50;
        $startRow    = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT * FROM ' . $this->_sourceTableName . '
            ORDER BY ' . $this->_sourcePrefix . 'Id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'News', 'Article'
            ));

            VSRedirect::to('converter/convert');
        }

        $modelFile           = VSModel::load('File');
        $modelFolder       = VSModel::load($modelFile,'Folder');

        foreach ($data as $row) {
            $fileName = ltrim($row[$this->_sourcePrefix . 'Name'], '~');
            // Process moving file
            $fileId      = null;
            $hasFileName = $modelFile->hasName($fileName);
            if(false === $hasFileName) continue;

            $file   = $modelFile->getByName($fileName);
            $fileId = $file->getId();

            $filePath = trim($row[$this->_sourcePrefix.'Path'],'/');
            $folders = explode('/', $filePath);

            $parentFolderId = 1;
            foreach($folders as $folderName) {
                if($modelFolder->hasName($folderName)) {
                    $folder = $modelFolder->getByName($folderName);
                    if(false !== $folder) $parentFolderId = $folder->getId();
                    continue;
                }

                $folder = $modelFolder->add(array(
                    'parent_id' => $parentFolderId,
                    'title' => $folderName,
                    'is_deleted' => 0
                ));

                $parentFolderId = $folder->getId();
            }

            $modelFile->updateField($file->getId(), 'folder_id', $parentFolderId);
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'News', 'Article'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
