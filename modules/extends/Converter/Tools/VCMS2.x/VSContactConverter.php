<?php
/**
 * Class VSContactConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSContactConverter extends VSModelBackend {
    const TABLE_PREFIX = 'vietsol_';
    protected $_sourceTableName = self::TABLE_PREFIX.'contactus';
    protected $_sourcePrefix = 'contact';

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

            VSRedirect::to('converter/convert');
        }

        $modelContact = VSModel::load('Contact');
        foreach($data as $row) {
            $content = '- Công ty: '.$row[$this->_sourcePrefix.'Company'].'<br />'.
                '- Chức vụ: '.$row[$this->_sourcePrefix.'Job'].'<br />'.
                '- Thông qua: '.$row[$this->_sourcePrefix.'KnowFrom'].'<br />'.
                $row[$this->_sourcePrefix.'Message'];

            $dataContact = array(
                'name' => $row[$this->_sourcePrefix.'Name'],
                'address' => $row[$this->_sourcePrefix.'Address'],
                'phone' => trim($row[$this->_sourcePrefix.'Phone'],'~'),
                'email' => $row[$this->_sourcePrefix.'Email'],
                'title' => $row[$this->_sourcePrefix.'Title'],
                'content' => $content,
                'created_at' => VSDateTime::createFromFormat('U', $row[$this->_sourcePrefix.'Time'])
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
                'contact','Contact'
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
