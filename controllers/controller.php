<?php

class controller {
	protected $glob;
	private $lang;
	private $db;
	private $smtp_mail;
	private $smtp_server;
	private $smtp_pass;
	private $smtp_port;
	protected $auth =['myride','logout','ridedetail','logout'];
	protected $outauth =['signin','dsignin','driverregister','signup','thankyou','forget','checkout','payment'];
	public function __construct() {
        global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks,$Db;
        $this->glob['CCpu'] =$CCpu;
        $this->glob['Main'] =$Main;
        $this->glob['Db'] =$db;
        $this->glob['templates'] =$templates;
        $this->glob['pageData'] =$pageData;
        $this->glob['defaultLinks'] =$defaultLinks;
        $this->lang=$CCpu->lang;
        $this->db=$db;
        $this->cdb=$Db;        
        $this->smtp_mail = $GLOBALS['ar_define_settings']['SMTP_MAIL'];
    	$this->smtp_server = $GLOBALS['ar_define_settings']['SMTP_SERVER'];
	    $this->smtp_pass = $GLOBALS['ar_define_settings']['SMTP_PASS'];
	    $this->smtp_port = $GLOBALS['ar_define_settings']['SMTP_PORT']; 
	    if(in_array($pageData['template'], $this->auth)){
	    	if(!isset($_SESSION['user'])){
	    		header('location:'.$defaultLinks["signin"]);	
	    	}else{
	    		if(!isset($_SESSION['reservation'])){
	    			header('location:'.$defaultLinks["home"]);
		    	}
	    	}
	    }
	   
	    
	    $this->flash =[];
		if ( isset($_POST['halio_starting_address']) ) {
			$required_fields = array(
				'halio_starting_address' => 'Starting Address',
				'halio_destination_address' => 'Destination Address',
				'halio_pick_up_time' => 'Pick up Time',
				"halio_vehicle_id" => 'Vehicle',
				"type" => 'Direction',
			);

			if ( $_POST['type'] == 'return' ) {
	          $required_fields['halio_return_pick_up_time'] = 'Return Pick Up Time';
	        }

			$error = 'The following fields are required: ';
			$error_fields = array();

			foreach ($required_fields as $key => $value) {
				if ( !isset($_POST[$key]) || empty($_POST[$key]) ) {
		  			$error .= "$value, ";
		  			array_push($error_fields, $key);
				}
			};

			$pick_up_datetime = DateTime::createFromFormat("d/m/Y H:i:s",$_POST['halio_pick_up_time']);
		    $customer_start = $pick_up_datetime->getTimestamp();
		    $customer_end_time_Booking = strtotime("now") + 7200 ;
    		if( empty($error_fields) && $customer_start < $customer_end_time_Booking){
    			$error = 'Sorry, You Can book for after two hours.';
    			array_push($error_fields, 'halio_pick_up_time');
    		}

			$error = preg_replace('/, $/', '', $error);

			if ( empty($error_fields) ) {
				$_SESSION['reservation'] = $_POST;
				header("location:".$this->glob['defaultLinks']['checkout']);
			} else {
				$this->flash = array(
				  'type' => 'warning',
				  'message' => $error . '.'
				);
			}
	    }

	    if ( isset($_POST['halio_only_starting_address']) ) {
			$_SESSION['reservation'] = $_POST;
			header("location:".$this->glob['defaultLinks']['payment']);
	    }
	    
	    if(in_array($pageData['template'], $this->outauth)){
    		if(!isset($_SESSION['reservation']) && $pageData['template'] != 'thankyou'){
    			header('location:'.$defaultLinks["home"]);
	    	}else if($pageData['template'] == 'payment'){
	    		if(!(isset($_SESSION['reservation']['halio_only_starting_address']) || isset($_SESSION['reservation']['halio_starting_address']))){
	    			header('location:'.$defaultLinks["checkout"]);
	    		}
	    	}
		}

    }

    public function sendemail(){
    	testemail();
    	die;
    }
    
    public function page404(){    	
    	return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
    }

    public function thankyou(){     	 			
    	return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
    }

    public function privacypolicy(){        	
    	return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
    }
    
    public function terms(){    	
    	return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
    }
    
    public function booknow(){	    	
    	return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
    }    

	public function home(){
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'flash' => $this->flash]);
	}

	public function faq(){	
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}
	

	private function gauth($usertype)
	{		
		$this->gClient = new Google_Client();
		$this->gClient->setApplicationName('lbtravel.co.uk');
		$this->gClient->setClientId(GOOGLE_CLIENT_ID);
		$this->gClient->setClientSecret(GOOGLE_CLIENT_SECRET);
		$this->gClient->setState(base64_encode($usertype));
		$this->gClient->setRedirectUri($GLOBALS['weburl'].'gmail/login.php');
		$this->gClient->addScope("email");
		$this->gClient->addScope("profile");
		$this->google_oauthV2 = new Google_Service_Oauth2($this->gClient);	

		if(isset($_SESSION['gmail']['code'])){
		 	$this->gClient->authenticate($_SESSION['gmail']['code']); 
		 	$_SESSION['gmail']['token'] = $this->gClient->getAccessToken(); 
		}

		if(isset($_SESSION['gmail']['token'])){ 
		    $this->gClient->setAccessToken($_SESSION['gmail']['token']); 
		} 

		if($this->gClient->getAccessToken()){			
		    // Get user profile data from google 
		    $gpUserProfile = $this->google_oauthV2->userinfo->get(); 		    		   
		     
		    // Getting user profile info 
		    $gpUserData = array(); 
		    $gpUserData['oauth_uid']  = !empty($gpUserProfile['id'])?$gpUserProfile['id']:''; 
		    $gpUserData['first_name'] = !empty($gpUserProfile['given_name'])?$gpUserProfile['given_name']:''; 
		    $gpUserData['last_name']  = !empty($gpUserProfile['family_name'])?$gpUserProfile['family_name']:''; 
		    $gpUserData['email']       = !empty($gpUserProfile['email'])?$gpUserProfile['email']:''; 
		    $gpUserData['solutation']       = !empty($gpUserProfile['gender'])?($gpUserProfile['gender']=="male"?'men':'women'):null; 
		   
		    // Insert or update user data to the database 
		    $gpUserData['oauth_provider'] = 'google'; 
		    $gpUserData['type']= $usertype;
		  			

	  		// if(!empty($gpUserProfile['email'])){ 
            //     $q = "SELECT * FROM ws_clients WHERE email = '".$gpUserProfile['email']."'"; 
            //     $checkEmail = $this->cdb->getone( $q );
	    	// 	if ( $checkEmail ) {
	    	// 		unset($_SESSION['gmail']);
        	// 		$_SESSION['errorMsg'] = 'This Email is Already Exist.';
        	// 		header("location:".$this->glob['defaultLinks']['signin']);
        	// 		die;
        	// 	}
            // }
		    $userData = $this->checkUser($gpUserData);

		    unset($_SESSION['gmail']);
		    // Storing user data in the session
		    if(!empty($userData)){
		    	$_SESSION['user'] = $userData;	
		    } 
		    header("location:".$this->glob['defaultLinks']['signin']);
		}
	
	}

	function checkUser($data = array()){ 
        if(!empty($data)){ 
            // Check whether the user already exists in the database 
            $checkQuery = "SELECT * FROM ws_clients WHERE oauth_provider = '".$data['oauth_provider']."' AND oauth_uid = '".$data['oauth_uid']."'"; 

            $userData = mysqli_query($this->db, $checkQuery);

            // Add modified time to the data array 
            if(!array_key_exists('modified',$data)){ 
                $data['modified'] = date("Y-m-d H:i:s"); 
            }
            if( mysqli_num_rows($userData) >0 ){

				 // Prepare column and value format 
                $colvalSet = ''; 
                $i = 0; 
                foreach($data as $key=>$val){ 
                    $pre = ($i > 0)?', ':''; 
                    $colvalSet .= $pre.$key."='".$this->db->real_escape_string($val)."'"; 
                    $i++; 
                } 
                $whereSql = " WHERE oauth_provider = '".$data['oauth_provider']."' AND oauth_uid = '".$data['oauth_uid']."'"; 
                 
                // Update user data in the database 
                $query = "UPDATE ws_clients SET ".$colvalSet.$whereSql;                 
                $this->cdb->q($query);              				
			}else{			
				// Add created time to the data array 
                if(!array_key_exists('created',$data)){ 
                    $data['created'] = date("Y-m-d H:i:s"); 
                }
                // Prepare column and value format 
                $columns = $values = ''; 
                $i = 0; 
                foreach($data as $key=>$val){ 
                    $pre = ($i > 0)?', ':''; 
                    $columns .= $pre.$key; 
                    $values  .= $pre."'".$this->db->real_escape_string($val)."'"; 
                    $i++; 
                } 

				$password = hash('sha512', hash('sha512', 'Lt$#564GL#' . $GLOBALS['security_salt']));	
				$columns.=', password';
				$values.=', '."'".$password."'";
                // Insert user data in the database 
                $query = "INSERT INTO ws_clients (".$columns.") VALUES (".$values.")";   
                // echo $query;die;
                           
                $id = $this->cdb->add($query);
                
                send_email_new_client_admin($id);
			    send_email_new_client($id,'Lt$#564GL#');
			}
            $userData = $this->cdb->getone($checkQuery);         
        } 
         
        // Return user data 
        return !empty($userData)?$userData:false; 
    } 



	public function signin(){	
		$this->gauth('client');	
					
		$Elem = array();		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'auth'=>$this->gClient->createAuthUrl()]);
	}

	public function checkout(){	
		$Elem = array();		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function anothercheckout()
	{
	    if ( isset($_POST['halio_only_starting_address']) ) {
			$required_fields = array(
				'halio_starting_address' => 'Starting Address',
				'halio_destination_address' => 'Destination Address',
				'halio_pick_up_time' => 'Pick up Time',
				"halio_vehicle_id" => 'Vehicle',
				"type" => 'Direction',
			);

			if ( $_POST['type'] == 'return' ) {
	          $required_fields['halio_return_pick_up_time'] = 'Return Pick Up Time';
	        }

			$error = 'The following fields are required: ';
			$error_fields = array();

			foreach ($required_fields as $key => $value) {
				if ( !isset($_POST[$key]) || empty($_POST[$key]) ) {
		  			$error .= "$value, ";
		  			array_push($error_fields, $key);
				}
			};

			$error = preg_replace('/, $/', '', $error);

			if ( empty($error_fields) ) {
				$_SESSION['reservation'] = $_POST;
				header("location:".$this->glob['defaultLinks']['anothercheckout']);
			} else {
				$this->flash = array(
				  'type' => 'warning',
				  'message' => $error . '.'
				);
			}
	    }
	}


	public function dsignin(){	
		$this->gauth('driver');	

		$Elem = array();		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'auth'=>$this->gClient->createAuthUrl()]);
	}

	public function forget(){		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function logout(){
		session_destroy();
		header("location:".$this->glob['defaultLinks']['signin']);
	}


	public function signup(){	
		$this->gauth('client');	

		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'auth'=>$this->gClient->createAuthUrl()]);
	}

	public function contact(){		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function about(){		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function rates(){		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function ourfleet(){	
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function blog(){		
		$query = "SELECT id FROM ws_news ";
		$Paginator = pagination( $query , 10);	
		$query ="SELECT 							
			a.id, 		
			a.page_title_".$this->lang." AS page_title,			
			a.title_".$this->lang.",			
			a.text_".$this->lang." as text,
			a.image,
			a.date,
			b.cpu
			FROM ws_news as a left join ws_cpu as b on (b.elem_id=a.id and b.page_id=25 and b.lang='".$this->lang."') WHERE a.active='1'  ORDER BY id DESC LIMIT ".$Paginator['from'].", ".$Paginator['per_page'];			
		$blogelement = $this->cdb->getall($query);	
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'Paginator'=>$Paginator,'blogelement'=>$blogelement,'flash' => $this->flash]);
	}

	public function blogdetail(){				
		$query ="SELECT 							
			a.id, 		
			a.page_title_".$this->lang." AS page_title,			
			a.title_".$this->lang." as title,			
			a.text_".$this->lang." as text,
			a.image,
			a.date,
			a.page_title_".$this->lang." AS page_title,
			a.meta_d_".$this->lang." AS meta_d,
			a.meta_k_".$this->lang." AS meta_k
			FROM ws_news as a WHERE a.active='1' and a.id=".$this->glob['pageData']['elem_id'];			
		$blogelement = $this->cdb->getone($query);		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'page_data'=>$blogelement]);
	}	

	public function excursion(){		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function booking(){
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function bookingDetail(){
		$query ="SELECT 
			a.id,			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.id, 
			a.title_".$this->lang.",
			a.text_title_".$this->lang." as title,
			a.text_".$this->lang." as text,
			a.text1_title_".$this->lang." as title1,
			a.text1_".$this->lang." as text1,			
			a.text2_title_".$this->lang." as title2,
			a.text2_".$this->lang." as text2,			
			a.text3_title_".$this->lang." as title3,
			a.text3_".$this->lang." as text3,									
			a.text4_".$this->lang." as text4,			
			a.text5_".$this->lang." as text5,											
			a.page_title_".$this->lang." AS page_title, 
			a.meta_d_".$this->lang." AS meta_d,
			a.meta_k_".$this->lang." AS meta_k, 			
			b.text_".$this->lang." as banner_text 
			FROM ws_booking as a left join banner_text AS b on (a.id=b.page_id and b.page_type='booking' and b.active='1') WHERE  a.`id` = ".$this->glob['pageData']['elem_id']." and a.active='1'  LIMIT 1  ";
		 $airportData = mysqli_query($this->db, $query);			
		 if( mysqli_num_rows($airportData)===1 ){
			$RealPAGE = mysqli_fetch_assoc($airportData);
			return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'page_data'=>$RealPAGE,'flash'=>$this->flash]);
		 }else{
	 		return json_encode( array( 'type' => '404' ) );
		 }
	}

	public function tours(){
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function tourDetail(){
		$query ="SELECT 
			a.id,			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.id, 
			a.title_".$this->lang.",
			a.text_title_".$this->lang." as title,
			a.text_".$this->lang." as text,
			a.text1_title_".$this->lang." as title1,
			a.text1_".$this->lang." as text1,			
			a.text2_title_".$this->lang." as title2,
			a.text2_".$this->lang." as text2,			
			a.text3_title_".$this->lang." as title3,
			a.text3_".$this->lang." as text3,									
			a.text4_".$this->lang." as text4,			
			a.text5_".$this->lang." as text5,											
			a.page_title_".$this->lang." AS page_title, 
			a.meta_d_".$this->lang." AS meta_d,
			a.meta_k_".$this->lang." AS meta_k, 			
			b.text_".$this->lang." as banner_text 
			FROM ws_tours as a left join banner_text AS b on (a.id=b.page_id and b.page_type='tour' and b.active='1') WHERE  a.`id` = ".$this->glob['pageData']['elem_id']." and a.active='1'  LIMIT 1  ";
		 $airportData = mysqli_query($this->db, $query);			
		 if( mysqli_num_rows($airportData)===1 ){
			$RealPAGE = mysqli_fetch_assoc($airportData);
			return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'page_data'=>$RealPAGE]);
		 }else{
	 		return json_encode( array( 'type' => '404' ) );
		 }
	}

	public function payment(){			
		if(!(isset($_SESSION['reservation']))){
			header('location:'.$this->glob['defaultLinks']["home"]);	
		}
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);		
	}

	public function myride(){
		if($_SESSION['user']['type'] == 'client'){
			$query = "SELECT id FROM ws_reservation WHERE client_id = '". $_SESSION['user']['id'] ."' ";
			$Paginator = pagination( $query , 6 );				
			$ridesquery="SELECT * FROM ws_reservation WHERE client_id = '". $_SESSION['user']['id'] ."' ORDER BY date DESC 
			LIMIT ".$Paginator['from'].", ".$Paginator['per_page'];	
		}else{
			$query = "SELECT id FROM ws_reservation WHERE driver_id = '". $_SESSION['user']['id'] ."' ";
			$Paginator = pagination( $query , 6 );	
			$ridesquery="SELECT * FROM ws_reservation WHERE driver_id = '". $_SESSION['user']['id'] ."' ORDER BY date DESC 
			LIMIT ".$Paginator['from'].", ".$Paginator['per_page'];	
		}		
		
		$Elems = $this->cdb->getall($ridesquery);											
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'],'Paginator'=>$Paginator,'rides'=>$Elems]);		
	}

	public function driverregister(){
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);	
	}

	public function ajax(){
		if (!isset($_POST) || empty($_POST) || !isset($_POST['task'])) {
		    exit;
		}
		$ar_clean = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
		// Change Currency
		if ( $ar_clean['task'] === 'changeCurrency' ) {
			$currency = $ar_clean['currency'];			
			$_SESSION['currency']=$currency;			
			exit ( json_encode( array( 'type' => 'ok' ) ) );
		}

		// save session data
		if ( $ar_clean['task'] === 'saveDataForm' ) {
			$type 	= mb_substr( $ar_clean['type'] , 0 , 500 );
			$field 	= mb_substr( $ar_clean['field'] , 0 , 500 );
			$val 	= mb_substr( $ar_clean['val'] , 0 , 500 );
			$_SESSION[$type][$field] = $val;	
			exit ( json_encode( array( 'type' => 'ok' ) ) );
		}

		//login user
		if ( $ar_clean['task'] === 'authUser' ) {
			$captcha = $ar_clean['captcha'];
			// print_r($_SESSION);
			if($_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}
			$type = $ar_clean['type'];
		    $email = $ar_clean['email'];
		    $password = $ar_clean['password'];		   
			$password = hash('sha512', hash('sha512', $password . $GLOBALS['security_salt']));				
			$q = "SELECT * FROM ws_clients WHERE email = '" . $ar_clean['email'] . "' AND type = '". $type ."' LIMIT 1";		
				
		    $checkEmail = $this->cdb->getone( $q );
		    if ( $checkEmail ) {
		    	if($checkEmail['password'] == $password){
		    		$_SESSION['user'] = $checkEmail;		        
		        	exit (json_encode( array( 'type' => 'ok' , 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_AUTH'] ,'link' => $this->glob['defaultLinks']['myride'] )));
		    	}else{		    	
		        	exit ( json_encode( array( 'type' => 'error', 'text' => 'Password is Wrong.' ) ) );
		    	}		    	
		    } else {
		        exit ( json_encode( array( 'type' => 'error', 'text' => 'Email Does Not Exist.' ) ) );
		    }
		}

		// forget password
		if ( $ar_clean['task'] === 'restorePass' ) {
			$captcha = $ar_clean['captcha'];
			if($_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}
		    $email = trim( $ar_clean['email'] );  
		    $query = mysqli_query( $this->db , " SELECT `id` , `email`,`first_name`,`last_name` FROM `ws_clients` WHERE `email` = '".$email."' LIMIT 1 ");
		    if ( mysqli_num_rows( $query ) == 0 ) {
				exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NOT_USER'] ) ) );
		    }
		    $profileInfo = mysqli_fetch_array( $query );
		    $newPassword = uniqid();
		    $profileInfo['password']=$newPassword;
		    include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");	        
	        $newmailforget = forgetpasswordemail($profileInfo); 		    
		    if( $newmailforget) {
				$newPassword = hash('sha512', hash('sha512', $newPassword . $GLOBALS['security_salt']));
				$this->cdb->q("UPDATE ws_clients SET password = '". $newPassword ."' WHERE id = '". $profileInfo['id'] ."'");
		    	exit ( json_encode( array( 'type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NEW_PASSWORD_SEND_TO_EMAIL'] ) ) );
		    }else{
				exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NO_SEND_EMAIL'] ) ) );
		    }		
		}

		//signup user
		if ( $ar_clean['task'] === 'saveUserData' ) {	
			$captcha = $ar_clean['captcha'];
			// print_r($_SESSION);
			if(!isset($_SESSION['captcha']) || $_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}			
			$checkEmail =$this->cdb->getid("SELECT id FROM ws_clients WHERE email = '" . $ar_clean['email'] ."' ");
		    if ( !$checkEmail ) {			
				$email = $ar_clean['email'];
				$password = $ar_clean['password'];
				$ArrTitle = $ArrVal = array();

				$ArrTitle = [
					" first_name ",
					" last_name ",
					" email ",
					" phone ",
					" street ",
					" zip ",
					" city ",
					" country ",
					" password ",
					" last_auth ",
					" mobile_phone ",
					" solutation ",
					" currency "
				];

				$ArrVal = [
					" '". (($ar_clean['first_name'])??'') ."' ",
					" '". (($ar_clean['last_name'])??'') ."' ",
					" '". (($ar_clean['email'])??'') ."' ",
					" '". (($ar_clean['phone'])??'') ."' ",
					" '". (($ar_clean['street'])??'') ."' ",
					" '". (($ar_clean['zip'])??'') ."' ",
					" '". (($ar_clean['city'])??'') ."' ",
					" '". (($ar_clean['country'])??'') ."' ",
					" '". hash('sha512', hash('sha512', $ar_clean['password'] . $GLOBALS['security_salt'])) ."' ",
					" NOW() ",
					" '". (($ar_clean['mobile'])??'') ."' ",
					" '". (($ar_clean['gender'])??'') ."' ",
					" '". (($ar_clean['currency'])??'') ."' "
				];						
				$query = "INSERT INTO ws_clients (" . implode(',', $ArrTitle ) . ") VALUES (" . implode(',', $ArrVal ) . ")";

		        $id = $this->cdb->add($query);
		        if($id){
		        	send_email_new_client_admin($id);
			        send_email_new_client($id,$ar_clean['password']);
		        	$q = "SELECT * FROM ws_clients WHERE id=".$id." LIMIT 1";
		        	$checkEmail = $this->cdb->getone( $q );
		        	if($checkEmail){
		        		$_SESSION['user'] = $checkEmail;		
		        	}					        			        
		        }else{
		        	exit ( json_encode( array( 'type' => 'error', 'text' => "Not able to create new user." ) ) );
		        }

		        				
		       exit( json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_REGISTR'], 'link' => $this->glob['defaultLinks']['signin'] )));
		    } else {
		        exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL_EXIST'] ) ) );
		    }
		}

		if ( $ar_clean['task'] === 'halio_estimate_price' ) {
			include_once("HalioPriceEstimator.php");
			$halioObject = new HalioPriceEstimator();
			$halioObject->new_ajax_request();			
		}


		if ( $ar_clean['task'] === 'select_car' ) {
			$car_id = (int)$ar_clean['id'];
			if( $car_id == 0 ) {
				exit( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_DATA'] ) ) );
			}
			// $access_reservation = get_access_reservation_car( $car_id );
			// if( !$access_reservation ) {
			// 	exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_CAR_ALREADY_BOOKED'] ) ) );
			// }
			
			$_SESSION['select_car'] = $car_id;	
			$_SESSION['totalmoney'] = $_SESSION['cars'][$car_id];				
			// unset($_SESSION['cars']);
			echo json_encode( array( 'type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'] , 'link' => $this->glob['defaultLinks']['signin'] ) );				
		}

		//Booking Additinal fields for reservation
		if ( $ar_clean['task'] === 'Bookingsignup' ) {	

			foreach ( $ar_clean as $key => $value ) {
				// if($key=='promocode'){
				// 	$getCode = $this->cdb->getone("SELECT * FROM ws_promocode WHERE active=1 AND code='$value'");
				// 	if($getCode){
				// 		if($getCode['type']=='multiply' && $getCode['used']>=$getCode['qty']){
				// 			continue;
				// 		}elseif($getCode['type']=='single' && $getCode['used']>0){
				// 			continue;
				// 		}else{
				// 			$_SESSION['reservation'][$key] = $value;
				// 		}
				// 	}
				// }else{
					$_SESSION['reservation'][$key] = $value;
				// }				
			}		
			echo json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'] , 'link' => $this->glob['defaultLinks']['payment'] ));			
		}


		// My ride cancelled
		if ( $ar_clean['task'] === 'cancel_reservation' ) {
			$id = (int)$ar_clean['id'];
			$Elem = $this->cdb->getone("SELECT id FROM ws_reservation WHERE client_id = '". $_SESSION['user']['id'] ."' AND id = '". $id ."' LIMIT 1");
			if( !$Elem ) {
				exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_DATA'] ) ) );
			}
			if( access_cancel_reservation( $Elem['id'] ) ) {
				$this->cdb->q("UPDATE ws_reservation SET status = 'canceled',is_active='N' WHERE id = '". $id ."' ");
				$this->cdb->q("INSERT INTO ws_a_test ( date , text ) VALUES ( NOW() , 'canceled reservation - ". $id ." , user_id - ". $_SESSION['user']['id'] ." ' )");
				 $newmail = send_email_cancle($id);
				 $newmail1 = send_email_admincancle($id);				 
				exit ( json_encode( array( 'type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'] ) ) );
			} else {
				exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_ACCESS'] ) ) );
			}
		}

		// contact enquiry
		if($ar_clean['task']==='contact'){
			$captcha = $ar_clean['captcha'];
			if($_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}
			$name = $ar_clean['name'];
			$service = $ar_clean['service'];
			$phone = $ar_clean['phone'];
			$captcha = $ar_clean['captcha'];
			include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");
	        $newmailadmin1 = admin_contact_mail($name,$service,$phone); 
			$id = $this->cdb->add("INSERT INTO enquiry (name,service,phone) VALUES ('$name','$service','$phone')");
		    echo json_encode(array('type' => 'ok', 'text' => 'Thank You For Contacting Us'));
		}

		// contact enquiry
		if($ar_clean['task']==='contact-us'){
			$captcha = $ar_clean['captcha'];	
			if($_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}
			$name = $ar_clean['name'];
			$email = $ar_clean['email'];
			$phone = $ar_clean['phone'];
			$message = $ar_clean['message'];
			include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");
	        $newmailadmin1 = admin_contact_us_mail($name,$email,$phone,$message); 
			$id = $this->cdb->add("INSERT INTO enquiry (name,email,phone,message) VALUES ('".$name."','".$email."','".$phone."','".$message."')");
		    echo json_encode(array('type' => 'ok', 'text' => 'Thank You For Contacting Us'));
		}

		//patner registration
		if ( $ar_clean['task'] === 'regUser' ) {
			$captcha = $ar_clean['captcha'];
			if($_SESSION['captcha'] != $captcha){
				exit ( json_encode( array( 'type' => 'error', 'text' => 'Invalid Captcha.' ) ) );
			}
		    unset ($ar_clean['task']);
		    $email = $ar_clean['email'];
		    $password = $ar_clean['password'];
			$type = $ar_clean['type'];
			$fname = $ar_clean['first_name'];
			$lname = $ar_clean['last_name'];
			$phone = $ar_clean['phone'];

		    foreach ($ar_clean as $key => $value){
		        if ($value === ''){
		            unset($ar_clean[$key]);
		        }
		        elseif ($key != 'password'){
		            $ar_clean[$key] = '\'' . $ar_clean[$key] . '\'';
		        }
		    }
		    $checkEmail = $this->cdb->getid("SELECT id FROM ws_clients WHERE email = " . $ar_clean['email']);
	    	if ( !$checkEmail ) {
	        	$ar_clean['password'] = '\'' . hash('sha512', hash('sha512', $ar_clean['password'] . $GLOBALS['security_salt'])) . '\'';
		        $ar_clean['last_auth'] = 'NOW()';
		        $keys = array_keys($ar_clean);
		        // echo "INSERT INTO ws_clients (" . implode(',', $keys) . ") VALUES (" . implode(',', $ar_clean) . ")";die;
		        $id = $this->cdb->add("INSERT INTO ws_clients (" . implode(',', $keys) . ") VALUES (" . implode(',', $ar_clean) . ")");		       
				$_SESSION['registration_type'] = $type;		
				if( $type == 'driver' ) {
			        $files = array('image/jpeg', 'image/jpg', 'image/png', 'application/pdf');
			        foreach ($_FILES as $key => $file) {
			            if ( in_array( $file['type'], $files ) ) {
			                $fileName = file_name( 10 , $file['name'] );
			                move_uploaded_file( $file['tmp_name'] , $_SERVER['DOCUMENT_ROOT'] . '/upload/users/' . $key . '/' . $fileName ); /* $key - название папки */
			                $imageArray[$key] = $fileName;
			        	}
			        }
			        $imageArray['client_id'] = $id;
			        foreach ($imageArray as $key => $value) 
			            if ($value === '')
			                unset($imageArray[$key]);
			            else
			                $imageArray[$key] = '\'' . $imageArray[$key] . '\'';
			        $this->cdb->add("INSERT INTO ws_clients_images (".implode(',', array_keys($imageArray)).") VALUES (".implode(',', $imageArray).")");
			        send_email_driver_reg($id,$password);
			        exit( json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_REGISTER'] , 'link' => $this->glob['defaultLinks']['dsignin'] )));
				}else{
					exit( json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_REGISTER'] , 'link' => $this->glob['defaultLinks']['signin'] )));	
				}
			    
		    } else {
		        exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL_EXIST'] ) ) );
		    }
		}

		// change currency
		if ( $ar_clean['task'] === 'changeCurrency' ) {
			$currency = $ar_clean['currency'];
			$_SESSION['currency']=$currency;
			exit ( json_encode( array( 'type' => 'ok' ) ) );
		}

		if($ar_clean['task']==='checkPromocode'){
			$code = mb_strtolower($ar_clean['code']);
			$getCode = $this->cdb->getone("SELECT * FROM ws_promocode WHERE active=1 AND code='$code'");
			if(isset($getCode)){
				if($getCode['type']=='multiply' && $getCode['used']>=$getCode['qty']){
					exit('This promocode doesnt exists');
				}elseif($getCode['type']=='single' && $getCode['used']>0){
					exit('This promocode doesnt exists');
				}else{
					exit('Promo code applied successfully You will get '.$getCode['percents'].'% off from this promo code');
				}				
			}else{
				exit('This promocode doesnt exists');
			}
			exit();
		}

		if($ar_clean['task']==='nightCharge'){
			if(isset($_SESSION['reservation'])){
				if($ar_clean['value'] == 'Y'){
					// $night_charge = nightCharge($_SESSION['reservation']['halio_price']);
					$night_charge = 10;
					$total_fare = $night_charge + price_format($_SESSION['reservation']['halio_price']);
					$_SESSION['reservation']['nightCharge'] = $night_charge;
				}else{
					$night_charge = 0;
					$total_fare = price_format($_SESSION['reservation']['halio_price']);
					$_SESSION['reservation']['nightCharge'] = $night_charge;
				}
				$vat = vatCharge($_SESSION['reservation']['halio_price']);
				exit(json_encode( array( 'type' => 'ok', 'ncharge'=>$night_charge,'tcharge'=>$total_fare,'vcharge'=>$vat,'currency'=>$_SESSION['currency']) ));
			}else{
				exit(json_encode( array( 'type' => 'error', 'text' => 'night Charge can not be applied.' ) ));
			}
			exit();
		}
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);			
	}
}