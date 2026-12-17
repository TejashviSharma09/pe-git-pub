<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php  

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

 ?>

<?php $this->push('csshead') ?>
<meta name="robots" content="noindex, nofollow">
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

    <main>
        <!-- header wrapper start -->
        <section class="py-5 bg-dark position-relative">
            <img src="<?= $GLOBALS['imageurl']; ?>common/pariseaglecab-small-banner3.jpg" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
            <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
            <div class="container py-5 position-relative z-2">
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold text-white">About Us</h1>
                </div>
            </div>
        </section>
        <!-- header wrapper end -->

        <!-- content wrapper start -->
        <section class="yourTrip clearfix bg-white">
    <div class="container">
        <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE1']?></h2>
        
        <div class="row">
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl']; ?>icons/trip-01.svg" alt=""></center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE14']?></h3>
                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE2']?></p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl']; ?>icons/trip-02.svg" alt=""></center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE15']?></h3>
                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE3']?></p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl']; ?>icons/trip-03.svg" alt=""></center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE16']?></h3>
                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE4']?></p>
            </div>
        </div>
        
    </div>
</section>
        
        <section class="reliability clearfix">
        <div class="container"> 
          <div class="row align-items-center justify-content-between"> 
            <div class="col-lg-6 col-md-6 col-12"><img src="<?= $GLOBALS['imageurl']; ?>common/why-choose-paris-eagle-cab-transfer.webp" class="img-fluid" alt=""> </div>
            <div class="col-lg-5 col-md-6 col-12">
                <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE17']?></h2>
                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE18']?> </p>
                <ul class="list-ticks"> 
                  <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE19']?></li>
                  <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE20']?></li>
                  <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE21']?></li>
                  <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE22']?></li>
                </ul>
            </div>
          </div>
        </div>
    </section>
        
        <!-- how it works -->
        <section class="howitwork bg-dark py-5">
            <div class="container">
                 
                <h2 class="text-white fs-1 fw-semibold mb-4"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE7']?></h2>
                <div class="row align-items-center justify-content-between g-4 gx-lg-5">
                    <div class="col-lg-6 col-md-6 col-12">
                        <img src="<?= $GLOBALS['imageurl']; ?>common/how-it-work-new.webp" class="img-fluid rounded-4" alt="How does it work" />
                    </div>
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="accordion howitwork accordion-flush" id="accordionInfo">
                            <div class="accordion-item p-0 bg-transparent">
                                <h2 class="accordion-header ">
                                    <button class="accordion-button fs-2 fw-semibold px-0 py-4 bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse001" aria-expanded="false" aria-controls="flush-collapse001">
                                        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE8']?>
                                    </button>
                                </h2>
                                <div id="flush-collapse001" class="accordion-collapse collapse show active" data-bs-parent="#accordionInfo">
                                    <div class="accordion-body px-0 pt-0 fs-5">
                                        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE9']?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item p-0 bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fs-2 fw-semibold px-0 py-4 bg-transparent shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse002" aria-expanded="false" aria-controls="flush-collapse002">
                                        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE10']?>
                                    </button>
                                </h2>
                                <div id="flush-collapse002" class="accordion-collapse collapse" data-bs-parent="#accordionInfo">
                                    <div class="accordion-body px-0 pt-0 fs-5"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE11']?></div>
                                </div>
                            </div>
                            <div class="accordion-item p-0 bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fs-2 fw-semibold px-0 py-4 bg-transparent shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse003" aria-expanded="false" aria-controls="flush-collapse003">
                                        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE12']?>
                                    </button>
                                </h2>
                                <div id="flush-collapse003" class="accordion-collapse collapse" data-bs-parent="#accordionInfo">
                                    <div class="accordion-body px-0 pt-0 fs-5"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ABOUTPAGE13']?></div>
                                </div>
                            </div>
                        </div>
                         
                    </div>
                </div>
            </div>
        </section>
        
        <?php  $this->insert('partials/certificate') ?> 
         
       
    </main>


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

