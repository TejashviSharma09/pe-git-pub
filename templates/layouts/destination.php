<?php global $pageData,$page_data,$CCpu,$Main; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<meta name="robots" content="index, follow">
    <?=$this->section('meta')?>   
    <?=$this->section('title')?>    
    <?=$this->section('csshead')?>

    <link href="<?php echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" fetchpriority="high" type="text/css"/>

    <?=$this->section('aftercsshead')?>

    <?=$this->section('scripthead')?>

     <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php // $this->insert('partials/trackingcode'); ?> 
     
</head>

<body>
    <?=$this->section('content')?>

    <?=$this->section('scriptsbottom')?>

    <?php $this->insert('partials/commonjs'); ?> 

    <?=$this->section('afterscriptsbottom')?>
</body>

</html>