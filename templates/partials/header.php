<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$getBookings = $Db->getall("SELECT title__ as title ,id FROM ws_booking WHERE active=1 ORDER BY sort DESC");
$getBooking ='';

foreach($getBookings as $key=>$booking){

  $blink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']];

  $getBooking .= '<a href="'.$blink.'" class="dropdown-item">'.$booking['title'].'</a>';

}


$getTours = $Db->getall("SELECT title__ as title ,id FROM ws_tours WHERE active=1 ORDER BY sort DESC");
$getTour ='';

foreach($getTours as $key=>$tour){

  $tlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['tour']][$tour['id']];

  $getTour .= '<a href="'.$tlink.'" class="dropdown-item">'.$tour['title'].'</a>';

}
?>


  <!-- Header -->
  <header>
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="<?= $GLOBALS['weburl'] ?>">
            <img src="<?= $GLOBALS['imageurl']; ?>logo.png" alt="Paris Egale Cab - Disneyland Paris Private Transfer" width="125" height="42"loading="eager" />
            <img src="<?= $GLOBALS['imageurl']; ?>trip-logo.webp" title="Paris Eagel Cab Received Travellers-Choice Award 2026 From Tripadvisor" alt="Paris Eagle Cab - TripAdvisor Travellers-Choice Awards 2026" width="42" height="42" loading="eager" style="width:auto !important; height:42px;"/>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
 
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            
          <ul class="navbar-nav">
             <li class="nav-item">
              <a class="nav-link" href="<?= $GLOBALS['weburl'] ?>" >
                  Home
                  </a>
            </li>
           <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" 
       data-bs-toggle="dropdown" 
       href="<?= $defaultLinks['tours'] ?>" 
       role="button" 
       aria-expanded="false">
       <?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_CITY_TOURSH']?>
    </a>
    <div class="dropdown-menu">
        <?php echo $getTour; ?>
    </div>
</li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $defaultLinks['excursion'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EXCURSION_H']?></a>
            </li>

			<li class="nav-item dropdown airportsmenu">
				<a class="nav-link dropdown-toggle"
				   id="bookingDropdown"
				   data-bs-toggle="dropdown"
				   data-bs-display="static"
				   href="<?= $defaultLinks['booking'] ?>"
				   role="button"
				   aria-expanded="false">
					<?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKING_H']?>
				</a>
				<div class="dropdown-menu threerdlist" aria-labelledby="bookingDropdown">
					<?php echo $getBooking; ?>
				</div>
			</li>

            <li class="nav-item">
              <a class="nav-link pr-0 mr-0" href="<?= $defaultLinks['rates'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_RATES_H']?></a>
            </li>
             <li class="nav-item">
              <a class="nav-link" href="<?= $defaultLinks['contact'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CONTACT_US_H']?></a>
            </li>
            <li class="nav-item d-hide">
              <a class="nav-link" href="<?= $defaultLinks['blog'] ?>">Blog</a>
            </li>
          </ul>
                                                  
         <ul class="navbar-nav align-items-center ms-auto"> 
         <li class="nav-item dropdown">
             <span style="font-size: 12px; position: absolute; top: 0; left: 38px;">Call Us Anytime</span>
             <a href="tel:+33698842828" style="margin-top: 10px;" class="nav-link"><img src="<?= $GLOBALS['imageurl']; ?>call.svg" alt="call" width="20" height="20" loading="eager" /> +33 698842828</a>
         </li>
    <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= $GLOBALS['imageurl'].'flag/'.$CCpu->lang.'.png' ?>" alt="Paris Eagle Cab Website Language Icon, Paris Airport Private Transfer" width="20" height="20" loading="eager" />
            <?= strtoupper($CCpu->lang) ?>
        </button>

        <div class="dropdown-menu">
            <?php
            $ArrLangs = get_list_lang_public();
            foreach ( $ArrLangs['lang'] as $code => $Data ) {
                if( $Data['cur_lang'] == 1 ) {
                    $langact = $Data['code'];
                    continue;
                }
            ?>
                <a class="dropdown-item" href="<?=$Data['href']?>">
                    <?= strtoupper($code); ?> 
                    <span><img src="<?= $GLOBALS['imageurl'].'flag/'.$code.'.png' ?>" width="20" height="13" loading="eager"  alt="<?= strtoupper($code); ?> flag"/></span>
                </a>                              
            <?php                   
            }
            ?>
        </div>
    </li>
           <li class="nav-item dropdown">
    <!--<button class="nav-link dropdown-toggle border-0 bg-transparent" -->
    <!--        type="button" -->
    <!--        data-bs-toggle="dropdown" -->
    <!--        aria-expanded="false">-->
    <!--        <?= $_SESSION['currency'] ?>-->
    <!--</button>  -->

    <div class="dropdown-menu">
        <?php        
        foreach($GLOBALS['currency'] as $key=>$lang){
        ?>
            <a onclick="changeCurrency('<?= $key ?>')" href="javascript:void(0)" class="dropdown-item">
                <?= $lang ?>
            </a>
        <?php } ?> 
    </div>
</li>

            <?php 
                if($GLOBALS['loginAllow'] && isset($_SESSION['user'])){
                  echo '<li class="nav-item m-hide signin"><a href="'.$defaultLinks['myride'].'"><img src="'.$GLOBALS['imageurl'].'profile-user.svg" class="mr-2" alt="My Ride - Paris Eagle Cab"/>My Ride</a></li>';
                }else if($GLOBALS['loginAllow']){
                  echo '<li class="nav-item signin"><a href="'.$defaultLinks['signin'].'"><img src="'.$GLOBALS['imageurl'].'profile-user.svg" class="mr-2" alt="Paris Eagle Cab"/>'.$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU97'].'</a></li>';
                }
            ?>   
              <a href="<?= $defaultLinks['booknow'] ?>" class="btn btn-primary fw-bold py-2 fs-6 rounded-pill px-4"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A4']?></a>
            </li>
          </ul>

        </div>
      </div>
    </nav>
  </header>
