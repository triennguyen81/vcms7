$hash   = VSPassword::hash($data[$this->_password]);

VSPassword::verify($password, $admin['admin_password'])