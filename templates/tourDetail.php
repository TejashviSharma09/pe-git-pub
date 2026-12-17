<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;


$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadtoururl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end()

  ?>

<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

 <!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?= ((!empty($page_data['text1_file']))?$GLOBALS['uploadtoururl'].$page_data['text1_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white"><?php echo $page_data['banner_text']; ?></h1>
        </div>
    </div>
</section>
<!-- header wrapper end -->

<!-- content wrapper start -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 gx-lg-5 ">
             <div class="col-lg-4 formtabs order-lg-2">
                <?php $this->insert('partials/formTour',['layout'=>$this,'type'=>'T']) ?>
                <!-- <div class="bg-primary text-white rounded-4 p-3 mt-4">
                    <h3 class="fs-4 fw-bold text-white border-bottom pb-2 mb-3">Tour Details</h3>
                    <ul>
                        <li><strong>Duration:</strong>  4 hours</li>
                        <li><strong>Availability:</strong>  Daily</li>
                        <li><strong>Departure Point:</strong>  Pickup and drop-off at your preferred central Paris location</li>
                        <li><strong>Languages Offered:</strong>  English, French, Spanish, German, and others upon request.</li>
                    </ul>
                </div> -->
            </div><!--.col-->
            <div class="col-lg-8 order-lg-1">
                <?= ((!empty($page_data['text4']))?$page_data['text4']:'') ?>
                <h2 class="fs-4 mt-4 fw-bold text-dark"><?= ((!empty($page_data['title']))?$page_data['title']:'') ?></h2>
                <?= ((!empty($page_data['text']))?$page_data['text']:'') ?>
                <img src="<?= ((!empty($page_data['text2_file']))?$GLOBALS['uploadtoururl'].$page_data['text2_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title1']))?$page_data['title1']:'') ?></h2>
                <?= ((!empty($page_data['text1']))?$page_data['text1']:'') ?>

                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title2']))?$page_data['title2']:'') ?></h2>
                <?= ((!empty($page_data['text2']))?$page_data['text2']:'') ?>
                <img src="<?= ((!empty($page_data['text3_file']))?$GLOBALS['uploadtoururl'].$page_data['text3_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title3']))?$page_data['title3']:'') ?></h2>
                <?= ((!empty($page_data['text3']))?$page_data['text3']:'') ?>
            </div>
           
        </div><!--.row-->
    </div><!--.container-->
</section>
<!-- content wrapper end -->

<?php $this->insert('partials/booktoday') ?>

<?php $this->insert('partials/recentpost') ?> 

<?php $this->insert('partials/faq',['faq_type'=>'tour','page_data'=>$page_data,'layout'=>$this]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>  

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>  
<?php $this->end() ?>

