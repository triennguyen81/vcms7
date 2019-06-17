<?php
/**
 * Class VSAdvisoryConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSAdvisoryConverter extends VSModelBackend {
    const TABLE_PREFIX = 'vsf_';
    protected $_sourceTableName = self::TABLE_PREFIX.'advisorys';
    protected $_sourcePrefix = 'advisory';

    protected $_tableName = TABLE_PREFIX.'contacts';
    protected $_fieldPrefix = 'contacts_';

    public function __construct() {
        parent::__construct();
        $this->run();
    }

    public function run() {
        $page = intval(VSRequest::get('page'));
        $page = empty($page)?1:$page;

        $pageSize = 50;
        $startRow = $pageSize*($page-1);

        // For first time, create virtual module base from Contact module
        $isCreatedVirtualModule = VSSession::get('converter_is_first_time');
        if(null === $isCreatedVirtualModule) {
            $modelVirtual = VSModel::load('Virtual');
            if(!$modelVirtual->hasModule('Consult')) {
                $modelVirtual->add(array(
                    'name' => 'Liên hệ tư vấn',
                    'class' => 'Consult',
                    'parent_class' => 'Contact',
                    'description' => 'Quản lý thông tin liên hệ tư vấn',
                    'status' => 1
                ));
            }

            VSSession::set('converter_is_first_time', true);
        }

        $DB = new VSConverterDB();

        $sourceSql = 'SELECT * FROM '.$this->_sourceTableName.'
            ORDER BY '.$this->_sourcePrefix.'Id LIMIT '.$startRow.','.$pageSize;
        $data = $DB->query($sourceSql);
        $DB = null; // Close connection

        if(empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Advisory','Contact'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $modelContact = VSModel::load('Contact');
        foreach($data as $row) {
            $dataContact = array(
                'virtual' => 'Consult',
                'name' => $row[$this->_sourcePrefix.'Name'],
                'address' => $row[$this->_sourcePrefix.'Address'],
                'phone' => $row[$this->_sourcePrefix.'Phone'],
                'email' => $row[$this->_sourcePrefix.'Email'],
                'title' => $row[$this->_sourcePrefix.'Title'],
                'content' => $row[$this->_sourcePrefix.'Intro'],
                'reply' => $row[$this->_sourcePrefix.'Content'],
                'created_at' => VSDateTime::createFromFormat('U', $row[$this->_sourcePrefix.'PostDate'])
                    ->format(VSDateTime::DB_DATETIME)
                );

            $modelContact->add($dataContact);
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Advisory','Contact'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page
        ));
    }
}
