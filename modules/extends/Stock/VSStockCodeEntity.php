<?php
/**
 * Class VSStockCodeEntity
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.4
 */

 class VSStockCodeEntity extends VSEntity {
     public function isNormal() {
        return $this->getFormat() == VSStockFinancialReportingFormat::NORMAL;
     }

     public function isBank() {
        return $this->getFormat() == VSStockFinancialReportingFormat::BANK;
     }
 }