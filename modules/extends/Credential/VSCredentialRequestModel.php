<?php
/**
 * Class VSCredentialRequestModel
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Credential 1.0.1
 */

class VSCredentialRequestModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'credential_request_shares';
    protected $_primaryKey     = 'credential_request_shares_id';
    protected $_fieldPrefix    = 'credential_request_shares_';

    protected $_tableCredential = TABLE_PREFIX.'credentials';
    protected $_prefixCredential = 'credentials_';

    protected $_tableUser = TABLE_PREFIX.'admin';
    protected $_prefixUser = 'admin_';

    public $user = null;
    /**
     * Overwrite parent method.
     * If the one who remove is not owner, just remove request to him.
     * If the one who remove is owner, remove all request of requester with have same credential.
     * @param  integer $requestId
     * @return VSCredentialRequestEntity - The deleting request
     */
    public function remove($requestId = 0) {
        // First call remove process from parent
        $request = parent::remove($requestId);
        $credential = $request->credential();
        // Make sure credential has set
        $modelCredential = VSModel::load('Credential');
        if(!$request->hasSetCredential()) {
            $credential = $modelCredential->getItem($request->getCredentialId());
            $request->setCredential($credential);
        }
        // If current user is owner, remove all request of this requester that are same credential
        if($credential->isOwner($this->user)) {
            $this->massDelete([
                $this->_fieldPrefix.'credential_id' => $request->getCredentialId(),
                $this->_fieldPrefix.'user_id' => $request->getUserId()
            ]);
        }

        return $request;
    }

    /**
     * Accept a sharing request.
     * @param  VSCredentialRequestEntity $request
     * @return VSCredentialEntity - The accepted credential.
     */
    public function accept(VSCredentialRequestEntity $request) {
        // Check if the request is posted to current user
        if($request->getSharerId() != $this->user->getId()) {
            throw new VSException(
                'Bạn chấp nhận một yêu cầu không được gửi cho bạn',
                'credential_not_request_current_user'
            );
        }

        if($request->getStatus() > 0) {
            throw new VSException(
                'Yêu cầu này đã được người khác chấp nhận',
                'credential_already_accepted'
            );
        }

        $modelCredential = VSModel::load('Credential');
        if(!$request->hasSetCredential()) {
            $credential = $modelCredential->getItem($request->getCredentialId());
            $request->setCredential($credential);
        }

        // If user has permission to accept
        if(!$modelCredential->checkCurrentUserEditPermission($request->credential())) {
            throw new VSException(
                'Bạn không có quyền chấp nhận yêu cầu này',
                'credential_accept_request_no_permission'
            );
        }

        // Just make sure requester is set
        if(!$request->hasSetRequester()) {
            $modelUser = VSModel::load('Admin');
            $user = $modelUser->getItem($request->getUserId());
            $request->setRequester($user);
        }

        $modelShare = VSModel::load($modelCredential, 'Share');
        $modelShare->addUserToCredential($request->credential(), $request->requester());
        // Updating the request status
        $sqlUpdate = 'UPDATE '.$this->_tableName.' SET '.$this->_fieldPrefix.'status = 1
            WHERE '.$this->_fieldPrefix.'credential_id = ? AND '.$this->_fieldPrefix.'user_id = ?';
        $this->query($sqlUpdate, [
            $request->credential()->getId(), $request->requester()->getId()
        ]);

        return $request->credential();
    }

    public function getItem($requestId = 0, $reload = false) {
        $request = parent::getItem($requestId, $reload);

        $modelCredential = VSModel::load('Credential');
        $credential = $modelCredential->getItem($request->getCredentialId());
        $request->setCredential($credential);

        $modelUser = VSModel::load('Admin');
        $user = $modelUser->getItem($request->getUserId());
        $request->setRequester($user);

        return $request;
    }

    public function toMe() {
        $currentUserId = $this->user->getId();

        $sql = 'SELECT * FROM '.$this->_tableName.' crs
            LEFT JOIN '.$this->_tableCredential.' c
                ON c.'.$this->_prefixCredential.'id = crs.'.$this->_fieldPrefix.'credential_id
            LEFT JOIN '.$this->_tableUser.' o
                ON o.'.$this->_prefixUser.'id = c.'.$this->_prefixCredential.'owner_id
            WHERE crs.'.$this->_fieldPrefix.'sharer_id = '.$currentUserId.'
                AND crs.'.$this->_fieldPrefix.'status = 0
            ORDER BY '.$this->_fieldPrefix.'created_at';
        $data = $this->getPagingByCustomSQL($sql, null, true);

        $requests = [];
        $requesterIds = [];
        $modelUser = VSModel::load('Admin');
        $modelCredential = VSModel::load('Credential');
        foreach($data as $row) {
            $credential = $modelCredential->parseEntity($row);
            $owner = $modelUser->parseEntity($row);
            $credential->setOwner($owner);

            $request = $this->parseEntity($row);
            $request->setCredential($credential);

            $requests[$request->getId()] = $request;
            $requesterIds[$request->getId()] = $request->getUserId();
        }

        // Load requesters
        $requesters = $modelUser->getByIds($requesterIds);
        foreach($requesterIds as $requestId => $requesterId) {
            if(!isset($requests[$requestId]) || !isset($requesters[$requesterId])) continue;

            $requests[$requestId]->setRequester($requesters[$requesterId]);
        }

        return $requests;
    }

    /**
     * Post request sharing for a credential.
     * @param  VSCredentialEntity
     * @return array - List of peopel who has share permission.
     */
    public function post(VSCredentialEntity $credential)
    {
        // Gathering users who can share
        $modelShare = VSModel::load('Credential', 'Share');
        $sharers = $modelShare->filterUsersHasEditPermissionOfCredential($credential);
        // Sending request to list of users who can share
        foreach ($sharers as $sharer) {
            parent::add([
                'credential_id' => $credential->getId(),
                'user_id'       => $this->user->getId(),
                'sharer_id'     => $sharer->getId(),
                'status'        => 0,
            ]);
        }

        return $sharers;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->user = VSAdmin::getAuthenticated();
    }
}
