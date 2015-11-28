<?php
if (! defined ( 'FCRUD_PATH' )) {
    define ( 'FCRUD_PATH', dirname ( __FILE__ ) );
}
if (! defined ( 'FCRUD_TEMPLATES_PATH' )) {
    define ( 'FCRUD_TEMPLATES_PATH', dirname ( __FILE__ ) . '/templates' );
}
if (! defined ( 'FCRUD_STRIPSLASHES' )) {
    define ( 'FCRUD_STRIPSLASHES', true );
}
require_once FCRUD_PATH . '/lib/mysqli-db-class.php';
require_once FCRUD_PATH . '/lib/validation-class.php';
require_once FCRUD_PATH . '/lib/csrf-class.php';
class Fcrud {
    static private $index = 0;
    
    protected $data = array ();
    protected $table = '';
    protected $header = '';
    protected $disable_actions = array ();
    protected $search_fields = array ();
    protected $auto_detect_field = true;
    protected $no_col = true;
    protected $cols = array ();
    protected $cols_width = array ();
    protected $cols_align = array ();
    protected $cols_format = array ();
    protected $cols_sub_query = array ();
    protected $fields = array ();
    protected $custom_fields = array ();
    protected $field_rules = array ();
    protected $field_alias = array ();
    protected $field_types = array ();
    protected $where = array();
    protected $having = array();
    protected $join = array();
    protected $order = array();
    protected $group = array();
    protected $act = 'act';
    protected $page = 'page';
    protected $row_per_page = 20;
    protected $lang = array();
    
    private $columns = array ();
    private $primary_keys = array ();
    private $template = 'default';
    private $db;
    private $csrf;
    private $helpers;
    private $validation;
    private $prefix = 'fcrud_';
    private $action = '';
    private $checkbox_fields = array ();
    private $radio_fields = array ();
    private $select_fields = array ();
    private $select_multiple_fields = array ();
    private $tinymce_fields = array();
    private $id;
    private $id_number;
    
    public $errors = array ();
    
    
    public function __construct($db_conf = null) {
        self::$index++;
        $this->id_number = self::$index;
        $this->id = sha1('PHP-FCRUD-APP-'.self::$index);
        
        $this->csrf = new Fcrud_Csrf($this->id);
        
        if (get_magic_quotes_gpc () && FCRUD_STRIPSLASHES == true) {
            $_GET = $this->stripslashes_array ( $_GET );
            $_POST = $this->stripslashes_array ( $_POST );
            $_COOKIE = $this->stripslashes_array ( $_COOKIE );
            $_REQUEST = $this->stripslashes_array ( $_REQUEST );
        }
        if (! empty ( $db_conf )) {
            if (is_array ( $db_conf )) {
                $db_conf ['port'] = (! empty ( $db_conf ['port'] )) ? $db_conf ['port'] : '';
                $db_conf ['socket'] = (! empty ( $db_conf ['socket'] )) ? $db_conf ['socket'] : '';
                $this->db = new Mysqli_Db ( $db_conf ['host'], $db_conf ['username'], $db_conf ['password'], $db_conf ['database'], $db_conf ['port'], $db_conf ['socket'] );
            }
        }
        $this->validation = new Fcrud_Validation ();
        $this->validation->fcrud ( $this );
    }
    public function table($table) {
        $this->table = $table;
        $this->columns [$this->table] = $this->get_columns ( $this->table );
        $this->fields [$this->table] = $this->pluck ( $this->columns [$this->table], 'Field' );
        
        $columns = array();
        foreach ( $this->columns [$this->table] as $field ) {
            if (strtolower ( $field ['Key'] ) == 'pri') {
                $this->primary_keys [$this->table] [] = $field ['Field'];
            }
            $columns[$this->table][$field ['Field']] = $field;
        }
        $this->columns = $columns;
        
        return $this;
    }
    private function get_columns($table) {
        $sql = "SHOW FULL COLUMNS FROM `" . $table . '`';
        
        return $this->db->query ( $sql );
    }
    public function header($header = null) {
        if ($header != null) {
            $this->header = $header;
            
            return $this;
        } else {
            return (! empty ( $this->header )) ? $this->header : $this->table;
        }
    }
    public function alias($field, $alias) {
        $this->field_alias [$field] = $alias;
        
        return $this;
    }
    
    public function lang($lang_code = 'en-us'){
        global $lang;
        $lang = array();
        if (is_file(FCRUD_PATH.'/languages/'.$lang_code.'.php')){
            require FCRUD_PATH.'/languages/'.$lang_code.'.php';
        }
        $this->lang = $lang;
        
        return $this;
    }
    
    public function apply_lang($message){
        
        return (!empty($this->lang[$message]))?$this->lang[$message]:$message;
    }
    
    
    public function callback() {
    }
    public function no_col($no_col = true) {
        $this->no_col = ( bool ) $no_col;
        
        return $this;
    }
    public function disable_actions() {
        $disable_actions = func_get_args ();
        if (! empty ( $disable_actions ) && is_array ( $disable_actions )) {
            $this->disable_actions = array_merge ( $this->disable_actions, $disable_actions );
        }
        
        return $this;
    }
    public function auto_detect_field($auto_detect_field = true) {
        $this->auto_detect_field = $auto_detect_field;
        
        return $this;
    }
    public function search_fields() {
        $search_fields = func_get_args ();
        if (! empty ( $search_fields ) && is_array ( $search_fields )) {
            $this->search_fields = array_merge ( $this->search_fields, $search_fields );
        }
        
        return $this;
    }
    public function row_per_page($row_per_page) {
        if (! empty ( $row_per_page )) {
            $this->row_per_page = ( int ) $row_per_page;
            $this->row_per_page = ($this->row_per_page > 0) ? $this->row_per_page : 20;
        }
        
        return $this;
    }
    public function cols() {
        $cols = func_get_args ();
        if (! empty ( $cols ) && is_array ( $cols )) {
            $this->cols = array_merge ( $this->cols, $cols );
        }
        
        return $this;
    }
    public function col_width($field, $width) {
        $this->cols_width [$field] = $width;
        
        return $this;
    }
    public function col_align($field, $align = 'left') {
        $this->cols_align [$field] = $align;
        
        return $this;
    }
    public function col_sub_query($custom_field, $sql) {
        $this->cols_sub_query [$custom_field] = $sql;
        
        return $this;
    }
    public function col_format($field, $string) {
        $this->cols_format [$field] = $string;
        
        return $this;
    }
    public function fields() {
        $fields = func_get_args ();
        if (! empty ( $fields ) && is_array ( $fields )) {
            $this->custom_fields = array_merge ( $this->custom_fields, $fields );
        }
        
        return $this;
    }
    public function field_type() {
        $args = func_get_args ();
        if (is_array ( $args ) && count ( $args ) >= 2) {
            $field = array_shift ( $args );
            $args [1] = (!empty($args [1]))?$args [1]:array();
            if ($args [0] == 'selectbox_db' || $args [0] == 'radio_db'){
                $args [0] = str_replace('_db', '', $args [0]);
                $table = $args [1]['table'];
                unset($args [1]['table']);
                $rs = $this->db->fetch($table,$args [1]);
                $args [1] = array();
                if ($args [0] == 'selectbox'){
                    $args [1][''] = '';
                }
                foreach ($rs as $r){
                    $ok = array_shift($r);
                    $ov = array_shift($r);
                    $args [1][$ok] = $ov;
                }
            }
            
            $this->field_types [$field] = $args;
            if ($args [0] == 'checkbox') {
                $this->checkbox_fields [$field] = $args [1];
            }
            if ($args [0] == 'radio') {
                $this->radio_fields [$field] = $args [1];
            }
            if ($args [0] == 'selectbox') {
                $this->select_fields [$field] = $args [1];
            }
            if ($args [0] == 'tinymce') {
                $this->tinymce_fields [$field] = $args [1];
            }
            if ($args [0] == 'selectbox' && ! empty ( $args [2] ) && is_array ( $args [2] ) && $args [2] ['multiple'] = 'multiple') {
                $this->select_multiple_fields [$field] = $args [1];
            }
        }
        
        return $this;
    }
    public function field_rule($field, $rule) {
        $this->field_rules [$field] = $rule;
        
        return $this;
    }
    public function join($join_type, $table, $condition) {
        $this->join[] = array($join_type,$table,$condition);
        
        return $this;
    }
    public function where($sql,$params = array()) {
        $this->where = array($sql,$params);
        
        return $this;
    }
    
    public function having($sql,$params = array()){
        $this->having = array($sql,$params);
        
        return $this;
    }
    
    public function order() {
        $order = func_get_args ();
        if (! empty ( $order ) && is_array ( $order )) {
            $this->order = array_merge ( $this->order, $order );
        }
        
        return $this;
    }
    public function group() {
        $group = func_get_args ();
        if (! empty ( $group ) && is_array ( $group )) {
            $this->group = array_merge ( $this->group, $group );
        }
        
        return $this;
    }
    public function render() {
        if ($this->is_ajax () && $this->id != $_GET[$this->prefix.'id']) return '';
        
        $field_rules = array ();
        foreach ( $this->field_rules as $k => $v ) {
            $k = (strpos ( $k, '.' ) !== false) ? $k : $this->table . '.' . $k;
            $field_rules ['fcrud.' . $k] = $v;
        }
        $this->field_rules = $field_rules;
        
        $field_alias = array ();
        foreach ( $this->field_alias as $k => $v ) {
            $k = (strpos ( $k, '.' ) !== false) ? $k : $this->table . '.' . $k;
            $field_alias ['fcrud.' . $k] = $v;
        }
        $this->field_alias = $field_alias;
        
        $cols = array ();
        foreach ( $this->cols as $v ) {
            $v_ary = explode ( '.', $v );
            if (count ( $v_ary ) > 1) {
                $cols [$v_ary [0]] [$v_ary [1]] = $v_ary [1];
            } else {
                $cols [$this->table] [$v_ary [0]] = $v_ary [0];
            }
        }
        $this->cols = $cols;
        
        $cols_width = array ();
        foreach ( $this->cols_width as $field => $width ) {
            $v_ary = explode ( '.', $field );
            if (count ( $v_ary ) > 1) {
                $cols_width [$v_ary [0] . '_' . $v_ary [1]] = 'width:' . $width . 'px;';
            } else {
                $cols_width [$this->table . '_' . $v_ary [0]] = 'width:' . $width . 'px;';
            }
        }
        $this->cols_width = $cols_width;
        
        $cols_align = array ();
        foreach ( $this->cols_align as $field => $align ) {
            $v_ary = explode ( '.', $field );
            if (count ( $v_ary ) > 1) {
                $cols_align [$v_ary [0] . '_' . $v_ary [1]] = 'text-align:' . $align . ';';
            } else {
                $cols_align [$this->table . '_' . $v_ary [0]] = 'text-align:' . $align . ';';
            }
        }
        $this->cols_align = $cols_align;
        
        $cols_format = array ();
        foreach ( $this->cols_format as $field => $string ) {
            $v_ary = explode ( '.', $field );
            if (count ( $v_ary ) > 1) {
                $cols_format [$v_ary [0] . '_' . $v_ary [1]] = $string;
            } else {
                $cols_format [$this->table . '_' . $v_ary [0]] = $string;
            }
        }
        $this->cols_format = $cols_format;
        
        $search_fields = array ();
        foreach ( $this->search_fields as $v ) {
            $v_ary = explode ( '.', $v );
            if (count ( $v_ary ) > 1) {
                $search_fields [$v_ary [0]] [] = $v_ary [1];
            } else {
                $search_fields [$this->table] [] = $v_ary [0];
            }
        }
        $this->search_fields = $search_fields;
        
        $cols_sub_query = array ();
        foreach ( $this->cols_sub_query as $field => $sql ) {
            $v_ary = explode ( '.', $field );
            if (count ( $v_ary ) > 1) {
                $cols_sub_query [$v_ary [0] . '_' . $v_ary [1]] = $sql;
            } else {
                $cols_sub_query [$this->table . '_' . $v_ary [0]] = $sql;
            }
        }
        $this->cols_sub_query = $cols_sub_query;
        
        $field_types = array ();
        foreach ( $this->field_types as $field => $args ) {
            $v_ary = explode ( '.', $field );
            if (count ( $v_ary ) > 1) {
                $field_types [$v_ary [0] . '_' . $v_ary [1]] = $args;
            } else {
                $field_types [$this->table . '_' . $v_ary [0]] = $args;
            }
        }
        $this->field_types = $field_types;
        
        if (!empty($this->custom_fields) && is_array($this->custom_fields)){
            $columns = array();
            $field_rules = array();
            foreach ( $this->columns [$this->table] as $field ) {
                if (strtolower ( $field ['Key'] ) == 'pri') {
                    $columns[$this->table][$field ['Field']] = $field;
                }
            }
            
            foreach ($this->custom_fields as $field){
                $columns[$this->table][$field] = $this->columns [$this->table][$field];
                if (!empty($this->field_rules['fcrud.'.$this->table.'.'.$field])){
                    $field_rules['fcrud.'.$this->table.'.'.$field] = $this->field_rules['fcrud.'.$this->table.'.'.$field];
                }
            }
            $this->field_rules = $field_rules;
            
            $this->columns = $columns;
        }
        
        foreach ($this->join as $v){
            $this->columns [$v[1]] = $this->get_columns ( $v[1] );
            $this->fields [$v[1]] = $this->pluck ( $this->columns [$v[1]], 'Field' );
        }
        
        $content = '';
        $this->action = $_GET [$this->prefix . $this->act] = (! empty ( $_GET [$this->prefix . $this->act] )) ? $_GET [$this->prefix . $this->act] : '';
        switch ($_GET [$this->prefix . $this->act]) {
            case 'add' :
                $content = $this->add_record ();
                break;
            case 'copy' :
                $content = $this->copy_record ();
                break;
            case 'edit' :
                $content = $this->edit_record ();
                break;
            case 'view' :
                $content = $this->view_record ();
                break;
            case 'delete' :
            case 'del' :
                $content = $this->delete_record ();
                break;
            default :
                $content = $this->records_list ();
                break;
        }
        
        if ($this->is_ajax ()) {
            $this->e ( $this->to_json ( $content ) );
            exit ();
        } else {
            $css_content = '';
            if (is_file(FCRUD_TEMPLATES_PATH . '/' . $this->template . '/css.php')){
                ob_start();
                require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/css.php';
                $css_content = ob_get_contents();
                ob_get_clean();
            }
            return $css_content."\n<div id='".$this->id."' class='fcrud-container'>".$content.'</div>';
        }
    }
    private function records_list() {
        $search_data = $this->get_data ( $_GET, $this->prefix . 'search' );
        if (! empty ( $search_data )) {
            $this->set_data ( $_POST, $this->prefix . 'search', $search_data );
        }
        
        $fields = array ();
        $search_fields = array ();
        
        foreach ( $this->fields as $table => $v ) {
            foreach ( $v as $field ) {
                $fields [] = '`' . $table . '`.`' . $field . '` as ' . $table . '_' . $field;
                $search_fields [$table . '_' . $field] = '`' . $table . '`.`' . $field . '`';
            }
        }
        
        if (! empty ( $this->search_fields )) {
            $search_fields = array ();
            foreach ( $this->search_fields as $table => $v ) {
                foreach ( $v as $field ) {
                    $search_fields [$table . '_' . $field] = '`' . $table . '`.`' . $field . '`';
                }
            }
        }
        
        if (! empty ( $this->cols_sub_query )) {
            foreach ( $this->cols_sub_query as $field => $sql ) {
                $fields [] = ' (' . $sql . ' ) as  ' . $field;
            }
        }
        
        $where_str = '';
        $where_value = array ();
        
        if (! empty ( $search_data ) && is_array ( $search_data ) && ! in_array ( 'search', $this->disable_actions )) {
            if (! empty ( $search_data ['field'] ) && $search_data ['field'] == 'all_fields') {
                $where_str_ary = array ();
                foreach ( $search_fields as $field ) {
                    $where_str_ary [] = $field . ' like ? ';
                    $where_value [] = '%' . $search_data ['keyword'] . '%';
                }
                $where_str = implode ( ' OR ', $where_str_ary );
            } else {
                $where_str = $search_fields [$search_data ['field']] . ' like ? ';
                $where_value [] = '%' . $search_data ['keyword'] . '%';
            }
        }
        
        $page_index = (isset ( $_GET [$this->prefix . $this->page] ) && ( int ) $_GET [$this->prefix . $this->page] > 1) ? ( int ) $_GET [$this->prefix . $this->page] : 1;
        $offset = ($page_index - 1) * $this->row_per_page;
        
        $params = array (
                'fields' => $fields,
                'limit' => $offset . "," . $this->row_per_page 
        );
        if (!empty($this->join) && is_array($this->join)){
            $params['join'] = $this->join;
        }
        if (!empty($this->where) && is_array($this->where)){
            $where_str = ($where_str != '')?' ('.$where_str.')  AND ('.$this->where[0].') ':$this->where[0];
            if (!empty($this->where[1])){
                foreach ($this->where[1] as $v){
                    $where_value[] = $v;
                }
            }
        }
        if ($where_str != '') {
            $params ['where'] = array (
                    $where_str,
                    $where_value 
            );
        }
        
        if (!empty($this->order) && is_array($this->order)){
            $params['order'] = $this->order;
        }
        
        if (!empty($this->group) && is_array($this->group)){
            $params['group'] = $this->group;
        }
        
        
        if (!empty($this->having) && is_array($this->having)){
            $params['having'] = $this->having;
        }
        
        $rs = $this->db->fetch ( $this->table, $params, true );
        
        ob_start ();
        require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/records-list.php';
        $content = ob_get_contents ();
        ob_get_clean ();
        
        return $content;
    }
    private function add_record() {
        if (! empty ( $this->disable_actions ) && in_array ( 'add', $this->disable_actions ))
            return '';
        
        if ($this->is_post ()) {
            $var = array ();
            if ($this->validation->validate ( $_POST, $this->field_rules )) {
                $data = $this->get_data ( $_POST, 'fcrud.' . $this->table );
                foreach ( $data as $field => $value ) {
                    if (is_array ( $value )) {
                        $data [$field] = implode ( ',', $value );
                    }
                }
                if ($this->db->save ( $this->table, $data )) {
                    $var ['error'] = 0;
                    $var ['message'] = $this->apply_lang('Data has been saved successfully');
                } else {
                    $var ['error'] = 1;
                    $var ['message'] = $this->apply_lang('Data has been saved unsuccessfully');
                }
                
                return $var;
            } else {
                $this->errors = $this->validation->errors;
                ob_start ();
                require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/add-record.php';
                $content = ob_get_contents ();
                ob_get_clean ();
                
                //return $content;
                $var['message'] = $this->apply_lang('Oh snap! Change a few things up and try submitting again.');
                $var['content'] = $content;
                
                return $var;
            }
        } else {
            ob_start ();
            require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/add-record.php';
            $content = ob_get_contents ();
            ob_get_clean ();
        }
        
        return $content;
    }
    private function copy_record() {
        if (! empty ( $this->disable_actions ) && in_array ( 'copy', $this->disable_actions ))
            return '';
        
        if ($this->is_post ()) {
            $var = array ();
            if ($this->validation->validate ( $_POST, $this->field_rules )) {
                $data = $this->get_data ( $_POST, 'fcrud.' . $this->table );
                foreach ( $data as $field => $value ) {
                    if (is_array ( $value )) {
                        $data [$field] = implode ( ',', $value );
                    }
                }
                if ($this->db->save ( $this->table, $data )) {
                    $var ['error'] = 0;
                    $var ['message'] = $this->apply_lang('Data has been saved successfully');
                } else {
                    $var ['error'] = 1;
                    $var ['message'] = $this->apply_lang('Data has been saved unsuccessfully');
                }
                
                return $var;
            } else {
                $this->errors = $this->validation->errors;
                ob_start ();
                require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/add-record.php';
                $content = ob_get_contents ();
                ob_get_clean ();
                
                //return $content;
                $var['message'] = $this->apply_lang('Oh snap! Change a few things up and try submitting again.');
                $var['content'] = $content;
                
                return $var;
            }
        } else {
            $record = $this->get_by_primary_key ();
            if (!$this->csrf->validate($_GET['token'], $this->id.sha1($this->key_qs($record,false)))){
                $var = array();
                $var ['error'] = 1;
                $var ['message'] = $this->apply_lang('Security error!');
            
                return $var;
            }
            if (! empty ( $this->checkbox_fields )) {
                foreach ( $this->checkbox_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                }
            }
            if (! empty ( $this->select_multiple_fields )) {
                foreach ( $this->select_multiple_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                }
            }
            $this->set_data ( $_POST, 'fcrud.' . $this->table, $record );
            ob_start ();
            require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/add-record.php';
            $content = ob_get_contents ();
            ob_get_clean ();
        }
        
        return $content;
    }
    private function edit_record() {
        if (! empty ( $this->disable_actions ) && in_array ( 'edit', $this->disable_actions ))
            return '';
        
        if ($this->is_post ()) {
            $var = array ();
            if ($this->validation->validate ( $_POST, $this->field_rules )) {
                $data = $this->get_data ( $_POST, 'fcrud.' . $this->table );
                if (!$this->csrf->validate($_GET['token'], $this->id.sha1($this->key_qs($data,false)))){
                    $var ['error'] = 1;
                    $var ['message'] = $this->apply_lang('Security error!');
                    
                    return $var;
                }
                foreach ( $data as $field => $value ) {
                    if (is_array ( $value )) {
                        $data [$field] = implode ( ',', $value );
                    }
                }
                if ($this->db->save ( $this->table, $data )) {
                    $var ['error'] = 0;
                    $var ['message'] = $this->apply_lang('Data has been saved successfully');
                } else {
                    $var ['error'] = 1;
                    $var ['message'] = $this->apply_lang('Data has been saved unsuccessfully');
                }
                
                return $var;
            } else {
                $this->errors = $this->validation->errors;
                ob_start ();
                require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/edit-record.php';
                $content = ob_get_contents ();
                ob_get_clean ();

                $var['message'] = $this->apply_lang('Oh snap! Change a few things up and try submitting again.');
                $var['content'] = $content;
                //return $content;
                
                return $var;
            }
        } else {
            $record = $this->get_by_primary_key ();
            if (!$this->csrf->validate($_GET['token'], $this->id.sha1($this->key_qs($record,false)))){
                $var = array();
                $var ['error'] = 1;
                $var ['message'] = $this->apply_lang('Security error!');
                
                return $var;
            }
            if (! empty ( $this->checkbox_fields )) {
                foreach ( $this->checkbox_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                }
            }
            if (! empty ( $this->select_multiple_fields )) {
                foreach ( $this->select_multiple_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                }
            }
            $this->set_data ( $_POST, 'fcrud.' . $this->table, $record );
            ob_start ();
            require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/edit-record.php';
            $content = ob_get_contents ();
            ob_get_clean ();
            
            return $content;
        }
    }
    private function delete_record() {
        if (! empty ( $this->disable_actions ) && in_array ( 'delete', $this->disable_actions ))
            return '';
        
        $record = $this->get_by_primary_key ();
        if (!$this->csrf->validate($_GET['token'], $this->id.sha1($this->key_qs($record,false)))){
            $var = array();
            $var ['error'] = 1;
            $var ['message'] = $this->apply_lang('Security error!');
        
            return $var;
        }
        
        if ($this->is_post ()) {
            $var = array ();
            if ($this->del_by_primary_key ()) {
                $var ['error'] = 0;
                $var ['message'] = $this->apply_lang('Data has been deleted successfully');
            } else {
                $var ['error'] = 1;
                $var ['message'] = $this->apply_lang('Data has been deleted unsuccessfully');
            }
            
            return $var;
        } else {
            if (! empty ( $this->checkbox_fields )) {
                foreach ( $this->checkbox_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                    if (! empty ( $record [$field] ) && is_array ( $record [$field] )) {
                        foreach ( $record [$field] as $k1 => $v1 ) {
                            $record [$field] [$k1] = (isset ( $v [$v1] )) ? $v [$v1] : $v1;
                        }
                        $record [$field] = implode ( ',', $record [$field] );
                    } else {
                        $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
                    }
                }
            }
            
            if (! empty ( $this->radio_fields )) {
                foreach ( $this->radio_fields as $field => $v ) {
                    $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
                }
            }
            
            if (! empty ( $this->select_fields )) {
                foreach ( $this->select_fields as $field => $v ) {
                    if (! empty ( $record [$field] )) {
                        $record [$field] = explode ( ',', $record [$field] );
                    }
                    if (! empty ( $record [$field] ) && is_array ( $record [$field] )) {
                        foreach ( $record [$field] as $k1 => $v1 ) {
                            $record [$field] [$k1] = (isset ( $v [$v1] )) ? $v [$v1] : $v1;
                        }
                        $record [$field] = implode ( ',', $record [$field] );
                    } else {
                        $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
                    }
                }
            }
            
            $this->set_data ( $_POST, 'fcrud.' . $this->table, $record );
            ob_start ();
            require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/view-record.php';
            $content = ob_get_contents ();
            ob_get_clean ();
            
            return $content;
        }
    }
    private function view_record() {
        if (! empty ( $this->disable_actions ) && in_array ( 'view', $this->disable_actions ))
            return '';
        
        $record = $this->get_by_primary_key ();
        if (!$this->csrf->validate($_GET['token'], $this->id.sha1($this->key_qs($record,false)))){
            $var = array();
            $var ['error'] = 1;
            $var ['message'] = $this->apply_lang('Security error!');
            
            return $var;
        }
        
        if (! empty ( $this->checkbox_fields )) {
            foreach ( $this->checkbox_fields as $field => $v ) {
                if (! empty ( $record [$field] )) {
                    $record [$field] = explode ( ',', $record [$field] );
                }
                if (! empty ( $record [$field] ) && is_array ( $record [$field] )) {
                    foreach ( $record [$field] as $k1 => $v1 ) {
                        $record [$field] [$k1] = (isset ( $v [$v1] )) ? $v [$v1] : $v1;
                    }
                    $record [$field] = implode ( ',', $record [$field] );
                } else {
                    $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
                }
            }
        }
        if (! empty ( $this->radio_fields )) {
            foreach ( $this->radio_fields as $field => $v ) {
                $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
            }
        }
        
        if (! empty ( $this->select_fields )) {
            foreach ( $this->select_fields as $field => $v ) {
                if (! empty ( $record [$field] )) {
                    $record [$field] = explode ( ',', $record [$field] );
                }
                if (! empty ( $record [$field] ) && is_array ( $record [$field] )) {
                    foreach ( $record [$field] as $k1 => $v1 ) {
                        $record [$field] [$k1] = (isset ( $v [$v1] )) ? $v [$v1] : $v1;
                    }
                    $record [$field] = implode ( ',', $record [$field] );
                } else {
                    $record [$field] = (isset ( $v [$record [$field]] )) ? $v [$record [$field]] : $record [$field];
                }
            }
        }
        
        $this->set_data ( $_POST, 'fcrud.' . $this->table, $record );
        ob_start ();
        require FCRUD_TEMPLATES_PATH . '/' . $this->template . '/view-record.php';
        $content = ob_get_contents ();
        ob_get_clean ();
        
        return $content;
    }
    private function pluck($arr, $to_pluck) {
        $ret = array ();
        foreach ( $arr as $item ) {
            $ret [] = $item [$to_pluck];
        }
        return $ret;
    }
    private function htmlspecialchars($str) {
        return htmlspecialchars ( $str, ENT_QUOTES );
    }
    private function render_form_fields($field) {
        if (! empty ( $this->field_types ) && ! empty ( $this->field_types [$this->table . '_' . $field ['Field']] )) {
            $args = $this->field_types [$this->table . '_' . $field ['Field']];
            $type = array_shift ( $args );
            $type = ($type == 'radio' || $type == 'checkbox') ? $type . 'group' : $type;
            array_unshift ( $args, 'fcrud.' . $this->table . '.' . $field ['Field'] );
            array_unshift ( $args, $type );
            
            return call_user_func_array ( array (
                    $this,
                    'form' 
            ), $args );
        } else {
            switch ($field ['Key']) {
                case 'PRI' :
                    return $this->form ( 'hidden', 'fcrud.' . $this->table . '.' . $field ['Field'] );
                    break;
                default :
                    switch ($field ['Type']) {
                        case 'text' :
                            return $this->form ( 'textarea', 'fcrud.' . $this->table . '.' . $field ['Field'], array (
                                    'style' => 'width:300px; height:200px;' 
                            ) );
                            break;
                        default :
                            return $this->form ( 'text', 'fcrud.' . $this->table . '.' . $field ['Field'], array (
                                    'style' => 'width:300px;' 
                            ) );
                            break;
                    }
                    break;
            }
        }
    }
    private function to_json($data) {
        if (! empty ( $data )) {
            $data = (is_array ( $data )) ? $data : array (
                    'content' => $data 
            );
            
            return '[[FCRUD-OBJECT-BEGIN]]' . json_encode ( $data ) . '[[FCRUD-OBJECT-END]]';
        } else {
            return '[[FCRUD-OBJECT-BEGIN]]{}[[FCRUD-OBJECT-END]]';
        }
    }
    public function template() {
        return $this->template;
    }
    public function __call($name, $arguments) {
        if (! class_exists ( 'Fcrud_Helper' )) {
            require FCRUD_PATH . '/lib/helper-class.php';
        }
        
        $name = str_replace ( '-', '_', $name );
        $helper_array = explode ( '_', $name );
        $helper_class = '';
        
        foreach ( $helper_array as $v ) {
            $helper_class .= ucfirst ( $v ) . '_';
        }
        $helper_class .= 'Fcrud_Helper';
        
        $helper_path = FCRUD_TEMPLATES_PATH . '/' . $this->template . '/helpers/';
        $helper_file_name = str_replace ( '_', '-', strtolower ( str_replace ( 'Fcrud_Helper', 'Helper', $helper_class ) ) ) . '.php';
        $helper_file = '';
        
        if (is_file ( $helper_path . $helper_file_name )) {
            $helper_file = $helper_path . $helper_file_name;
        }
        
        if ($helper_file == '' || ! is_file ( $helper_file )) {
            return;
        }
        
        if (! class_exists ( $helper_class )) {
            require $helper_file;
        }
        
        if (! empty ( $this->helpers [$helper_class] )) {
            $helper_obj = & $this->helpers [$helper_class];
        } else {
            $helper_obj = new $helper_class ( $this );
            $this->helpers [$helper_class] = & $helper_obj;
        }
        
        if (method_exists ( $helper_obj, 'execute' )) {
            if (! empty ( $arguments ) && is_array ( $arguments )) {
                return call_user_func_array ( array (
                        $helper_obj,
                        'execute' 
                ), $arguments );
            } else {
                return $helper_obj->execute ();
            }
        }
    }
    public function get_data(array $data, $path) {
        if (empty ( $data )) {
            return null;
        }
        if (is_string ( $path ) || is_numeric ( $path )) {
            $parts = explode ( '.', $path );
        } else {
            $parts = $path;
        }
        foreach ( $parts as $key ) {
            if (is_array ( $data ) && isset ( $data [$key] )) {
                $data = & $data [$key];
            } else {
                return null;
            }
        }
        return $data;
    }
    public function set_data(array &$data, $path, $value) {
        if (is_string ( $path ) || is_numeric ( $path )) {
            $parts = explode ( '.', $path );
        } else {
            $parts = $path;
        }
        
        $values = array ();
        $temp = &$values;
        foreach ( $parts as $key ) {
            $temp = &$temp [$key];
        }
        $temp = $value;
        unset ( $temp );
        $data = array_replace_recursive ( $data, $values );
    }
    public function stripslashes_array($array) {
        return is_array ( $array ) ? array_map ( array (
                $this,
                'stripslashes_array' 
        ), $array ) : stripslashes ( $array );
    }
    private function key_qs($record, $append_table = true) {
        $qs = array ();
        foreach ( $this->primary_keys [$this->table] as $field ) {
            $key = ($append_table == true)?$this->table . '_' . $field:$field;
            if (! empty ( $record [$key] )) {
                $qs [] = $this->table . '_' . $field . '=' . $record [$key];
            }
        }

        return implode ( '&', $qs );
    }
    private function key_qs_empty() {
        $qs = array ();
        foreach ( $this->primary_keys [$this->table] as $field ) {
            $qs [] = $this->table . '_' . $field . '=';
        }
        
        return implode ( '&', $qs );
    }
    private function apply_col_format($field, $record, $value) {
        $real_field = str_replace($this->table.'_', '', $field);
        
        if (isset ( $this->radio_fields[$real_field] )) {
            $value = (isset ( $this->radio_fields[$real_field] [$value] )) ? $this->radio_fields[$real_field] [$value] : $value;
        }
        
        if (isset($this->select_fields[$real_field])){
            $value = explode ( ',', $value );
            
            if (isset ( $value ) && is_array ( $value )) {
                foreach ( $value as $k1 => $v1 ) {
                    $value [$k1] = (isset ( $this->select_fields[$real_field] [$v1] )) ? $this->select_fields[$real_field] [$v1] : $v1;
                }
                $value = implode ( ',', $value );
            } else {
                $value = (isset ( $this->select_fields[$real_field] [$value] )) ? $this->select_fields[$real_field] [$value] : $value;
            }
        
        }
        
        if (isset($this->checkbox_fields[$real_field])){
            $value = explode ( ',', $value );
        
            if (isset ( $value ) && is_array ( $value )) {
                foreach ( $value as $k1 => $v1 ) {
                    $value [$k1] = (isset ( $this->checkbox_fields[$real_field] [$v1] )) ? $this->checkbox_fields[$real_field] [$v1] : $v1;
                }
                $value = implode ( ',', $value );
            } else {
                $value = (isset ( $this->checkbox_fields[$real_field] [$value] )) ? $this->checkbox_fields[$real_field] [$value] : $value;
            }
        
        }
        
        if (! empty ( $this->cols_format [$field] )) {
            if (function_exists ( $this->cols_format [$field] )) {
                return call_user_func ( $this->cols_format [$field], $record, $field, $value );
            } else {
                $matches = array ();
                preg_match_all ( '/\[([^\]]*)\]/is', $this->cols_format [$field], $matches );
                
                if (! empty ( $matches ) && is_array ( $matches ) && ! empty ( $matches [1] )) {
                    foreach ( $matches [1] as $k => $fld ) {
                        $v_ary = explode ( '.', $fld );
                        if (count ( $v_ary ) > 1) {
                            $fld = $v_ary [0] . '_' . $v_ary [1];
                        } else {
                            $fld = $this->table . '_' . $v_ary [0];
                        }
                        $matches [1] [$k] = (! empty ( $record [$fld] )) ? $record [$fld] : $matches [0] [$k];
                    }
                    
                    $value =  str_replace ( $matches [0], $matches [1], $this->cols_format [$field] );
                } else {
                    $value =  $this->cols_format [$field];
                }
            }
        }
        
        if (!isset($this->tinymce_fields[$real_field])){
            $value = $this->h($value);
        }
         
        return $value;
    }
    private function field_label($field, $err_star_flag = false) {
        $field_lable = $field;
        $field = ((strpos ( $field, '.' ) !== false) ? $field : $this->table . '.' . $field);
        $field = ((strpos ( $field, 'fcrud.' ) !== false) ? $field : 'fcrud.' . $field);
        
        $field_lable = (! empty ( $this->field_alias [$field] )) ? $this->field_alias [$field] : $field_lable;
        if ($err_star_flag == false) {
            return $field_lable;
        } else {
            if (! empty ( $this->field_rules [$field] )) {
                return $field_lable . ' <span style="color:red;">*</span> ';
            } else {
                return $field_lable;
            }
        }
    }
    private function get_by_primary_key() {
        $where_string = array ();
        $where_value = array ();
        foreach ( $this->primary_keys [$this->table] as $field ) {
            $where_string [] = $this->table . '.' . $field . ' = ?';
            $where_value [] = $_GET [$this->table . '_' . $field];
        }
        
        $params = array ();
        $params ['where'] = array (
                implode ( ' and ', $where_string ),
                $where_value 
        );
        
        return $this->db->fetch_one ( $this->table, $params );
    }
    private function del_by_primary_key() {
        $where_string = array ();
        $where_value = array ();
        foreach ( $this->primary_keys [$this->table] as $field ) {
            $where_string [] = $this->table . '.' . $field . ' = ?';
            $where_value [] = $_GET [$this->table . '_' . $field];
        }
        
        $where = array ();
        $where = array (
                implode ( ' and ', $where_string ),
                $where_value 
        );
        
        return $this->db->delete ( $this->table, $where );
    }
    
    public function db(){
        return $this->db;
    }
    
    public function id(){
        return $this->id;
    }
    
    public function is_post() {
        return (isset ( $_SERVER ['REQUEST_METHOD'] ) && $_SERVER ['REQUEST_METHOD'] == 'POST');
    }
    public function is_get() {
        return (isset ( $_SERVER ['REQUEST_METHOD'] ) && $_SERVER ['REQUEST_METHOD'] == 'GET');
    }
    public function is_put() {
        return (isset ( $_SERVER ['REQUEST_METHOD'] ) && $_SERVER ['REQUEST_METHOD'] == 'PUT');
    }
    public function is_delete() {
        return (isset ( $_SERVER ['REQUEST_METHOD'] ) && $_SERVER ['REQUEST_METHOD'] == 'DELETE');
    }
    public function is_ajax() {
        return ((isset ( $_SERVER ['HTTP_X_REQUESTED_WITH'] ) && $_SERVER ['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') || (! empty ( $_GET ['ajax'] )) && ( int ) $_GET ['ajax'] == 1);
    }
}