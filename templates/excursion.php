<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;

$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php  

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

 ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.png" />

<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?= $GLOBALS['imageurl']; ?>common/subpage-hero-bg.webp" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white"><?= $pageData['pageData']['title_'.$CCpu->lang];  ?></h1>
        </div>
    </div>
</section>
<!-- header wrapper end -->

<!-- content wrapper start -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 gx-lg-5">
             <div class="col-lg-4 formtabs order-lg-2">
                <?php $this->insert('partials/formTour',['layout'=>$this,'type'=>'E']) ?>
            </div><!--.col-->
            <div class="col-lg-8 order-lg-1">
                <?php echo $pageData['page_text'] ?>
            </div><!--.col-->

           
        </div><!--.row-->
    </div><!--.container-->
</section>
<!-- content wrapper end -->


<?php  $this->insert('partials/booktoday') ?>

<?php  $this->insert('partials/recentpost') ?>

<?php  $this->insert('partials/faq') ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>


<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>

