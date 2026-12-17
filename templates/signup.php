<?php $this->layout('layouts/signup', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end() 
?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/signup',['layout'=>$this,'auth'=>$auth]) ?> 

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?php echo $GLOBALS['jsurl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/slick.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/custom.js" as="script"></script>
<?php $this->end() ?>

