<?php 

global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;;

$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadairporturl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet" as="preload" type="text/css" />

<?php $this->end() ?>



<?php $this->insert('partials/header') ?> 

<!-- Inner Heroarea -->
<section class="transfer_banner clearfix">
    <div class="container">
        <div class="row align-items-center justify-content-between">
           <div class="col-lg-6 col-md-7 col-12">
               <h1><?php echo $page_data['banner_text']; ?></h1>
               <?php echo !empty($page_data['text4'])?$page_data['text4']:"" ?>
           </div>
           <div class="col-lg-5 col-md-5 col-12">
               <div class="formtabs clearfix">
                   <?php $this->insert('partials/heroarea-h',['layout'=>$this]) ?> 
                </div>
           </div>
        </div>   
    </div>
</section>



<?php $this->insert('partials/whytrip') ?>


<!-- Destination detail  -->
<?php $this->insert('partials/airportcitypage',['page_data'=>$page_data,'imageurl'=>$GLOBALS['uploadairporturl'],'pagename'=>'airport',"layout"=>$this]) ?>



<?php $this->insert('partials/diverseFleet') ?>
<?php  $this->insert('partials/certificate') ?> 

<?php $this->insert('partials/review') ?>

<?php $this->insert('partials/faq',['faq_type'=>'airport','page_data'=>$page_data,'layout'=>$this]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>    

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>