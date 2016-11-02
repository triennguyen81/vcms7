<?php 
	/**
	* 
	*/
	class VSOnepay
	{
		
		function __construct(argument)
		{
			# code...
		}
		public function post(){
			 $data = array(
	            'email'  => $email,
	            'pass'   => $password,
	            'secure' => sha1(md5($password . 'vs@2014(^!^)')),
	        );
	        try {
	            $response = VSRequest::getInstance()->doPost($data, VS_REST_URL . 'user/');
	        } catch (Exception $e) {
	            return false;
	        }
		}
		public function postIntl(){

		}
		public function postAtm(){
			
		}
	}
