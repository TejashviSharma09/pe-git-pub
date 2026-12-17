<?php
  global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

  $errormsg = "";
  $displayClass = false;
  if(isset($_SESSION['errorMsg'])){
    $errormsg = $_SESSION['errorMsg'] ;
    $displayClass=true;
    unset($_SESSION['errorMsg']);
    $displayClass = 'display:block';
  }
?>

<!-- Taxi Booking -->
<section class="py-5 loginwrap ">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-6 col-12">
        <?php if($type != 'driver'){ ?>
        <div class="text-center accountsign">
          Not a Member? <a href="<?= $GLOBALS['defaultLinks']['signup']; ?>">Create an Account</a>
        </div>

        <div class="signgmail text-center">
          <a href="<?= filter_var($auth, FILTER_SANITIZE_URL) ?>">
            <svg version="1.1" id="fi_300221" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                <path style="fill:#167EE6;" d="M492.668,211.489l-208.84-0.01c-9.222,0-16.697,7.474-16.697,16.696v66.715
                  c0,9.22,7.475,16.696,16.696,16.696h117.606c-12.878,33.421-36.914,61.41-67.58,79.194L384,477.589
                  c80.442-46.523,128-128.152,128-219.53c0-13.011-0.959-22.312-2.877-32.785C507.665,217.317,500.757,211.489,492.668,211.489z"></path>
                <path style="fill:#12B347;" d="M256,411.826c-57.554,0-107.798-31.446-134.783-77.979l-86.806,50.034
                  C78.586,460.443,161.34,512,256,512c46.437,0,90.254-12.503,128-34.292v-0.119l-50.147-86.81
                  C310.915,404.083,284.371,411.826,256,411.826z"></path>
                <path style="fill:#0F993E;" d="M384,477.708v-0.119l-50.147-86.81c-22.938,13.303-49.48,21.047-77.853,21.047V512
                  C302.437,512,346.256,499.497,384,477.708z"></path>
                <path style="fill:#FFD500;" d="M100.174,256c0-28.369,7.742-54.91,21.043-77.847l-86.806-50.034C12.502,165.746,0,209.444,0,256
                  s12.502,90.254,34.411,127.881l86.806-50.034C107.916,310.91,100.174,284.369,100.174,256z"></path>
                <path style="fill:#FF4B26;" d="M256,100.174c37.531,0,72.005,13.336,98.932,35.519c6.643,5.472,16.298,5.077,22.383-1.008
                  l47.27-47.27c6.904-6.904,6.412-18.205-0.963-24.603C378.507,23.673,319.807,0,256,0C161.34,0,78.586,51.557,34.411,128.119
                  l86.806,50.034C148.202,131.62,198.446,100.174,256,100.174z"></path>
                <path style="fill:#D93F21;" d="M354.932,135.693c6.643,5.472,16.299,5.077,22.383-1.008l47.27-47.27
                  c6.903-6.904,6.411-18.205-0.963-24.603C378.507,23.672,319.807,0,256,0v100.174C293.53,100.174,328.005,113.51,354.932,135.693z"></path>
            </svg> 
            Continue with Google
          </a>
        </div>

        <div class="orview mt-3 mb-3 text-center">
          <span>or</span>
        </div>
      <? }else{ ?>

        <div class="text-center accountsign">
          Not a Member? <a href="<?= $GLOBALS['defaultLinks']['driverregister']; ?>">Create an Account</a>
        </div>
      <?php } ?>
        <form id="auth-form" class="clearfix mt-4">
           <div class="alert alert-danger collapse alert-dismissible" style="margin-top: 18px; <?= (!$displayClass)?'display: none;':'display: block;' ?> ">
                 <span class="errorMessage" id="errorMessage"><?= $errormsg; ?></span>
            </div>           

            <input type="radio" name="type" value="<?= $type ?>" id="type" class="custom-control-input" checked="checked" /> 
          <div class="form-group mb-3">
            <label for="email"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU83']?></label>                    
            <input id="email" class="form-control" name="email" type="text"/>           
          </div>
          <div class="form-group mb-3">
            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU84']?></label>                    
            <input id="password" name="password" type="password" class="form-control" />
          </div>
          <div class="form-group mb-3">
              <div class="form-group">
                <label for="captcha">Captcha</label>       
                <input class="form-control required" type="text" name="captcha" id="captcha" placeholder="Captcha">
                <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php" style="float: left;">
                <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false" style="float: left;">Reload Captcha</a>
              </div>
          </div>
          <br/><br/>
          <div class="form-group mb-3">
            <div class="custom-control custom-checkbox">
              <input type="checkbox" class="custom-control-input" id="customCheck" name="example1">
              <label class="custom-control-label" for="customCheck">By signing up, you agree with our Terms of Use</label>
              </div>
          </div>
          <div class="form-group mb-3">
            <button type="button" onclick="authUser(event)" class="btn btn-primary w-100" > <?= $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU87'] ?> </button>                        
          </div>
          <div class="text-center accountsign">
            <a href="<?= $GLOBALS['defaultLinks']['forget']; ?>">Forget password.</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>  
<?php $layout->push('afterscriptsbottom') ?>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 

<script type="text/javascript">
        function authUser(e) {   
          e.preventDefault();
          var fd = new FormData;
          var fields_required = new Array;
          $( '.required_field' ).removeClass( 'required_field' );
          var block_inpt = $( '#auth-form' );          
          var email = $.trim( $( block_inpt ).find('#email').val() );
          var password = $.trim( $( block_inpt ).find('#password').val() );   
          var captcha  = $.trim( $( block_inpt ).find('#captcha').val()  );               
          if( email.length < 3 || email.length > 150 ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }
          if( !isEmail( email ) ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }          
          if ( password.length < 3 || password.length > 150 ) {
            $( block_inpt ).find( '#password' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#password' ) );
          }

          if (captcha == '') {
                fields_required.push( $( block_inpt ).find( '#captcha' ) );
          }
          if( fields_required.length > 0 ) {
            allotment_required( fields_required , block_inpt );
            return false;
          }          
          var type=$('#type').val();
          fd.append( 'task' , 'authUser' );
          fd.append( 'email' , email );
          fd.append( 'password' , password );
          fd.append( 'type' , type );
          fd.append( 'captcha' , captcha );
          ajaxSend( fd , function( callback ) {
              try{
                  var data = JSON.parse( callback );                  
                  if (data['type'] === 'ok') {
                    setTimeout( function() {
                        location.reload()
                      }, 100);
                  } else {
                      if(data['type']=='error'){
                        $("#errorMessage").text(data['text']);
                        $('.alert').alert().show();
                      }
                      loader_destroy();
                  }
              } catch (e) {
              }
              } , true );
        }
</script>
<?php $layout->end() ?>