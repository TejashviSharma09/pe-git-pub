<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 
<!-- Inner Banner  -->
<section class="inner__banner clearfix" style="background: url(<?php echo $GLOBALS['weburl']; ?>images/inner-bg.png) center top no-repeat; background-size: cover;">
  <div class="container">
    <h1>Forget Password </h1>
  </div>
</section> 
<!--  Sign In  -->
<section class="loginwrap text-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-6 col-12">
        <form id="forget-form">
            <h1>Forget Password</h1>                  
            <div class="form-group mb-3">
                <label for="email"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU83']?></label>                    
                <input id="email" class="form-control" name="email" type="text"/>
            </div>                 
            <div class="form-group">
              <div class="row">
                <div class="col-lg-6 col-md-6 col-12">
                  <div class="custom-control custom-radio">
                    <input type="radio" name="type" value="client" id="type" class="custom-control-input" checked="checked" />     
                    <label class="custom-control-label" for="type"> Client </label>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                  <div class="custom-control custom-radio">     
                    <input type="radio" class="custom-control-input" name="type" value="driver" id="type1" />
                    <label class="custom-control-label" for="type1">Driver</label>
                  </div>
                </div>
              </div>                     
            </div>
            <div class="form-group">
                <label for="captcha">Captcha</label>       
                <input class="form-control" type="text" name="captcha" id="captcha" placeholder="Captcha">
                <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
            </div>
            <div class="form-group">
                <button type="button" onclick="forgetUser(event)" class="btn btn-primary" > Forget </button>
            </div>
        </form>   
      </div>
    </div>
  </div>
</section>
<?php $this->push('afterscriptsbottom') ?>
<script type="text/javascript">
        function forgetUser(e) {   
          e.preventDefault();
          var fd = new FormData;
          var fields_required = new Array;
          $( '.required_field' ).removeClass( 'required_field' );
          var block_inpt = $( '#forget-form' );          
          var email = $.trim( $( block_inpt ).find('#email').val() );
          var captcha = $.trim($('#captcha').val());

          if ( email.length < 3 || email.length > 150 ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }

          if( !isEmail( email ) ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }
          if (captcha == '') {
            alert('captcha Field is Required');
            return false;
          }
          if( fields_required.length > 0 ) {
            allotment_required( fields_required , block_inpt );
            return false;
          }
          var type=$('input[name="type"]:checked').val();
          fd.append( 'task' , 'restorePass' );
          fd.append( 'email' , email );          
          fd.append( 'type' , type );
          fd.append( 'captcha' , captcha );
          ajaxSend( fd , function( callback ) {
              try{
                  var data = JSON.parse( callback );
                  if (data['type'] === 'error'){
                    alert(data.text);
                    return;
                  }
                  show( data['text'] );
                  if (data['type'] === 'ok') {
                    setTimeout( function() {
                        location.reload()
                      }, 100);
                  } else {
                      loader_destroy();
                  }
              } catch (e) {
              }
              } , true );
        }

</script>
<?php $this->end() ?>

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?php echo $GLOBALS['js']; ?>jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>blocks.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['js']; ?>form.js" as="script"></script> 
<?php $this->end() ?>
