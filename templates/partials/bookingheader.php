<?php
    global $Db;
    $classb = isset($Bookingsignup) ? 'active' :"";
    $class = isset($_SESSION['user'])?'active':"";

?>
        <div class="stepwrap clearfix">          
            <ul>
                <li class="active">
                    <div class="dot"></div>
                    <span>VEHICLE</span>
                </li>
                <?php if($GLOBALS['loginAllow']){ ?>
                    <li class="<?= $class ?>">
                        <div class="dot"></div>
                        <span>Sign In</span>
                    </li>
                <?php } ?>
                <li class="<?= $classb ?>">   
                    <div class="dot"></div>             
                    <span>DETAILS</span>
                </li>
                <li>      
                    <div class="dot"></div>      
                    <span>PAYMENT</span>                 
                </li>
            </ul>
        </div>  

<?php if(!isset($_SESSION['user'])){ ?>

<!-- <div class="ride__map" id="map" style="height: 400px;width: 100%;"> -->
    <!-- <div id="map"></div> -->
    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d14231.830079685968!2d75.77203235!3d26.904843249999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1708948146434!5m2!1sen!2sin" width="100%" height="320" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
<!-- </div> -->
<?php } ?>

<?php /* $layout->push('afterscriptsbottom'); ?>
    <script type="text/javascript">
        let map;

        async function initMap() {
          const origin =  new google.maps.LatLng( <?= $_SESSION[$_SESSION['type_reservation']]['pickup_lat']?> , <?= $_SESSION[$_SESSION['type_reservation']]['pickup_lng']?> ) 
          const { Map } = await google.maps.importLibrary("maps");
          
          // The map, centered at Uluru
          map = new Map(document.getElementById("map"), {
            zoom: 20,
            center: origin,
          });

          <?php if( $_SESSION['type_reservation'] == 'hourly' ) { ?>
            // const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");
            var marker = new google.maps.Marker({
                position: origin,
                map: map,
                title: "Pickup",
            });
          <? } ?>

            <? if( $_SESSION['type_reservation'] == 'one_way' ) {  ?>
                directionsDisplay = new google.maps.DirectionsRenderer();
                const destination = new google.maps.LatLng( <?= $_SESSION[$_SESSION['type_reservation']]['destination_lat']?> , <?= $_SESSION[$_SESSION['type_reservation']]['destination_lng']?> ) 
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
            <? } ?>
        }
        // initMap();
        
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&callback=initMap&libraries=marker"></script>
<?php $layout->end() */ ?>