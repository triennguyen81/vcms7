<?php
/**
 * Class VSConverterBackendController
 * @category Module
 * @package Importer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Tools' . DS . 'VSConverterMapObject' . PHP_EXT;
require_once __DIR__ . DS . 'Tools' . DS . 'VSConverterDB' . PHP_EXT;
require_once __DIR__ . DS . 'VSCustomToolInterface' . PHP_EXT;

class VSConverterBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__toolName        = '';

    const TOOL_PATH = __DIR__ . DS . 'Tools' . DS;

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

        $chosenToolName = VSSession::get('converter_tool_name');
        if (!empty($chosenToolName)) {
            // Require tool module list
            require_once __DIR__ . DS . 'Tools' . DS . $chosenToolName . DS . 'VSModules' . PHP_EXT;
            $this->__toolName = $chosenToolName;
        }

        $methodChecker = new ReflectionMethod('VSModel', 'load');
        if ($methodChecker->isStatic()) {
            $this->model = VSModel::load($this);
        } else {
            $this->model = VSModel::getInstance()->load($this);
        }
    }

    public function parsing()
    {
        $moduleName  = VSString::toTitle($this->request->vs(2));
        $version = $this->request->vs(3);
        $process = $this->request->vs(4);
        $page = empty($this->request->get('page'))?1:$this->request->get('page');

        // Validating
        if(!VSModule::checkInstall('User')) {
            throw new VSException(__METHOD__.' - Module is not installed');
        }

        $modulePath = VSModule::getPath($moduleName);
        $upgradePath = $modulePath.'Upgrade'.DS;
        $parserPath = $upgradePath.'VSParser.'.$version.PHP_EXT;
        if(!VSFile::exists($parserPath)) {
            throw new VSException(__METHOD__.' - Parser file not found');
        }

        require_once $parserPath;
        $parser = new VSParser();
        if(method_exists($process, $parser)) {
            throw new VSException(__METHOD__.' - The parser does not have request method');
        }

        $result = $parser->$process();
        if($result) {
            VSRedirect::to('converter');
        }

        $this->view->render('Converter/result', ['page' => $page]);
    }

    public function custom()
    {
        $customToolPath = __DIR__ . DS . 'CustomTools' . DS;
        $toolName       = ucfirst(VSString::removeLast($this->request->vs(2), '?'));
        $toolClass      = VS . $toolName . 'Converter';
        $toolFilename   = VS . $toolName . PHP_EXT;
        $toolPath       = $customToolPath . $toolFilename;

        try {
            if (!VSFile::exists($toolPath)) {
                throw new VSException(__METHOD__ . ' - File not found: ' . $toolPath);
            }

            require_once $toolPath;
            if (!class_exists($toolClass)) {
                throw new VSException(__METHOD__ . ' - Class not found: ' . $toolClass);
            }

            $converter = new $toolClass;
            if (!method_exists($converter, 'run')) {
                throw new VSException(__METHOD__ . ' - Method not found: ' . $toolClass . '::run');
            }

            $converter->run($this);
            VSAlert::setSuccess('Converting by custom tool [' . $toolName . '] successfully!');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('converter');
    }

    public function postMap()
    {
        $convertModule = $this->request->vs(2);
        $data          = $this->request->post();

        foreach ($data['maps'] as $sourceId => $destinationId) {
            if (empty($destinationId)) {
                unset($data['maps'][$sourceId]);
            }
        }

        VSSession::set('converter_map_data', $data['maps']);
        VSRedirect::to('converter/convert/' . $convertModule . '&page=1');
    }

    public function convert()
    {
        $convertModule = $this->request->vs(2);
        $listModules   = VSConverterModule::LIST_MODS;

        if (empty($convertModule)) {
            $data = VSSession::get('converter_modules');

            foreach ($data as $sourceModule => $destinationModule) {
                $converterClass = ucfirst($sourceModule);
                $converterPath  = self::TOOL_PATH . $this->__toolName . DS . 'VS' . $sourceModule . 'Converter' . PHP_EXT;
                if (VSFile::isValid($converterPath)) {
                    unset($data[$sourceModule]);
                    VSSession::set('converter_modules', $data);
                    VSSession::set('converter_destination_module', $destinationModule);
                    VSRedirect::to('converter/convert/' . $sourceModule);
                }

                VSAlert::setWarning(VSString::format(
                    $this->lang->t('converter_not_exists', 'Bộ chuyển đổi dữ liệu cho module <b>%s (%s)</b> không tồn tại!'),
                    $sourceModule, $listModules[$sourceModule]
                ));
            }

            $this->view->render('Converter/index', array(
                'modules' => $listModules,
            ));

            return;
        }

        $convertModule = ucfirst($convertModule);

        $converterPath = self::TOOL_PATH . $this->__toolName . DS . 'VS' . $convertModule . 'Converter' . PHP_EXT;
        require_once $converterPath;

        $converterClass = 'VS' . $convertModule . 'Converter';
        $converter      = new $converterClass;
    }

    public function postConvert()
    {
        $data = $this->request->post();
        foreach ($data['modules'] as $module => $destination) {
            if (empty($destination)) {
                unset($data['modules'][$module]);
            }

        }

        VSSession::set('converter_modules', $data['modules']);
        VSRedirect::to('converter/convert');
    }

    // /**
    //  * Process selected columns and redirect to start converting.
    //  */
    // public function postColumns() {
    //     $data = $this->request->post();
    //
    //     VSSession::set('import_data', $data);
    //     VSRedirect::to('importer/convert');
    // }
    //
    // public function getColumns() {
    //     try {
    //         $srcTableName = $this->request->vs(2);
    //         $desTableName = $this->request->vs(3);
    //
    //         $this->model->setTableName($srcTableName);
    //         $srcColumns = $this->model->getColumns();
    //
    //         $this->model->setTableName($desTableName);
    //         $desColumns = $this->model->getColumns();
    //
    //         $this->view->render('Importer/columns',array(
    //             'srcTableName' => $srcTableName,
    //             'desTableName' => $desTableName,
    //             'srcColumns' => $srcColumns,
    //             'desColumns' => $desColumns
    //         ));
    //     }
    //     catch(PDOException $e) {
    //         echo $e->getMessage();
    //     }
    //     catch(VSException $e) {
    //         echo $e->message();
    //     }
    // }

    public function chooseTool()
    {
        // Get tool name
        $toolName = $this->request->vs(2);
        VSSession::set('converter_tool_name', $toolName);
        VSAlert::setSuccess(VSString::format(
            $this->lang->t('converter_choose_tool_success', 'Bạn đã chọn công cụ <b>%s</b> thành công!'),
            $toolName
        ));

        VSRedirect::to('converter');
    }

    public function index()
    {
        $toolDirectories = VSDir::allDir(self::TOOL_PATH);
        $vars            = array(
            'tools' => $toolDirectories,
        );

        if (!empty($this->__toolName)) {
            $vars['modules'] = VSConverterModule::LIST_MODS;
        }

        $this->view->make($vars);
    }

    public function convertVisitor()
    {
        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT * FROM `' . TABLE_PREFIX . 'visitors_old`';
        $list      = $DB->query($sourceSql);
        $logModel  = VSLog::getInstance();

        $DB = null; // Close connection

        foreach ($list as $v) {
            $visitor = $logModel->getByIp($v['visitors_ip']);
            if (!$visitor) {
                try {
                    $logModel->start();
                    $logModel->add(array('ip' => $v['visitors_ip']));
                    $logModel->end();
                } catch (VSException $e) {
                    $logModel->back();
                    VSDebug::logError($e->message());
                }
            }
        }
    }

    public function multiUpdateFile()
    {
        $module   = VSRequest::get('module');
        $objectId = VSRequest::get('objectid');

        if (empty($module) || empty($objectId)) {
            return;
        }

        $realModule = $module;
        $db         = new VSConverterDB();

        $sql = 'SELECT modules_version FROM ' . TABLE_PREFIX . 'modules ' .
            'WHERE modules_class="File" LIMIT 0,1';
        $fileModule = $db->query($sql);

        $fieldObjectId = 'file_data_item_id';
        $fieldFileId   = 'file_data_files_id';
        if (isset($fileModule[0]['modules_version']) && version_compare($fileModule[0]['modules_version'], '2.0') >= 0) {
            $fieldObjectId = 'file_data_object_id';
            $fieldFileId   = 'file_data_file_id';
        }

        $sql = 'SELECT * FROM ' . TABLE_PREFIX . 'file_data ' .
            'WHERE file_data_object_type="' . $realModule . '" AND ' . $fieldObjectId . '=' . $objectId;
        $dataTemplate = $db->query($sql);

        $sql = 'SELECT * FROM ' . TABLE_PREFIX . 'file_data ' .
            'WHERE file_data_object_type="' . $realModule . '" AND ' . $fieldObjectId . '!=' . $objectId . ' ORDER BY ' . $fieldObjectId;
        $listData = $db->query($sql);

        $listFileByObject = array();

        foreach ($listData as $v) {
            $listFileByObject[$v[$fieldObjectId]][] = $v[$fieldFileId];
        }

        foreach ($listFileByObject as $objId => $listFiles) {
            foreach ($dataTemplate as $k => $fileData) {
                if (isset($listFiles[$k])) {
                    $sql = 'UPDATE ' . TABLE_PREFIX . 'file_data SET ' . $fieldFileId . '=' . $fileData[$fieldFileId] . ' WHERE file_data_object_type="' . $realModule . '" AND ' . $fieldObjectId . '=' . $objId . ' AND ' . $fieldFileId . '=' . $listFiles[$k];
                    $db->query($sql);
                }
            }
        }

        $db = null; // Close connection

    }
}
