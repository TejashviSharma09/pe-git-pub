<?php

global $pageData,$CCpu,$Main,$db,$Db;

if(isset($bookingdata['halio_pick_up_date']) && !empty($bookingdata['halio_pick_up_date'])){
  $DateTime = DateTime::createFromFormat("d/m/Y H:i:s", $bookingdata['halio_pick_up_date'].' '.$bookingdata['halio_pick_up_time']);
  $pickup = date('Y-m-d H:i:s',$DateTime->getTimestamp());
  
}else{
  $DateTime = DateTime::createFromFormat("d/m/Y H:i:s", $bookingdata['halio_pick_up_time']);
  $pickup = date('Y-m-d H:i:s',$DateTime->getTimestamp());
}

?>

<div class="right_card clearfix">
<h3>Your transfer</h3>
<div class="pt-3">
    <div class="out2 position-relative"> Journey Information</div>
    <div class="ride__map" id="map" style="height: 400px;width: 100%;">
    	<div id="map"></div>
    	<!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d14231.830079685968!2d75.77203235!3d26.904843249999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1708948146434!5m2!1sen!2sin" width="100%" height="320" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
	</div>
	<div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Starting Address</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  (isset($bookingdata['halio_starting_address']))?$bookingdata['halio_starting_address']:(isset($bookingdata['halio_only_starting_address'])?$bookingdata['halio_only_starting_address']:''); ?></p>
      </div>
    </div>
    <?php if (isset($bookingdata['halio_starting_address'])){ ?>
    <div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Destination Address</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  $bookingdata['halio_destination_address']; ?></p>
      </div>
    </div>
    <?php } ?>
    <div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Pick Up</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  $pickup ?></p>
      </div>
    </div>
  <?php if (isset($bookingdata['halio_starting_address'])){ ?>
    <div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Direction</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  ($bookingdata['type'] == 'one_way')?"One Way":"Return"; ?></p>
      </div>
    </div>
  <? } ?>
    <?php
    if(isset($bookingdata['halio_return_pick_up_time']) && $bookingdata['halio_return_pick_up_time'] !=''){
    	?>
    	<div class="form-group" style="margin: 5px 0 5px 0;">
          <label class="col-sm-3 control-label">Return PickUp</label>
          <div class="col-sm-9" style="float:right;">
            <p class="static-form-control"><?=  $bookingdata['halio_return_pick_up_time']; ?></p>
          </div>
        </div>
    	<?php
    }
    ?>
    <?php if (isset($bookingdata['halio_starting_address'])){ ?>
    <div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Duration</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  $bookingdata['halio_duration']; ?></p>
      </div>
    </div>
    
    <div class="form-group" style="margin: 5px 0 5px 0;">
      <label class="col-sm-3 control-label">Distance</label>
      <div class="col-sm-9" style="float:right;">
        <p class="static-form-control"><?=  ($bookingdata['halio_distance']); ?></p>
      </div>
    </div>
    <? } ?>
</div>
</div>


<?php $layout->push('afterscriptsbottom');

      if(isset($bookingdata['halio_destination_coords_lat'])){

?>

<script type="text/javascript">
    let map;
    async function initMap() {
    	const origin =  new google.maps.LatLng( <?= $bookingdata['halio_starting_coords_lat'] ?> , <?= $bookingdata['halio_starting_coords_long'] ?> ) 
    	const { Map } = await google.maps.importLibrary("maps");
    	map = new Map(document.getElementById("map"), {
      	zoom: 20,
      	center: origin,
    	});
    	directionsDisplay = new google.maps.DirectionsRenderer();
    	const destination = new google.maps.LatLng( '<?= $bookingdata['halio_destination_coords_lat'] ?>' , '<?= $bookingdata['halio_destination_coords_long'] ?>' ) 
    	var directionsService = new google.maps.DirectionsService();
    	var request = {
    	    origin: origin,
    	    destination: destination ,
    	    travelMode: google.maps.DirectionsTravelMode.DRIVING ,
    	    provideRouteAlternatives:true
    	};
    	directionsService.route(request, function(response, status) {
    	    if (status == google.maps.DirectionsStatus.OK) {
    	        directionsDisplay.setDirections(response);
    	    }
    	});
    	directionsDisplay.setMap(map);
    }
</script>

<? }else{ ?>
  <script type="text/javascript">
    let map;
    async function initMap() {
      // const position = { lat: <?= $bookingdata['halio_starting_coords_lat'] ?>, lng: <?= $bookingdata['halio_starting_coords_long'] ?> };
      const origin =  new google.maps.LatLng( <?= $bookingdata['halio_starting_coords_lat'] ?> , <?= $bookingdata['halio_starting_coords_long'] ?> ) 
      const { Map } = await google.maps.importLibrary("maps");
      const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");
      map = new Map(document.getElementById("map"), {
        zoom: 20,
        center: origin,
        mapId: "abcd"
      });
      // The marker, positioned at Uluru
      const marker = new AdvancedMarkerElement({
        map: map,
        position: origin,
        title: "Uluru",
      });
    };
  </script>
<? } ?>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&callback=initMap&libraries=marker"></script>

<?php $layout->end() ?>