<?php global $pageData,$page_data,$CCpu,$Main; ?>

<!doctype html>

<html lang="en">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

<meta name="robots" content="index, follow">


    <?=$this->section('meta')?>   

    <?=$this->section('title')?>    

    <?=$this->section('csshead')?>

   <link href="<?php echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" type="text/css" async="async" as="preload"/>

    <?=$this->section('aftercsshead')?>

    <?=$this->section('scripthead')?>
    <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php // $this->insert('partials/trackingcode'); ?> 
     <?php  $this->insert('partials/trackingcode') ?> 

</head>

<body>

 <!--HEADER START -->

<?=$this->section('content')?>

<?=$this->section('scriptsbottom')?>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/preloader.js" deferred="deferred"></script>

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

<script>
    
function toggleIcon(e) {
    $(e.target)
        .prev('.panel-heading')
        .find(".more-less")
        .toggleClass('glyphicon-plus glyphicon-minus');
}
$('.panel-group').on('hidden.bs.collapse', toggleIcon);
$('.panel-group').on('shown.bs.collapse', toggleIcon);

</script>

</body>

</html>