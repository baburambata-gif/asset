<?php
	date_default_timezone_set('Asia/Kathmandu');
	
	$logserverurl = "https://172.17.3.70/404/receive/receive.php";
	
	$server_name = "ICT Assets"; // change servername
	$server_ip = "172.17.3.52"; // change server ip (Provide Server IP Munually)
	$userip = getip();
	
	$dtm = date('Y-m-d h:i:s a', time());
	$dtm_arr = explode(" ", $dtm);
	$dt = 	$dtm_arr[0];
	$tm = $dtm_arr[1];
	
	if(isset($_SERVER['HTTP_REFERER'])){
		$ref1=$_SERVER['HTTP_REFERER'];
	}
	else{
		$ref1='not set';
	}

	if(isset($_SERVER['HTTP_USER_AGENT'])){
		$ua = $_SERVER['HTTP_USER_AGENT'];
	}
	else{
		$ua='not set';
	}

	$url1 = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];

	$logflag = true; // use this flag for not logging 404 
	if(strpos($url1,'favicon') !== false){  // discard logging for favicon
		$logflag = false;
	}

	if($logflag){
		
		$post1 = array('server_name' => $server_name, 'server_ip'=>$server_ip,'userip'=>$userip,'dt'=>$dt,'tm'=>$tm,'url'=>$url1,'ref'=>$ref1,'ua'=>$ua);

		//var_dump($post1);
		$ch = curl_init($logserverurl);
		curl_setopt($ch,CURLOPT_POST,1);
		curl_setopt($ch,CURLOPT_POSTFIELDS,$post1);
		curl_setopt($ch,CURLOPT_FOLLOWLOCATION,1);
		curl_setopt($ch,CURLOPT_USERAGENT,"Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1)");
		curl_setopt($ch,CURLOPT_HEADER,0);
		curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch,CURLOPT_SSL_VERIFYHOST, false);
		echo $response= curl_exec($ch);

		curl_close($ch);
		
	}

	function getip(){
		if(!empty($_SERVER['HTTP_CLIENT_IP'])){
			//ip from share internet
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
			//ip pass from proxy
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}else{
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}


	
?>

