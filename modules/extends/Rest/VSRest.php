<?php

class VSRest {
    public static function response($data) {
        // Compile log data
        $logData = array(
            'code' => intval($data['code']),
            'called_path' => VSString::removeFirst(VSRequest::vs(),"/"),
            'message' => $data['log'],
            'address' => VSRequest::post('website'),
            'ip_address' => $_SERVER['HTTP_X_REAL_IP']
        );

        unset($data['log']);

        $model = VSModel::getInstance()->load("Rest");
        $modelLog = VSModel::getInstance()->load($model,"RestLog");
        $modelLog->add($logData);

        VSJson::response($data);
        exit();
    }
}
