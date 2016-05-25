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
