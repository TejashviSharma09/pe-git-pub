<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;;

$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadserviceurl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" as="preload" type="text/css" />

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
           <?php if($page_data['booking_form']){ ?>
               <div class="col-lg-5 col-md-5 col-12">
                   <div class="formtabs clearfix">
                       <?php $this->insert('partials/heroarea-h',['layout'=>$this]) ?> 
                    </div>
               </div>
            <?php }else if($page_data['booking_file']!=''){ ?>
                <div class="col-lg-5 col-md-5 col-12">
                   <img class="img-fluid" src="<?= $GLOBALS['uploadserviceurl'].$page_data['booking_file'] ?>" alt="<?php echo (!empty($page_data['booking_file_alt'])?$page_data['booking_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink']['service']][$page_data['id']]) ?>"/>
               </div>
            <?php } ?> 
       </div>   
    </div>
</section>

<!-- Destination detail  -->
<?php $this->insert('partials/airportcitypage',['page_data'=>$page_data,'imageurl'=>$GLOBALS['uploadserviceurl'],'pagename'=>'service',"layout"=>$this]) ?>


<?php $this->insert('partials/diverseFleet') ?>

<?php $this->insert('partials/review') ?>

<?php $this->insert('partials/faq',['faq_type'=>'service','page_data'=>$page_data,'layout'=>$this]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>    

<?php $this->insert('partials/footer') ?>     

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.bundle.min.js"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js"></script>

<?php $this->end() ?>