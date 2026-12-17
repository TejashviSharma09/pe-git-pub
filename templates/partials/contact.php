<!-- CONTACT HOME PAGE -->
<section class="py-5 bg-light contact__wrapper">
   <form id="contactingenquiry1" method="post">
    <div class="container">
       <h2 class="fs-2 fw-semibold mb-4 text-dark"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A36']?></h2>
       <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6">
           <div >
                <input type="text" class="form-control rounded-pill fw-medium px-3" name="name" id="nameenquiry1" placeholder="Full name">
           </div>
           <div>
                <input id="serviceenquiry" class="form-control rounded-pill fw-medium px-3" name="service" type="text" placeholder="Services">
           </div>
           <div >            
                <input id="phoneenquiry1" class="form-control rounded-pill fw-medium px-3" name="phone" type="tel" placeholder="Phone number">
           </div>
           <div >
                <input class="form-control rounded-pill fw-medium px-3" type="text" name="captcha" id="captchacontact" placeholder="Captcha">
            </div>
            <div>
                <img id="captcha_imgbootom" src="<?= $GLOBALS['weburl']; ?>captcha.php" class="img-fluid rounded-pill" alt="Paris Cab Service CAPTCHA image" width="125" height="40" loading="lazy"/> 
                <a href="#" onclick="document.getElementById('captcha_imgbootom').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PECABB21']?></a>
            </div>
           <div >
            <button class="btn btn-primary w-100 fw-semibold rounded-pill px-3" type="submit" onclick="saveEnquiry(event)"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU38']?></button>
           </div>
       </div>
    </div>    
  </form>
</section>

<?php $layout->push('afterscriptsbottom') ?>
  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" defer></script> 
  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" defer></script>  
  <script type="text/javascript">
    function saveEnquiry( e ) {
        e.preventDefault()
      let error = false;
      let form = $('#contactingenquiry1');
      if ($.trim($('#nameenquiry1').val()) == '') {
          alert('Name Field is Required');
          return false;
      }
      if ($.trim($('#serviceenquiry').val()) == '') {
          alert('Service Field is Required');
          return false;
      }
      if ($.trim($('#phoneenquiry1').val()) == '') {
          alert('phone Field is Required');
          return false;
      }      

      if ($.trim($('#captchacontact').val()) == '') {

          alert('captcha Field is Required');

          return false;

        } 
      if (!error) {
         let fd = new FormData(form[0]);
         fd.append('task', 'contact');
         ajaxSend(fd, function (callback) {
             try {
                 let data = JSON.parse(callback);
                 if (data['type'] === 'error'){
                    alert(data.text);
                    return;
                 }if (data['type'] === 'ok')                     
                    alert('Thank You For Contacting Us!');
                    document.getElementById('nameenquiry1').value = '';
                    document.getElementById('serviceenquiry').value = '';
                    document.getElementById('phoneenquiry1').value = '';
             } catch (e) {
             };
         }, true);
       }      
    }
  </script>
<?php $layout->end() ?>
