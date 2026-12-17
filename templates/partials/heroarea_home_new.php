<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;


$layout->push('aftercsshead'); 
?>

<link rel="preload" href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css"></noscript>

<?php // $$$$$ ?>
<style>
	.fare-summary-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 16px;
		width: 100%;
		padding: 14px 16px;
		border: 1px solid #f1c0ba;
		border-radius: 12px;
		background: #fff8f7;
		box-shadow: 0 3px 12px rgba(233, 84, 64, .08);
	}
	.fare-summary-row .halio-price-container {
		display: flex;
		align-items: baseline;
		flex: 1 1 auto;
		gap: 6px;
		min-width: 0;
		color: #3c3c3b;
	}
	.fare-summary-label {
		font-size: 16px;
		font-weight: 600;
	}
	.fare-summary-amount {
		color: #e95440;
		font-size: 21px;
		font-weight: 800;
		white-space: nowrap;
	}
	.fare-recalculate-button {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex: 0 0 44px;
		width: 44px;
		height: 44px;
		padding: 0;
		border: 1px solid #e95440;
		border-radius: 50%;
		background: #e95440;
		color: #fff;
		cursor: pointer;
		box-shadow: 0 3px 8px rgba(233, 84, 64, .25);
		transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
	}
	.fare-recalculate-button:hover,
	.fare-recalculate-button:focus {
		background: #cf412f;
		color: #fff;
		transform: rotate(-20deg);
		box-shadow: 0 5px 12px rgba(233, 84, 64, .35);
	}
	.fare-recalculate-button svg {
		display: block;
		width: 21px;
		height: 21px;
	}
	.fare-recalculate-button.is-loading svg {
		animation: fare-refresh-spin .8s linear infinite;
	}
	.fare-recalculate-button:disabled {
		cursor: not-allowed;
		opacity: .65;
	}
	@keyframes fare-refresh-spin {
		to { transform: rotate(360deg); }
	}
	
	/* Pick-up date + HH : MM ------------------------------------------ */
	.halio-pickup-datetime {
		flex-wrap: nowrap;
		gap: 6px;
	}
	.halio-pickup-datetime .form-icon {
		flex: 0 0 auto;
	}
	.halio-pickup-datetime .col {
		min-width: 96px;          /* keeps the date readable, lets it shrink */
	}
	.halio-pickup-datetime .form-control,
	.halio-pickup-datetime .form-select {
		border-radius: 8px;       /* same radius on all three */
	}
	.halio-time-select {
		flex: 0 0 70px;
		width: 70px;
		min-width: 70px;
		/* !important: styles.css:116 ".formtabs .form-group .form-select" is more
		   specific and forces padding:0 on every select inside the form. */
		padding-left: .3rem !important;
		padding-right: .95rem !important;  /* smaller chevron gutter than BS's 2.25rem */
		color: #3c3c3b;
		font-variant-numeric: tabular-nums;
		text-align: center;
		text-align-last: center;  /* Firefox */
		background-position: right .3rem center;
		background-size: 10px 7px;
		cursor: pointer;
	}
	.halio-time-select:focus {
		border-color: #e95440 !important;
		box-shadow: 0 0 0 .15rem rgba(233, 84, 64, .18) !important;
	}
	.halio-time-select.is-placeholder {
		color: #a8a8a8;
	}
	.halio-time-separator {
		flex: 0 0 auto;
		font-size: 15px;
		font-weight: 700;
		line-height: 1;
		color: #c6c6c6;
		margin: 0 -2px;
		transform: translateY(-1px);
		user-select: none;
	}

	@media (max-width: 420px) {
		.fare-summary-row { gap: 10px; padding: 12px; }
		.fare-summary-label { font-size: 14px; }
		.fare-summary-amount { font-size: 18px; }

		.halio-pickup-datetime { gap: 4px; }
		.halio-pickup-datetime .col { min-width: 82px; }
		.halio-time-select {
			flex: 0 0 62px;
			width: 62px;
			min-width: 62px;
			padding-left: .2rem !important;
			padding-right: .8rem !important;
			background-size: 9px 6px;
		}
		.halio-time-separator { font-size: 14px; margin: 0 -3px; }
	}
</style>
<?php // $$$$$ ?>

<?php 

$layout->end();

$layout->push('afterscriptsbottom');
?>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script" defer></script> 
<?php 

$layout->end();

$packagequery = "SELECT active,id,title_".$CCpu->lang." as title   FROM ws_package where active='1'";
        
$packages = $Db->getall($packagequery); 
$class = (isset($inner) && $inner)?'form__wrapp detail__form d-flex flex-column gap-4 pt-3':'';
?>
<div id="map" class="d-hide" style="display:none;height: 0px;width: 0px;"></div>
<div class="formtabs clearfix bg-white p-4 rounded-4  <?= $class ?>" >
	<?php
		if ( isset($flash) && !empty($flash) ) {
	      ?><div class="alert alert-<?= $flash['type']; ?>" role="alert">
	      	<?=
	        	$flash['message'];
			?></div><?php
	    }
	?>
	<p class="text-center text-grey mb-0 pb-3">QUICK QUOTE - BOOK YOUR RIDE</p>
	<form action="" class="form__wrapp d-flex flex-column gap-4 pt-3" id="one-Way-Cont" method="POST"> 
		<input type="hidden" id="HalioDistance" name="halio_distance_in_meters"> 
		<input type="hidden" id="HalioPrettyDistance" name="halio_distance"> 
		<input type="hidden" id="HalioDuration" name="halio_duration_in_seconds"> 
		<input type="hidden" id="HalioPrettyDuration" name="halio_duration"> 
		<input type="hidden" id="HalioStartingLat" name="halio_starting_coords_lat"> 
		<input type="hidden" id="HalioStartingLong" name="halio_starting_coords_long"> 
		<input type="hidden" id="HalioDestinationLat" name="halio_destination_coords_lat"> 
		<input type="hidden" id="HalioDestinationLong" name="halio_destination_coords_long"> 
		<input type="hidden" id="HalioMapStartingCountry" value="France"> 
		<input type="hidden" id="HalioUnitSystem" value="kilometers"> 
		<input type="hidden" id="HalioPrice" name="halio_price"> 
		<input type="hidden" id="HalioMinuteBuffer" name="halio_minute_buffer" value="138">
		<input type="hidden" id="HalioAutocompleteRestriction" value="FR"> 
		<div class="">
			<div class="form-group d-flex align-items-center"> 
				<label>Starting address</label>
				<div class="d-flex align-items-center w-100">
					<div class="form-icon"> 
						<svg width="17" height="25" viewBox="0 0 17 25" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M8.34229 0.0942383C3.74238 0.0942383 0 3.83662 0 8.43652C0 14.2181 8.35049 24.0942 8.35049 24.0942C8.35049 24.0942 16.6846 13.9338 16.6846 8.43652C16.6846 3.83662 12.9423 0.0942383 8.34229 0.0942383ZM10.8593 10.8792C10.1653 11.573 9.25386 11.9201 8.34229 11.9201C7.43086 11.9201 6.51914 11.573 5.82539 10.8792C4.43745 9.49136 4.43745 7.23315 5.82539 5.84521C6.49746 5.17285 7.39146 4.80254 8.34229 4.80254C9.29312 4.80254 10.187 5.173 10.8593 5.84521C12.2473 7.23315 12.2473 9.49136 10.8593 10.8792Z" fill="#B3B3B3"/>
						</svg>
					</div>
					<div class="col px-0"> 
						<input id="HalioStartingAddress" name="halio_starting_address" type="text" class="pickup form-control" placeholder="Address, airport, hotel,..."  />        
					</div> 												
				</div>
			</div> 
		</div>
		<div class=""> 
			<div class="form-group d-flex align-items-center"> 
				<label>Destination Address</label>
				<div class="d-flex align-items-center w-100">
					<div class="form-icon"> 
						<svg width="17" height="25" viewBox="0 0 17 25" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M8.34229 0.0942383C3.74238 0.0942383 0 3.83662 0 8.43652C0 14.2181 8.35049 24.0942 8.35049 24.0942C8.35049 24.0942 16.6846 13.9338 16.6846 8.43652C16.6846 3.83662 12.9423 0.0942383 8.34229 0.0942383ZM10.8593 10.8792C10.1653 11.573 9.25386 11.9201 8.34229 11.9201C7.43086 11.9201 6.51914 11.573 5.82539 10.8792C4.43745 9.49136 4.43745 7.23315 5.82539 5.84521C6.49746 5.17285 7.39146 4.80254 8.34229 4.80254C9.29312 4.80254 10.187 5.173 10.8593 5.84521C12.2473 7.23315 12.2473 9.49136 10.8593 10.8792Z" fill="#B3B3B3"/>
						</svg>
					</div>
					<div class="col px-0"> 
						<input id="HalioDestinationAddress" name="halio_destination_address" type="text" placeholder="Address, airport, hotel,..." class="destionation form-control"/>
					</div> 												
				</div>
			</div>
		</div> 
		<div class="">
			<div class="row g-4">
				<div class="col-12">
					<div class="form-group d-flex align-items-center"> 
						<label>No. of Passengers</label>
						<div class="d-flex align-items-center w-100">
							<div class="form-icon"> 
								<svg width="17" height="21" viewBox="0 0 17 21" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M11.8165 8.84258V6.44447C11.8165 6.02662 11.7119 5.61541 11.5124 5.24827C11.3129 4.88114 11.0247 4.56974 10.6741 4.34242C10.5681 4.27117 10.4406 4.23885 10.3134 4.25097C10.1862 4.26308 10.0672 4.31888 9.97646 4.40888C9.38803 5.01462 8.68406 5.49615 7.90621 5.82497C7.12836 6.15379 6.29245 6.32321 5.44796 6.32321H4.88733V8.8429C4.88733 9.76176 5.25234 10.643 5.90208 11.2927C6.55181 11.9424 7.43304 12.3075 8.3519 12.3075C9.27076 12.3075 10.152 11.9424 10.8017 11.2927C11.4514 10.643 11.8165 9.76144 11.8165 8.84258Z" fill="#C6C6C6"/>
									<path d="M3.54877 8.52794H3.78499V6.32321H3.54877C3.25641 6.32321 2.97602 6.43935 2.76929 6.64609C2.56255 6.85282 2.44641 7.13321 2.44641 7.42557C2.44641 7.71794 2.56255 7.99833 2.76929 8.20506C2.97602 8.41179 3.25641 8.52794 3.54877 8.52794Z" fill="#C6C6C6"/>
									<path d="M12.9113 6.32321C12.9113 6.36384 12.9188 6.40353 12.9188 6.44447V8.52794H13.155C13.4474 8.52794 13.7278 8.41179 13.9345 8.20506C14.1413 7.99833 14.2574 7.71794 14.2574 7.42557C14.2574 7.13321 14.1413 6.85282 13.9345 6.64609C13.7278 6.43935 13.4474 6.32321 13.155 6.32321H12.9113Z" fill="#C6C6C6"/>
									<path d="M5.44793 5.22084C6.1447 5.21933 6.83416 5.07882 7.47595 4.80755C8.11774 4.53627 8.69895 4.13968 9.18557 3.641C9.33792 3.4836 9.52053 3.35865 9.72243 3.27367C9.92432 3.18869 10.1413 3.14544 10.3604 3.14651C10.6846 3.14657 11.0018 3.24054 11.2738 3.41706C11.9346 3.84547 12.4363 4.47927 12.7015 5.22084H13.155C13.2339 5.22095 13.3128 5.22536 13.3912 5.23407V4.43344C13.3912 3.51458 13.0262 2.63335 12.3765 1.98362C11.7268 1.33389 10.8455 0.968872 9.92667 0.968872H6.77707C5.85821 0.968872 4.97698 1.33389 4.32725 1.98362C3.67752 2.63335 3.3125 3.51458 3.3125 4.43344V5.23407C3.39094 5.22536 3.4698 5.22095 3.54872 5.22084H5.44793Z" fill="#C6C6C6"/>
									<path d="M6.7771 13.1241V13.2523C6.7771 13.67 6.94302 14.0706 7.23835 14.3659C7.53368 14.6612 7.93424 14.8271 8.3519 14.8271C8.76957 14.8271 9.17012 14.6612 9.46546 14.3659C9.76079 14.0706 9.92671 13.67 9.92671 13.2523V13.1241C8.91139 13.505 7.79242 13.505 6.7771 13.1241Z" fill="#C6C6C6"/>
									<path d="M15.1371 15.4728L11.9645 20.9689H15.596C15.6684 20.9689 15.7401 20.9547 15.807 20.927C15.8738 20.8993 15.9346 20.8587 15.9858 20.8075C16.037 20.7563 16.0776 20.6956 16.1053 20.6287C16.133 20.5618 16.1472 20.4901 16.1472 20.4177V18.2511C16.1502 17.2346 15.7923 16.25 15.1371 15.4728Z" fill="#C6C6C6"/>
									<path d="M11.014 13.5333C10.9425 14.1892 10.6313 14.7957 10.1401 15.2363C9.64895 15.6768 9.01237 15.9205 8.35255 15.9205C7.69272 15.9205 7.05614 15.6768 6.56495 15.2363C6.07377 14.7957 5.76259 14.1892 5.69113 13.5333L3.72924 14.0782C2.81833 14.3337 2.01565 14.8794 1.44307 15.6325C0.870485 16.3857 0.55926 17.305 0.556641 18.2511V20.4177C0.556599 20.4901 0.570828 20.5618 0.598513 20.6287C0.626197 20.6956 0.666795 20.7564 0.717986 20.8075C0.769176 20.8587 0.829954 20.8993 0.896845 20.927C0.963736 20.9547 1.03543 20.9689 1.10782 20.9689H8.14562L12.2401 13.8744L11.014 13.5333Z" fill="#C6C6C6"/>
									<path d="M14.4219 14.0347L13.8763 13.7197C13.8495 13.7042 13.8198 13.6941 13.7891 13.6901C13.7583 13.686 13.7271 13.6881 13.6971 13.6962C13.6672 13.7042 13.6391 13.7181 13.6145 13.737C13.5899 13.7559 13.5693 13.7795 13.5538 13.8063L9.4187 20.9689H10.6911L14.5085 14.3575C14.524 14.3306 14.5341 14.301 14.5381 14.2702C14.5422 14.2394 14.5401 14.2081 14.5321 14.1782C14.524 14.1482 14.5102 14.1201 14.4912 14.0955C14.4723 14.0708 14.4487 14.0502 14.4219 14.0347Z" fill="#C6C6C6"/>
								</svg> 						
							</div>
							<div class="col px-0"> 
							<label for="HalioVehicleType" class="form-label">No. of Passengers</label>
								<select name="halio_vehicle_id" id="HalioVehicleType" class="form-select px-2">
									<option value="Select" selected="selected" disabled>No. of Passengers</option>
									<?
									foreach($packages as $key=>$package){                                        
                                       echo '<option value="'.$package['id'].'"> '.$package['title'].' </option>';
									}
                                        ?>
                                       
								</select>
							</div> 												
						</div>
					</div>
				</div><!--.col-->
				<div class="col-12">
					<div class="form-group d-flex align-items-center"> 
						<label>Direction</label>
						<div class="d-flex align-items-center w-100">
							<div class="form-icon"> 
								<svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M14.1779 4.47632C14.2501 4.33183 14.2347 4.16157 14.1366 4.03773L11.4225 0.477359C11.3451 0.374161 11.2212 0.312256 11.0922 0.312256C10.9632 0.312256 10.8394 0.374161 10.7568 0.477359L8.0427 4.03773C7.94465 4.16157 7.93434 4.33702 8.0014 4.47632C8.07365 4.62081 8.2181 4.70852 8.37809 4.70852H9.07468V8.35663C10.8394 9.22866 12.2635 10.6786 13.1046 12.4588V4.70852H13.8012C13.9612 4.70852 14.1057 4.61562 14.1779 4.47632Z" fill="#C6C6C6"/>
									<path d="M17.8311 7.26785C17.7073 7.16981 17.5318 7.1595 17.3925 7.22656C17.2481 7.29881 17.1603 7.44326 17.1603 7.60325V8.29984H16.9591C15.9116 8.29984 14.89 8.50623 13.9457 8.89838V13.594C14.601 12.82 15.5762 12.3298 16.6598 12.3298H17.1603V13.0264C17.1603 13.1863 17.2532 13.3308 17.3925 13.4031C17.537 13.4753 17.7073 13.4598 17.8311 13.3618L21.3915 10.6476C21.4947 10.5702 21.5566 10.4464 21.5566 10.3174C21.5566 10.1832 21.4947 10.0645 21.3915 9.98199L17.8311 7.26785Z" fill="#C6C6C6"/>
									<path d="M0.792972 10.6425L4.35334 13.3566C4.47719 13.4547 4.65263 13.4701 4.79193 13.3979C4.93643 13.3257 5.02413 13.1812 5.02413 13.0212V12.3246H5.52466C7.48546 12.3246 9.07473 13.9191 9.07473 15.8747V19.8943C9.07473 20.1265 9.26048 20.3123 9.49267 20.3123H12.6867C12.9189 20.3123 13.1046 20.1265 13.1046 19.8943V16.1791C13.1046 11.8345 9.57007 8.29988 5.22537 8.29988H5.01898V7.60329C5.01898 7.44334 4.93127 7.29885 4.78678 7.22661C4.64229 7.15951 4.47203 7.16985 4.34819 7.2679L0.787784 9.982C0.684586 10.0594 0.622681 10.1832 0.622681 10.3174C0.627834 10.4464 0.684586 10.5651 0.792972 10.6425Z" fill="#C6C6C6"/>
								</svg> 																													
							</div>
							<div class="col px-0">
							    <label for="HalioDirection" class="visually-hidden">Select Trip Direction</label>
								<select name="type" id="HalioDirection" name="halio_direction" class="form-select">
									<option value="Select" selected="selected" disabled>Direction</option>
									<option value="one_way"> One Way </option>
									<option value="return"> Return</option>
								</select>
							</div> 												
						</div>
					</div>
				</div><!--.col-->
			</div><!--.row-->
		</div><!--.mb--> 
		<div class=""> 
			<div class="form-group d-flex align-items-center flex-wrap"> 
				<label>Date</label>
				<div class="d-flex align-items-center w-100 halio-pickup-datetime">
					<div class="form-icon pt-0"> 
						<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21" width="21" height="21"><path d="M7.57 11.9c0-.24-.2-.44-.46-.44H5.53c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.24-.2-.44-.45-.44H9.49c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.24-.2-.44-.45-.44h-1.58c-.26 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm-7.91 3.97c0-.25-.2-.46-.46-.46H5.53c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.25-.2-.46-.45-.46H9.49c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.25-.2-.46-.45-.46h-1.58c-.26 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46z" fill="#C6C6C6"/><path d="M18.32 3.1v2.42c0 1.1-.9 1.98-1.98 1.98h-1.25c-1.1 0-2-.88-2-1.98V3.1H7.46v2.43c0 1.1-.9 1.98-1.99 1.98H4.22c-1.1 0-1.98-.88-1.98-1.98V3.1A1.8 1.8 0 0 0 .5 4.9v14.17c0 1 .8 1.8 1.8 1.8h15.96c1 0 1.8-.81 1.8-1.8V4.9a1.8 1.8 0 0 0-1.74-1.79m-.58 15.09c0 .43-.35.77-.78.77H3.56a.8.8 0 0 1-.77-.77v-7.32c0-.43.34-.78.77-.78h13.4c.43 0 .78.35.78.78z" fill="#C6C6C6"/><path d="M4.22 6.2h1.23c.38 0 .68-.3.68-.68V1.55c0-.37-.3-.67-.68-.67H4.22c-.38 0-.68.3-.68.67v3.97c0 .38.3.68.68.68m10.85 0h1.24c.37 0 .67-.3.67-.68V1.55c0-.37-.3-.67-.67-.67h-1.24c-.37 0-.68.3-.68.67v3.97c0 .38.3.68.68.68" fill="#C6C6C6"/></svg>
					</div>
					<div class="col px-0"> 
						<input type="text" id="HalioPickupDate" placeholder="DD/MM/YYYY" class="date form-control" autocomplete="off"/>
					</div>
					<select id="HalioPickupHour" class="form-select halio-time-select is-placeholder" aria-label="Pick up hour">
						<option value="" selected="selected" disabled>HH</option>
						<?php for ( $pickupHour = 0; $pickupHour < 24; $pickupHour++ ) : ?>
							<option value="<?= sprintf('%02d', $pickupHour) ?>"><?= sprintf('%02d', $pickupHour) ?></option>
						<?php endfor; ?>
					</select>
					<span class="halio-time-separator">:</span>
					<select id="HalioPickupMinute" class="form-select halio-time-select is-placeholder" aria-label="Pick up minute">
						<option value="" selected="selected" disabled>MM</option>
					</select>
					<input type="hidden" id="HalioPickupTime" name="halio_pick_up_time" />
				</div>
			</div>
		</div>
		<div class="return-pick-up-time" style="display: none;"> 
			<div class="form-group d-flex align-items-center flex-wrap"> 
				<label>Return Date</label>
				<div class="d-flex align-items-center w-100 halio-pickup-datetime">
					<div class="form-icon pt-0"> 
						<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21" width="21" height="21"><path d="M7.57 11.9c0-.24-.2-.44-.46-.44H5.53c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.24-.2-.44-.45-.44H9.49c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.24-.2-.44-.45-.44h-1.58c-.26 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm-7.91 3.97c0-.25-.2-.46-.46-.46H5.53c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.25-.2-.46-.45-.46H9.49c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.25-.2-.46-.45-.46h-1.58c-.26 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46z" fill="#C6C6C6"/><path d="M18.32 3.1v2.42c0 1.1-.9 1.98-1.98 1.98h-1.25c-1.1 0-2-.88-2-1.98V3.1H7.46v2.43c0 1.1-.9 1.98-1.99 1.98H4.22c-1.1 0-1.98-.88-1.98-1.98V3.1A1.8 1.8 0 0 0 .5 4.9v14.17c0 1 .8 1.8 1.8 1.8h15.96c1 0 1.8-.81 1.8-1.8V4.9a1.8 1.8 0 0 0-1.74-1.79m-.58 15.09c0 .43-.35.77-.78.77H3.56a.8.8 0 0 1-.77-.77v-7.32c0-.43.34-.78.77-.78h13.4c.43 0 .78.35.78.78z" fill="#C6C6C6"/><path d="M4.22 6.2h1.23c.38 0 .68-.3.68-.68V1.55c0-.37-.3-.67-.68-.67H4.22c-.38 0-.68.3-.68.67v3.97c0 .38.3.68.68.68m10.85 0h1.24c.37 0 .67-.3.67-.68V1.55c0-.37-.3-.67-.67-.67h-1.24c-.37 0-.68.3-.68.67v3.97c0 .38.3.68.68.68" fill="#C6C6C6"/></svg>
					</div>
					<div class="col px-0">
						<input type="text" id="HalioReturnPickupDate" placeholder="DD/MM/YYYY" class="date form-control" autocomplete="off"/>
					</div>
					<select id="HalioReturnPickupHour" class="form-select halio-time-select is-placeholder" aria-label="Return pick up hour">
						<option value="" selected="selected" disabled>HH</option>
						<?php for ( $returnHour = 0; $returnHour < 24; $returnHour++ ) : ?>
							<option value="<?= sprintf('%02d', $returnHour) ?>"><?= sprintf('%02d', $returnHour) ?></option>
						<?php endfor; ?>
					</select>
					<span class="halio-time-separator">:</span>
					<select id="HalioReturnPickupMinute" class="form-select halio-time-select is-placeholder" aria-label="Return pick up minute">
						<option value="" selected="selected" disabled>MM</option>
					</select>
					<input type="hidden" id="HalioReturnPickupTime" name="halio_return_pick_up_time" />
				</div>
			</div>
		</div>
		<div class="alert alert-warning halio-form-feedback" role="alert" style="display: none;"></div>
		<?php // $$$$$ ?>
			<a href="#" class="btn btn-success booking-button text-uppercase fs-5 fw-bold rounded-pill estimate-cost initial-estimate-button" data-disable-with="<i class='fa fa-refresh fa-spin'></i>" data-original-text="Your Travel Fare" data-estimating-text="Estimating...">Your Travel Fare</a>

			<div class="estimate-container" style="display: none;">
				<div class="fare-summary-row d-flex align-items-center justify-content-between w-100">
					<div class="halio-price-container">
						<span class="fare-summary-label">Your Travel Fare:</span>
						<span class="fare-summary-amount"><span class="currency"><?= $_SESSION['currency'] ?></span> <span class="price">0.00</span></span>
					</div>
					<button type="button" class="fare-recalculate-button" aria-label="Recalculate fare" title="Recalculate fare">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M20 6v5h-5"></path>
							<path d="M18.5 15a7 7 0 1 1-1.7-7.4L20 11"></path>
						</svg>
					</button>
				</div>
			</div>

			<div class="center halio-booking-button-container" style="display: none;"> 
				<input type="submit" value="I BOOK NOW !!" class="btn  btn-primary w-100">
			</div>
			<?php // $$$$$ ?>
	</form> 
</div><!--.formtabs-->

<?php
    $layout->push('afterscriptsbottom');
    	// echo $layout->fetch('partials/commonbookingjs');
    echo $layout->fetch('partials/commonbookingjs1');
    $layout->end(); 
?>