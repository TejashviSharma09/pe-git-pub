<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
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
    <img src="<?= $GLOBALS['imageurl']; ?>common/fleet-banner.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white">Our Fleet</h1>
        </div>
    </div>
</section>
<!-- content wrapper start -->
<section class="py-5">
    <div class="container">
        <p class="mb-4">Take the stress out of your airport journey with Paris Eagle Cab private limousine services at affordable rates. Book us and get a private transfer waiting for you at the location to get you to the desired destination on-time. Choose from our wide variety of latest luxury fleets that can be tailored according to your needs. Our Paris Eagle Cab Limousine service can be hired on hourly-basis or one-way transfer to get around the city with a locally-knowledgeable driver.</p>
        <div class="row g-4 gx-lg-5">
            <?php 
                foreach($cars as $key=>$car){
            ?>
            <div class="col-lg-4 col-md-4 col-12 mb-4">
                <div class="fleetView clearfix"> 
                            <div class="car-box">
                                <img src="<?= $GLOBALS['carurl'].$car['image']; ?>" alt="car thumbnail" width="457" height="240" />
                            </div> 
                            <div class="">
                                <p class="small"><?php echo $car['title'] ?></p> 
                                <h3 class="m-0 text-center"><?php echo $car['title_class'] ?></h3>
                                <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <svg class="size-32" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><circle cx="18.09" cy="18" r="17.5" fill="#EAE4E4"/><path opacity=".6" d="M23.6 19.87q-.64.61-1.53.86a7 7 0 0 1 1.06 2.92q.04.3-.1.6h3q.15 0 .26-.13.1-.12.08-.25a5.4 5.4 0 0 0-2.76-4m-3.46-1.17a7 7 0 0 1 1.53 1.47 2.94 2.94 0 0 0 2.43-2.9 2.96 2.96 0 0 0-3.93-2.78 4.3 4.3 0 0 1-.7 3.78q.34.2.67.42" fill="#6A6A6A"/><path d="M15.73 24.24h6.28q.24 0 .39-.17.12-.16.1-.34a6.6 6.6 0 0 0-3.18-4.83l-.27-.14a4 4 0 0 1-.79.61l-.13.08-.04.02a4.3 4.3 0 0 1-5.13-.72 6.6 6.6 0 0 0-3.45 4.98q-.02.19.1.34.16.16.39.17z" fill="#6A6A6A"/><path d="M13.33 18.23A3.8 3.8 0 0 0 16 19.38a3.7 3.7 0 0 0 2.44-.92h.01a4 4 0 0 0 .45-.48 3.7 3.7 0 0 0 .5-3.83 3.71 3.71 0 1 0-6.07 4.08" fill="#6A6A6A"/></svg>
                                        <div class="col text-dark">Passengers -<?php echo $car['capacity'] ?></div>                                     
                                    </div>
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <svg class="size-32" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><circle cx="18.09" cy="18" r="17.5" fill="#EAE4E4"/><path d="M20.4 11.57q.02-.23.24-.25h1.43c.13 0 .24.11.24.25v1.46h.82v-1.46c0-.6-.48-1.07-1.06-1.07h-1.43c-.58 0-1.06.48-1.06 1.07v1.46h.82z" fill="#6A6A6A"/><path d="M16.58 23.68q-.27-.42-.28-.96v-6.15h-3.75a.96.96 0 0 0-.96.96v5.2c0 .47.36.87.82.94v.42a.41.41 0 0 0 .82 0v-.41zm-3.35-5.6a.41.41 0 1 1 .82 0v4.1a.41.41 0 0 1-.82 0zm2.19-2.98c0-.13.11-.24.25-.24h.63v-.05q0-.42.17-.77h-.8c-.6 0-1.07.48-1.07 1.07v.64h.82z" fill="#A5A5A5"/><path d="M24.64 13.85h-6.57a.96.96 0 0 0-.95.96v7.91c0 .48.35.88.82.95v.42a.41.41 0 1 0 .82 0v-.41h5.2v.41a.41.41 0 0 0 .81 0v-.42a.96.96 0 0 0 .82-.95v-7.91a.96.96 0 0 0-.95-.96m-5.06 8.33a.41.41 0 1 1-.82 0v-6.82a.41.41 0 1 1 .82 0zm3.96.4a.4.4 0 0 1-.4-.4v-6.82a.41.41 0 1 1 .81 0v6.82a.4.4 0 0 1-.4.4" fill="#6A6A6A"/></svg>
                                        <div class="col text-dark">Luggage - <?php echo $car['luggage'] ?></div>                                     
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
                    
           
            <?php } ?>
        </div>
    </div>
</section>

        <section class="yourTrip clearfix">
    <div class="container">
        <h2>Make Your Trip Your Way With Us</h2>
        
        <div class="row">
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl'] ?>icons/trip-01.svg" alt=""></center>
                <h3>Safety First</h3>
                <p>Both you and your shipments will travel with professional drivers. Always with the highest quality standards.</p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl'] ?>icons/trip-02.svg" alt=""></center>
                <h3>Prices With No Surprises</h3>
                <p>Both you and your shipments will travel with professional drivers. Always with the highest quality standards.</p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center><img src="<?= $GLOBALS['imageurl'] ?>icons/trip-03.svg" alt=""></center>
                <h3>Private Travel Solutions</h3>
                <p>Both you and your shipments will travel with professional drivers. Always with the highest quality standards.</p>
            </div>
        </div>
        
    </div>
</section>
        
<?php $this->insert('partials/booktoday',['layout'=>$this]) ?>

<?php $this->insert('partials/faq',['layout'=>$this]) ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>

