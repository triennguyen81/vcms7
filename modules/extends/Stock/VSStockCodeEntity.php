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
   // private $__currentPrice = null;
   // private $__currentStock = null;
   private $__report = null;
   private $__point = null;

   public function getPoint() {
      return $this->__point;
   }
   
   public function setPoint($point = 0) {
      $this->__point = $point;
      return $this;
   }

   public function calculatePE() {
      $eps = $this->getEPS();
      $currentPrice = $this->getCurrentPrice();
      if(null === $eps || null === $currentPrice) return null;
      
      return $currentPrice/($eps*1000);
   }

   public function calculateEPS() {
      $currentStock = $this->getCurrentStock();
      if(null === $this->__report || null === $currentStock) return null;

      return $this->__report->getIncomeHoldingCompany()/$currentStock;
   }

   public function setReport($report) {
      $this->__report = $report;
      return $this;
   }

   // public function getCurrentStock() {
   //    return $this->__currentStock;
   // }

   // public function setCurrentStock($currentStock = 0) {
   //    $this->__currentStock = $currentStock;
   //    return $this;
   // }

   // public function getCurrentPrice() {
   //    return $this->__currentPrice;
   // }

   // public function setCurrentPrice($currentPrice = 0) {
   //    $this->__currentPrice = $currentPrice;
   //    return $this;
   // }

   public function isNormal() {
      return $this->getFormat() == VSStockFinancialReportingFormat::NORMAL;
   }

   public function isBank() {
      return $this->getFormat() == VSStockFinancialReportingFormat::BANK;
   }
}