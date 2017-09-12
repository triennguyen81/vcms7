<?php
/**
 * Class VSLabelModelTrait
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Label 1.0.1
 */

trait VSLabelModelTrait {

    /**
     * Getting root label of a module.
     * @return VSLabelEntity - root label of module.
     */
    public function getModuleRoot($moduleName = '')
    {
        if(empty(trim($moduleName))) {
            throw new VSException(__METHOD__.' - Module name is empty to get module root label');
        }

        $moduleName = ucfirst($moduleName);

        if (isset($this->_rootModules[$moduleName])) {
            return $this->_rootModules[$moduleName];
        }

        $key    = strtolower($moduleName);
        $root = $this->getRoot();

        $data   = $this->get(array(), array(
            $this->_fieldPrefix .'parent_id' => $root->getId(),
            $this->_fieldPrefix.'key'        => $key
        ));
        if (!empty($data)) {
            $node                            = $this->parseEntity(VSArray::first($data));
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

        // Root label doesn't existed?
        $data = array(
            $this->_keyField              => $key,
            'title' => $moduleName,
        );

        $label                          = $this->appendChild($root->getId(), $data);
        $this->_rootModules[$moduleName] = $label;

        return $label;
    }
    
    /**
     * Getting all labels of a module.
     * @return array - all labels entity of module
     */
    public function getByModule($object = null)
    {
        if (empty($object)) {
            throw new VSException(__METHOD__.' - Object must be specified to get labels');
        }

        // Identify class name
        $moduleName = VSModule::parseName($object);

        // First getting root module label
        $rootLabel = $this->getModuleRoot($moduleName);
        $rootLabel->setKey('@' . $moduleName);

        $labels = $this->getLevels($rootLabel->getId());

        return $labels;
    }
}
