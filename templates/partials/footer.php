<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;
?>

  <!-- Footer Start -->
  <footer>
      <script>
(function () {
    function startTracking(){
        if (window.__trackingLoaded) return;
        window.__trackingLoaded = true;

        // 1. Load Google Ads (AW-602461114)
        var adsScript = document.createElement('script');
        adsScript.async = true;
        adsScript.src = 'https://www.googletagmanager.com/gtag/js?id=AW-602461114';
        document.head.appendChild(adsScript);

        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'AW-602461114');

        // 2. Load GTM Container: GTM-TFLFWNNK
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});
        var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
        j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-TFLFWNNK');

        // 3. Load GTM Container: GTM-M2KVGC9
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});
        var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
        j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-M2KVGC9');
        
        console.log('All tracking scripts loaded after interaction.');
    }

    // List of events to trigger the load
    ['click','scroll','mousemove','touchstart','keydown'].forEach(function(ev){
        window.addEventListener(ev, startTracking, {once:true, passive:true});
    });

    // Fallback: Load after 5 seconds if no interaction
    setTimeout(startTracking, 5000);
})();
</script>
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-4 text-center text-lg-start">
          <a href="/" class="d-inline-block logo mb-4">
            <img src="<?= $GLOBALS['imageurl'] ?>logo.png" alt="Paris Eagle Cab, Disney Transfer, CDG to Disney Transfer, CDG to Disneyland private transfer, Disney Paris Transfer" class="img-fluid" width="125" height="40" loading="lazy">
          </a>
          <p>
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GFKUJL']?>
          </p>
          <div class="socialMedia clearfix">
            <a href="https://www.facebook.com/ParisEagleCab/" rel="noopener" target="_blank" class="d-inline-block" aria-label="Follow Paris Eagle Cab on Facebook">
              <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24"><path fill="#717D88" d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4z" stroke-width="0.5" stroke="#717D88"/></svg>
            </a>
            <a href="https://x.com/pariseaglecab" rel="noopener" target="_blank" class="d-inline-block" aria-label="Follow Paris Eagle Cab on Twitter">
              <svg xmlns="http://www.w3.org/2000/svg" width="1.75em" height="1.75em" viewBox="0 0 16 16"><path fill="#717D88" d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07l-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" stroke-width="0.5" stroke="#717D88"/></svg>
            </a>
            <a href="https://www.youtube.com/watch?v=QqhYB8DcOJI" rel="noopener" target="_blank" class="d-inline-block" aria-label="Subscribe Paris Eagle Cab on Youtube">
              <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24"><g fill="none" fill-rule="evenodd"><path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z"/><path fill="#717D88" d="M12 4c.855 0 1.732.022 2.582.058l1.004.048l.961.057l.9.061l.822.064a3.8 3.8 0 0 1 3.494 3.423l.04.425l.075.91c.07.943.122 1.971.122 2.954s-.052 2.011-.122 2.954l-.075.91l-.04.425a3.8 3.8 0 0 1-3.495 3.423l-.82.063l-.9.062l-.962.057l-1.004.048A62 62 0 0 1 12 20a62 62 0 0 1-2.582-.058l-1.004-.048l-.961-.057l-.9-.062l-.822-.063a3.8 3.8 0 0 1-3.494-3.423l-.04-.425l-.075-.91A41 41 0 0 1 2 12c0-.983.052-2.011.122-2.954l.075-.91l.04-.425A3.8 3.8 0 0 1 5.73 4.288l.821-.064l.9-.061l.962-.057l1.004-.048A62 62 0 0 1 12 4m-2 5.575v4.85c0 .462.5.75.9.52l4.2-2.425a.6.6 0 0 0 0-1.04l-4.2-2.424a.6.6 0 0 0-.9.52Z" stroke-width="0.5" stroke="#717D88"/></g></svg>
            </a>
            <a href="https://www.linkedin.com/company/pariseaglecab/" rel="noopener" target="_blank" class="d-inline-block" aria-label="Follow Paris Eagle Cab on linkedin">
              <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="-2 -2 24 24"><path fill="#717D88" d="M19.959 11.719v7.379h-4.278v-6.885c0-1.73-.619-2.91-2.167-2.91c-1.182 0-1.886.796-2.195 1.565c-.113.275-.142.658-.142 1.043v7.187h-4.28s.058-11.66 0-12.869h4.28v1.824l-.028.042h.028v-.042c.568-.875 1.583-2.126 3.856-2.126c2.815 0 4.926 1.84 4.926 5.792M2.421.026C.958.026 0 .986 0 2.249c0 1.235.93 2.224 2.365 2.224h.028c1.493 0 2.42-.989 2.42-2.224C4.787.986 3.887.026 2.422.026zM.254 19.098h4.278V6.229H.254z" stroke-width="0.5" stroke="#717D88"/></svg>
            </a>
			<a href="https://www.tiktok.com/@paris.eagle.cab" rel="noopener" target="_blank" class="d-inline-block" aria-label="Follow Paris Eagle Cab on tiktok">
              <svg width="29" height="32" viewBox="0 0 29 32" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M28.7276 8.01236C26.8985 8.01236 25.2109 7.40643 23.8557 6.38423C22.3014 5.21242 21.1847 3.49352 20.7904 1.51233C20.6927 1.02283 20.6401 0.517674 20.6351 0H15.4102V14.277L15.4039 22.0972C15.4039 24.1879 14.0425 25.9607 12.1552 26.5841C11.6074 26.765 11.0159 26.8508 10.4 26.817C9.61374 26.7738 8.87698 26.5366 8.23662 26.1535C6.87389 25.3385 5.94997 23.8599 5.92493 22.1686C5.88549 19.5251 8.02254 17.3699 10.6641 17.3699C11.1855 17.3699 11.6863 17.4551 12.1552 17.6097V13.7074V12.3046C11.6607 12.2314 11.1574 12.1932 10.6485 12.1932C7.75713 12.1932 5.05296 13.395 3.11997 15.5603C1.65897 17.1965 0.782618 19.2841 0.647409 21.4731C0.470261 24.3488 1.52251 27.0824 3.56316 29.0993C3.863 29.3954 4.17786 29.6702 4.50711 29.9237C6.25669 31.2701 8.39561 32 10.6485 32C11.1574 32 11.6607 31.9624 12.1552 31.8892C14.2597 31.5775 16.2014 30.6141 17.7338 29.0993C19.6167 27.2383 20.657 24.7676 20.6683 22.1379L20.6414 10.4599C21.5396 11.1528 22.5218 11.7262 23.5759 12.1713C25.2153 12.863 26.9536 13.2135 28.7426 13.2129V9.41891V8.01111C28.7439 8.01236 28.7289 8.01236 28.7276 8.01236Z" fill="#717D88"/>
</svg>

            </a>  
			<a href="https://www.instagram.com/pariseaglecab81/" rel="noopener" target="_blank" class="d-inline-block" aria-label="Follow Paris Eagle Cab on instagram">
              <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M24.0009 0H8.00127C3.60177 0 0.00146484 3.6003 0.00146484 7.9998V24.0002C0.00146484 28.3985 3.60177 32 8.00127 32H24.0009C28.4004 32 32.0007 28.3985 32.0007 24.0002V7.9998C32.0007 3.6003 28.4004 0 24.0009 0ZM29.334 24.0002C29.334 26.9401 26.9424 29.3333 24.0009 29.3333H8.00127C5.06095 29.3333 2.6682 26.9401 2.6682 24.0002V7.9998C2.6682 5.0591 5.06095 2.66673 8.00127 2.66673H24.0009C26.9424 2.66673 29.334 5.0591 29.334 7.9998V24.0002Z" fill="#717D88"/>
<path d="M24.6689 9.33291C25.7734 9.33291 26.6688 8.4375 26.6688 7.33296C26.6688 6.22842 25.7734 5.33301 24.6689 5.33301C23.5644 5.33301 22.6689 6.22842 22.6689 7.33296C22.6689 8.4375 23.5644 9.33291 24.6689 9.33291Z" fill="#717D88"/>
<path d="M16.001 8C11.5819 8 8.00122 11.5811 8.00122 15.9998C8.00122 20.4169 11.5819 24.0004 16.001 24.0004C20.4189 24.0004 24.0008 20.4169 24.0008 15.9998C24.0008 11.5811 20.4189 8 16.001 8ZM16.001 21.3337C13.0559 21.3337 10.668 18.9457 10.668 15.9998C10.668 13.0539 13.0559 10.6667 16.001 10.6667C18.9462 10.6667 21.3341 13.0539 21.3341 15.9998C21.3341 18.9457 18.9462 21.3337 16.001 21.3337Z" fill="#717D88"/>
</svg>

            </a>    
          </div>
        </div>
        <div class="col-lg-3 col-md-3 mt-4">
          <p class="h4 text-primary"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU41']?></p>
          <ul>
            <li><a href="<?= $defaultLinks['tours']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_CITY_TOURS']?></a></li>
            <li><a href="<?= $defaultLinks['excursion']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EXCURSION_FRANCE']?></a></li>
            <li><a href="<?= $defaultLinks['booking']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A2']?></a></li>
            <li><a href="<?= $defaultLinks['faq']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAQ11']?></a></li>
            <li><a href="<?= $defaultLinks['rates']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A3']?></a></li>
            <li><a href="<?= $defaultLinks['blog']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BLOG']?></a></li>
            <li><a href="<?= $defaultLinks['contact']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU116']?></a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-5 mt-4">
          <p class="h4 text-primary"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BIPEC1']?></p>
          <ul>
              <li>
  <a href="https://share.google/HqmEUgdeO0ZAlKrhz" 
     target="_blank" 
     rel="noopener noreferrer"
     title="Paris Eagle Cab">
    19 rue de Meaux, 77230 Dammartin en Goele
  </a>
</li>
            
            <li><a href="tel:+33 698842828" title="Book Disneyland Transfer On Call">+33 698842828</a></li>
            <!--<li><a href="tel:+33 695839938">+33 695839938</a></li>-->
            <li><a href="tel:+442031292797">UK: +442031292797</a></li>
            <li><a href="mailto:info@pariseaglecab.com" title="Inquiry on Mail">info@pariseaglecab.com</a></li>
          </ul>
           <div class="d-flex gap-3 align-items-center mofooter">
        <div id="TA_rated116" class="TA_rated">
			<ul id="f8jT3vmjSmN" class="TA_links jtcxTDZCeGVu">
				<li id="txEuzKO" class="VDGCMk9"><a target="_blank" href="https://www.tripadvisor.fr/Attraction_Review-g187147-d9787388-Reviews-Paris_Eagle_Cab-Paris_Ile_de_France.html" aria-label="View Paris Eagle Cab reviews on TripAdvisor"><img src="https://www.tripadvisor.fr/img/cdsi/img2/badges/ollie-11424-2.gif" alt="We are among top 10 disney transfer provider on TripAdvisor" width="146" height="85" loading="lazy"/></a></li></ul>
			   </div><script defer src="https://www.jscache.com/wejs?wtype=rated&amp;uniq=116&amp;locationId=9787388&amp;lang=fr&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
			   
			   <img src="https://www.pariseaglecab.com/assets/images/logo-french-ministry.jpg" alt="Paris Eagle Cab - Licensed by the Minister of Transport office" class="img-fluid" style="width: 140px; height: auto;">
			   
        <div id="TA_cdsratingsonlynarrow274" class="TA_cdsratingsonlynarrow"><ul id="vC8DqFhpyEnc" class="TA_links 7fFeLEB4qgJ"><li id="kBNYSeHd" class="IowC4jwKxL"><a target="_blank" href="https://www.tripadvisor.fr/Attraction_Review-g187147-d9787388-Reviews-Paris_Eagle_Cab-Paris_Ile_de_France.html" aria-label="View Paris Eagle Cab reviews on TripAdvisor"><img src="https://www.tripadvisor.fr/img/cdsi/img2/branding/v2/Tripadvisor_lockup_horizontal_secondary_registered-18034-2.svg" alt="TripAdvisor Reviews for Paris Eagle Cab" width="136" height="94" loading="lazy"/></a></li></ul></div><script defer src="https://www.jscache.com/wejs?wtype=cdsratingsonlynarrow&amp;uniq=274&amp;locationId=9787388&amp;lang=fr&amp;border=true&amp;shadow=true&amp;backgroundColor=white&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
			
			</div>
        </div>
        </div>
      </div>
    </div>
    <div class="footerBottom clearfix">
      <div class="container">
        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_COPYRIGHTPEC']?> &copy; <?= date("Y",time()) ?>. <?=$GLOBALS['ar_define_langterms']['MSG_ALL_ARRPEC']?>   |  <a href="<?= $GLOBALS['defaultLinks']['terms'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COOKIE-POLICY']?></a>   |    <a href="<?= $GLOBALS['defaultLinks']['privacypolicy'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PRIVACY-POLICY']?></a>  |    <a href="https://www.cubicalseo.com/service/seo"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DBCPEC']?></a>
      </div>
    </div>
  </footer>
  <!-- Recommended placement: just before </body> for best non-blocking behavior -->

<div class="whatsappdesk"><a href="https://wa.me/+33698842828" target="_blank" class="whatsapp-color" aria-label="Chat with Paris Eagle Cab on WhatsApp">
    <svg version="1.1" id="fi_733641" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve" width="26" height="26" fill="#fff">
<g>
	<g>
		<path d="M256.064,0h-0.128C114.784,0,0,114.816,0,256c0,56,18.048,107.904,48.736,150.048l-31.904,95.104l98.4-31.456
			C155.712,496.512,204,512,256.064,512C397.216,512,512,397.152,512,256S397.216,0,256.064,0z M405.024,361.504
			c-6.176,17.44-30.688,31.904-50.24,36.128c-13.376,2.848-30.848,5.12-89.664-19.264C189.888,347.2,141.44,270.752,137.664,265.792
			c-3.616-4.96-30.4-40.48-30.4-77.216s18.656-54.624,26.176-62.304c6.176-6.304,16.384-9.184,26.176-9.184
			c3.168,0,6.016,0.16,8.576,0.288c7.52,0.32,11.296,0.768,16.256,12.64c6.176,14.88,21.216,51.616,23.008,55.392
			c1.824,3.776,3.648,8.896,1.088,13.856c-2.4,5.12-4.512,7.392-8.288,11.744c-3.776,4.352-7.36,7.68-11.136,12.352
			c-3.456,4.064-7.36,8.416-3.008,15.936c4.352,7.36,19.392,31.904,41.536,51.616c28.576,25.44,51.744,33.568,60.032,37.024
			c6.176,2.56,13.536,1.952,18.048-2.848c5.728-6.176,12.8-16.416,20-26.496c5.12-7.232,11.584-8.128,18.368-5.568
			c6.912,2.4,43.488,20.48,51.008,24.224c7.52,3.776,12.48,5.568,14.304,8.736C411.2,329.152,411.2,344.032,405.024,361.504z"></path>
	</g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
</svg>
</a></div>
