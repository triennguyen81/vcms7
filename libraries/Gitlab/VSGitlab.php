<?php
/**
 * Class VSGitlab
 * A library class for VCMS interact with Gitlab API.
 * @category Library
 * @package Gitlab
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSGitlab
{
    private static $__instance = null;

    private $__url         = '';
    private $__version     = '';
    private $__rootUrl     = '';
    private $__accessToken = '';

    /**
     * Just shortcut for VSRequest::doPost() and return result of body response from Gitlab.
     * @see VSRequest::doPost() for more information.
     * @throws VSException
     */
    public function post($data, $path, $headers = array(), $options = array())
    {
        $url = $this->__rootUrl .$path;

        $response = VSRequest::doPost($data, $url, $headers, $options);ddd($path,$url,$response);
        $result   = VSJson::decode($response->body, true);

        if (false === $response->success) {
            throw new VSException('Gitlab request fail: ' . $result['error']);
        }

        return $result;
    }

    /**
     * New issue to gitlab.
     * @param  string $projectId - Project id or namespace.
     * @param  string $title     - Title of issue.
     * @return array - Created issue data.
     * @throws VSException
     */
    public static function newIssue($projectId = '', $title = '', $data = [])
    {
        if (empty($projectId) || empty($title)) {
            throw new VSException('Both project id and title must be specified to new issue');
        }

        if (!is_numeric($projectId)) {
            $projectId = VSURL::encode($projectId);
        }

        $instance = self::getInstance();

        $data['id']    = $projectId;
        $data['title'] = $title;

        if(empty($data['confidential'])) $data['confidential'] = true;
        if(empty($data['labels'])) $data['labels'] = 'New';
        if(empty($data['due_date'])) $data['due_date'] = VSDateTime::create()->addDay(3)->format(VSDateTime::DB_DATE);
        
        $result = $instance->post($data, 'projects/' . $projectId . '/issues', ['PRIVATE-TOKEN' => $instance->__accessToken]);
        ddd($result);
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct()
    {
        $this->__initAPI();
    }

    private function __initAPI()
    {
        $this->__url         = VSSetting::s('gitlab_api_url', '');
        $this->__version     = VSSetting::s('gitlab_api_version', 'v4');
        $this->__rootUrl     = $this->__url . '/api/' . $this->__version . '/';
        $this->__accessToken = VSSetting::s('gitlab_api_access_token', '');

        if (empty($this->__url) || empty($this->__version) || empty($this->__accessToken)) {
            throw new VSException(__METHOD__ . " - Gitlab url, version or token are empty");
        }
    }
}
