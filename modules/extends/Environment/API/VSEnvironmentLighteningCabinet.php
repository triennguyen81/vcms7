<?php
class VSEnvironmentLighteningCabinet extends VSEnvironmentObject {
    private $__phoneNo = '';
    private $__longitude = 0;
    private $__latitude = 0;

    public function getPhoneNumber() {
        return $this->__phoneNo;
    }
    
    public function __construct($data = []) {
        // The cabinit using phone_no as unique id
        $data['id'] = $data['phone_no'];
        parent::__construct($data);

        $this->__phoneNo = $data['phone_no'];
        $this->__longitude = $data['longitude'];
        $this->__latitude = $data['latitude'];
    }
}
