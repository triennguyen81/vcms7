<?php
/**
 * Class VSEmailTaskEntity
 */

class VSEmailTaskEntity extends VSEntity
{
    public function getTotalSuccess()
    {
        if (empty($this->getSendSuccess())) {
            return 0;
        }

        return count(VSJson::decode($this->getSendSuccess()));
    }

    public function getTotalFail()
    {
        if (empty($this->getSendFail())) {
            return 0;
        }

        return count(VSJson::decode($this->getSendFail()));
    }
}
