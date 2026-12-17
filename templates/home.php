<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$getTours = $Db->getall("SELECT title__ as title, id FROM ws_tours WHERE active=1 ORDER BY sort DESC");
$firstTourLink = !empty($getTours)
    ? $GLOBALS['Pagelinks'][$GLOBALS['writelink']['tour']][$getTours[0]['id']]
    : '/tours/';

$this->layout('layouts/homelayout', ['title' => 'User Profile']) 

?>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css?v=<?= @filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/styles.css') ?>" rel="stylesheet" fetchpriority="high" type="text/css" />
<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end();

?>

<?php $this->push('csshead') ?>

<!--<link rel="shortcut icon" href="images/favicon.png" />-->


<!--<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" type="text/css"/>-->

<!--<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" as="preload" type="text/css"/>-->

<!--<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" as="preload" type="text/css"/>-->

<!--<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet"  type="text/css"/>-->

 <!--<link rel="stylesheet" href="css/intlTelInput.css" > -->



<!--<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet"  type="text/css" />-->

<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet"  type="text/css" />

<?php $this->end() ?>

<?php  $this->insert('partials/header') ?> 

 <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "url": "https://www.pariseaglecab.com/",
      "logo": "https://www.pariseaglecab.com/assets/images/paris-eagel-cab_logo320.png",
      "image": [
    "https://www.pariseaglecab.com/assets/images/logo.png",
    "https://www.pariseaglecab.com/assets/images/paris-hero-bg.webp",
    "https://www.pariseaglecab.com/assets/images/common/ministry-of-transport-paris-eagle-cab-transfer.webp"
  ],
      "name": "Paris Eagle Cab",
      "sameAs": [
        "https://www.facebook.com/ParisEagleCab/",
        "https://twitter.com/pariseaglecab",
        "https://www.pinterest.com/pariseaglecabs/",
        "https://www.pariseaglecab.com/blog/",
        "https://www.instagram.com/pariseaglecab81/"
      ],
      "slogan": "Paris Eagle Cab",
      "email": "info@pariseaglecab.com",
  "telephone": "+33 698842828 ",
      "address": {
        "@type": "PostalAddress",
        "postalCode": "77230",
        "streetAddress": "19 Rue de Meaux, Dammartin-en-Goële",
        "addressCountry": "FR",
        "addressLocality": "France"
      },
      "founder": {
        "@type": "Person",
        "name": "Anura Nishantha"
      },
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "+33698842828",
          "contactType": "Customer Service",
          "availableLanguage": "English"
        }
      ],
      "description": "Paris Eagle Cab’s Disneyland Paris Taxi transfer service is one of the cheapest Disneyland taxi transfer services across Paris, France. We offer Door-to-door Disneyland taxi transfer with professional chauffeur at low cost, starting from 70€."
    },
    {
      "@type": "WebPage",
      "url": "https://www.pariseaglecab.com/",
      "name": "Paris Eagle Cab | Disneyland Paris Taxi transfer",
      "description": "Enjoy a smooth ride in an efficient and glamorous Disneyland Paris private taxi. Avoid lines and enjoy a door-to-door Disneyland Paris Taxi transfer service focused on your pace and comfort. Book now!",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "Website",
        "name": "Paris Eagle Cab",
        "url": "https://www.pariseaglecab.com/"
      }
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org", 
  "@type": "BreadcrumbList", 
  "itemListElement": [{
   "@type": "ListItem", 
    "position": 1, 
    "name": "Main",
    "item": "https://www.pariseaglecab.com/" 
  },{
    "@type": "ListItem", 
    "position": 2, 
    "name": "✦ Disneyland Paris Taxi transfer ✦",
    "item": "https://www.pariseaglecab.com/assets/images/paris-hero-bg.webp" 
  }]
}
</script>

<main>
<!-- BANNER START -->
<section class="bannerarea clearfix position-relative" id="bannerForm">
	<img src="<?= $GLOBALS['imageurl'] ?>paris-hero-bg-desktop.webp" alt="Disney Taxi Service By Paris Eagle Cab" title="Disneyland Private Transfer Services In Paris" width="1455" height="784" loading="eager"
      fetchpriority="high" class="img-fluid position-absolute top-0 left-0 w-100 banner">
	<div class="container">
		<div class="row g-4 g-lg-5 align-items-center justify-content-center mt-1">
			<div class="col-lg-7 col-12 mt-4 text-center text-lg-start">
		<h1 class="mb-3 display-4">
  <?=$GLOBALS['ar_define_langterms']['MSG_ALL_BANNERCON1']?>  
  <!--<span style="text-decoration: underline; text-decoration-color: #FF8F06;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BANNERCON2']?></span>-->
</h1>
<p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BANNER-P-TAG']?></p>
<!--<p>Enjoy Your Trip. Safe And Friendly Driver.</p>-->
			</div>
			<div class="col-lg-5 col-md-7 col-12 mt-4">
				<?php  $this->insert('partials/heroarea_home_new',['layout'=>$this,'flash'=>$flash]) ?>
			</div><!--.col-->
		</div><!--.row-->
	</div><!--.container-->
</section>



<section class="pricing-strip py-4 d-none">

  <div class="container">

    <h2 class="text-center fw-bold mb-1" style="color:#FF8F06; font-size:1.3rem; text-transform:uppercase; letter-spacing:1px;">

      <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE1']?>

    </h2>
    
    <p class="text-center text-muted mb-3" style="color:#FF8F06; font-size:1.0rem; letter-spacing:1px;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE2']?></p>

    

    <div class="row g-3 justify-content-center text-center">



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route"><a style="color: inherit;" href="https://www.pariseaglecab.com/charles-de-gaulle-airport-to-disneyland-transfer/">✈️ CDG → Disneyland</a></div>

          <div class="price-amount">from <strong>€70</strong></div>

          <div class="price-time">⏱ 45–60 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route"><a style="color: inherit;" href="https://www.pariseaglecab.com/transfers-from-orly-airport-to-disneyland-paris/">✈️ Orly → Disneyland</a></div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 40–55 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route"><a style="color: inherit;" href="https://www.pariseaglecab.com/paris-beauvais-disneyland-paris-transfer/">✈️ Beauvais → Disneyland</a></div>

          <div class="price-amount">from <strong>€150</strong></div>

          <div class="price-time">⏱ 75–90 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route"><a style="color: inherit;" href="https://www.pariseaglecab.com/paris-to-disneyland-taxi-transfer/">🏙️ Paris City → Disneyland</a></div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 35–50 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a>

        </div>

      </div>



    </div>

  </div>

</section>


</main>

<!-- short info wrapper end -->
<?php $this->insert('partials/extraTemplate') ?> 

<section class="py-6 mt-4">
  <div class="container">
    <div class="row g-3 g-lg-4 justify-content-center text-center mb-4">
      <div class="col-12 col-md-6">
        <div class="price-card explore-card h-100">
          <a href="<?= $defaultLinks['excursion'] ?>" class="explore-thumb" title="Explore France Tours &amp; Excursions">
            <img src="<?= $GLOBALS['imageurl'] ?>common/Paris-Excursions-1200x800.png" srcset="<?= $GLOBALS['imageurl'] ?>common/Paris-Excursions-720x480.png 720w, <?= $GLOBALS['imageurl'] ?>common/Paris-Excursions-1200x800.png 1200w" sizes="(min-width: 768px) 50vw, 100vw" alt="Explore France tours and excursions with a private chauffeur - Paris Eagle Cab" width="1200" height="800" loading="lazy" decoding="async" class="img-fluid w-100">
          </a>
          <h3 class="explore-title mb-0">
            <a href="<?= $defaultLinks['excursion'] ?>">Explore France Tours &amp; Excursions</a>
          </h3>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="price-card explore-card h-100">
          <a href="<?= $firstTourLink ?>" class="explore-thumb" title="Explore Paris: Personalized Private Tours">
            <img src="<?= $GLOBALS['imageurl'] ?>common/Paris-city-tour-1200x800.png" srcset="<?= $GLOBALS['imageurl'] ?>common/Paris-city-tour-720x480.png 720w, <?= $GLOBALS['imageurl'] ?>common/Paris-city-tour-1200x800.png 1200w" sizes="(min-width: 768px) 50vw, 100vw" alt="Explore Paris with personalized private tours - Paris Eagle Cab" width="1200" height="800" loading="lazy" decoding="async" class="img-fluid w-100">
          </a>
          <h3 class="explore-title mb-0">
            <a href="<?= $firstTourLink ?>">Explore Paris: Personalized Private Tours</a>
          </h3>
        </div>
      </div>
    </div>
  </div>
</section>



<h2 style="text-align: center; color: #000000; font-size: 24px; font-weight: bold; margin: 2px 0 25px 0; padding: 0; line-height: 1.2;">
<?=$GLOBALS['ar_define_langterms']['MSG_ALL_RATESSHORTTABLE']?></h2>
<!-- Table Slider Section -->
<div class="table-slider-container">
    <button class="table-slider-arrow prev">❮</button>
    <button class="table-slider-arrow next">❯</button>
    
    <div class="table-slider-wrapper">
        <!-- Table 1 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>CDG - Disney Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>70€</td></tr>
                    <tr><td>Passenger 02</td><td>70€</td></tr>
                    <tr><td>Passenger 03</td><td>70€</td></tr>
                    <tr><td>Passenger 04</td><td>75€</td></tr>
                    <tr><td>Passenger 05</td><td>85€</td></tr>
                    <tr><td>Passenger 06</td><td>85€</td></tr>
                    <tr><td>Passenger 07</td><td>90€</td></tr>
                    <tr><td>Passenger 08</td><td>95€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 2 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Orly - Disney Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>80€</td></tr>
                    <tr><td>Passenger 02</td><td>80€</td></tr>
                    <tr><td>Passenger 03</td><td>80€</td></tr>
                    <tr><td>Passenger 04</td><td>85€</td></tr>
                    <tr><td>Passenger 05</td><td>90€</td></tr>
                    <tr><td>Passenger 06</td><td>95€</td></tr>
                    <tr><td>Passenger 07</td><td>100€</td></tr>
                    <tr><td>Passenger 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 3 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Paris - Disney Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>100€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 4 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Beauvais - Disney</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>155€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>160€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>165€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>170€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>175€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 5 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>CDG - Paris Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>100€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 6 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>CDG - Orly Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>100€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>100€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 7 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Beauvais - Paris Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>150€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>155€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>160€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>165€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>170€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>175€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 8 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Orly - Paris Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>70€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>70€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>70€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>90€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 9 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Paris - Versailles</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>65€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>65€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>65€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>70€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>75€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>75€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 10 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>CDG - Versailles</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>100€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>105€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>110€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>115€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>115€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 11 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Paris - Asterix Transfer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>80€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>85€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>90€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>95€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>105€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>110€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 12 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PASSENGERS']?></th>
                        <th>Disney - Versailles</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 01</td><td>110€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 02</td><td>110€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 03</td><td>110€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 04</td><td>115€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 05</td><td>115€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 06</td><td>120€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 07</td><td>125€</td></tr>
                    <tr><td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAHRGAST']?> 08</td><td>125€</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderWrapper = document.querySelector('.table-slider-wrapper');
    const slides = document.querySelectorAll('.table-slide');
    const prevBtn = document.querySelector('.table-slider-arrow.prev');
    const nextBtn = document.querySelector('.table-slider-arrow.next');
    
    let currentSlideIndex = 0;
    let slidesPerView = 4; // Default for desktop
    
    function updateSlidesPerView() {
        if (window.innerWidth <= 768) {
            slidesPerView = 1; // Mobile
        } else {
            slidesPerView = 4; // Desktop
        }
        goToSlide(currentSlideIndex);
    }
    
    function goToSlide(index) {
        // Calculate the maximum index based on slides per view
        const maxIndex = Math.max(0, slides.length - slidesPerView);
        
        // Ensure index is within bounds
        currentSlideIndex = Math.max(0, Math.min(index, maxIndex));
        
        // Calculate the translation percentage
        const translateX = -(currentSlideIndex * (100 / slidesPerView));
        sliderWrapper.style.transform = `translateX(${translateX}%)`;
    }
    
    function nextSlide() {
        goToSlide(currentSlideIndex + 1);
    }
    
    function prevSlide() {
        goToSlide(currentSlideIndex - 1);
    }
    
    // Event listeners
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Handle window resize
    window.addEventListener('resize', updateSlidesPerView);
    
    // Initialize
    updateSlidesPerView();
});
</script>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2KVGC9"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php  $this->insert('partials/homePageServices') ?> 
<?php  $this->insert('partials/homeWork') ?> 
<?php  $this->insert('partials/homeFleet') ?> 

	
<?php  // $this->insert('partials/topTour') ?> 
<?php // $this->insert('partials/topBooking') ?> 



<?php  $this->insert('partials/certificate') ?> 


 
<section class="py-5">
			<div class="container">
				<div class="row">
					<div class="col-lg-4 col-md-4 col-12 mb-4">
						<div class="card">
						  <div class="card-body serviceB">
							<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_OUR_SERVICES_HOMEPAGE']?></h3>
							<ul>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/departure.png" alt="Paris Eagle Cab Form Icon For Disneyland transfer" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_SHORTNEW1']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/paris.png" alt="Paris Eagle Cab Form Icon - Disneyland transfer" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD2']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/eiffel-tower.png" alt="Icon - Paris Eagle Cab Disneyland Taxi" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A58']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/destination.png" alt="Disneyland Paris Eagle Cab Icon" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD3']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/driver.png" alt="Icon- CDG to Disneyland Paris taxi" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD4']?></li>
							</ul>  
						  </div>
						</div>
					</div>
					<div class="col-lg-4 col-md-4 col-12 mb-4">
						<div class="card">
						  <div class="card-body serviceB">
							<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD5']?></h3>
							<ul>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/best-price.svg" alt="Fixed Prices Paris to Disneyland car hire" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD6']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/baby-car-seat.png" alt="Free Baby Seat Disneyland Paris Private taxi" width="20" height="20" loading="lazy" class="img-fluid"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD7']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/meeting.png" alt="Meet and Greet - Paris Eagle Cab" width="20" height="20" loading="lazy" class="img-fluid"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD8']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/traffic.png" alt="No extra charge for Traffic, Paris Eagle Cab" width="20" height="20" loading="lazy" class="img-fluid"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD9']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/luggage.png" alt="No extra charges for Baggage, Paris City Tour" width="20" height="20" loading="lazy" class="img-fluid"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD10']?></li>
							</ul>  
						  </div>
						</div>
					</div>
					<div class="col-lg-4 col-md-4 col-12 mb-4">
						<div class="card">
						  <div class="card-body serviceB">
							<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD11']?></h3>
							<ul>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/booking.svg" alt="Flight Monitoring Paris Eagle Cab" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD12']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/credit-card.svg" alt="Payments cash or Credit card" class="img-fluid" loading="lazy" width="20" height="20" > <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD13']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/price-down.svg" alt="Low Price Fast Disneyland Paris cab booking" class="img-fluid" width="20" height="20"  loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD14']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/driver.svg" alt="24/7 Disneyland Paris transfer" class="img-fluid" width="20" height="20" loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD15']?></li>
								<li><img src="<?= $GLOBALS['imageurl'] ?>icons/quality-standard.svg" alt="Quality Support, Disneyland Paris Transfers" class="img-fluid" width="20" height="20"  loading="lazy"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEAWARD16']?></li>
							</ul>  
						  </div>
						</div>
					</div>
					
					
					
					
				</div>
			</div>
		</section>


<?php  // $this->insert('partials/recentpost') ?> 

<?php  $this->insert('partials/faq') ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "What is a Private Transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "A private transfer is a pre-booked, door-to-door transportation service exclusively reserved for you and your travel group. Unlike public shuttles, shared coaches, or standard taxis, a private transfer means the vehicle is entirely yours - no strangers, no shared stops, no unnecessary detours, and no waiting around. When you book a private transfer, a professional, licensed driver is assigned specifically to your journey. Whether you are arriving at a Paris airport, a railway station, or we pick you up from your home, hotel, or apartment, your driver will be waiting at the agreed location - ready to assist with your luggage and take you directly to your destination in comfort and style. The price is fixed at the time of booking, meaning no hidden charges, no surge pricing, and no unpleasant surprises. Private transfers are perfect for families, groups, business travelers, and anyone heading to a destination like Disneyland Paris who wants a stress-free, reliable, and comfortable journey from start to finish. You simply book, arrive, and let your chauffeur take care of everything else."
    }
  },{
    "@type": "Question",
    "name": "How far in advance must I reserve my private Paris Disney Transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "It is suggested to book your private Paris Disney Transfer at least 24-48 hours before to get stress-free travel. Booking well in advance guarantees your vehicle and the time of your choice for picking up. During the peak seasons, it is suggested to hire a Paris Disney Transfer as soon as possible because of the high demand. When your Paris Disneyland taxi is booked, you can avoid the problems of availability at the last moment and ensure a stress-free, properly coordinated transfer."
    }
  },{
    "@type": "Question",
    "name": "How will I find my driver when I arrive at the Parisian airport or train station?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Your Paris chauffeur will be there waiting for you at the arrival halls of the airport or the station. The chauffeur will have a name sign, and you will easily recognize him once you arrive at the pickup point. At the railway stations, your chauffeur will either be at the end of the platform or in the main arrivals area according to the rules of the station. In either scenario, your chauffeur will carry your bags and will take you to your car so that you can have a hassle-free Disney Paris transfer."
    }
  },{
    "@type": "Question",
    "name": "What happens to my Paris Disney transfer if my flight is delayed?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "We always confirm the flight/train arrival times, so if your flight is late, our chauffeur will monitor your timings and will arrive according to your flight landing time. And your Paris Disney transfer will be provided without any additional charges."
    }
  },{
    "@type": "Question",
    "name": "What happens if I’ve lost my luggage? How long will the driver wait for me?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "If you discover that your luggage has gone missing, you should inform us as soon as possible by using the phone number shown on the confirmation letter. Tell us that you have arrived at the airport and still require the private transfer. If you have booked a Private Transfer from the airport, the chauffeur will wait up to a maximum of 1 hour after the flight arrival time. If it is a Private Transfer from a railway station, the waiting time is 15 minutes after the arrival time of the train. Our phone number is +33698842828."
    }
  },{
    "@type": "Question",
    "name": "What type of vehicles (cars) are used for the Disneyland Paris airport transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Our modern, comfortable and fully licensed cars are used for the Disneyland Paris airport transfer. Depending on the number of people in your group, you may settle on sedans, MPVs, or Minivans. All cars are clean, air-conditioned, well-maintained and have safe airport travel equipment. Whether you are a single traveller, a couple or a big family with small children, we will find the type of vehicle that suits you best to make your Paris airport transfer to Disneyland a smooth and comfortable one."
    }
  },{
    "@type": "Question",
    "name": "How much luggage can I take with me on a private taxi to Disneyland Paris? Are there any restrictions on luggage (weight)?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "You can carry your luggage on your personal taxi to Disneyland Paris, but the vehicle of your choice should have enough luggage capacity. For example, sedans are comfortable for 4 suitcases, minivans and MPVs have the capacity to accommodate 5-8 large bags. There are no weight limitations as long as you can carry your luggage safely and it fits into the capacity of the vehicle. In case you have oversized packages in your move, such as strollers, sports gear, or an excess of suitcases, informing the company at the time of booking is advisable to get the appropriate vehicle and make the process of Disneyland Paris transfer comfortable and hassle-free."
    }
  },{
    "@type": "Question",
    "name": "I need help carrying my luggage. Can I ask for further assistance from the chauffeur?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The main perks of hiring a private transfer are that after arriving at the pickup point, you don't have to worry about carrying your luggage; your chauffeur will bring it and take you to your drop-off location. The chauffeur will carry your luggage from the Arrival Hall to the transfer vehicle (car) and from the car to the hotel entrance upon arrival. If you are departing, then the chauffeur will help you with the luggage from the vehicle to the Departure Hall entrance."
    }
  },{
    "@type": "Question",
    "name": "What will be the minimum time, distance, and fare from CDG Airport to Disney?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Are you travelling from CDG Airport to Disneyland? No worries, Paris Eagle CAB’s private CDG Airport to Disneyland taxi is here for you. The distance between Charles de Gaulle (CDG) Airport and Disneyland Paris is approximately 40-45 km, depending on the terminal and the path. The shortest distance covered in the light traffic by private transfer is usually 30 - 35 mins. The price of a CDG Airport to Disney taxi is EUR65 - EUR90, for 1 to 8 passengers; accordingly, the prices may vary depending on the type of vehicle, the number of people, the demand, and during the peak seasons. A taxi CDG Airport to Disney is a fast, convenient and affordable choice for families and travellers who are going directly from Parisian airport to Disney hotels or Disneyland park."
    }
  },{
    "@type": "Question",
    "name": "What will be the minimum time, distance, and fare from Orly Airport to Disney?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Are you travelling from Orly Airport to Disneyland? No worries, Paris Eagle CAB’s premium Orly Airport to Disneyland taxi is here for you. The distance between Orly Airport and Disneyland Paris is approximately 45 - 50 km, depending on the terminal and the path. The shortest distance covered in the light traffic by private ORY transfer is usually 40 - 45 mins. The price of an Orly Airport to Disney taxi is EUR 75 - EUR 100, for 1 to 8 passengers; the prices may vary depending on the type of vehicle, the number of people, the demand, and during the peak seasons. A taxi Orly Airport to Disney is an affordable choice for families and travellers who are going directly from Paris airport to hotels in Disney or Disneyland parks."
    }
  },{
    "@type": "Question",
    "name": "What will be the minimum time, distance, and fare from Beauvais Airport to Disney?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Are you travelling from Beauvais Airport to Disneyland? No worries, Paris Eagle CAB’s VIP Beauvais Airport to Disney taxi is here for you. The distance between Beauvais Airport and Disneyland Paris is approximately 120 - 125 km, depending on the terminal and the path. The shortest distance covered in the light traffic by private transfer is usually 2 - 2.5 hrs. The price of a Paris Beauvais Airport to Disney taxi is EUR 145 - EUR 175, for 1 to 8 passengers; the prices may vary depending on the type of vehicle, the number of people, the demand, and during the peak seasons. A taxi from Paris Beauvais airport to Disney is the most convenient travel option for long-distance travel."
    }
  },{
    "@type": "Question",
    "name": "How do I know that my reservation has been CONFIRMED?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "When you are booking from Paris Eagle Cab’s website, you have to fill in all your details and confirm your booking after choosing the payment method. You will receive an automated email with all of your details and another confirmation email from our staff."
    }
  },{
    "@type": "Question",
    "name": "I travel with children. Do you provide child seats for your Paris Disney Transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, Paris Eagle Cab provides child seats for your Paris Disney Transfer. We offer child seats for free; you just have to inform us in advance and tell us your child’s age. We will have the correct seat ready, i.e., baby/infant, toddler seat or even booster seat. This will make sure that your children can travel easily and comfortably during the journey at no extra expense."
    }
  },{
    "@type": "Question",
    "name": "Do you accept credit card payments for Paris Disneyland taxi bookings?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "After entering your details in the booking form, you will find the payment method option on the next step. If you have decided to pay via pay on delivery for your transfer, you can pay by cash to your driver. You can also pay by credit card. All you need to do is hand your reservation confirmation to the driver before the transfer takes place."
    }
  },{
    "@type": "Question",
    "name": "When will my driver arrive to pick me up for my return transfer from Disneyland Paris?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The pickup time for your return Paris Disneyland taxi will be according to your filled-in information, so that you get to the airport or to your next destination easily and on time. After making a Paris Disneyland taxi booking, you will get a confirmation message or email about the specific time, place of pickup and the contact details of the chauffeur. In this manner, you will never be caught up in waiting to know when you will get picked up and always have a smooth and stress-free ride back."
    }
  },{
    "@type": "Question",
    "name": "When will I receive the chauffeur’s contact details?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Approximately an hour before your scheduled pickup, you will receive the chauffeur's contact information, including their name and phone number. Normally, SMS and email are used to convey contact details."
    }
  },{
    "@type": "Question",
    "name": "Am I allowed to make stops during a ride to Disneyland Paris?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, you are allowed to make stops during a ride to Disneyland Paris, but you have to inform us in advance. Short breaks, like a quick bathroom break, are acceptable. When the distance covered is longer and extra stops are made, a little supplementary fee can be charged depending on the distance. To prevent delays and to guarantee a good schedule, it is good to state all of the stops that you have planned when making your booking for Disneyland Paris taxi."
    }
  },{
    "@type": "Question",
    "name": "Do your chauffeurs speak English fluently?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, all of our Paris Eagle Cabs’ chauffeurs speak English fluently."
    }
  },{
    "@type": "Question",
    "name": "How can I travel from Charles de Gaulle Airport to the center of Paris?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "You can get from CDG airport to the center of Paris by CDG airport chauffeur hire. A taxi ride from CDG airport to center of Paris is approximately 25 - 30 km and may take 35 - 50 minutes, depending on the traffic. The CDG airport to the center of Paris fares normally begin around 70 - 100 EUR, with the actual cost being determined by the type of vehicle and the number of passengers. By hiring a CDG airport transfer with Paris Eagle Cab, you get a convenient, direct, and stress-free experience for the CDG to center of Paris trip. It is the simplest option when one needs to use luggage, children, or after a lengthy flight."
    }
  },{
    "@type": "Question",
    "name": "What is Paris Eagle Cab’s cancellation policy, and how do I cancel a booking?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Cancellations can be made up to 24 hours before the scheduled arrival time and will be free of charge."
    }
  },{
    "@type": "Question",
    "name": "Which services come complimentary with my Disneyland Paris transfers?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "There are many free amenities in our Disneyland Paris transfers. You will have free flight tracking, and your chauffeur will change the pickup time in case your flight is delayed or early. You will get a meet-and-greet service at the airport as well as luggage help. There are no additional charges for child seats. The final prices include taxes, so this makes Paris Eagle Cab’s prices fair and transparent."
    }
  },{
    "@type": "Question",
    "name": "Are your vehicles wheelchair accessible?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Our vehicles do not have ramps, lifts, or any modified interiors — so in that sense, no, they are not wheelchair accessible. But we do not turn wheelchair users away. Not at all. When your chauffeur arrives, he will help you get into the car himself. Once you are seated, he will fold the wheelchair and put it in the trunk. No fuss, no asking you to manage it on your own. And when you reach your destination, he does the same in reverse — gets the wheelchair out, sets it up, and helps you out of the vehicle. Both at pickup and drop-off, your chauffeur handles everything. If you have anything specific you would like us to know before your ride — whether it is about your wheelchair, your mobility, or anything else — just reach out before booking. We would rather know ahead of time so everything goes smoothly on the day."
    }
  },{
    "@type": "Question",
    "name": "Is it possible to book a same-day Paris Disney transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, same-day bookings are accepted for the Paris Disney transfer. If you need a transfer on the same day, the best approach is to call directly on +33 698842828. We will look to see if a driver is available for the required time. During peak periods - school holidays, summer weekends, major events in Paris - availability fills up faster, so booking in advance whenever possible is always the safer option. For planned trips, booking at least 24 to 48 hours ahead guarantees the vehicle and time slot needed."
    }
  },{
    "@type": "Question",
    "name": "How do I book my Paris to Disneyland transfer?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Go to pariseaglecab.com, enter the pickup address — whether that is a Paris hotel, an airport arrivals hall, Gare du Nord, or another location — select the destination, number of passengers, travel date, and time. The fixed price appears immediately. Fill in passenger details, add any requirements such as child seats in the notes, and complete the booking. A confirmation email arrives straight away with the full booking details. No deposit is required for most bookings — payment is made to the driver on the day in cash or by card, or online at the time of booking if preferred."
    }
  },{
    "@type": "Question",
    "name": "What airports do you cover in your Disneyland transfer service?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Paris Eagle Cab covers all three Paris airports: Charles de Gaulle Airport (CDG) — the closest airport to Disneyland Paris at around 45 kilometres. Transfer time approximately 45 minutes. Prices from €65 for up to three passengers. Orly Airport (ORY) — around 50 kilometres from Disneyland. Transfer time is approximately 45 to 60 minutes, depending on traffic. Prices from €80. Beauvais Airport (BVA) — the furthest of the three, around 88 kilometres from the park. Transfer time approximately 1.5 to 2 hours. Prices from €140. All three airports are covered seven days a week, 24 hours a day. Child seats are free on all routes, just request them at the time of booking."
    }
  },{
    "@type": "Question",
    "name": "Are your drivers professional, licensed and background-checked?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes. Every driver working with Paris Eagle Cab is well-trained and holds a professional licence issued by the French Ministry of Transport. All drivers are background-checked, professionally trained, and English-speaking. The vehicles are licensed, regularly maintained, and insured for private passenger transport. When a Paris Eagle Cab driver arrives at the pickup point, passengers can ask to see the driver's licence at any time. Safety and reliability are not optional extras - they are the baseline for every transfer."
    }
  },{
    "@type": "Question",
    "name": "Do you provide Disney hotel transfer service for passengers?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Absolutely. Paris Eagle Cab drops passengers directly at the entrance of whichever Disneyland Paris hotel they are staying at - whether that is the Disneyland Hotel above the park entrance, Disney's Hotel New York Art of Marvel, Newport Bay Club, Sequoia Lodge, Santa Fe, Cheyenne, or any of the partner hotels in the Val de France area. Just enter the specific hotel name as the destination when booking online, and the driver will take you and your family/group there."
    }
  }]
}
</script>

<?php $this->push('scriptsbottom') ?>
    <script src="<?php echo $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" fetchpriority="high"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js"></script> 
    <script src="<?php echo $GLOBALS['jsurl']; ?>intlTelInput.js"></script>    
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js"></script>
<?php $this->end() ?>