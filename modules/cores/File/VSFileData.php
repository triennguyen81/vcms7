<?php
/**
 * Class VSFileData
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMs 7.5, File 1.0
 */

class VSFileData {
    private $__id = 0;
    private $__file = null;
    private $__data = array();

    public function __construct(VSFileEntity $file, $data = array()) {
        $this->setId($file->getId());
        $this->setFile($file);
        $this->setData($data);
    }

    /**
     * Just php magic method.
     * @param  string $method - Name of called method.
     * @param  array $args   - List of arguments.
     * @return mixed
     */
    public function __call($method, $args)
    {
        return $this->__processCall($method, $args);
    }

    private function __processCall($method, $args)
    {
        // Identify the declared property in child class
        $methodType = substr($method, 0, 3);

        if($methodType == 'set') {
            // Set code
            return $this;
        }

        if(isset($this->$method)) return $this->$method;

        $names = VSString::splitTitleCase($method);
        $key = VSString::toLower(VSString::implode('_', $names));

        if(!isset($this->__data['file_data_'.$key])) return null;


        if(!isset($this->$method)) {
            $this->$method = $this->__data['file_data_'.$key];
        }

        return $this->$method;
    }

    public function setData($data = array()) {
        $this->__data = $data;
    }

    public function file() {
        return $this->__file;
    }

    public function setFile(VSFileEntity $file) {
        $this->__file = $file;
    }

    public function id() {
        return $this->__id;
    }

    public function setId($id = 0) {
        $this->__id = $id;
        return $this;
    }
}
