<?php global $pageData,$page_data,$CCpu,$Main; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="index, follow">


    <?=$this->section('meta')?>   
    <?=$this->section('title')?>    
    <?=$this->section('csshead')?>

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
 
 
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TFLFWNNK"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
</body>

</html>