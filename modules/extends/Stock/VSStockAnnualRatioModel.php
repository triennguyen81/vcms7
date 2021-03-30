<?php
/**
 * Class VSStockAnnualRatioModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSStockAnnualRatioModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_annual_ratios';
    protected $_primaryKey = 'stock_annual_ratios_id';
    protected $_fieldPrefix = 'stock_annual_ratios_';

    public function build($reports = []) {
        $path = VS_ROOT_PATH.DS.'customdata'.DS.'Stock'.DS.'Config'.DS.'ratios.json';
        $config = VSJson::decodeFile($path);

        $stringValues = [];
        $values       = [];
        $codeId = 0;
        foreach($reports as $report) {
            $codeId = $report->getCodeId();
            $report->setConfig($config);

            $previousReports = [];
            foreach($reports as $previousReport) {
                if($previousReport->getYear() < $report->getYear()
                && $previousReport->getYear() > ($report->getYear() - 4)) $previousReports[] = $previousReport;
            }

            krsort($previousReports);
            // if($report->getYear() == 2019) ddd($previousReports);
            $report->setPreviousReports($previousReports);

            $totalPoint = $report->calculateTotalPoint();
            $dataPoint = [
                $this->_fieldPrefix.'code_id' => $report->getCodeId(),
                $this->_fieldPrefix.'year' => $report->getYear(),
                $this->_fieldPrefix.'point' => $totalPoint
            ];

            $values                                    = VSArray::merge(array_values($dataPoint), $values);
            $stringValues[]                            = '(?,?,?)';

            $count++;
        }

        $this->massDelete([
            $this->_fieldPrefix.'code_id' => $codeId
        ]);

        $sql = 'INSERT INTO ' . $this->_tableName . ' (' . VSDatabase::getColumnString('', VSArray::keys($dataPoint)) . ')
            VALUES '. implode(',', $stringValues);
        $result = $this->query($sql, $values);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết', 'category_add_object_error');
        }

        return true;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
}