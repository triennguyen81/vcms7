<?php

class VSQtscLighteningLightPole {
    private $__name = '';
    private $__longitude = 0;
    private $__latitude = 0;
    private $__status = false;

    public function getStatus() {
        return $this->__status;

    }
    public function getLatitude() {
        return $this->__latitude;
    }

    public function getLongitude() {
        return $this->__longitude;
    }

    public function getName() {
        return $this->__name;
    }

    public function getPlccId() {
        return $this->__plccId;
    }

    public function getStreet() {
        return $this->__street;
    }

    public function getLightType() {
        return $this->__lightType;
    }

    public function getType() {
        return $this->__type;
    }

    public function getNote() {
        return $this->__note;
    }

    public function getLifetime() {
        return $this->__lifetime;
    }

    public function __construct($data = []) {
        $this->__name = $data['name'];
        $this->__longitude = $data['longtitude'];
        $this->__latitude = $data['latitude'];
        $this->__plccId = $data['id_plcc'];
        $this->__street = $data['street'];
        $this->__lightType = $data['light_type'];
        $this->__type = $data['pole_type'];
        $this->__note = $data['note'];
        $this->__status = empty(intval($data['status']))?false:true;
        $this->__lifetime = $data['lifetime'];
    }
}
