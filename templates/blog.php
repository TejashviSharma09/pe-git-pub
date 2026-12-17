<?php 
global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]) 
?>
<?php  
	$this->push('meta'); 
	$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
 	$this->end() 
 ?>

<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<!-- header wrapper start -->
<section class="py-5 bg-dark position-relative">
    <img src="<?= $GLOBALS['imageurl'] ?>common/blog-banner.png" alt="Paris Eagle Cab Blog Banner" class="img-fluid w-100 h-100 object-fit-cover position-absolute top-0 start-0 z-0">
    <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-50 z-1"></div>
    <div class="container py-5 position-relative z-2">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-white">Blogs | Latest Updates</h1>
        </div>
    </div>
</section>
<!-- header wrapper end -->

<!-- content wrapper start -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 gx-lg-5">
            <div class="col-lg-4 formtabs order-lg-2">
                <div style="border:1px solid #eee; border-radius: 10px;"><?php  $this->insert('partials/heroarea_home_new',['layout'=>$this,'flash'=>$flash]) ?></div>
            </div><!--.col-->
            <div class="col-lg-8 order-lg-1">
            	<?php  									
					foreach ($blogelement as $elm) {	
						$orgDate= $elm['date']; 
						$newDate = date("F jS, Y", strtotime($orgDate));  
												
				?>
               <div class="blogcard clearfix mb-3">
					<div class="row">
						<div class="col-lg-4 col-md-4 col-12">
							<img src="<?php echo $GLOBALS['blogurl'].$elm['image']; ?>" alt="<?php echo $elm['page_title']; ?>" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
						</div>
						<div class="col-lg-8 col-md-8 col-12">
							<h2><?php echo $elm['page_title']; ?></h2>
							<p><?php echo trim_text($elm['text'], 0,300).'...'; ?></p>
							<a href="<?= $GLOBALS['weburl'].ltrim($elm['cpu'],'/'); ?>" class="btn btn-primary rounded-pill fw-bolder text-uppercase" aria-label="Read more about <?php echo $elm['page_title']; ?>">Read More</a>
						</div>
					</div>
				</div>
            	<?php   
					}
				 	paginate( $Paginator )
				 ?>
            </div>
            
        </div>
    </div>
</section>	



<?php $this->insert('partials/footer') ?>    
<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['jsurl']; ?>jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>


