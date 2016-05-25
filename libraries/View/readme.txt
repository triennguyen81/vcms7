- $this->view->make($data);
- $this->view->render('admin/test',$data);
- {{ MODULE_URL }}enableModule
- <pre>{{ dump() }}</pre>: dump tất cả các biến trong file template
http://twig.sensiolabs.org/doc/functions/dump.html