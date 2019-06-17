<?php

class VSElearningSubjectEntity extends VSCategoryEntity {
    protected $_moduleName = '';

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        $this->_moduleName = 'Elearning';

        return $this;
    }
}
