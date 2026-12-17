<?php 
global $CCpu , $Main , $Db, $templates,$pageData;
$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php  
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end() 
 ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link async="async" rel="stylesheet" href="<?php echo $GLOBALS['cssurl']; ?>intlTelInput.css">
<link href="<?php echo $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

 <!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?= $GLOBALS['imageurl']; ?>common/contact-banner.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white"><?= $pageData['pageData']['title_'.$CCpu->lang];  ?></h1>
        </div>
    </div>
</section>

<!-- Booking  -->
<section class="bookingwrap clearfix" style="background-color: black;"> <br> 
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-5 col-12">
                <div class="formtabs clearfix">
                    <?php $this->insert('partials/heroarea_home_new',["layout"=>$this]) ?>      
                </div>
            </div>
        </div>
    </div>
    <br> 
    
</section>
<section class="py-5">
	<div class="container">
		
		<div class="row g-4 gx-xl-5 align-items-center mt-4 mt-lg-5">
		    	<div class="col-lg-6">
				<h3 class="fs-1 fw-bold text-dark mb-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKNOWPAGECONTENT']?></h3>
				<p style="text-align: justify;">
					<?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKNOWPAGECONTENT2']?></p>
					<br>
					<!--<p style="text-align: justify;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_TRIPADVISOR3']?></p>-->
				</p>
			</div>
			<div class="col-lg-6">
			
			
			<!-- Your PHP file -->
<div class="ta-widget-wrapper">
    <div id="TA_selfserveprop166" class="TA_selfserveprop">
        <ul id="i5F18kIXUeho" class="TA_links RQW7jWEzE">
            <li id="M63vcwHzGP" class="Fwy1z4YT3">
                <a target="_blank" href="https://www.tripadvisor.co.uk/Attraction_Review-g187147-d9787388-Reviews-Paris_Eagle_Cab-Paris_Ile_de_France.html">
                    <img src="https://www.tripadvisor.co.uk/img/cdsi/img2/branding/v2/Tripadvisor_lockup_horizontal_secondary_registered-11900-2.svg" alt="TripAdvisor Rating Paris Eagle Cab" width="90" height="50" loading="lazy"/>
                </a>
            </li>
        </ul>
    </div>

    <script defer src="https://www.jscache.com/wejs?wtype=selfserveprop&uniq=166&locationId=9787388&lang=en_UK&rating=true&nreviews=4&writereviewlink=true&popIdx=true&iswide=true&border=true&display_version=2" data-loadtrk onload="this.loadtrk=true" defer></script>
</div>

 <style> 

/* Force widget to respect container width */
.ta-widget-wrapper {
    width: 100%;
    max-width: 100%;
    overflow: hidden;           /* prevents horizontal scroll */
}

/* Most important overrides */
.TA_selfserveprop,
.TA_selfserveprop > * {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

/* Force tables/iframes/elements inside to behave */
.TA_selfserveprop table,
.TA_selfserveprop iframe,
.TA_selfserveprop div[style*="width"],
.TA_selfserveprop div[style*="fixed"] {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
}

/* Better mobile experience - reduce padding/margins if needed */
@media screen and (max-width: 768px) {
    .TA_selfserveprop {
        padding: 8px !important;
        font-size: 14px !important;
    }

    .TA_selfserveprop img {
        max-width: 180px !important;     /* logo doesn't become huge */
        height: auto !important;
    }

    /* Sometimes helps with review cards */
    .widSSPData,
    .widSSPData > div,
    .widSSPData table {
        width: 100% !important;
    }
}
</style>
			</div>
	
		</div>
	</div><!--.container-->
</section>
<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
    <script src="<?php echo $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
    <script src="<?php echo $GLOBALS['jsurl']; ?>intlTelInput.js" as="script"></script>
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>