<?php 
	/**
	* 
	*/
	class VSOnepay
	{
		
		function __construct()
		{
	        $this->modelProduct = VSModel::getInstance()->load('Product');
	        $this->modelCart    =VSModel::getInstance()->load('cart');
	        $this->modelUser     = VSModel::getInstance()->load('User');
		}
		public function postCod(){
			 
		}
		public function postIntl(){
			$userInfo=VSSession::get('data_order');
			// ddd($userInfo['orders_receiver_address']);
			$data = array(
				//<!--Link cổng thanh toán-->
	            'virtualPaymentClientURL'  => VSSetting::s('onepay_virtualPaymentClientURL', 'https://mtf.onepay.vn/vpcpay/vpcpay.op'),
	            //<!--Merchant ID Được cấp bởi OnePAY-->
	            'vpc_Merchant'             => VSSetting::s('onepay_vpc_Merchant', 'TESTONEPAY'),
	            //<!--Merchant AccessCode Được cấp bởi OnePAY-->
	            'vpc_AccessCode'           => VSSetting::s('onepay_vpc_AccessCode', '6BEB2546'),
	            //<!--Merchant Transaction Referenc ID giao dịch, giá trị phải khác nhau trong mỗi lần thanh(tối đa 40 ký tự toán-->
	            'vpc_MerchTxnRef'           => '',
	            //<!--Transaction OrderInfo Tên hóa đơn - (tối đa 34 ký tự)-->
	            'vpc_OrderInfo'           => '',
	            //<!--Purchase Amount - Số tiền cần thanh toán,Đã được nhân với 100. VD: 1000000=10000VND-->
	            'vpc_Amount'           => VSSession::get('cartTotalPrice')*100,
	            //<!--Receipt ReturnURL Url nhận kết quả trả về sau khi giao dịch hoàn thành.-->
	            'vpc_ReturnURL'           => VSSetting::s('onepay_vpc_ReturnURL','http://localhost/domestic_php_v2/source_code/dr.php'),
	             //<!--VPC Version Phiên bản modul (cố định)-->
	            'vpc_Version'           => VSSetting::s('onepay_vpc_Version','2'),
	            //<!--Command Type Loại request (cố định)-->
	            'vpc_Command'           => VSSetting::s('onepay_vpc_Command','pay'),
	             //<!--Payment Server Display Language Locale-->
	            'vpc_Locale'           => VSSetting::s('onepay_vpc_Locale','vn'),
	            //<!--IP address-->
	            'vpc_TicketNo'           => $_SERVER['REMOTE_ADDR'],
	            //<!--Shipping Address-->
	            'vpc_SHIP_Street01'     => $userInfo['orders_receiver_address'],
	             //<!--Shipping Province-->
	            'vpc_SHIP_Provice'     => '',
	            //<!--Shipping City-->
	            'vpc_SHIP_City'     => '',

	        );

	        try {
	        	// ddd(BASE_URL.'modules/extends/Order/Gateway/Onepay/quocte_php/do.php');
	            $response = VSRequest::getInstance()->doPost($data, 'https://mtf.onepay.vn/vpcpay/vpcpost.op');
	            ddd($response);
	        } catch (Exception $e) {
	            return false;
	        }
		}
		public function postAtm(){
			
		}
	}
