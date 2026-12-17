<?php	
// --- SIMPLE FULL-PAGE CACHE (homepage) ---
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// cache only GET/HEAD and only homepage
$cacheable = in_array($method, ['GET','HEAD'], true) && ($uriPath === '/' || $uriPath === '/index.php');

// skip cache if any cookie exists (safest). If you want, we can narrow this later.
$hasCookies = !empty($_COOKIE);

$cacheDir = __DIR__ . '/cache/pages';
$cacheKey = 'home_' . md5(($_SERVER['HTTP_HOST'] ?? 'site') . $uriPath) . '.html';
$cacheFile = $cacheDir . '/' . $cacheKey;
$ttl = 600; // 10 minutes

if ($cacheable && !$hasCookies) {
 if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $ttl)) {
 header('X-Page-Cache: HIT');
 readfile($cacheFile);
 exit;
 }
 if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);

 header('X-Page-Cache: MISS');
 ob_start(function ($html) use ($cacheFile) {
 // cache only successful HTML
 if (!headers_sent() && stripos((string)($html), '<html') !== false) {
 @file_put_contents($cacheFile, $html, LOCK_EX);
 }
 return $html;
 });
}
// --- END FULL-PAGE CACHE ---
	include 'vendor/autoload.php';
	$templates = new League\Plates\Engine('templates');
	// ini_set('display_errors', 1);
	// ini_set('display_errors', 1);
	// error_reporting(-1);	

	// error_reporting(E_ALL & E_STRICT);
	// ini_set('display_errors', '1');
	// ini_set('log_errors', '0');
	// ini_set('error_log', './');

	include($_SERVER['DOCUMENT_ROOT']."/ws/include.php");
	$writelink= ['tour'=>50,'booking'=>52];
	if( $Main->inject() ){	
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();	
		echo $return;
		exit;
	}
	
	$pageData = $CCpu->GetCPU();
	// echo $pageData['template'];
	// print_r($pageData);die;
	if($pageData['status']==='404'){ 
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();

		header('HTTP/1.0 404 Not Found');
		header('Content-Type: text/html; charset=utf-8');
		echo $return;
		exit;
	}elseif($pageData['status']==='redirect'){ 
		header('HTTP/1.1 301 Moved Permanently');
		header("Location: ".$pageData['data']);
		exit;
	} 
	
	$Pagelinks = $CCpu->alterlinks($writelink);		
	$_SESSION['last_lang'] = $CCpu->lang;
	$Db->setlang($CCpu->lang);	
	$Main->lang = $CCpu->lang; 
	$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 	
	
	$defaultLinks=$CCpu->getPagesURLs();		

	require_once ('controllers/controller.php');
	$controllerobj=new controller();	
	// print_r($pageData);die;	
	$return = $controllerobj->{$pageData['template']}();
	// echo $return;die;
	if(is_string($return)){
		// echo "sdf";die;
		$arra=json_decode($return, true);
		if(is_array($arra)){
			if($arra['type']=='404'){
				require_once ('controllers/controllerother.php');
				$controllerobj=new controllerother();			
				$content = $controllerobj->page404();	
				echo $content;
				exit;
			}
		}
	}
	mb_internal_encoding("UTF-8");
	header('Content-Type: text/html; charset=utf-8');	
	echo $return;
	die;	 

?>