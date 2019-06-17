<?php
/**
 * Class VSEnvironmentStatistic
 * This class is abstract class need to be inherited for environment statistic.
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1
 */
class VSEnvironmentStatistic {
    private $__objects = [];
    private $__objectStatistics = [];
    private $__objectRecords = [];
    private $__paging = null;
    private $__totalRecords = 0;

    private $__objectStatisticsTotal = null;
    private $__objectStatisticsTotalWarning = null;

    public function objectTotalNormal() {
        return $this->objectTotal() - $this->objectTotalWarning();
    }

    public function objectTotalWarning() {
        if(null === $this->__objectStatisticsTotalWarning) {
            $this->__objectStatisticsTotal = 0;
            $this->__objectStatisticsTotalWarning = 0;
            foreach($this->__objectStatistics as $objectStatistic) {
                $this->__objectStatisticsTotal += $objectStatistic->getTotal();
                $this->__objectStatisticsTotalWarning += $objectStatistic->getWarning();
            }
        }

        return $this->__objectStatisticsTotalWarning;
    }

    public function objectTotal() {
        if(null === $this->__objectStatisticsTotal) {
            $this->__objectStatisticsTotal = 0;
            $this->__objectStatisticsTotalWarning = 0;
            foreach($this->__objectStatistics as $objectStatistic) {
                $this->__objectStatisticsTotal += $objectStatistic->getTotal();
                $this->__objectStatisticsTotalWarning += $objectStatistic->getWarning();
            }
        }

        return $this->__objectStatisticsTotal;
    }

    public function setTotalRecords($totalRecords = 0) {
        $this->__totalRecords = $totalRecords;

        return $this;
    }

    public function getPaging() {
        return $this->__paging;
    }

    public function setPaging(VSPaging $paging) {
        $this->__paging = $paging;

        return $this;
    }

    public static function create($objects = []) {
        return new static($objects);
    }

    public function getByObject(VSEnvironmentObject $object) {
        return $this->__objectStatistics[$object->getId()];
    }

    public function __construct($objects = []) {
        $this->addObjects($objects);
    }

    public function getObjectRecords() {
        return $this->__objectRecords;
    }

    public function addObjectRecord(VSEnvironmentObjectRecord $objectRecord) {
        $this->__objectRecords[] = $objectRecord;

        return $this;
    }

    public function addObjectStatistic(VSEnvironmentObjectStatistic $objectStatistic) {
        $this->__objectStatistics[$objectStatistic->getId()] = $objectStatistic;

        return $this;
    }

    public function getObjects() {
        return $this->__objects;
    }

    public function addObjects($objects = []) {
        $this->__objects = $objects;

        return $this;
    }
}
