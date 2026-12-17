<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;
$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");
$countrylist = '';
foreach($country as $cu){
	$countrylist.= '<option value="'.$cu['name'].'">'.$cu['name'].'</option>';  
}

?>

<!-- header wrapper start -->
        <section class="py-5 bg-dark position-relative">
            <img src="<?= $GLOBALS['imageurl']; ?>common/about-banner.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
            <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
            <div class="container py-5 position-relative z-2">
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold text-white">Create your account</h1>
                </div>
            </div>
        </section>
        <!-- header wrapper end -->


<!-- Taxi Booking -->
<section class="py-5 loginwrap clearfix">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-5 col-md-6 col-12">
				 
				<div class="text-center accountsign">
					Already have an account? <a href="<?= $defaultLinks['signin'] ?>">Sign In</a>
				</div>

				<div class="signgmail text-center">
					 <a href="<?= filter_var($auth, FILTER_SANITIZE_URL) ?>">
					<svg width="50" version="1.1" id="fi_300221" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve"><path style="fill:#167EE6;" d="M492.668,211.489l-208.84-0.01c-9.222,0-16.697,7.474-16.697,16.696v66.715
					c0,9.22,7.475,16.696,16.696,16.696h117.606c-12.878,33.421-36.914,61.41-67.58,79.194L384,477.589
					c80.442-46.523,128-128.152,128-219.53c0-13.011-0.959-22.312-2.877-32.785C507.665,217.317,500.757,211.489,492.668,211.489z"></path><path style="fill:#12B347;" d="M256,411.826c-57.554,0-107.798-31.446-134.783-77.979l-86.806,50.034
					C78.586,460.443,161.34,512,256,512c46.437,0,90.254-12.503,128-34.292v-0.119l-50.147-86.81
					C310.915,404.083,284.371,411.826,256,411.826z"></path><path style="fill:#0F993E;" d="M384,477.708v-0.119l-50.147-86.81c-22.938,13.303-49.48,21.047-77.853,21.047V512
					C302.437,512,346.256,499.497,384,477.708z"></path><path style="fill:#FFD500;" d="M100.174,256c0-28.369,7.742-54.91,21.043-77.847l-86.806-50.034C12.502,165.746,0,209.444,0,256
					s12.502,90.254,34.411,127.881l86.806-50.034C107.916,310.91,100.174,284.369,100.174,256z"></path><path style="fill:#FF4B26;" d="M256,100.174c37.531,0,72.005,13.336,98.932,35.519c6.643,5.472,16.298,5.077,22.383-1.008
					l47.27-47.27c6.904-6.904,6.412-18.205-0.963-24.603C378.507,23.673,319.807,0,256,0C161.34,0,78.586,51.557,34.411,128.119
					l86.806,50.034C148.202,131.62,198.446,100.174,256,100.174z"></path><path style="fill:#D93F21;" d="M354.932,135.693c6.643,5.472,16.299,5.077,22.383-1.008l47.27-47.27
					c6.903-6.904,6.411-18.205-0.963-24.603C378.507,23.672,319.807,0,256,0v100.174C293.53,100.174,328.005,113.51,354.932,135.693z"></path></svg> Continue with Google</a>
				</div>
			</div>
		</div>
		<div class="row justify-content-center">
			<div class="col-lg-10 col-md-10 col-12 mb-2">
				 <div class="orview">
					<span>or</span>
				</div>
			</div>	
			<form method="post" id="user_auth">
				<div class="row justify-content-center">
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU133']?> <span class="star"> *</span></label>
				        	<input class="form-control required" type="text" id="reg-email" name="email" required>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU155']?> </label>
					        <input id="mobile" class="form-control" name="mobile" type="tel">
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU135']?><span class="star">*</span></label>
					        <input class="form-control required" type="text" id="first_name" name="first_name" required>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU136']?><span class="star"> *</span></label>
					        <input class="form-control required" type="text" id="last_name" name="last_name" required>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU137']?>:</label>
				        	<select class="form-control" name="gender" id="gender">
				            	<option value="men">Male</option>
				            	<option value="women">Female</option>			            	
				          	</select>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU138']?>:</label>
			        		<select class="form-control" name="currency" id="currency">
			        		<?php                   
		                        foreach($GLOBALS['currency'] as $key=>$lang){
		                    ?>
		                    	<option value="<?= $key ?>"><?= $lang ?></option>
		                    <? } ?>  			            		
			          		</select>  
						</div>
					</div>
					
				</div>
				<div class="row justify-content-center">
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU140']?></label>
					          	<input class="form-control" type="text" id="street" name="street">
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU141']?> <span class="star"> *</span></label>
					        <input class="form-control required" type="text" id="zip" name="zip" required>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU142']?> <span class="star"> *</span></label>
					          	<input id="city" name="city" class="form-control required" type="text" required>
						</div>
					</div>				
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU143']?> <span class="star"> *</span></label>
					    	<select class="form-control required" id="country" name="country" required>
								<?= $countrylist ?>
							</select>
						</div>
					</div>
					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU144']?> <span class="star"> *</span></label>
					          <input class="form-control required" type="password" id="reg-password" name="password" required>
						</div>
					</div>

					<div class="col-lg-5 col-md-6 col-12">
						<div class="form-group">
							<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU145']?> <span class="star"> *</span></label>
					          <input class="form-control required" id="reg-repassword" name="reg-repassword" type="password" required>
						</div>
					</div>
					
			  		<div class="col-lg-10 col-md-10 col-12">
			  			<div class="form-group">
	                      <label for="captcha">Captcha</label>       
	                      <input class="form-control required" type="text" name="captcha" id="captcha" placeholder="Captcha">
	                      <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
	                      <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                  		</div>
                  	</div>
	               
					<div class="col-lg-10 col-md-10 col-12">
					 	<div class="form-group mb-3">
							<div class="custom-control custom-checkbox">
								<input type="checkbox" class="custom-control-input" id="customCheck1" name="example2" value="Y">
						        <label class="custom-control-label" for="customCheck1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU177']?> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU180']?></label>
					    	</div>
						</div>
					</div>
					<div class="col-lg-10 col-md-10 col-12 alert alert-danger collapse alert-dismissible" style="margin-top: 18px; display: none;">
		                 <span class="errorMessage" id="errorMessage"></span>
		            </div>
				    <div class="col-lg-10 col-md-12 col-12 mt-4">
						<div class="form-group">
				      		<button class="btn btn-primary w-100" type="button" onclick="saveUserData(event)">Sign Up</button>
				    	</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>

<?php $layout->push('csshead') ?>
	<link rel="stylesheet" type="text/css" href="<?php echo $GLOBALS['cssurl']; ?>css/form.css" async="async" as="preload">
<?php $layout->end() ?>

<?php $layout->push('afterscriptsbottom') ?>
	<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/form.js" as="script"></script> 
	<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>js/blocks.js" as="script"></script>
	<script type="text/javascript">				

				function saveUserData(e) {	
					e.preventDefault();				
		            let error = false;
		            let form = $('#user_auth');	         	 
		            form.find('input.required:not([type=checkbox])').each(function () {
		                if ($.trim($(this).val()) === '' || $.trim($(this).val()).length < 3)
		                    error = $(this).addClass('is-invalid');
		                else
		                	$(this).removeClass('is-invalid');
		            });

		            if ($.trim(form.find('#reg-email').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))
		                error = form.find('#reg-email').addClass('is-invalid');
		            else
		            	form.find('#reg-email').removeClass('is-invalid');

					if ($.trim($('#reg-password').val()) != $.trim($('#reg-repassword').val())) {
						error = $('#reg-password').addClass('is-invalid');
						error = $('#reg-repassword').addClass('is-invalid');
					}else{
						$('#reg-password').removeClass('is-invalid');
						$('#reg-repassword').removeClass('is-invalid');
					}

					if ($.trim(form.find('#mobile').val()) == '')
		                error = form.find('#mobile').addClass('is-invalid');
		            else
		            	form.find('#mobile').removeClass('is-invalid');


					if ($.trim(form.find('#customCheck1').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))
		                error = form.find('#reg-email').addClass('is-invalid');

		            if ($.trim(form.find('#captcha').val()) == '') {
		            	error = form.find('#captcha').addClass('is-invalid');
			            alert('captcha Field is Required');
			            return false;
			        }
			        		            
					if (!error) {
	                 	let fd = new FormData(form[0]);
	                 	fd.append('task', 'saveUserData');
						fd.append( 'register', '1' );
						$(this).prop('disabled',true);
						ajaxSend(fd, function (callback) {
	                     try {
	                         let data = JSON.parse(callback);
	                         if (data['type'] === 'ok'){
	                         	setTimeout(function () {
	                                 window.location.href = data['link']
	                            }, 2500);
	                         }else {
			                      if(data['type']=='error'){
			                        $("#errorMessage").text(data['text']);
			                        $('.alert').alert().show();
			                      }
			                      loader_destroy();
			                  }	                            
	                     } catch (e) {
	                     };	                         
	                 	}, true );
	             	}
		        }
	</script>
<?php $layout->end() ?>