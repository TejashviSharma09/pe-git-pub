<?php
global $pageData,$CCpu,$Main,$db,$Db,$defaultLinks; 
?>
<div class="vehiclelist clearfix">
  <div class="row">
    <div class="col-lg-7 col-md-7 col-12">
      <div class="vehicle__show">
        <h2>Luxury Salon</h2>
        <img src="<?= $GLOBALS['carurl'].'pgj9sfno2v.png' ?>" class="img-fluid" alt=""/>
        <div class="vechicle__data clearfix">
          <ul class="clearfix">
            <li><img src="<?= $GLOBALS['weburl'] ?>images/meet-icon.svg" alt=""/> Meet &amp; Greet included</li>
            <li><img src="<?= $GLOBALS['weburl'] ?>images/cancel-icon.svg" alt=""/> Free cancellation</li>
            <li><img src="<?= $GLOBALS['weburl'] ?>images/time-icon.svg" alt=""/> Free Waiting time</li>
            <li><img src="<?= $GLOBALS['weburl'] ?>images/safe-icon.svg" alt=""/> Safe and secure travel</li>
          </ul>
          </div>
      </div>
    </div>
     
    <div class="col-lg-5 col-md-5 col-12">
      <div class="price__show clearfix">
        <p>Mercedes-Benz S-Class Hire</p>
        <ul class="clearfix">
          <li><img src="<?= $GLOBALS['weburl'] ?>images/friend.svg" alt=""/> Passengers - 5</li>
          <li><img src="<?= $GLOBALS['weburl'] ?>images/luggage.svg" alt=""/>Luggage - 3</li>
          </ul>
        <div class="price__tag">    </div>
        <p>Contact us to get the pricing for this car!</p>
        <h4>   </h4>
        <a class="btn btn-primary" href="<?= $defaultLinks['contact']; ?>" target="blank">Contact</a>
      </div>
    </div>
  </div>
</div>