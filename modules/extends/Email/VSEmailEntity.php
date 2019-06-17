<?php
/**
 * Class VSEmailEntity
 */

class VSEmailEntity extends VSEntity
{
    private $__groups = [];

    public function addGroup(VSEmailGroupEntity $group)
    {
        $this->__groups[$group->getId()] = $group;
    }

    public function addGroups($groups = [])
    {
        $this->__groups += $groups;
    }

    public function getGroups()
    {
        return $this->__groups;
    }
}
