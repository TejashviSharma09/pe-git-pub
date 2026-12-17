
<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;

$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();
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
    <img src="<?= $GLOBALS['imageurl']; ?>common/pariseaglecab-small-banner.jpg" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKING-PAGE']?></h1>
        </div>
    </div>
</section>

  <!-- content wrapper start -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4 gx-lg-5">
                    
                        <?php
                            $query ="SELECT                             
                                    ar.title__ as title,ar.text4__ as text,ar.text2_file as image,ar.text2_file_alt as alt, ar.id
                                    FROM ws_booking as ar where  ar.active=1 ORDER BY ar.id ASC ";                 
                            $bookings = $Db->getall($query);   
                            foreach($bookings as $booking){
                        ?> 
                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="blog__card">
                                <a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" class="d-block thumbnail mb-4">
                                    <img src="<?= $GLOBALS['uploadbookingurl'].$booking['image']; ?>" alt="thumbnail" class="img-fluid w-100 transition" />
                                </a> 
                                <h3 class="lead-sm fw-semibold title mb-2">
                                    <a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" ><?=$booking['title']?></a>
                                </h3>
                                <p class="small mb-4"><?= (substr(strip_tags($booking['text']),0,70) !='')?substr(strip_tags($booking['text']),0,70).'...':''; ?></p> 
                              <p><a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" class="btn btn-primary fs-6 py-2 rounded-pill">Read more...</a></p>
                            </div>
                        </div><!--.col-->
                        <?php } ?>
                    
                </div><!--.row-->
            </div><!--.container-->
        </section>
        <!-- content wrapper end -->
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

