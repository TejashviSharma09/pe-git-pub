<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$layout->push('aftercsshead'); 
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>

<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet"  type="text/css" />
<?php 

$layout->end();

$layout->push('afterscriptsbottom');
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
<?php 

$layout->end();


// $tourswithpassenger = "SELECT active,id,title_".$CCpu->lang." as title   FROM ws_tours as t left join passenger_amount as p on t.id=p.section_id and p.type = 'T' where active='1'";
if(isset($type) && $type  == 'T'){
    $tourswithpassenger = "SELECT tour_type,id,title_".$CCpu->lang." as title  FROM ws_tours where  active='1'";
}else{
    $type = 'E';
    $tourswithpassenger = "SELECT tour_type,id,title_".$CCpu->lang." as title  FROM ws_exersion where active='1'";
}

// echo $tourswithpassenger;die;
$tours = $Db->getall($tourswithpassenger); 
// print_r($tours);die;
$tourswithpassengers = [];
foreach ($tours as $key => $value) {
    $query = "SELECT *  FROM passenger_amount where section_id=".$value['id']." and type='".$type."'";
    $tours[$key]['package']  = $Db->getall($query); 

}
// echo "<pre>";
// print_r($tours);die;
// Passenger options come from the values configured in the PRICE HOURS tab
// (passenger_amount table). Collect every distinct passenger value used by the
// tours/excursions of the current type and fall back to 1-8 when nothing is
// configured (e.g. hourly tours only store the "hour" column).
$passengerOptions = [];
foreach ($tours as $tourItem) {
    if (empty($tourItem['package'])) {
        continue;
    }
    foreach ($tourItem['package'] as $packageItem) {
        $passengerValue = isset($packageItem['passenger']) ? intval($packageItem['passenger']) : 0;
        if ($passengerValue > 0) {
            $passengerOptions[$passengerValue] = $passengerValue;
        }
    }
}
if (empty($passengerOptions)) {
    $passengerOptions = range(1, 8);
}
ksort($passengerOptions);

// Single source of truth for the passenger options, reused by JS as the
// fallback list when a tour has no configured passenger tiers.
$passengerOptionsHtml = '<option value="" selected="selected" disabled>Select Passenger</option>';
foreach ($passengerOptions as $passengerOption) {
    $passengerOptionsHtml .= '<option value="'.$passengerOption.'">'.$passengerOption.' Passenger</option>';
}

$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");
$countrylist = '<option selected="selected" disabled>Select Country</option>';
foreach($country as $cu){
    $countrylist.= '<option value="'.$cu['name'].'">'.$cu['name'].'</option>';  
}


?>


<div id="map" class="d-hide" style="display:none;height: 0px;width: 0px;"></div>
<form action="" class="form__wrapp detail__form d-flex flex-column gap-4 pt-3" id="bookingadditional" method="POST"> 
                    <input type="hidden" id="HalioStartingLat" name="halio_starting_coords_lat"> 
                    <input type="hidden" id="HalioStartingLong" name="halio_starting_coords_long">  
                    <input type="hidden" id="HalioMinuteBuffer" name="halio_minute_buffer" value="138">
                    <input type="hidden" id="HalioMapStartingCountry" value="France">
                    <input type="hidden" id="HalioUnitSystem" value="kilometers"> 
                    <input type="hidden" id="HalioPrice" name="halio_price"> 
                    <input type="hidden" id="HalioMinuteBuffer" name="halio_minute_buffer" value="138">
                    <input type="hidden" id="HalioAutocompleteRestriction" value="FR"> 
                    <input type="hidden" id="type" value="<?= $type ?>" name="type"> 
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <p class="text-grey mb-0 pb-3">QUICK QUOTE - BOOK YOUR RIDE</p>
                        <p class="text-dark lead-sm fw-semibold mb-0 pb-3"><span class="price">0.00</span> <span><?= $_SESSION['currency'] ?><span></p>
                    </div>
                    <div class="">
                        <div class="form-group d-flex align-items-center"> 
                            <label>Pickup Address</label>
                            <div class="d-flex align-items-center w-100">
                                <div class="form-icon"> 
                                    <svg width="17" height="25" viewBox="0 0 17 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.34229 0.0942383C3.74238 0.0942383 0 3.83662 0 8.43652C0 14.2181 8.35049 24.0942 8.35049 24.0942C8.35049 24.0942 16.6846 13.9338 16.6846 8.43652C16.6846 3.83662 12.9423 0.0942383 8.34229 0.0942383ZM10.8593 10.8792C10.1653 11.573 9.25386 11.9201 8.34229 11.9201C7.43086 11.9201 6.51914 11.573 5.82539 10.8792C4.43745 9.49136 4.43745 7.23315 5.82539 5.84521C6.49746 5.17285 7.39146 4.80254 8.34229 4.80254C9.29312 4.80254 10.187 5.173 10.8593 5.84521C12.2473 7.23315 12.2473 9.49136 10.8593 10.8792Z" fill="#B3B3B3"/>
                                    </svg>
                                </div>
                                <div class="col px-0"> 
                                    <input id="HalioStartingAddress" name="halio_only_starting_address" type="text" class="pickup form-control" placeholder="Address, airport, hotel,..."  required  />
                                </div>                                              
                            </div>
                        </div> 
                    </div>

                    <div> 
                        <div class="form-group d-flex align-items-center"> 
                            <label>Select A Tour</label>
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
                                    <select name="tour" id="tour" class="form-select">
                                        <option value="" selected="selected" disabled required>Select Tour</option>
                                        <?php 
                                            foreach($tours as $key=>$tour){

                                            ?>
                                                <option value="<?= $tour['id'] ?>"><?= $tour['title'] ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>                                              
                            </div>
                        </div>
                    </div>

                    <div> 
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
                                    <select name="passenger" id="passenger" class="form-select">
                                        <?= $passengerOptionsHtml ?>
                                    </select>
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: none;" id="hourly"> 
                        <div class="form-group d-flex align-items-center"> 
                            <label>Select Hour</label>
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
                                    <select name="hour" id="hour" class="form-select">
                                        <?php /*
                                            for($i=1; $i<9; $i++){
                                        ?>
                                                <option value="<?= $i ?>"><?= $i.' Hour' ?></option>
                                        <?php
                                            }
                                       */ ?>
                                    </select>
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="row g-3">
                            <div class="col-7">
                                <div class="form-group d-flex align-items-center"> 
                                    <label>Date</label>
                                    <div class="d-flex align-items-center w-100">
                                        <div class="form-icon pt-0"> 
                                            <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21" width="21" height="21"><path d="M7.57 11.9c0-.24-.2-.44-.46-.44H5.53c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.24-.2-.44-.45-.44H9.49c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.24-.2-.44-.45-.44h-1.58c-.26 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm-7.91 3.97c0-.25-.2-.46-.46-.46H5.53c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.25-.2-.46-.45-.46H9.49c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.25-.2-.46-.45-.46h-1.58c-.26 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46z" fill="#C6C6C6"/><path d="M18.32 3.1v2.42c0 1.1-.9 1.98-1.98 1.98h-1.25c-1.1 0-2-.88-2-1.98V3.1H7.46v2.43c0 1.1-.9 1.98-1.99 1.98H4.22c-1.1 0-1.98-.88-1.98-1.98V3.1A1.8 1.8 0 0 0 .5 4.9v14.17c0 1 .8 1.8 1.8 1.8h15.96c1 0 1.8-.81 1.8-1.8V4.9a1.8 1.8 0 0 0-1.74-1.79m-.58 15.09c0 .43-.35.77-.78.77H3.56a.8.8 0 0 1-.77-.77v-7.32c0-.43.34-.78.77-.78h13.4c.43 0 .78.35.78.78z" fill="#C6C6C6"/><path d="M4.22 6.2h1.23c.38 0 .68-.3.68-.68V1.55c0-.37-.3-.67-.68-.67H4.22c-.38 0-.68.3-.68.67v3.97c0 .38.3.68.68.68m10.85 0h1.24c.37 0 .67-.3.67-.68V1.55c0-.37-.3-.67-.67-.67h-1.24c-.37 0-.68.3-.68.67v3.97c0 .38.3.68.68.68" fill="#C6C6C6"/></svg>
                                        </div>
                                        <div class="col px-0"> 
                                            <input type="text" class="form-control" id="HalioPickupDate" name="halio_pick_up_date" placeholder="Sat, Sep 09, 2023" required>
                                        </div>                                              
                                    </div>
                                </div>
                            </div><!--.col-->
                            <div class="col-5">
                                <div class="form-group d-flex align-items-center"> 
                                    <label>Time</label>
                                    <input type="text" name="halio_pick_up_time" class="form-control" id="HalioPickupTime" placeholder="11 Am" required>
                                </div>
                            </div><!--.col-->
                        </div><!--.row-->
                    </div><!--.mb--> 
                    <div>
                        <div class="form-group d-flex align-items-center"> 
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name"> 
                        </div>
                    </div><!--.col-->
                    <div>
                        <div class="form-group d-flex align-items-center"> 
                            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COUNTRY']?> <span class="star"> *</span></label>
                                <select class="form-control required" id="country" name="country" required>
                                    <?= $countrylist ?>
                                </select>   
                        </div>
                    </div><!--.col-->
                    <div>
                        <div class="form-group d-flex align-items-center"> 
                            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL']?> <span class="star"> *</span></label>
                            <input class="form-control required" type="text" id="reg-email" name="email" placeholder="Email"  required>
                        </div>
                    </div><!--.col-->
                    <div>
                        <div class="col-lg-12 col-md-6 col-12 mb-5"> 
                            <!-- <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PHONE']?></label> -->
                            <input id="phone" class="form-control" name="phone" type="tel">
                        </div>
                    </div><!--.col-->
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-grey mb-0">Total Price</p>
                        <p class="text-dark lead-sm fw-semibold mb-0"><span class="price"> 0.00</span> <span><?= $_SESSION['currency'] ?><span></p>
                    </div>
                    <div>
                        <div class="form-group d-flex align-items-center"> 
                            <label>Questions or Comments</label>
                            <input type="text" class="form-control" name="comment" placeholder="Questions Or Comments"> 
                        </div>
                    </div><!--.col-->

                    <button class="btn btn-primary text-uppercase fs-5 fw-bold rounded-pill" type="button" onclick="saveBookingData(event)">Search</button>
                </form> 

<?php
    $layout->push('afterscriptsbottom');
?>
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
<script type="text/javascript">
    const phoneInputField = document.querySelector("#phone");
    const phoneInput = window.intlTelInput(phoneInputField, {
    initialCountry: "fr",
     utilsScript:
       "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    var tours = <?= json_encode($tours) ?>;
    var selectedTour = 0;
    var defaultPassengerOptions = <?= json_encode($passengerOptionsHtml) ?>;

    $("#tour").on('change',function(){
        let obj = tours.find(o => o.id === $(this).val());
        selectedTour = obj;
        if(obj){
            $(this).parents(".form-group").removeClass("has-error");
            if(obj.tour_type == 'H'){
                var hour='';
                obj.package.sort(function(a, b) {
                    if (parseInt(a.hour) < parseInt(b.hour)) return -1;
                    if (parseInt(a.hour) > parseInt(b.hour)) return 1;
                    return 0;
                });
                console.log(obj.package);
                $.each(obj.package,function(index,value){
                     hour += '<option value="'+value.hour+'">'+value.hour+' Hour</option>';
                });

                $("#hour").html(hour);
                $("#hourly").show();
                $("#passenger").html(defaultPassengerOptions);
                let passengerobj = obj.package.find(o => o.hour === obj.package[0].hour);
                let amount = (passengerobj)?passengerobj.amount:0;
                $('#HalioPrice').val(amount);
                jQuery(".price").html(parseFloat(amount).toFixed(2));
            }else{
                $("#hourly").hide();
                var passenger='';
                obj.package.sort(function(a, b) {
                    if (parseInt(a.passenger) < parseInt(b.passenger)) return -1;
                    if (parseInt(a.passenger) > parseInt(b.passenger)) return 1;
                    return 0;
                });
                $.each(obj.package,function(index,value){
                     passenger += '<option value="'+value.passenger+'">'+value.passenger+' Passenger</option>';
                });
                $("#passenger").html(passenger ? passenger : defaultPassengerOptions);
                if($('#passenger').val()>0){
                    let passengerobj = obj.package.find(o => o.passenger === $('#passenger').val());
                    let amount = (passengerobj)?passengerobj.amount:0;
                    $('#HalioPrice').val(amount);
                    jQuery(".price").html(parseFloat(amount).toFixed(2));
                }
            }
        }
    });

    $("#passenger").on("change",function () {
        if($(this).val() > 0 ){
            $(this).parents(".form-group").removeClass("has-error");
            if(selectedTour &&  selectedTour.tour_type == 'F'){
                let passengerobj = selectedTour.package.find(o => o.passenger === $(this).val());
                let amount = (passengerobj)?passengerobj.amount:0;
                $('#HalioPrice').val(amount);
                jQuery(".price").html(parseFloat(amount).toFixed(2));
            }
        }
    })

    $("#country").on("change",function () {
        ($(this).val() == '')?$(this).parents('.form-group').addClass('has-error'):$(this).parents('.form-group').removeClass('has-error');
    })

    $("#name").on("focusout",function () {
        ($.trim($(this).val()) == '')?$(this).parents('.form-group').addClass('has-error'):$(this).parents('.form-group').removeClass('has-error');
    });

    $("#hour").on("change",function () {
        if(selectedTour && $(this).val() > 0 && selectedTour.tour_type == 'H'){
            let passengerobj = selectedTour.package.find(o => o.hour === $(this).val());
            let amount = (passengerobj)?passengerobj.amount:0;
            $('#HalioPrice').val(amount);
            jQuery(".price").html(parseFloat(amount).toFixed(2));
        }
    })


    $("#reg-email").on("focusout",function () {
        if(!isEmail($.trim($(this).val()))){
            $(this).parents(".form-group").addClass("has-error");
        }else{
            $(this).parents(".form-group").removeClass("has-error");
        }
    })

    function saveBookingData(e) {   
        e.preventDefault();             
        let error = false;
        let form = $('#bookingadditional');      

        if ($.trim(form.find('#reg-email').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))
            error = form.find('#reg-email').parents('.form-group').addClass('has-error');
        else
            form.find('#reg-email').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#phone').val()) == '' || !phoneInput.isValidNumber())
            error = form.find('#phone').addClass('is-invalid');
        else
            form.find('#phone').removeClass('is-invalid');

        if ($.trim(form.find('#HalioPickupDate').val()) == '')
            error = form.find('#HalioPickupDate').parents('.form-group').addClass('has-error');
        else
            form.find('#HalioPickupDate').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#HalioPickupTime').val()) == '')
            error = form.find('#HalioPickupTime').parents('.form-group').addClass('has-error');
        else
            form.find('#HalioPickupTime').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#name').val()) == '')
            error = form.find('#name').parents('.form-group').addClass('has-error');
        else
            form.find('#name').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#country').val()) == '')
            error = form.find('#country').parents('.form-group').addClass('has-error');
        else
            form.find('#country').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#HalioStartingAddress').val()) == '')
            error = form.find('#HalioStartingAddress').parents('.form-group').addClass('has-error');
        else
            form.find('#HalioStartingAddress').parents('.form-group').removeClass('has-error');

        if ((!selectedTour || selectedTour.tour_type != 'H') && $.trim(form.find('#passenger').val()) == '')
            error = form.find('#passenger').parents('.form-group').addClass('has-error');
        else
            form.find('#passenger').parents('.form-group').removeClass('has-error');

        if ($.trim(form.find('#tour').val()) == '')
            error = form.find('#tour').parents('.form-group').addClass('has-error');
        else
            form.find('#tour').parents('.form-group').removeClass('has-error');



        if (!error) {
            form.submit();
            // $(this).submit();
            // let fd = new FormData(form[0]);
            // fd.set('phone',phoneInput.getNumber());
            // fd.append('task', 'Bookingsignup');                     
            // $(this).prop('disabled',true);
            // ajaxSend(fd, function (callback) {
            //  try {
            //      let data = JSON.parse(callback);
            //      show( data['text'] );
            //      if (data['type'] === 'ok'){
            //         setTimeout(function () {
            //              window.location.href = data['link']
            //         }, 2500);
            //      }else{

            //      }                              
            //  } catch (e) {
            //  };                          
            // }, true );
        }
    }

    var minDate = new Date();

    var dateOptions = {
        formatDate: "d/m/Y",
        timepicker: false,
        minDate: minDate,
        minTime:false,
        initTime:false,
        format:"d/m/Y",
        onChangeDateTime: function() {
            updateErrorFields();
        }
    };
    jQuery("#HalioPickupDate").datetimepicker(dateOptions);
    var dateTimeOptions = {
        formatTime: "H:i:s",
        timepicker: true,
        datepicker:false,
        initTime:false,
        format:"H:i:s",
        onChangeDateTime: function() {
            updateErrorFields();
        }
    };
    jQuery("#HalioPickupTime").datetimepicker(dateTimeOptions);

    jQuery("#HalioVehicleType").change(function () {
        updateMaxOccupants();
        updatePriceEstimate();
    });

    var originMarker,
        canDragOriginMarker
        startingPosition = { lat: 53.794314, lng: -1.545982 };
    function initMap() {
        var polygonOptions = { fillColor: "#ffff00", fillOpacity: 0.5, strokeWeight: 5, clickable: true, editable: true, zIndex: 1 };
            google.maps.Polygon.prototype.getBounds = function () {
                var bounds = new google.maps.LatLngBounds();
                var paths = this.getPaths();
                var path;
                for (var i = 0; i < paths.getLength(); i++) {
                    path = paths.getAt(i);
                    for (var j = 0; j < path.getLength(); j++) {
                        bounds.extend(path.getAt(j));
                    }
                }
                return bounds;
            };
        canDragOriginMarker = jQuery("#HalioStartingAddress").length > 0;
        if (jQuery("#map").length > 0) {
            var unitSystem = google.maps.UnitSystem.METRIC;
            directionsRequest = { travelMode: google.maps.TravelMode.DRIVING, unitSystem: unitSystem };
            geocoder = new google.maps.Geocoder();
            map = new google.maps.Map(document.getElementById("map"), { center: startingPosition, zoom: 5 });
            geocoder.geocode({ address: 'France' }, function (results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    map.setCenter(results[0].geometry.location);
                    map.fitBounds(results[0].geometry.viewport);
                }
            });
            directionsDisplay = new google.maps.DirectionsRenderer({ map: map, suppressMarkers: true, preserveViewport: true });
            var autocompleteOptions = {};
            
            if (jQuery("#HalioStartingAddress").length > 0) {
                startingAutocomplete = new google.maps.places.Autocomplete(document.getElementById("HalioStartingAddress"), autocompleteOptions);
                google.maps.event.addListener(startingAutocomplete, "place_changed", function () {
                    jQuery("#HalioStartingAddress").parents('.form-group').removeClass("has-error");
                    var startingGooglePlace = startingAutocomplete.getPlace();
                    if (startingGooglePlace.hasOwnProperty("place_id") && startingGooglePlace.place_id.length > 0) {
                        var startingGeocodeOptions = { placeId: startingGooglePlace.place_id };
                    } else {
                        var startingGeocodeOptions = { address: jQuery("#HalioStartingAddress").val() };
                    }
                    geocoder.geocode(startingGeocodeOptions, function (results, status) {
                        if (status == google.maps.GeocoderStatus.OK) {
                            var latLng = { lat: results[0].geometry.location.lat(), lng: results[0].geometry.location.lng() };
                            jQuery("#HalioStartingLat").val(latLng.lat);
                            jQuery("#HalioStartingLong").val(latLng.lng);
                        }
                    });
                });
                google.maps.event.addDomListener(document.getElementById("HalioStartingAddress"), "keydown", function (e) {
                    if (e.keyCode == 13) {
                        e.preventDefault();
                        jQuery("#HalioDestinationAddress").focus();
                    }
                });
            } 
        }
    }

    function updateErrorFields() {
        console.log('updateErrorFields');
        var fields = ["#HalioStartingAddress", "#HalioPickupDate","#HalioPickupTime","#tour","#passenger","#name","#country","#reg-email","#phone"];
        for (var i = 0; i < fields.length; i++) {
            if (fields[i] == "#passenger" && selectedTour && selectedTour.tour_type == 'H') continue;
            var $el = jQuery(fields[i]);
            if ($el.length > 0) {
                $el.parents(".form-group").removeClass("has-error");
                if ($el.is("select")) {
                    if (jQuery(fields[i] + " :selected").attr("disabled") == "disabled") {
                        $el.parents(".form-group").addClass("has-error");
                    }
                } else {
                    if (fields[i] == "#HalioStartingAddress" && (typeof startingAutocomplete.getPlace() == "undefined" || $el.val().length == 0)
                    ) {
                        $el.parents(".form-group").addClass("has-error");
                    } else if ($el.val().length == 0) {
                        $el.parents(".form-group").addClass("has-error");
                    }
                }
            }
        }
    }
</script>
 <script defer type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&libraries=places&callback=initMap&language=<?= $GLOBALS['CCpu']->lang; ?>" ></script>   
<?php
    $layout->end(); 
?>