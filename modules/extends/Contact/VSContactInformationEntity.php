<?php
/**
 * Class VSContactInformationEntity
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMs 7.5, Contact. 1.2
 */

class VSContactInformationEntity extends VSEntity {
    private $__data = [];

    public function location() {
        if(empty($this->__data['locations'])) return null;

        return VSArray::first($this->__data['locations']);
    }
    
    public function fax() {
        if(empty($this->__data['faxes'])) return null;

        return VSArray::first($this->__data['phones']);
    }

    public function phone() {
        if(empty($this->__data['phones'])) return null;

        return VSArray::first($this->__data['phones']);
    }

    public function email() {
        if(empty($this->__data['emails'])) return null;

        return VSArray::first($this->__data['emails']);
    }

    public function addField(VSContactInformationField $field) {
        $this->__data[$field->getKey()][] = $field;

        return $this;
    }
}

class VSContactInformationField {
    protected static $_fieldPrefix = '';

    public function __toString() {
        return $this->getValue();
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
        $property = substr($method, 3);
        // Identify the declared property in child class
        $propertyName = '_' . lcfirst($property);
        $methodType   = substr($method, 0, 3);
        /**
         * Method to get value of entity's property.
         */
        if ($methodType == 'get') {
            if (!isset($this->__vars[$property])) {
                return null;
            }

            return $this->__vars[$property];
        }
        /**
         * Method to set value of entity's property.
         */
        if ($methodType == 'set') {
            $this->__vars[$property] = $args[0];
            return $this;
        }
    }

    protected function _init($data = []) {
        foreach ($data as $column => $value) {
            $field = VSString::replace(ucwords(VSString::replace(
                VSString::replace($column, static::$_fieldPrefix), '_', ' ')
            ), ' ');

            $this->{'set' . $field}($value);
        }

        return $this;
    }

    public static function create($data = []) {
        $instance = new static();
        $instance->_init($data);

        return $instance;
    }
}

class VSContactInformationString extends VSContactInformationField {
    protected static $_fieldPrefix = 'contact_information_strings_';
}

class VSContactInformationLocation extends VSContactInformationField {
    protected static $_fieldPrefix = 'contact_information_locations_';

    public function __toString() {
        return $this->getAddress();
    }

    public static function create($data = []) {
        $data['key'] = 'locations';

        return parent::create($data);
    }
}
