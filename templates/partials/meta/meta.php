<?php global $CCpu,$pageData,$Db; ?>

<link rel="icon" href="<?= $GLOBALS['imageurl'].'private-cab-paris-icon.png' ?>" sizes="32x32" />
<link rel="icon" type="image/png" href="/assets/images/favicon-96x96.png" sizes="96x96" />

<meta name="msapplication-TileImage" content="<?= $GLOBALS['imageurl'].'private-cab-paris-icon.png' ?>" />

<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?></title>
  <meta name="description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>" >
 <meta name="keywords" content="<?= (isset($page_data))?$page_data['meta_k']:$pageData['meta_k'] ?>">
<meta property="og:locale" content="<?= $CCpu->lang ?>" />
<meta property="og:type" content="<?= (isset($ogtype))?$ogtype:'website' ?>" />
<meta property="og:title" content="<?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?>"/>
<meta property="og:description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>" />
<meta property="og:image" content="<?= (isset($image))?$image:'' ?>" />  
      

<meta property="og:url" content="<?= $GLOBALS['currentURL'] ?>" />
<meta property="og:site_name" content="<?= $GLOBALS['ar_define_settings']['SITE_NAME_1'] ?>" />

<meta name="twitter:card" content="summary_large_image" />
<meta property="twitter:image" content="<?= (isset($image))?$image:'' ?>">
<meta name="twitter:description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>">
<meta name="twitter:title" content="<?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?>"/>
<meta name="twitter:site" content="@pariseaglecab" />
<meta name="twitter:creator" content="@pariseaglecab" /> 
<?php  $this->insert('partials/trackingcode') ?> 
<?php   
       $mehreflang = '';
       $mehreflangdefalt = '';
       $ArrLangs = get_list_lang_public();
       foreach ( $ArrLangs['lang'] as $code => $Data ) {                             
              if($Data['code']=='en'){
                     
                     $mehreflangdefalt .= '<link rel="alternate"  hreflang="x-default"  href="'.rtrim($GLOBALS['weburl'],'/').$Data['href'].'">';
              } 
              $mehreflang .= '<link rel="alternate"  hreflang="'.$Data['code'].'"  href="'.rtrim($GLOBALS['weburl'],'/').$Data['href'].'">';
       }
       echo $mehreflangdefalt; 
       echo $mehreflang;
?>


<!-- End Google Tag Manager -->
