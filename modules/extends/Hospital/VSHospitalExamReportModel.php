<?php
/**
 * Class VSHospitalExamReport
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1.1
 */

class VSHospitalExamReportModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'hospital_exam_reports';
     protected $_primaryKey     = 'hospital_exam_reports_id';
     protected $_fieldPrefix    = 'hospital_exam_reports_';
     //protected $_multipleCategory = true;

     public function getItem($reportId = 0, $reload = false) {
         $report = parent::getItem($reportId, $reload);
         if(!empty($report->getPatientId())) {
            $modelPatient = VSModel::load('Hospital', 'Patient');
            $patient = $modelPatient->getItem($report->getPatientId());
            $report->setPatient($patient);
         }

         return $report;
     }

     /**
      * Get instance of object for Singleton.
      * @return $__instance - Instance of object.
      */
     public static function getInstance()
     {
         if (null === self::$__instance) {
             self::$__instance = new self();
         }

         return self::$__instance;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getAll($filters = [])
     {
         $sql = 'SELECT * FROM '.$this->_tableName.' er';

         /**
          * For sorting
          */
         $order = '';
         if ($isSearch === false) {
             // Default sorting
             $orderSetting = 'created_at';
             // if (!empty(VSRequest::vs(0))) {
             //     $orderSetting = VSSetting::s(VSRequest::vs(0) . '_order_by', 'published_at');
             // }

             $order = 'ORDER BY er.' . $this->_fieldPrefix . $orderSetting . ' DESC';
             if (isset($filters['sort'])) {
                 $filters['sort'] = VSArray::removeNull($filters['sort']);
             }

             if (!empty($filters['sort'])) {
                 $order = 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
             }
         }

         $sql .= $order;
         $paging = false;
         if (!empty($filters['paging'])) {
             $paging = $filters['paging'];
         }

         $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
         if (!empty($filters['limit'])) {
             $limit = $filters['limit'];
         }

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

         $patientIds = [];
         $examReports = [];
         foreach($data as $row) {
             $examReport = $this->parseEntity($row);
             $examReports[$examReport->getId()] = $examReport;
             if(empty($examReport->getPatientId())) continue;

             $patientIds[$examReport->getId()] = $examReport->getPatientId();
         }

         if(!empty($patientIds)) {
             $modelPatient = VSModel::load('Hospital', 'Patient');
             $patients = $modelPatient->getByIds($patientIds);
             foreach($patientIds as $reportId => $patientId) {
                 $examReports[$reportId]->setPatient($patients[$patientId]);
             }
         }

         return $examReports;
     }
}
