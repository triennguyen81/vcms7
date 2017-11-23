<?php
/**
 * Class VSXML
 * @category Library
 * @package XML
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSXML
{
    private static $__xml = null;
    private static $__document = null;
    private static $__module = null;
    private static $__data = null;

    public function __construct() {
    }

    public static function readFromURL($url = '') {
        $xml = simplexml_load_file($url);

        return $xml;
    }

    /**
     * Read an xml data.
     * @param  string $data.
     * @return VSXML
     */
    public static function read($path = "") {
        if(empty($path)) {
            throw new VSException(__METHOD__." - Path is empty to read XML document");
        }

        $xml = new SimpleXMLIterator($path, NULL, TRUE);

        self::$__xml = $xml;

        return self;
    }

    /**
     * Add the import action to document.
     * @param  string $path - Path of import action.
     * @param  string $name - Name of import action.
     */
    public function addImportAction($path="",$name="") {
        if(empty(self::$__document)) {
            self::createDocument();
        }

        $action = self::$__document->addChild("action",$name);
        $action->addAttribute("path",$path);

        return $action;
    }

    /**
     * Download xml document stored in $__xml property.
     * @param  string $filename - Naming downloading file. Default vcms.xml if filename is empty.
     */
    public function download($filename = "") {
        if(empty(self::$__xml)) {
            throw new VSException(__METHOD__." - No xml document to download");
        }
        if(empty($filename)) $filename = "vcms";

        ob_clean();
        header('Content-type: text/xml');
        header('Content-Disposition: attachment; filename="'.$filename.'.xml"');
        echo self::$__xml->asXML();
        exit();
    }

    /**
     * Get data element of xml document.
     * @return SimpleXMLElement - Object of data element.
     */
    public function getDataElement() {
        if(!isset(self::$__data)) {
            self::$__data = self::$__xml->addChild("data");
        }

        return self::$__data;
    }

    /**
     * Add an VSEntity to data element.
     * @param  VSEntity $entity  - Entity adding to data.
     * @param  SimpleXMLElement   $element - An element want to add entity as its child.
     */
    public function addVSEntity(VSEntity $entity,$element=null) {
        if(is_null($element))
            $data = $this->getDataElement();
        else $data = $element;

        $module = $data->addChild(strtolower($entity->getModuleName()));
        $module->addAttribute("class",get_class($entity));
        $module->addAttribute("type","Entity");

        $entity->bindXML($module);

        return $module;
    }

    /**
     * Present xml document to browser.
     * @return string - XML data.
     * @see http://php.net/manual/en/simplexmlelement.asxml.php
     */
    public function output() {
        ob_clean();
        header('Content-type: text/xml');
        echo self::$__xml->asXML();
        exit();
    }

    /**
     * Add module data to xml document.
     * @param  mixed $moduleClass - Object to identify module class or module class name to add data.
     * @return SimpleXMLElement - module xml element.
     */
    public function addModule($moduleClass="") {
        if(!self::$__document instanceof SimpleXMLElement) {
            throw new VSException(__METHOD__." - You must add document before adding module");
        }
        if(empty($moduleClass)) {
            throw new VSException(__METHOD__." - Module class cannot be empty");
        }

        $moduleName = "";
        if(is_object($moduleClass)) {
            $class = get_class($moduleClass);
            $moduleName = VSModule::parse($class);
        }
        else $moduleName = $module;
        $moduleInstaller = VSInstaller::getInstance()->load($moduleName);

        $module = self::$__document->addChild("module");
        $module->addAttribute("class",$moduleInstaller->getClass());
        $module->addAttribute("type",($moduleInstaller->isCore()?"core":"extends"));

        $module->addChild("title",$moduleInstaller->getTitle());
        $module->addChild("description",$moduleInstaller->getDescription());
        $module->addChild("version",$moduleInstaller->getVersion());
        $module->addChild("compatible",$moduleInstaller->getCMSVersion());

        if(!empty($moduleInstaller->getParentClass()))
            $module->addChild("parentClass",$moduleInstaller->getParentClass());

        if(!empty($moduleInstaller->getDependencies()))
            $module->addChild("dependencies",implode(",",$moduleInstaller->getDependencies()));

        self::$__module = $module;

        return $module;
    }

    /**
     * Create document element.
     * @return SimpleXMLElement - Document element.
     */
    public function createDocument() {
        self::$__document = self::$__xml->addChild("document");
        return self::$__document;
    }

    /**
     * Add document information to xml document.
     * @param  string $name - Name of document.
     * @return SimpleXMLElement - Document element.
     */
    public function addDocumment($name = "") {
        if(empty(self::$__document)) {
            self::createDocument();
        }

        $document = self::$__document;
        $document->addChild("name",$name);
        $document->addChild("website",VSLanguagePublic::getInstance()->t('global_title', 'Viet Solution'));
        $document->addChild("address",VSURL::base());
        $document->addChild("createdAt",date("Y-m-d H:i:s", time()));

        return $document;
    }

    /**
     * Initialize an xml document
     * @param  string $root - Name of root node.
     * @return object       - Instance of VSXml.
     */
    public static function create($root = "VCMS") {
        $xmlstr = "<".$root."></".$root.">";
        self::$__xml = new SimpleXMLElement($xmlstr);

        // Copyright
        $copyright = self::$__xml->addChild("copyright");

        $copyright->addChild("company","Viet Solution");
        $copyright->addChild("email","info@vietsol.net");
        $copyright->addChild("year","2007-".VSDateTime::getYearNow());

        $author = $copyright->addChild("author","Tony Nguyen");
        $author->addAttribute("nickname","BabyWolf");
        $author->addAttribute("fullname","Nguyễn Vũ Tuấn Anh");
        $author->addAttribute("email","tuananh@vietsol.net");

        return new static();
    }

    /*
    <songs>
    <song dateplayed="2011-07-24 19:40:26">
    <title>I left my heart on Europa</title>
    <artist>Ship of Nomads</artist>
    </song>
    <song dateplayed="2011-07-24 19:27:42">
    <title>Oh Ganymede</title>
    <artist>Beefachanga</artist>
    </song>
    <song dateplayed="2011-07-24 19:23:50">
    <title>Kallichore</title>
    <artist>Jewitt K. Sheppard</artist>
    </song>
    </songs>

    $mysongs = Xml::fromFile('songs.xml');

    $mysongs->song[1]['dateplayed'];//get attribute
    echo $mysongs->song[0]->artist;
     */
    public static function fromString($inputData)
    {
        if (!isset($inputData[1])) {
            return $inputData;
        }

        $resultData = self::parseProcess($inputData);

        return $resultData;
    }

    public static function fromFile($inputData)
    {
        if (!file_exists($inputData)) {
            return false;
        }

        $resultData = file_get_contents($inputData);

        $resultData = self::parseProcess($resultData);

        return $resultData;
    }

    public static function fromUrl($inputData)
    {
        $resultData = Http::getDataUrl($inputData);

        $resultData = self::parseProcess($resultData);

        return $resultData;
    }

    private function parseProcess($inputData)
    {
        $inputData = trim($inputData);

        $inputData = simplexml_load_string($inputData);

        return $inputData;
    }
}
