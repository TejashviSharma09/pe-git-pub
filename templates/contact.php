<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();
?>
<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 
 <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "url": "https://www.pariseaglecab.com/",
      "logo": "https://www.pariseaglecab.com/assets/images/paris-eagel-cab_logo320.png",
      "image": [
    "https://www.pariseaglecab.com/assets/images/logo.png",
    "https://www.pariseaglecab.com/assets/images/paris-hero-bg.webp",
    "https://www.pariseaglecab.com/assets/images/common/ministry-of-transport-paris-eagle-cab-transfer.webp"
  ],
      "name": "Paris Eagle Cab",
      "sameAs": [
        "https://www.facebook.com/ParisEagleCab/",
        "https://twitter.com/pariseaglecab",
        "https://www.pinterest.com/pariseaglecabs/",
        "https://www.pariseaglecab.com/blog/",
        "https://www.instagram.com/pariseaglecab81/"
      ],
      "slogan": "Paris Eagle Cab",
      "email": "info@pariseaglecab.com",
  "telephone": "+33 698842828 ",
      "address": {
        "@type": "PostalAddress",
        "postalCode": "77230",
        "streetAddress": "19 Rue de Meaux, Dammartin-en-Goële",
        "addressCountry": "FR",
        "addressLocality": "France"
      },
      "founder": {
        "@type": "Person",
        "name": "Anura Nishantha"
      },
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "+33698842828",
          "contactType": "Customer Service",
          "availableLanguage": "English"
        }
      ],
      "description": "Paris Eagle Cab’s Disneyland Paris Taxi transfer service is one of the cheapest Disneyland taxi transfer services across Paris, France. We offer Door-to-door Disneyland taxi transfer with professional chauffeur at low cost, starting from 70€."
    },
    {
      "@type": "WebPage",
      "url": "https://www.pariseaglecab.com/contact-us/",
      "name": "Contact Paris Eagle Cab for Paris Disney Taxi transfer",
      "description": "We offer 24/7 customer support for for Paris Disney Taxi transfer service. Please feel free to ask anything about your booking, pricing and services.Book now!",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "Website",
        "name": "Paris Eagle Cab",
        "url": "https://www.pariseaglecab.com/"
      }
    }
  ]
}
</script>
 <!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?= $GLOBALS['imageurl']; ?>common/contact-banner.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU116']?></h1>
        </div>
    </div>
</section>
<!-- header wrapper end -->

 <!-- content wrapper start -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 gx-lg-5">
            <div class="col-lg-8">
                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CONT1']?>.</p>
            
              <div class="row mt-5">
                    <div class="col-12 col-md-2 col-lg-3"><img src="<?= $GLOBALS['imageurl']; ?>icons/paris-contact.svg" class="img-fluid" alt=""/></div>
                    <div class="col-6 col-md-5 col-lg-5">
                        <h3 class="mb-1 fs-5 fw-bold text-black">Address</h3>
                        <ul>
                            <li>
  <a href="https://share.google/HqmEUgdeO0ZAlKrhz" 
     target="_blank" 
     rel="noopener noreferrer"
     title="Disneyland Transfer By Paris Eagle Cab">
    19 rue de Meaux, 77230 Dammartin en Goele
  </a>
</li> 
                        </ul>
                      <h3 class="mb-1 fs-5 fw-bold text-black mt-4">Email Address</h3>
                        <ul>
                            <li>info@pariseaglecab.com</li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4 col-lg-4">
                        <h3 class="mb-1 fs-5 fw-bold text-black">Phone</h3>
                        <ul>
                            <li><a href="tel:+33 698842828" title="Book Disneyland Transfer On Call">+33 698842828</a></li>
                            <li>UK:<a href="tel:+44 2031292797" title="Call Support - Paris Eagle Cab">+44 2031292797</a></li>
                                                    </ul>
                      <h3 class="mb-1 fs-5 fw-bold text-black mt-4">Business hours</h3>
                        <ul>
                            <li>24 h -7 days</li>
                        </ul>
                    </div>
                    
              </div>
            </div><!--.col-->

            <div class="col-lg-4 formtabs">
                <form id="contactingenquiry" method="post" class="form__wrapp detail__form d-flex flex-column gap-4 pt-3">
                    <h3 class="mb-3 text-center fs-4 text-black fw-bold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_LEAVECONT']?></h3>
                    <div class="">
                        <div class="form-group d-flex align-items-center">
                            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU121']?></label>
                            <div class="d-flex align-items-center w-100">
                                <div class="col px-0"> 
                            <input class="form-control" placeholder="Name" type="text" name="name" id="nameenquiry">
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="form-group d-flex align-items-center">
                            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU122']?></label>
                            <div class="d-flex align-items-center w-100">
                                <div class="col px-0"> 
                            <input class="form-control" placeholder="Email"  type="text" name="email" id="emailenquiry">
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="form-group d-flex align-items-center">
                            <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU123']?></label>
                            <div class="d-flex align-items-center w-100">
                                <div class="col px-0"> 
                            <input class="form-control" placeholder="Phone"  type="text" name="phone" id="phoneenquiry">
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    <div class="">
                         <div class="form-group d-flex align-items-center">
                          <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU124']?></label>
                          <div class="d-flex align-items-center w-100">
                                <div class="col px-0"> 
                            <textarea class="form-control message" placeholder="Message"  name="message" id="messageenquiry"></textarea>
                                </div>                                              
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="form-group d-flex align-items-center">
                            <label>Image Captcha    </label>
                            <div class="d-flex align-items-center w-100">
                                <div class="col px-0"> 
                                    <input class="form-control" placeholder="Captcha"  type="text" name="captcha" id="captcha" placeholder="Captcha">
                                </div>                                              
                            </div>
                        </div>
                        <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                        <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php" class="img-fluid" style="float: right;width: 80px;height: 50px; border-radius: 5px; margin-top: 5px;">
                    </div>
                    
                    <button type="submit" onclick="saveEnquiry1(event)" class="btn btn-primary text-uppercase fs-5 fw-bold rounded-pill"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU125']?></button>
                </form> 
            </div><!--.col-->
        </div><!--.row-->
        <div class="mt-5">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d5229.500123203127!2d2.6817652!3d49.0533757!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e6656cfd6bcc8b%3A0x9bf9e21ef9d5face!2sParis%20Eagle%20Cab!5e0!3m2!1sfr!2sfr!4v1767773222193!5m2!1sfr!2sfr" width="100%" height="450" style="border:0; border-radius: 15px" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div><!--.container-->
</section>
<!-- content wrapper end -->


<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>  
  <script type="text/javascript">
    function saveEnquiry1(e) {
        e.preventDefault();
        let error = false;
        let form = $('#contactingenquiry');
        if ($.trim($('#nameenquiry').val()) == '') {
            form.find('#nameenquiry').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            form.find('#nameenquiry').parents('.form-group').removeClass('has-error');
        }
        if ($.trim(form.find('#emailenquiry').val()) == '' || !isEmail($.trim(form.find('#emailenquiry').val()))){
            form.find('#emailenquiry').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            form.find('#emailenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#phoneenquiry').val()) == '') {
          form.find('#phoneenquiry').parents('.form-group').addClass('has-error');
          error =true;
        }else{
            form.find('#phoneenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#messageenquiry').val()) == '') {
          form.find('#messageenquiry').parents('.form-group').addClass('has-error');
          error =true;
        }else{
            form.find('#messageenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#captcha').val()) == '') {
            $('#captcha').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            $('#captcha').parents('.form-group').removeClass('has-error');
        }

        if (!error) {
            let fd = new FormData(form[0]);
            fd.append('task', 'contact-us');
            ajaxSend(fd, function (callback) {
                try {
                 let data = JSON.parse(callback);

                 if (data['type'] === 'error'){
                    alert(data.text);
                    return;

                 }if (data['type'] === 'ok')                     

                    alert('Thank You For Contacting Us!');

                    document.getElementById('nameenquiry').value = '';

                    document.getElementById('emailenquiry').value = '';

                    document.getElementById('phoneenquiry').value = '';

                    document.getElementById('messageenquiry').value = '';

                    document.getElementById('captcha').value = '';
                    document.getElementById('captcha_img').attr("src",'<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random());

                } catch (e) {

                };

            }, true);

        }      

    }
  </script>

<?php $this->end() ?>

