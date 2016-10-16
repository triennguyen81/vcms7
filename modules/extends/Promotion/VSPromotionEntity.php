<?php
/**
 * Class VSPromotionEntity
 */

class VSPromotionEntity extends VSEntity {

	public function startDay()
    {
        return date("d/m/Y H:i", strtotime($this->getStartDay()));
    }

    public function endDay()
    {
        return date("d/m/Y H:i", strtotime($this->getEndDay()));
    }

    public function createdAt()
    {
        return date("d/m/Y H:i", strtotime($this->getCreatedAt()));
    }

    public function __construct()  {
    }
}
