<?php
/**
 * Class VSCrontaskEntity
 */

class VSCrontaskEntity extends VSEntity
{
    public function getKeyEncoded()
    {
        return md5($this->getKey());
    }

}
