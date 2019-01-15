<?php
/**
 * Class VSHospitalExamReportPublicModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1.1
 */

class VSHospitalExamReportPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'hospital_exam_reports';
    protected $_primaryKey     = 'hospital_exam_reports_id';
    protected $_fieldPrefix    = 'hospital_exam_reports_';

    public $modelUser    = null;
    public $modelPatient = null;

    public function getItem($reportId = 0, $reload = false) {
        $report = parent::getItem($reportId, $reload);
        if(!empty($report->getPatientId())) {
           $modelPatient = VSModel::load('HospitalPublic', 'Patient');
           $patient = $modelPatient->getItem($report->getPatientId());
           $report->setPatient($patient);
        }

        return $report;
    }

    public function getByPatient(VSHospitalPatientEntity $patient = null, $filters = [])
    {
        if (null === $patient) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'patient_id = ' . $patient->getId() . '
            AND ' . $this->_fieldPrefix . 'status = 1';

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $limit = VSSetting::s('hospital_public_exam_report_limit', 12);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        return $this->parseEntities($data);
    }

    public function getByUser(VSUserEntity $user = null)
    {
        if (null === $user) {
            return [];
        }

        $patient = $this->modelPatient->getByUser($user);
        if (null === $patient) {
            throw new VSException(
                'Hồ sơ bệnh nhân không tồn tại đối với tài khoản của bạn',
                'hospital_exam_no_patient_by_user'
            );
        }

        $examReports = $this->getByPatient($patient);

        return $examReports;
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

        $this->modelPatient = VSModel::load('HospitalPublic', 'Patient');
    }

    // public function getAll($active = false)
    // {
    //     $elements = array();
    //     $where    = array($this->_fieldPrefix . '' => );
    //     if ($active) {
    //         $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
    //     }
    //     $elements['where'] = $where;
    //     $elements['pagesize'] = ;
    //
    //     $data     = $this->getPagingData($elements);
    //     $items = array();
    //     foreach ($data as $k => $v) {
    //         $item                     = clone $this->_entity->init($v);
    //         $items[$item->getId()] = $item;
    //     }
    //
    //     $this->_items = array_merge($items, $this->_items);
    //
    //     return $items;
    // }
}
