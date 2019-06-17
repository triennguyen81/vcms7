<?php
class VSQtscWasteWaterHistoryRecord extends VSEnvironmentHistoryRecord {
    public function __construct($data = []) {
        $data['time'] = $data['event_timestamp'];
        
        parent::__construct($data);
    }
}
