<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout') ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" type="text/css" />

<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet"  type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet"  type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet"  type="text/css"/>

<!-- <link rel="stylesheet" href="css/intlTelInput.css" > -->

<link href="<?php echo $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" as="preload" type="text/css" />

<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet"  type="text/css" />

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<!-- Taxi Booking -->
<section class="loginwrap text-center" id="content">
  <div class="container" id="page">
    <div class="row justify-content-center">

	        <section class="thankfull-form" style="padding-top: 57px;">

	             <h3 style="text-align: center;"> Thank you for your booking! <br><br>All your booking details have been sent to your registered email address. </h3><br>
	             <p style="text-align: center;">If you have any questions or concerns, feel free to contact our support team. <br>
	             <p style="text-align: center;"> Please hold on as we redirect you to our homepage. <br><br>If you are not redirected within a few seconds, click the link below!. </p><br><br>

	                <div class="submit-form" style="text-align: center;">

	                    <a href="<?php echo $GLOBALS['weburl']; ?>" class="blue-button">Go To Home Page</a><br><br>

					</div>

			</section>

		</div>

	</div>
</section>
<?php $this->insert('partials/footer') ?>   

<?php $this->push('scriptsbottom') ?>

    <script src="<?php echo $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script" ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 
    <script src="<?php echo $GLOBALS['jsurl']; ?>intlTelInput.js" as="script" ></script>    
    <script src="<?php echo $GLOBALS['jsurl']; ?>moment.min.js" as="script" ></script>    
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<script type="text/javascript">
		<?php 
			// if(isset($_GET['booking']) && !empty($_GET['booking'])){
			// 	$booking=base64_decode($_GET['booking']);			
			// 	$url=($GLOBALS['loginAllow'])?rtrim($GLOBALS['weburl'],'/').$GLOBALS['defaultLinks']['ridedetail'].'?id='.$booking:'';				
				
		?>

			// function redirecturl(url=''){
			// 	window.location.href = (url!='')?url:$GLOBALS['weburl'] ;
			// }
			// 	setTimeout(() => redirecturl('<?php echo $url; ?>'), 5000);

		<?php

			// }else{
				
		?>

				// window.setTimeout(function() {
				// 	setTimeout(() => redirecturl(), 5000);
				// }, 5000);

		<?php

			// }

		 ?>

	</script>
<?php $this->end() ?>


