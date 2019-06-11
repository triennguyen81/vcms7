<?php
/**
 * Class VSHospitalPublicJson
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */

class VSHospitalPublicJson extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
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
        $this->model         = VSModel::load('Hospital');
        $this->modelDoctor = VSModel::load($this->model, 'Doctor');
    }

    /**
     * Return the logged in user data.
     * @return array
     */
    public function doctors() {
        $doctors = $this->modelDoctor->getAll([
            'paging' => true
        ]);

        VSFileHandler::requestFeatured('Hospital_doctor', VSArray::keys($doctors));

        $this->model = $this->modelDoctor;
        $data['html'] = $this->view->render('Hospital/doctors.list', ['doctors' => $doctors], false);
        $data['doctor_ids'] = join(VSArray::keys($doctors), ',');
        
        return $data;
    }
}
