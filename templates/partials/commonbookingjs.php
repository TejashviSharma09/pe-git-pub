	<script>
		function getDate() {
			var today = new Date();

			var followingDay = new Date(today.getTime() + 86400000);
			var dd = followingDay.getDate();
			var mm = followingDay.getMonth()+1; //January is 0!
			var yyyy = followingDay.getFullYear();
			var hh = today.getHours();
			var mmm = today.getMinutes();
			var minutessss = (Math.round(mmm/5) * 5) % 60;
			if(minutessss==0 || minutessss==5)
			{
			  minutessss='0'+minutessss;
			}
			var hours = today.getHours();
			var minutes = today.getMinutes();
			var ampm = hours >= 12 ? 'pm' : 'am';
			hours = hours % 12;
			hours = hours ? hours : 12; // the hour '0' should be '12'
			var hoursss='0'+hours;
			minutes = minutes < 10 ? '0'+minutes : minutes;
			followingDay = dd + '/' + mm + '/' + yyyy+' '+ hours + ':' + minutes+ ':00';
			document.getElementById("datetimepicker1").value = followingDay;
		}
		window.onload = function() {
			document.getElementById('autocomplete_pickup').value = '';
			document.getElementById('autocomplete_destination').value = '';
			document.getElementById('datetimepicker1').value = '';
		  getDate();
		};

		function getMiles(meters) {
		    return meters*0.000621371192;
		}

		function getMeters(miles) {
		    return miles*1609.344;
		}

		$(function() {	
			$( '#datetimepicker1' ).datetimepicker({
				format : 'd/m/Y H:i:s' ,
				formatDate: 'd/m/Y',
				closeOnDateSelect: true,
				autoclose: true,
		 		minDate : '+1d'
			});
		});

		var componentForm = {
	        street_number: 'short_name',
	        route: 'long_name',
	        locality: 'long_name',
	        administrative_area_level_1: 'short_name',
	        country: 'long_name',	       
	    	postal_code: 'short_name'

	    };
	    var autocompleteDestination, autocompletePickup;

	    function initAutocomplete() {
	    	autocompletePickup = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_pickup' ) ) , { types: [] } );
	        autocompletePickup.addListener('place_changed', fillInAddressPickup);
	      
	      	autocompleteDestination = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_destination' ) ) , { types: [] } );
	        autocompleteDestination.addListener('place_changed', fillInAddressDestination);	       
	    }

	    function fillInAddressPickup() {
	        var place = autocompletePickup.getPlace();	
	        saveDataForm( 'booking' , 'pickup_lat' , place.geometry.location.lat() );
	        saveDataForm( 'booking' , 'pickup_lng' , place.geometry.location.lng() );	       	        
	        saveDataForm( 'booking' , 'place_id' , place.place_id);
	    }

	    function fillInAddressDestination() {
	        var place = autocompleteDestination.getPlace();
	        saveDataForm( 'booking' , 'destination_lat' , place.geometry.location.lat() );
	        saveDataForm( 'booking' , 'destination_lng' , place.geometry.location.lng() );
	       	saveDataForm( 'booking' , 'destination_place_id' , place.place_id);
	    } 
		
		function convertTime(sec) {
		    var hours = Math.floor(sec/3600);
		    (hours >= 1) ? sec = sec - (hours*3600) : hours = '00';
		    var min = Math.floor(sec/60);
		    (min >= 1) ? sec = sec - (min*60) : min = '00';
		    (sec < 1) ? sec='00' : void 0;

		    (min.toString().length == 1) ? min = '0'+min : void 0;    
		    (sec.toString().length == 1) ? sec = '0'+sec : void 0;    

		    return hours+':'+min+':'+sec;
		}

   		function getShortestRoute(e){
			  for (var t = e.routes[0], o = t.legs[0].distance.value, r = 1; r < e.routes.length; r++) e.routes[r].legs[0].distance.value < o && ((t = e.routes[r]), (o = e.routes[r].legs[0].distance.value));
	                        return (e.routes = [t]), e;
		}

        function calcRoute( start , end ) {        	
        	var total_distance = '';
          	var total_duration = '';
			var total_duration_new = '';		
			var directionsService = new google.maps.DirectionsService();
            var request = {
                origin:start,  
                destination:end,
                travelMode: google.maps.DirectionsTravelMode.DRIVING,
				provideRouteAlternatives:!0,
				unitSystem: google.maps.UnitSystem.IMPERIAL
            };
            directionsService.route(request, function( result , status ) {

                if (status == google.maps.DirectionsStatus.OK) {
                	result= getShortestRoute(result);
                    // directionsDisplay.setDirections( result );
                    var route = result.routes[0];
				 
                    for ( var i = 0; i < route.legs.length; i++ ) {

                        total_distance += route.legs[i].distance.value;
                        total_duration += route.legs[i].duration.value;
						total_duration_new += route.legs[i].duration.text;

					}
					var totalkmdistance = getMiles(total_distance);
				 	saveDataForm( 'booking' , 'total_distance_km' , totalkmdistance.toFixed(2));
					saveDataForm( 'booking' , 'total_duration_new' , total_duration_new );
                    saveDataForm( 'booking' , 'total_duration' , total_duration );					
                }
                
                if (status == google.maps.DirectionsStatus.ZERO_RESULTS) {
                    console.log('1');
                }

                if (status == google.maps.DirectionsStatus.NOT_FOUND) {
                    console.log('2');
                }
                if (status == google.maps.DirectionsStatus.MAX_WAYPOINTS_EXCEEDED) {
                    console.log('3');
                }
                             
                if (status == google.maps.DirectionsStatus.INVALID_REQUEST || 
                	status == google.maps.DirectionsStatus.OVER_QUERY_LIMIT || 
                	status == google.maps.DirectionsStatus.REQUEST_DENIED || 
                	status == google.maps.DirectionsStatus.UNKNOWN_ERROR ) {
                    console.log('4');
                }
            });
            setTimeout( function() {
            	send_reservation();
            },3000);
        }

        function control_reservation() {
        	var error = false;

        	var autocomplete_pickup = $.trim( $( '#autocomplete_pickup' ).val() );
        	var autocomplete_destination = $.trim( $( '#autocomplete_destination' ).val() );
        	var datetimepicker1 = $.trim( $( '#datetimepicker1' ).val() );
        	saveDataForm( 'booking' , 'date' , $('#datetimepicker1').val() );
            if( autocomplete_pickup == '' && autocomplete_destination =='') {

        		error = alert('Please Select Pickup and Destination Location');
        		return false;
        	}
        	if( autocomplete_pickup == '' || autocomplete_pickup =='null') {

        		error = alert('Please Select Pickup Location');
        		return false;
        	}
        	if( autocomplete_destination == '' || autocomplete_destination =='null') {

        		error = alert('Please Select Destination Location');
                return false;
        	}
        	if( datetimepicker1 == '' || datetimepicker1 =='null') {

        		error = alert('Please Select Date and Time');
                return false;
        	}
        	
        	if(autocomplete_pickup ===autocomplete_destination) {

        		error = alert('Pickup and Destination Can Not Be Same');
                    return false;
        	}
        	if( error ) {
            	alert(error);
            	return false;
            }
         	$("body").prepend('<div id="loaderhome"></div>');
    		calcRoute( autocomplete_pickup , autocomplete_destination  );
        	if(calcRoute){
        		return false;
        	}
		  	send_reservation();
            if( error ) {
                alert(error);
            	return false;
            } 
		}

		function send_reservation(  ) {
            let fd = new FormData($('#one-Way-Cont')[0]);
            var currentTime = new Date();
           	var gh= currentTime.getFullYear()+"-"+(currentTime.getMonth() + 1)+"-"+currentTime.getDate()+" "+currentTime.getHours()+":"+currentTime.getMinutes()+":"+'00';
            fd.append( 'task' , 'reservation');
            fd.append( 'type' , 'booking' );
            fd.append( 'times' , gh ); 
            ajaxSend( fd , function (callback) {
            	try{
            		var data = JSON.parse(callback);
                    show( data['text'] );
                    if (data['type'] === 'ok') {
                         setTimeout(function () {
                             location.href = "<?=$GLOBALS['defaultLinks']['carselect']?>";
                         }, 100);
            		} else {
            			$("#loaderhome").remove();
            		}
             	} catch (e) {
                    alert('Data Not Found Please Try Again');
                    $("#loaderhome").remove();
             		console.log( e );
             	};
        	},         	    
        	false        	
        	);
		}
	</script>
 <script defer type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&libraries=places&callback=initAutocomplete&language=<?= $GLOBALS['CCpu']->lang; ?>" ></script>	
	