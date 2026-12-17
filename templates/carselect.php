<?php

global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]);
// print_r($_SESSION);die;
?>

<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="<?= $GLOBALS['weburl'] ?>images/favicon.png" />
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" type="text/css" />
<?php
 	$this->end();
 	$this->insert('partials/header');
?>


<?php

    $newprm     = $_SESSION[$_SESSION['type_reservation']];
    $d = str_replace('/','-',$newprm['date']);                          
    $hours= $newprm['hours'];
    $mins= $newprm['mins'];
    $times = $hours .':'.$mins;
    $pickupdatentime = date('M d, Y' , strtotime($d)).'&nbsp; | &nbsp;'.date('h:iA' , strtotime($times)).'&nbsp;'.'('.$times.')';   

    $pickup = $newprm['pickup'];
    $duration = '';
    $distancekm = '';
    $destination='';
    $oneway=true;
    $maxkm=0;
    if($_SESSION['type_reservation']=='one_way'){               
        // $destination = substr($newprm['destination'], 0, 100);
        $destination = $newprm['destination'];
        $distancekm =   preg_replace("/[^0-9\.]/", '', str_replace(',', '.', $newprm['total_distance_km'])). ' miles'; 
        $duration = $newprm['total_duration_new'];
        $complete_string=$pickup.' -> '.$destination.' | '.$duration.' – '.$distancekm.' | '. $pickupdatentime; 
    }else{
    	$oneway = false;
    	$duration = $newprm['deadline'];
        $maxkm= $duration*20;
        $complete_string=$pickup.' | '. $pickupdatentime.' | Duration: '.$duration. ' hours (incl. '.$maxkm. $GLOBALS['distance_unit'].')'; 
    }
    $bookingData = ['maxkm'=>$maxkm,'duration'=>$duration,'distance'=>$distancekm,'destination'=>$destination,'pickup'=>$pickup,'pickupdatentime'=>$pickupdatentime];
    $_SESSION['bookingData'] = $bookingData;

    
?>
<!-- Inner Banner  -->
<section class="inner__banner clearfix" style="background: url(<?= $GLOBALS['imageurl']; ?>book-ride-bg.png) center top no-repeat; background-size: cover;">
	<div class="container">
		<h1>Book your Ride</h1>
		<ul>
			<li><img src="<?= $GLOBALS['imageurl']; ?>free_cancellation.svg" alt="Free cancellation"/>
				<h4>Free cancellation</h4>
				<p>up to 24 hours before pickup</p>
			</li>
			<li><img src="<?= $GLOBALS['imageurl']; ?>flight_tracking.svg" alt="Driver will monitor your flight"/>
				<h4>Flight tracking</h4>
				<p>Driver will monitor your flight</p>
			</li>
			<li><img src="<?= $GLOBALS['imageurl']; ?>professional_drivers.svg" alt="Maximum comfort and safety"/>
				<h4>Licensed Chauffeurs</h4>
				<p>Maximum comfort and safety</p>
			</li>
			<li><img src="<?= $GLOBALS['imageurl']; ?>customer_service.svg" alt="Dedicated customer service"/>
				<h4>24/7 Support</h4>
				<p>Dedicated customer service</p>
			</li>
		</ul>
		
	</div>
</section> 


<!-- VEHICLE  -->
<section class="book__ride clearfix">
	<div class="container">
		   <?php 
	        	$this->insert('partials/bookingheader',['layout'=>$this]);
	        ?>
	        <div class="row">
	        	<div class="col-lg-9 col-md-8 col-12">
			        <?php
			        	foreach($cars as $key=>$car){
			        ?>
			        <div class="vehiclelist clearfix">
						<div class="row">
							<div class="col-lg-7 col-md-7 col-12">
								<div class="vehicle__show">
									<h2><?php echo $car['title_class'] ?></h2>
									<img src="<?= $GLOBALS['carurl'].$car['image'] ?>" class="img-fluid" alt=""/>
									<div class="vechicle__data clearfix">
										<ul class="clearfix">
											<li><img src="<?= $GLOBALS['weburl'] ?>images/meet-icon.svg" alt=""/> Meet &amp; Greet included</li>
											<li><img src="<?= $GLOBALS['weburl'] ?>images/cancel-icon.svg" alt=""/> Free cancellation upto 24 hours</li>
											<li><img src="<?= $GLOBALS['weburl'] ?>images/time-icon.svg" alt=""/> Waiting time upto 1 hour</li>
											<li><img src="<?= $GLOBALS['weburl'] ?>images/safe-icon.svg" alt=""/> Safe and secure travel</li>
										</ul>
								    </div>
								</div>
							</div>
							 
							<div class="col-lg-5 col-md-5 col-12">
								<div class="price__show clearfix">
									<p><?php echo $car['title'] ?></p>
									<ul class="clearfix">
									  <li><img src="<?= $GLOBALS['weburl'] ?>images/friend.svg" alt=""/> Passengers - <?php echo  $car['capacity'] ?></li>
									  <li><img src="<?= $GLOBALS['weburl'] ?>images/luggage.svg" alt=""/>Luggage - <?php echo  $car['luggage'] ?></li>
								  </ul>
									<div class="price__tag"><?=  price_format($car['price']).' '.$_SESSION['currency']; ?></div>
									<h4> All prices include VAT & fees.</h4>
									<button type="submit" class="btn btn-primary" data-id='<?= $car["id"]; ?>' onclick="select_car(<?= $car["id"]; ?>)" ><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU73'] ?></button>
								</div>
							</div>
						</div>
					</div>
			        <? } ?>  
				</div>
				<div class="col-lg-3 col-md-4 col-12">
		    		<?php $this->insert('partials/bookingright',['bookingdata'=>$_SESSION['bookingData']]); ?>
		    	</div>
    		</div>
	</div>
	<?php /* $this->insert('partials/bookingbottom'); */ ?>
</section>
<?php 
	$this->insert('partials/whytrip');
	$this->insert('partials/contact',['layout'=>$this]); 
	$this->insert('partials/footer');    
 	$this->push('scriptsbottom');
 ?>
    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>
    <script>
		function select_car( id ) {
			var fd = new FormData;
            	fd.append( 'task' , 'select_car');
            	fd.append( 'id' , id );
            	loader();
            	ajaxSend( fd , function (callback) {
	            	try{
	            		var data = JSON.parse( callback );
                        // show( data['text'] );        

                        if (data['type'] === 'ok') {                            
                             window.location.href = data['link'];                            
	                    } else {
	                    	loader_destroy();
	                    }
	             	} catch (e) {
	             		console.log( e );
	             	};
	        	}, true );
		}
	</script>
<?php $this->end() ?>