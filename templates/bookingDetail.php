<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;


$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadbookingurl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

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
    <img src="<?= ((!empty($page_data['text1_file']))?$GLOBALS['uploadbookingurl'].$page_data['text1_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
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
        <div class="row g-4 gx-lg-5">
            <div class="col-lg-4 formtabs order-lg-2">
                <?php  $this->insert('partials/heroarea_home_new',['layout'=>$this,'flash'=>$flash,'inner'=>true]) ?><br>
            </div><!--.col-->
            <div class="col-lg-8 order-lg-1">
                <?= ((!empty($page_data['text4']))?$page_data['text4']:'') ?>
                <h2 class="fs-4 mt-4 fw-bold text-dark"><?= ((!empty($page_data['title']))?$page_data['title']:'') ?></h2>
                <?= ((!empty($page_data['text']))?$page_data['text']:'') ?>
                <img src="<?= ((!empty($page_data['text2_file']))?$GLOBALS['uploadbookingurl'].$page_data['text2_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title1']))?$page_data['title1']:'') ?></h2>
                <?= ((!empty($page_data['text1']))?$page_data['text1']:'') ?>
                
                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title2']))?$page_data['title2']:'') ?></h2>
                <?= ((!empty($page_data['text2']))?$page_data['text2']:'') ?>
                <img src="<?= ((!empty($page_data['text3_file']))?$GLOBALS['uploadbookingurl'].$page_data['text3_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                <h2 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title3']))?$page_data['title3']:'') ?></h2>
                <?= ((!empty($page_data['text3']))?$page_data['text3']:'') ?>
            </div>
        </div><!--.row-->
    </div><!--.container-->
</section>
<!-- content wrapper end -->

<section class="py-5">
	<div class="container">
		
		<div class="row g-4 gx-xl-5 align-items-center mt-4 mt-lg-5">
		    	<div class="col-lg-6">
				<h3 class="fs-1 fw-bold text-dark mb-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKINGPAGE']?></h3>
				<p style="text-align: justify;">
					<?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKINGPAGE1']?></p>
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
<section class="pricing-strip py-4">

  <div class="container">

    <h2 class="text-center fw-bold mb-1" style="color:#FF8F06; font-size:1.3rem; text-transform:uppercase; letter-spacing:1px;">

      <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE1']?>

    </h2>

    <p class="text-center text-muted mb-3" style="color:#FF8F06; font-size:1.0rem; letter-spacing:1px;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE2']?></p>

    

    <div class="row g-3 justify-content-center text-center">



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ CDG → Disneyland</div>

          <div class="price-amount">from <strong>€70</strong></div>

          <div class="price-time">⏱ 45–60 min</div>

          <a href="#one-Way-Cont" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ Orly → Disneyland</div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 40–55 min</div>

          <a href="#one-Way-Cont" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ Beauvais → Disneyland</div>

          <div class="price-amount">from <strong>€150</strong></div>

          <div class="price-time">⏱ 75–90 min</div>

          <a href="#one-Way-Cont" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">🏙️ Paris City → Disneyland</div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 35–50 min</div>

          <a href="#one-Way-Cont" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



    </div>

  </div>

</section>
<?php $this->insert('partials/faq',['faq_type'=>'booking','page_data'=>$page_data,'layout'=>$this]) ?>  
<?php  $this->insert('partials/certificate') ?> 
<?php /* $this->insert('partials/booktoday') */ ?>



<?php $this->insert('partials/contact',['layout'=>$this]) ?>  
<!-- ============================================================
     PARIS EAGLE CAB — Callout Ticker Strip (Final)
     Black bg · Gold/orange icons & border · White text
     Pure CSS · Zero JS · Zero images · Mobile responsive
     ============================================================ -->

<section style="background:#000000;border-top:2.5px solid #d4a017;border-bottom:1px solid #222;overflow:hidden;position:relative;margin:0;padding:0;" role="region" aria-label="Why book with Paris Eagle Cab">

  <!-- Fade masks -->
  <div style="position:absolute;left:0;top:0;bottom:0;width:60px;background:linear-gradient(to right,#000 55%,transparent);z-index:2;pointer-events:none;" aria-hidden="true"></div>
  <div style="position:absolute;right:0;top:0;bottom:0;width:60px;background:linear-gradient(to left,#000 55%,transparent);z-index:2;pointer-events:none;" aria-hidden="true"></div>

  <style>
    .pec-track{display:flex;width:max-content;animation:pec-scroll 60s linear infinite;}
    .pec-track:hover{animation-play-state:paused;}
    .pec-item{display:inline-flex;align-items:center;gap:11px;padding:14px 40px 14px 20px;white-space:nowrap;}
    .pec-circle{width:32px;height:32px;border-radius:50%;border:1.5px solid rgba(212,160,23,0.6);display:flex;align-items:center;justify-content:center;flex-shrink:0;background:transparent;}
    .pec-circle svg{width:15px;height:15px;fill:none;stroke:#d4a017;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;}
    .pec-name{font-size:13px;font-weight:600;color:#ffffff;letter-spacing:-0.01em;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;}
    @keyframes pec-scroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
    @media(prefers-reduced-motion:reduce){.pec-track{animation:none!important;}}
    @media(max-width:480px){.pec-name{font-size:12px;}.pec-circle{width:28px;height:28px;}.pec-circle svg{width:13px;height:13px;}.pec-track{animation-duration:46s;}.pec-item{padding:12px 28px 12px 14px;gap:9px;}}
  </style>

  <div style="overflow:hidden;" aria-hidden="true">
    <div class="pec-track">
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M12 3l7 4v5c0 4.5-3 8.5-7 10C8 20.5 5 16.5 5 12V7l7-4z"/></svg></div><span class="pec-name">Fixed Price — No Hidden Fees</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M22 16.5A9.5 9.5 0 1 1 7.5 3"/><path d="M22 3l-9 9"/><path d="M16 3h6v6"/></svg></div><span class="pec-name">Flight Monitoring</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div><span class="pec-name">TripAdvisor Travellers' Choice 2026</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><span class="pec-name">Door-to-Door</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5A2.5 2.5 0 0 1 5 4.5 2.5 2.5 0 0 1 7.5 2h1A3.5 3.5 0 0 1 12 5.5V7z"/><path d="M12 7h4.5A2.5 2.5 0 0 0 19 4.5 2.5 2.5 0 0 0 16.5 2h-1A3.5 3.5 0 0 0 12 5.5V7z"/></svg></div><span class="pec-name">Free Baby &amp; Booster Seats</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div><span class="pec-name">CDG · Orly · Beauvais Covered</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 6v6l4 2"/></svg></div><span class="pec-name">24 / 7 Service</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><span class="pec-name">Tolls &amp; Taxes Included</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M12 12v4"/><path d="M10 14h4"/></svg></div><span class="pec-name">Ministry of Transport Licensed</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div><span class="pec-name">Cash · Card · Online Payment</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div><span class="pec-name">Luggage Assistance Included</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span class="pec-name">Instant Booking Confirmation</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M21 10H3"/><path d="M21 6H3"/><path d="M21 14H3"/><path d="M21 18H3"/></svg></div><span class="pec-name">24/7 Service</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><span class="pec-name">Direct Hotel Drop-Off at Disney</span></div>
      <!-- Duplicate SET B below for seamless loop — copy all 15 items above exactly -->
    </div>
  </div>
</section>
<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" fetchpriority="high"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>  
<?php $this->end() ?>

