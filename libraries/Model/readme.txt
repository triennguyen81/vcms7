$arr = $this->model->all();
foreach ($arr as $key => $value) {
	d($value);
}

$arr = $this->model->find(1);
d($arr);
$arr = $this->model->first();
s($arr);

$this->model->delete($this->model->getLastRowId());

$this->model->admin_email = 'test@vietsol.net';
$id = $this->model->create();

$this->model->admin_email = 'testabc@vietsol.net';

public function __construct()
{
	// if (!self::$__db) {
	//     $host       = VSConfig::getDatabase('host', 'backend');
	//     $database   = VSConfig::getDatabase('database', 'backend');
	//     $username   = VSConfig::getDatabase('username', 'backend');
	//     $password   = VSConfig::getDatabase('password', 'backend');
	//     self::$__db = VSDatabase::getInstance($host, $database, $username, $password);
	// }

	parent::__construct();
}
