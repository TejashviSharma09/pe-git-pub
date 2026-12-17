<?php 
// print_r($_SESSION);die;
global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]) 
?>

<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<?php $this->end() ?>
<?php $this->push('scripthead') ?>
	<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
<?php $this->end() ?>


<?php $this->insert('partials/header') ?> 

<?php
	$completeDataBooking = $_SESSION['reservation'];
	if(isset($_SESSION['reservation'])){
		if(isset($completeDataBooking['halio_starting_address'])){
			$fullname =  $completeDataBooking['first_name'];				
		}else{
			$fullname = $completeDataBooking['name'];
		}
	}
	
	$totalamount= $completeDataBooking['halio_price'];
	$price=price_format($totalamount) + ((isset($completeDataBooking['nightCharge']) && !empty($completeDataBooking['nightCharge']))?$completeDataBooking['nightCharge']:0);	
	$currency=	$_SESSION['currency'];

	$cardCharge = cardCharge($price,3);
	$after_card_total_fare = $price + $cardCharge;
?>


<section class="py-5 bg-dark position-relative">
    <img src="<?= $GLOBALS['imageurl']; ?>common/pariseaglecab-small-banne4.jpg" alt="Book Your Ride" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white">Book Your Ride</h1>
        </div>
    </div>
</section>

<!-- VEHICLE  -->
<section class="p-5 book__ride clearfix">
	<div class="container">
		<div class="row">
			<div class="col-lg-7 col-md-8 col-12">
		        <div class="vehiclelist clearfix">
			        <div class="row">
			        	<div class="col-lg-12 col-md-12 col-12">
			        		<h2>Payment</h2>              
							<div class="paymentTotal" id="paymentTotal">
								Total Price: <span id="PaymentSpan"><?php echo $price.' '.$currency; ?></span>
							</div>              
				            <div class="accordion" id="accordionExample">
						        <div class="card">        	
						            <div class="card-header" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true">     
						                <span class="title">Payment Type </span>
						                <span class="float-right"><img src="<?= $GLOBALS['weburl']; ?>images/card.png" alt=""/></span>
						            </div>
						            <div id="collapseOne" class="collapse show" >
						            	<div class="card-body">
						            		<div class="row usercheck mb-4 radio-form">
												<div class="col-lg-6 col-md-6 col-12 mb-3">
													<div class="custom-control custom-radio" >
														<input type="radio" name="payment" data-value="driver" value="driver" class="custom-control-input" checked="checked"  />
														<label class="custom-control-label" for="percent" > Pay Cash with Driver</label>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-12 mb-3">
													<div class="custom-control custom-radio" >
														<input type="radio" name="payment" data-value="onlinedriver" value="onlinedriver" class="custom-control-input"  />
														<label class="custom-control-label" for="percent"> Pay Credit Card with Driver</label>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-12 mb-3">
													<div class="custom-control custom-radio" >
														<input type="radio" name="payment" data-value="online" value="online" class="custom-control-input"  />
														<label class="custom-control-label" for="percent"> Payment Online With Credit Card</label>
													</div>
												</div>
											</div>
											
											<div class="col-lg-12 col-md-12 col-12 mb-4">
<p style="font-size: 13px; opacity: 0.6; font-style: italic;">Note: A 3% additional fee will be applied to payments made via credit card.</p><br>
			          	<div class="custom-control custom-checkbox">

					        <input type="checkbox" class="custom-control-input" id="customCheck1" name="example2" value="Y">

					        <label class="custom-control-label" for="customCheck1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU177']?> <a target="_blank" href="https://www.pariseaglecab.com/terms-conditions/"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU180']?></a></label>

				      	</div>

			      	</div>


						            		<div class="row">
						                    	<div class="col-lg-6 col-md-6 col-12">
						                            <button type="button" id="checkout-button" class="btn btn-primary w-50"><span >Book Your Ride</span></button>	
						                            
						                        </div>
						                    </div>				                    
						                </div>			            	
						            </div>
						        </div>
				            </div>
			        	</div>   
			        </div>
			    </div>
			</div>

			<div class="col-lg-5 col-md-4 col-12">
	    		<? $this->insert('partials/bookingright',['layout'=>$this,'bookingdata'=>$_SESSION['reservation']]); ?>
	    	</div>

    	</div>
	</div>
</section>
    
    
	
<?php $this->insert('partials/footer') ?>    
<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>

    <script type="text/javascript">		   

	    var stripe = Stripe("<?=$GLOBALS['stripepublic'];?>");
	    var url ="<?= $GLOBALS['weburl'].'stripe/StripeRequest.php';?>";
	    var checkedValue = $("input[name='payment']:checked").val();
	    console.log(checkedValue);
	    if(checkedValue == 'online' || checkedValue == 'onlinedriver'){
	    	var totalfairValue = '<?= $after_card_total_fare.' '.$currency ?>';
	    	$("#PaymentSpan").html(totalfairValue);
	    }
	    // Handle any errors returned from Checkout
		var handleResult = function(result) {
			loader_destroy();
			if (result.error) {
			    alert(result.message);
			}		  
		};

		$("input[name='payment']").change(function(){
			if(this.value == 'online' || this.value == 'onlinedriver'){
				let totalfair = '<?= $after_card_total_fare.' '.$currency ?>';
				$("#PaymentSpan").html(totalfair);
			}else{
				let totalfair = '<?= $price.' '.$currency ?>';
				$("#PaymentSpan").html(totalfair);

			}
			
		})

	    $("#checkout-button").on('click',function(){
	    	let checked = $("input[name='payment']:checked").val();
	    	if(!$("#customCheck1").is(':checked')){
	    		alert("please check terms and Conditions.");
	    		return false;
	    	}
	    	// console.log(checked);return;
	    	loader();	    	
	    	fetch(url, {
		        method: "POST",
		        body: JSON.stringify({'paymenttype':checked})
	      	})
	        .then(function (response) {
	        	if (!response.ok) {
			      throw new Error('Network response was not ok');
			    }
			    return response.json();
	        })
	        .then(function (data){
	        	// console.log(data);
	        	// data = response.json();	
	        	// console.log(data);
	        	if(data['type'] === 'ok'){
	        		if(data.id){
        				return stripe.redirectToCheckout({
			        		sessionId: data.id
			      		});
	        		}else{
	        			window.location.href = data['link']; 
	        		}
	        	}else{
	        		handleResult(data);
	        	}
    			// if (data['type'] === 'ok' && session.id !='undefined') {
                //     return stripe.redirectToCheckout({
			    //     sessionId: session.id,
			    //   }); window.location.href = data['link'];                            
                // } else {
                // 	return data;
                // }
                // // 
                // // 	console.log(session);
	        	// if (session.id) {
			    //   return stripe.redirectToCheckout({
			    //     sessionId: session.id,
			    //   });
			    // } else {
			    //   handleResult(session);
			    // }	
	        })
	    });
	</script>
<?php $this->end() ?>


