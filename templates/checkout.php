<?php 
// echo "<pre>";	
// print_r($_SESSION);die;
global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout') ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet"async="async" as="preload"  type="text/css"/>
<link rel="stylesheet" type="text/css" href="<?php echo $GLOBALS['cssurl']; ?>form.css" rel="stylesheet preload" async="async" as="preload">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

 <!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?php echo $GLOBALS['imageurl']; ?>inner-bg.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white">Checkout</h1>
        </div>
    </div>
</section>

<?php

$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");
$countrylist = '';
foreach($country as $cu){
	$countrylist.= '<option value="'.$cu['name'].'>'.$cu['name'].'</option>';  
}

?>
<section class="py-5 book__ride clearfix">
	<div class="container">
		<div class="row">
			<div class="col-lg-7 col-md-8 col-12">
				<form id="bookingadditional" method="post">
				  	<h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PECRIDER']?></h2> 	  		 
				  	<div class="row">
				      	<div class="col-lg-6 col-md-6 col-12 mb-3">
				       		<label>Full Name<span class="star">*</span></label>
				          	<input class="form-control required" type="text" id="first_name" name="first_name" value="" required>
				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-3">
					       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL']?> <span class="star"> *</span></label>
					          <input class="form-control required" type="text" id="reg-email" name="email" value="" required>
					     </div>
				  	</div>
				  
				  	<div class="row">
				      	<div class="col-lg-6 col-md-6 col-12 mb-3">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PHONE']?></label>
				          	<input id="phone" class="form-control" name="phone" value="" type="tel">
				      	</div>				     
				  	</div>

				  	<h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PECABB2']?></h2>		
                    </br>
				  	<div class="row">
				  		<div class="col-lg-6 col-md-6 col-12 mb-3">
					    	<h3> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_BRAUCHEN_SIE_EIN_KINDERZATS']?> </h3>
							<div class="row childseat">
								<div class="col-lg-3 col-md-3 col-6">
									<input class="form-control" checked="checked" name="child_seat" id="item-1" type="radio" value="N" style="width: 30px; height: 30px; display: inline-block; vertical-align: -10px; margin-right: 5px; appearance: auto;">
									<label for="item-1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_NEIN']?></label>
								</div>
								<div class="col-lg-3 col-md-3 col-6">
									<input class="form-control" name="child_seat" id="item-2" type="radio" value="Y" style="width: 30px; height: 30px; display: inline-block; vertical-align: -10px; margin-right: 5px; appearance: auto;">
									<label for="item-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_JA']?></label>
								</div>
							</div>
					    </div>
					    
					</div>
					<div class="row">
					<div class="col-lg-3 col-md-3 col-6 mb-3 childnbosterseat" id="child_seat_div" style=" display:  none;">
			       			<label class="w-100">Baby Seat:</label>
			       			<select name="child_seat_count" id="child_seat_count" class="form-control">
								<option  selected value="0"></option>
								<?
								for($i=1;$i<=6;$i++){?>
									<option value="<?=$i?>"><?=$i?></option>
								<?}?>
							</select>			        	
			      		</div>
						<div class="col-lg-3 col-md-3 col-6 mb-3 childnbosterseat" id="boster_seat_div" style=" display:  none;">
			       			<label class="w-100">Boster Seat:</label>
			       			<select name="boster_seat" id="boster_seat" class="form-control">
								<option  selected value="0"></option>
								<?
								for($i=1;$i<=8;$i++){?>
									<option value="<?=$i?>"><?=$i?></option>
								<?}?>
							</select>			        	
			      		</div>
					</div>

					<div class="row">
						
						<div class="col-lg-6 col-md-6 col-12 mb-3">
				       	  <label>Pickup time between 10PM-6AM (10 Euro Night Charges Will be Added) </label>
				       	  <select name="night_charge" id="night_charge" class="form-control">
				       	  		<option selected value="N"> No</option>							
								<option value="Y">Yes</option>
				       	  </select>
				      	</div>
					    <div class="col-lg-6 col-md-6 col-12 mb-3">
				       	  <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FLUGNUMMER']?> </label>
				          <input class="form-control" type="text" id="run-number" name="run_number" >
				      	</div>	
				      	<div class="col-lg-6 col-md-6 col-12 mb-3">
				       	  <label>Originating Airport / Station</label>
				          <input class="form-control" type="text" id="station" name="station" >
				      	</div>	
				      			      	
			      		<div class="col-lg-6 col-md-6 col-12 mb-3">
			       			<div class="row">
								<div class="col-6 col-md-6 col-6">
								<label class="w-100">Small Bags:</label>
			       			<select name="bags_amount" id="bags_amount" class="form-control">
								<option selected value="0"></option>
								<?
								for($i=1;$i<=24;$i++){?>
									<option value="<?=$i?>"><?=$i?></option>
								<?}?>
							</select>	
								</div>
								<div class="col-6 col-md-6 col-6">
								<label class="w-100">Large Bags:</label>
			       			<select name="lbags_amount" id="lbags_amount" class="form-control">
								<option selected value="0"></option>
								<?
								for($i=1;$i<=24;$i++){?>
									<option value="<?=$i?>"><?=$i?></option>
								<?}?>
							</select>
								</div>
							</div>		        	
			      		</div>
			      		<div class="col-lg-12 col-md-12 col-12 mb-4">
				       		<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_KOMMENTAR']?></label>
				        	<textarea class="form-control message" id="comment" name="comment"  style="height: 100px;"></textarea>
				      	</div>	
			      		<div class="col-lg-12 col-md-12 col-12 mb-4">
				        	<button class="btn btn-primary text-center w-100" type="button" onclick="saveBookingData(event)">Submit</button>
				    	</div>	
				    			           
					</div>
				</form>	

				<table class="table" id="chargeSummary">
					<thead>
						<tr>
						<th class="product-name" style="background:#333;">Product</th>
						<th class="product-total" style="background:#333;">Subtotal</th>
						</tr>
					</thead>
					<tbody>
						<tr class="cart_item">
							<td class="product-name">
								Taxi Fare&nbsp;						 
								<strong class="product-quantity">×&nbsp;1</strong>
							</td>
							<td class="product-total">
								<span class="woocommerce-Price-amount amount" id="fcharge">
									<?= price_format($_SESSION['reservation']['halio_price']) ?>
								</span>
								<span><?= $_SESSION['currency'] ?> </span>

							</td>
						</tr>
					</tbody>
					<tfoot>
						<tr class="cart-subtotal">
							<th>Subtotal</th>
							<td>
								<span class="Price-amount amount" id="tcharge">
									<?= price_format($_SESSION['reservation']['halio_price']) ?>
								</span>
								<span>
									<?= $_SESSION['currency'] ?>
								</span>
								<?= ' (includes <span id="vcharge">'.vatCharge($_SESSION['reservation']['halio_price']). '</span> '. $_SESSION['currency'].' VAT) ' ?>
							</td>
						</tr>
						<tr class="order-total">
							<th>Total</th>
							<td>
								<strong>
									<span class="ftcharge" id="ftcharge">
										<?= price_format($_SESSION['reservation']['halio_price']) ?>
									</span>
									<span>
										<?= $_SESSION['currency'] ?>
									</span>
								</strong> 
							</td>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="col-lg-5 col-md-4 col-12">
	    		<? $this->insert('partials/bookingright',['layout'=>$this,'bookingdata'=>$_SESSION['reservation']]); ?>
				
	    	</div>
		</div>
	</div>
</section>
<!-- FORM SECTION -->
<section class="Contactinformation clearfix">
    <div class="container">
     <div class="row">       
		<div class="SelectVehicle clearfix">			
			  	
		</div>         
     </div>
    </div>
</section>


<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?php echo $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js" as="script"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script type="text/javascript">
	const phoneInputField = document.querySelector("#phone");
   	const phoneInput = window.intlTelInput(phoneInputField, {
   	initialCountry: "fr",
     utilsScript:
       "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
   });
</script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script> 	
<script type="text/javascript">
	$("input[name='child_seat']").on('change',function(argument) {
		if ($(this).is(':checked') && $(this).val() == 'Y') {
			// var value = $(this).val();
			$(".childnbosterseat").show();
			// $(".childnbosterseat select").addClass('required');

		}else{
			$(".childnbosterseat").hide();
			// $(".childnbosterseat select").removeClass('required');
			$(".childnbosterseat select").removeClass('is-invalid');
			// $(this).attr('checked','checked')
		}
	})

	$("#night_charge").on('change',function() {
        // if($(this).val() == 'Y'){
        	let data = new FormData();
        	data.append('task','nightCharge');
        	data.append('value',$(this).val());
			ajaxSend(data, function (callback) {
	         try {
	             let data = JSON.parse(callback);
	             if (data['type'] === 'ok'){
	             	if(data['ncharge'] > 0){
		             	$("#chargeSummary tbody").append('<tr class="cart_item" id="nightChargeItem"><td class="product-name">Pickup time between 10PM-6AM (Night Charges Will be Added) - 10 Euro </td><td class="product-total"><span class="night-charge" id="ncharge">'+ data["ncharge"] +'</span><span class="currency">'+ data["currency"] +'</span></td></tr>');
	             	}else{
	             		let nightChargediv = $("#nightChargeItem");
	             		if(nightChargediv.length>0){nightChargediv.remove();}

	             	}
	             	$('#tcharge').html(data['tcharge']);
		            $('#ftcharge').html(data['tcharge']);  
		            $('#vcharge').html(data['vcharge'])
	             }else{
	             	show( data['text'] );
	             }	                            
	         } catch (e) {
	         };	                         
	     	}, true );
        // }else{
        // 	if($("#ncharge").length > 0){

        // 	}
        // }
	})

	// $("#boster_seat").on("change",function(){
	// 	if($(this).val() > 0){

	// 	}
	// });

	function saveBookingData(e) {	
		e.preventDefault();				
        let error = false;
        let form = $('#bookingadditional');	         	 
        form.find('input.required:not([type=checkbox]), select.required').each(function () {
            if ($.trim($(this).val()) === '' || $(this).val() < 1)
                error = $(this).addClass('is-invalid');
            else
            	$(this).removeClass('is-invalid');
        });

        if ($.trim(form.find('#reg-email').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))
            error = form.find('#reg-email').addClass('is-invalid');
        else
        	form.find('#reg-email').removeClass('is-invalid');

        if ($.trim(form.find('#phone').val()) == '' || !phoneInput.isValidNumber())
            error = form.find('#phone').addClass('is-invalid');
        else
        	form.find('#phone').removeClass('is-invalid');
        

		if (!error) {
         	let fd = new FormData(form[0]);
         	fd.set('phone',phoneInput.getNumber());
         	fd.append('task', 'Bookingsignup');						
			$(this).prop('disabled',true);
			ajaxSend(fd, function (callback) {
             try {
                 let data = JSON.parse(callback);
                 show( data['text'] );
                 if (data['type'] === 'ok'){
                 	setTimeout(function () {
                         window.location.href = data['link']
                    }, 2500);
                 }else{

                 }	                            
             } catch (e) {
             };	                         
         	}, true );
     	}
    }
    
</script>

<?php $this->end() ?>

