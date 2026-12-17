<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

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
    <img src="<?= $GLOBALS['imageurl']; ?>common/pariseaglecab-small-banner3.jpg" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white">Private Paris/Disney Transfer Pricing</h1>
        </div>
    </div>
</section>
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
     <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div><span class="pec-name">TripAdvisor Travellers' Choice 2026</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><span class="pec-name">Name-Board Meet &amp; Greet</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5A2.5 2.5 0 0 1 5 4.5 2.5 2.5 0 0 1 7.5 2h1A3.5 3.5 0 0 1 12 5.5V7z"/><path d="M12 7h4.5A2.5 2.5 0 0 0 19 4.5 2.5 2.5 0 0 0 16.5 2h-1A3.5 3.5 0 0 0 12 5.5V7z"/></svg></div><span class="pec-name">Free Baby &amp; Booster Seats</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div><span class="pec-name">CDG · Orly · Beauvais Covered</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 6v6l4 2"/></svg></div><span class="pec-name">24 / 7 Service</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><span class="pec-name">Tolls &amp; Taxes Included</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M12 12v4"/><path d="M10 14h4"/></svg></div><span class="pec-name">Ministry of Transport Licensed</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div><span class="pec-name">Cash · Card · Online Payment</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div><span class="pec-name">Luggage Assistance Included</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span class="pec-name">Instant Booking Confirmation</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M21 10H3"/><path d="M21 6H3"/><path d="M21 14H3"/><path d="M21 18H3"/></svg></div><span class="pec-name">No Extra Charge for Traffic</span></div>
      <div class="pec-item"><div class="pec-circle"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><span class="pec-name">Direct Hotel Drop-Off at Disney</span></div>
      <!-- Duplicate SET B below for seamless loop — copy all 15 items above exactly -->
    </div>
  </div>
</section>

        <!-- content wrapper start -->
        <section class="py-5">
            <div class="container">
                <h2 class="mb-3 fs-5 fw-bold text-black"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW2']?></h2>
                <p style="text-align: justify; font-size: 16px;">
    Explore our fixed ground transportation rates for popular routes across 
    <strong>Paris</strong>, <strong>Disneyland</strong>, <strong>CDG Airport</strong>, 
    <strong>Orly Airport</strong>, <strong>Versailles</strong>, and more. 
    These transparent prices make it easy to plan your journey in advance. 
    To reserve your ride, simply head over to our <a href="https://www.pariseaglecab.com/" title="Paris Eagle Cab"><strong>Home Page</strong></a>
    or click the <a href="https://www.pariseaglecab.com/booknow/"title="Book Your Paris Taxi"><strong>Book Ride</strong></a> button — and enjoy a smooth, 
    reliable transfer with <a href="https://share.google/Cueuc8c9acEi5qr9P" rel="noopener noreferrer nofollow" 
   target="_blank" title="Book Paris Taxi"><strong>Paris Eagle Cab</strong></a>. 🚖
</p><br>
                 <div class="mb-4 table-responsive">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table table-responsive text-center">
                        <thead>
                            <tr>
                                <th>Passengers</th>
                                <th>CDG - DISNEY</th>
                                <th>ORLY - DISNEY</th>
                                <th>PARIS - DISNEY</th>
                                <th>BEAUVAIS - DISNEY</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>155€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>90€</td>
                              <td>160€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>85€</td>
                              <td>95€</td>
                              <td>95€</td>
                              <td>165€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>90€</td>
                              <td>100€</td>
                              <td>100€</td>
                              <td>170€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>95€</td>
                              <td>105€</td>
                              <td>105€</td>
                              <td>175€</td>
                            </tr>
                          </tbody>
                    </table>

                </div>
                
                <div class="mb-4 table-responsive">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table table-responsive text-center">
                        <thead>
                            <tr>
                                <th>Passengers</th>
                                <th>CDG - PARIS</th>
                                <th>CDG - ORLY</th>
                                <th>BEAUVAIS - PARIS</th>
                                <th>ORLY - PARIS</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>155€</td>
                              <td>75€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>90€</td>
                              <td>95€</td>
                              <td>160€</td>
                              <td>80€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>95€</td>
                              <td>100€</td>
                              <td>165€</td>
                              <td>85€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>100€</td>
                              <td>100€</td>
                              <td>170€</td>
                              <td>90€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>105€</td>
                              <td>105€</td>
                              <td>175€</td>
                              <td>90€</td>
                            </tr>
                          </tbody>
                    </table>

                </div>
                
                <div class="mb-4 table-responsive">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table table-responsive text-center">
                        <thead>
                            <tr>
                                <th>Passengers</th>
                                <th>PARIS - VERSAILLES</th>
                                <th>CDG - VERSAILLES</th>
                                <th>PARIS - ASTERIX</th>
                                <th>DISNEY - VERSAILLES</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>70€</td>
                              <td>100€</td>
                              <td>85€</td>
                              <td>115€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>75€</td>
                              <td>105€</td>
                              <td>90€</td>
                              <td>115€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>75€</td>
                              <td>110€</td>
                              <td>95€</td>
                              <td>120€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>75€</td>
                              <td>115€</td>
                              <td>105€</td>
                              <td>125€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>75€</td>
                              <td>115€</td>
                              <td>110€</td>
                              <td>125€</td>
                            </tr>
                          </tbody>
                    </table></br>
<h3 class="mb-3 fs-5 fw-bold text-black"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW4']?></h3>
                <ul class="list-styled mb-5">
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW5']?></li>
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW6']?></li>
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW7']?></li>
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW8']?></li>
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW9']?></li>
                    <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW10']?></li>
                </ul>
                </div>
                
            </div><!--.container-->
        </section>
        <!-- content wrapper end -->
 

         
<?php $this->insert('partials/booktoday',['layout'=>$this]) ?>
 
    


<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>

