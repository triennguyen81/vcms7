<?php
/**
 * Class VSEmailTaskEntity
 */

class VSEmailTaskEntity extends VSEntity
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

    public function getTotalSuccess()
    {
        if (empty($this->getSendSuccess())) {
            return 0;
        }

        return count($this->getSuccessEmails());
    }

    public function getTotalFail()
    {
        if (empty($this->getSendFail())) {
            return 0;
        }

        return count($this->getFailEmails());
    }

    public function getSuccessEmails()
    {
        return VSEmailTaskModel::decodeEmails($this->getSendSuccess());
    }

    public function getFailEmails()
    {
        return VSEmailTaskModel::decodeEmails($this->getSendFail());
    }

    public function getSendedEmails()
    {
        $successEmails = $this->getSuccessEmails();
        $failEmails    = $this->getFailEmails();
        $sendedEmails  = [];

        if (!empty($successEmails)) {
            $sendedEmails = VSArray::merge($sendedEmails, $successEmails);
        }
        if (!empty($failEmails)) {
            $sendedEmails = VSArray::merge($sendedEmails, $failEmails);
        }

        return $sendedEmails;
    }

    public function getProgressPercent()
    {
        $emailModel   = VSModel::load('Email');
        $activeEmails = $emailModel->countListActive();

        if (empty($activeEmails)) {
            return 0;
        }

        $percent = ($this->getTotalSuccess() + $this->getTotalFail()) / $activeEmails * 100;

        return VSNumber::roundDown($percent);
    }
}
