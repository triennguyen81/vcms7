<?php
/**
 * Class VSImporterBackendController
 * @category Module
 * @package Importer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSImporterBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function custom() {
        $customToolPath = __DIR__.DS."CustomTools".DS;
        $toolName = ucfirst(VSString::removeLast($this->request->vs(2),"?"));
        $toolClass = VS.$toolName."Converter";
        $toolFilename = VS.$toolName.PHP_EXT;
        $toolPath = $customToolPath.$toolFilename;

        try {
            if(!VSFile::exists($toolPath)) {
                throw new VSException(__METHOD__." - File not found: ".$toolPath);
            }

            require_once $toolPath;
            if(!class_exists($toolClass)) {
                throw new VSException(__METHOD__." - Class not found: ".$toolClass);
            }

            $converter = new $toolClass;
            if(!method_exists($converter,'run')) {
                throw new VSException(__METHOD__." - Method not found: ".$toolClass."::run");
            }

            $converter->run($this);
            VSAlert::setSuccess("Converting by custom tool [".$toolName."] successfully!");
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to("importer");
    }

    public function convert() {
        try {
            $data = VSSession::get('import_data');
            $this->model->convert($data);
        }
        catch(VSException $e) {

        }
    }

    /**
     * Process selected columns and redirect to start converting.
     */
    public function postColumns() {
        $data = $this->request->post();

        VSSession::set('import_data', $data);
        VSRedirect::to("importer/convert");
    }

    public function getColumns() {
        try {
            $srcTableName = $this->request->vs(2);
            $desTableName = $this->request->vs(3);

            $this->model->setTableName($srcTableName);
            $srcColumns = $this->model->getColumns();

            $this->model->setTableName($desTableName);
            $desColumns = $this->model->getColumns();

            $this->view->render('Importer/columns',array(
                'srcTableName' => $srcTableName,
                'desTableName' => $desTableName,
                'srcColumns' => $srcColumns,
                'desColumns' => $desColumns
            ));
        }
        catch(PDOException $e) {
            echo $e->getMessage();
        }
        catch(VSException $e) {
            echo $e->message();
        }
    }

    public function index() {
        $this->view->make();
    }
}
