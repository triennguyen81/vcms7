<?php

require_once __DIR__.DS.'VSScadaIndex'.PHP_EXT;

class VSScadaController {
    public function getIndex() {
        try {
            $host = VSSetting::s('environment_scada_host', '120.72.86.27');
            $url = 'http://'.$host.'/Scada/ClientApiSvc.svc/';
            // Login
            $username = VSSetting::s('environment_scada_username','admin');
            $password = VSSetting::s('environment_scada_password','12345');
            $loginURL = $url.'Login?username='.$username.'&password='.$password;
            $loginResult = VSRequest::doGet($loginURL);
            $loginCookies = $loginResult->cookies;

            // Query data
            $channelNums = VSSetting::s('environment_scada_channel_nums','1,2,3,4,5,6,7,8,9,10,11,12');
            $channelViews = VSSetting::s('environment_scada_channel_views','1,1,1,1,1,1,1,1,1,1,1,1');
            $viewId = VSSetting::s('environment_scada_channel_view','1');
            $queryURL = $url.'GetCurCnlDataExt?cnlNums='.$channelNums.'&viewIDs='.$channelViews.'&viewID='.$viewId;
            $queryOptions = [
                'cookies' => [
                    $loginCookies['ASP.NET_SessionId']->name => $loginCookies['ASP.NET_SessionId']->value
                ]
            ];

            $result = VSRequest::doGet($queryURL, [], $queryOptions);
            $d = VSJson::decode($result->body);
            $data = VSJson::decode($d['d']);

            $scadaIndexs = [];
            foreach($data['Data'] as $row) {
                $scadaIndex = new VSScadaIndex($row);
                $scadaIndexs[$scadaIndex->channelNumber()] = $scadaIndex;
            }

            return $scadaIndexs;
        }
        catch(VSException $e) {
            return [];
        }
    }
}
