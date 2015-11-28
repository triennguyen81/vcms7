<?php
class Mysqli_Db {
    private $host;
    private $username;
    private $password;
    private $dbname;
    private $port;
    private $socket;
    private $mysqli;
    
    public $errors = array();
    
    public function __construct($host, $username, $password, $dbname, $port = '', $socket = ''){
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->dbname = $dbname;
        $this->port = (trim($port) == '')?ini_get('mysqli.default_port'):$port;
        $this->socket = (trim($socket) == '')?ini_get('mysqli.default_socket'):$socket;
        
        $this->connect();
    }
    
    private function connect(){
        $this->mysqli = new mysqli($this->host, $this->username, $this->password, $this->dbname, $this->port, $this->socket);
        if ($this->mysqli->connect_errno != 0){
            $this->errors[$this->mysqli->connect_errno] = $this->mysqli->connect_error;
        }
    }
    
    
    public function query($sql,$params = array(), $calc_rows = false){
        if ($calc_rows && strtolower(substr(ltrim($sql), 0, 6)) == 'select' && strpos($sql, 'SQL_CALC_FOUND_ROWS') === false){
            $sql = preg_replace('/SELECT/i', 'SELECT SQL_CALC_FOUND_ROWS', $sql, 1);
        }
        
        $stmt = $this->mysqli->prepare($sql);
        if ($stmt !== false){
            if (is_array($params) && count($params) > 0){
                $types = '';
                foreach ($params as $v){
                    $types .= $this->determine_type($v);
                }
                array_unshift($params,$types);
                call_user_func_array(array($stmt,'bind_param'), $this->ref_values($params));
            }
            $stmt->execute();
            
            if ($stmt->errno != 0){
                $this->errors[$stmt->errno] = $stmt->error;
            }
        }else{
            $this->errors[$this->mysqli->errno] = $this->mysqli->error;
        }
        
        if (!empty($this->errors)){
            return false;
        }
        
        $parameters = array();
        $meta = $stmt->result_metadata();
        
        // if $meta is false yet sqlstate is true, there's no sql error but the query is
        // most likely an update/insert/delete which doesn't produce any results
        if(!$meta && $stmt->sqlstate) {
            $stmt->close();
            
            return true;
        }
        
        $results = array();
        $row = array();
        while ( $field = $meta->fetch_field() ) {
            $row[$field->name] = null;
            $parameters[] = &$row[$field->name];
        }
        	
        //if (version_compare (phpversion(), '5.4', '<')){
            $stmt->store_result();
        //}
        
        call_user_func_array(array($stmt, 'bind_result'), $this->ref_values($parameters));
        
        while ($stmt->fetch() ) {
            $x = array();
            foreach( $row as $key => $val ) {
                $x[$key] = $val;
            }
            $results[] = $x;
        }
        
        /* free result */
        $stmt->free_result();
        
        $stmt->close();
        
        return  $results;
        
    }
    
    public function fetch($table, $params = array(),$calc_rows = false){
        if (!empty($params['fields'])) {
            $fields = (is_array($params['fields'])) ? implode(',', $params['fields']) : $params['fields'];
        }else{
            $fields = '*';
        }
        
        $replacements = array();
        $join = '';
        $where = '';
        $group = '';
        $having = '';
        $order = '';
        $limit = '';
        
        if (!empty($params['join'])) {
            foreach ($params['join'] as $v) {
                $join .= ' ' . strtoupper($v[0]) . ' JOIN ' . $v[1] . ' ON ' . $v[2] . ' ';
            }
        }
        
        if (!empty($params['where'])) {
            if (is_array($params['where'])) {
                if (!empty($params['where'][0])) {
                    $where .= $params['where'][0];
                }
                if (!empty($params['where'][1]) && is_array($params['where'][1])) {
                    foreach ($params['where'][1] as $v) {
                        $replacements[] = $v;
                    }
                }
            } else {
                $where .= $params['where'];
            }
        }
        
        if (!empty($params['having'])) {
            if (is_array($params['having'])) {
                if (!empty($params['having'][0])) {
                    $having .= $params['having'][0];
                }
                if (!empty($params['having'][1]) && is_array($params['having'][1])) {
                    foreach ($params['having'][1] as $v) {
                        $replacements[] = $v;
                    }
                }
            } else {
                $having .= $params['having'];
            }
        }
        
        if (!empty($params['order'])) {
            $order .= (is_array($params['order'])) ? implode(',', $params['order']) : $params['order'];
        }
        
        if (!empty($params['group'])) {
            $group .= (is_array($params['group'])) ? implode(',', $params['group']) : $params['group'];
        }
        if (!empty($params['limit']) && (int) $params > 0) {
            $page = (isset($params['page_index'])) ? (int) $params['page_index'] : 0;
            if ($page <= 0) {
                $limit .= $params['limit'];
            } else {
                $offset = ($page - 1) * (int) $params['limit'];
                $limit .= $offset . ',' . $params['limit'];
            }
        }
        
        $where = ($where != '') ? ' WHERE ' . $where : $where;
        $group = ($group != '') ? ' GROUP BY ' . $group : $group;
        $having = ($having != '') ? ' HAVING  ' . $having : $having;
        $order = ($order != '') ? ' ORDER BY ' . $order : $order;
        $limit = ($limit != '') ? ' LIMIT ' . $limit : $limit;
        
        $sql = "SELECT " . $fields . " FROM `" . $table . "` " . $join . $where . $group . $having . $order . $limit;
        
        return $this->query($sql,$replacements,$calc_rows);
    }
    
    public function fetch_one($table, $params = array(),$calc_rows = false){
        $params['limit'] = 1;
        $record = $this->fetch($table, $params,$calc_rows);
        
        return (!empty($record) && is_array($record))?$record[0]:array();
    }
    
    public function insert($table, $params){
        if (!is_string($table) || !is_array($params)){
            return false;
        }
        $fields = array();
        $comparison = array();
        $values = array();
        foreach ($params as $field => $value) {
            $fields[] = $field;
            $comparison[] = "?";
            $values[] = $value;
        }
        
        $sql = 'INSERT INTO `'.$table.'` (`' . implode('`,`', $fields) . '`) VALUES (' . implode(',', $comparison) . ')';
        
        $this->query($sql,$values);

        if (!empty($this->errors)){
            return false;
        }else{
            return $this->mysqli->insert_id;
        }
    }
    
    public function update($table,$params,$wheres){
        $fields = array();
        $values = array();
        foreach ($params as $field => $value) {
            $fields[] = '`' . $field . '` = ?';
            $values[] = $value;
        }
        $str_where = '';
        if (!empty($wheres)) {
            if (is_array($wheres)) {
                if (!empty($wheres[0])) {
                    $str_where .= $wheres[0];
                }
                if (!empty($wheres[1]) && is_array($wheres[1])) {
                    foreach ($wheres[1] as $v) {
                        $values[] = $v;
                    }
                }
            } else {
                $str_where .= $wheres;
            }
        }
        $str_where = ($str_where != '') ? ' WHERE ' . $str_where : $str_where;
        $sql = "UPDATE `" . $table . "` SET " . implode(",", $fields) . $str_where;
        
        $this->query($sql,$values);
        
        if (!empty($this->errors)){
            return false;
        }else{
            return $this->mysqli->affected_rows;
        }
        
    }
    
    public function save($table, $params){
        if (!is_string($table) || !is_array($params)){
            return false;
        }
        $fields = array();
        $comparison = array();
        $values = array();
        foreach ($params as $field => $value) {
            $fields[] = $field;
            $comparison[] = "?";
            $values[] = $value;
        }
        
        $sql = 'INSERT INTO `'.$table.'` (`' . implode('`,`', $fields) . '`) VALUES (' . implode(',', $comparison) . ') ON DUPLICATE KEY UPDATE ';
        
        $fields = array();
        foreach ($params as $field => $value) {
            $fields[] = $field . ' = ?';
            $values[] = $value;
        }
        
        $sql .= implode(',', $fields);
        
        $this->query($sql,$values);
        
        if (!empty($this->errors)){
            return false;
        }else{
            return true;
        }
    }
    
    public function delete($table, $wheres){
        $str_where = '';
        $values = array();
        if (!empty($wheres)) {
            if (is_array($wheres)) {
                if (!empty($wheres[0])) {
                    $str_where .= $wheres[0];
                }
                if (!empty($wheres[1]) && is_array($wheres[1])) {
                    foreach ($wheres[1] as $v) {
                        $values[] = $v;
                    }
                }
            } else {
                $str_where .= $wheres;
            }
        }
        $str_where = ($str_where != '') ? ' WHERE ' . $str_where : $str_where;
        $sql = "DELETE FROM `" . $table . "` " . $str_where;
        
        $this->query($sql,$values);
        
        if (!empty($this->errors)) {
            return false;
        } else {
            return $this->mysqli->affected_rows;
        }
    }
    
    public function real_escape_string($string){
        return $this->mysqli->real_escape_string($string);
    }
    
    public function found_rows(){
        $sql = "SELECT FOUND_ROWS() as total_row";
        $rs = $this->query($sql);
        if (!empty($this->errors)) {
            return false;
        } else {
            return (!empty($rs[0]) && !empty($rs[0]['total_row']))?(int) $rs[0]['total_row']:0;
        }
    }
    
    public function start_transition(){
        $this->mysqli->query('START TRANSACTION');
        if ($this->mysqli->errno != 0){
            $this->errors[$this->mysqli->errno] = $this->mysqli->error;
        }
        if (!empty($this->errors)) {
            return false;
        } else {
            return true;
        }
    }
    
    public function commit_transition(){
        $this->mysqli->query('COMMIT');
        if ($this->mysqli->errno != 0){
            $this->errors[$this->mysqli->errno] = $this->mysqli->error;
        }
        if (!empty($this->errors)) {
            return false;
        } else {
            return true;
        }
    }
    
    public function rollback_transition(){
        $this->mysqli->query('ROLLBACK');
        if ($this->mysqli->errno != 0){
            $this->errors[$this->mysqli->errno] = $this->mysqli->error;
        }
        if (!empty($this->errors)) {
            return false;
        } else {
            return true;
        }
    }
    
    private function ref_values($arr){
        //Reference is required for PHP 5.3+
        if (strnatcmp(phpversion(), '5.3') >= 0) {
            $refs = array();
            foreach ($arr as $key => $value) {
                $refs[$key] = & $arr[$key];
            }
            return $refs;
        }
        return $arr;
    }
    
    
    protected function determine_type ($str){
        $type = '';
        switch (gettype($str)) {
            case 'NULL':
            case 'string':
                $type = 's';
                break;
            case 'boolean':
            case 'integer':
                $type = 'i';
                break;
            case 'blob':
                $type = 'b';
                break;
            case 'double':
                $type = 'd';
                break;
        }
        return $type;
    }
}