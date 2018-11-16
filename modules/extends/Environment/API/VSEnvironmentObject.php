<?php
/**
 * Class VSEnvironmentObject
 * This class is kind of abstract class represent for any environment object that need to be tracking.
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1
 */

class VSEnvironmentObject
{
    private $__id          = 0;
    private $__name        = 0;

    public function getName()
    {
        return $this->__name;
    }

    public function getId()
    {
        return $this->__id;
    }

    public function __construct($data)
    {
        $this->__id          = $data['id'];
        $this->__name        = $data['name'];
    }
}
