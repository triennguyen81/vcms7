<?php
/**
 * Class VSBannerImageEntity
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBannerImageEntity extends VSEntity {
    
    public function to() {
        try {
            $dtTo = VSDateTime::createFromFormat("Y-m-d H:i:s",$this->getTo());
            if($dtTo->isEmpty()) return '';
        }
        catch(Exception $e) {
            return '';
        }

        return $dtTo->format('d/m/Y');
    }

    public function from() {
        try {
            $dtFrom = VSDateTime::createFromFormat("Y-m-d H:i:s",$this->getFrom());
            if($dtFrom->isEmpty()) return '';
        }
        catch(Exception $e) {
            return '';
        }

        return $dtFrom->format('d/m/Y');
    }

    public function __construct() {
        parent::__construct();
    }
}
