<?php 
global $pageData,$CCpu;
$this->layout('layouts/headerfooterlayout', ['title' => 'User Profile']) ?>
<?php  
	$this->push('meta'); 
	$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
 	$this->end() 
 ?>
<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.png" />
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet"  type="text/css"/>

<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<!-- Inner Banner  -->
<section class="py-5 bg-dark position-relative" style="background: url(<?= $GLOBALS['imageurl']; ?>destinations-bg.png) center top no-repeat; background-size: cover;">
 
	
	
	<img src="<?= $GLOBALS['imageurl']; ?>common/contact-banner.png" alt="banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
            <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
            <div class="container py-5 position-relative z-2">
                 	<h1>
			<?php 

				echo $pageData['pageData']['title_'.$CCpu->lang]; 

			?>
		</h1>
                 
            </div>
	
	
	
</section>


<section class="py-5 privacyPage">
    <div class="container">
        
 <div class="row align-items-center justify-content-between">
<!--<div class="normalpagestatic clearfix">-->
	<div class="container">
	   
		<?php 

		echo $pageData['pageData']['text_'.$CCpu->lang]; 

		?>
	</div>
</div>

    </div>
</section>





<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>
<?php $this->end() ?>
