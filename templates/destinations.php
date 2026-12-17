<?php
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;
$this->layout('layouts/destination', ['title' => 'User Profile']) ?>

<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end() 
?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"  />
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 	


	<!-- Inner Banner  -->
	<section class="inner__banner clearfix" style="background: url(<?= $GLOBALS['imageurl']; ?>destinations-bg.png) center top no-repeat; background-size: cover;">
		<div class="container">
			<h1>All Destinations</h1>
		</div>
	</section> 

			<!-- Destinations  -->
	<section class="servicepage clearfix">
		<div class="container">
			<div class="row">
			<?php
				$query =  "SELECT group_concat(ar.title__ SEPARATOR '&&') as title,group_concat(ar.text2_file SEPARATOR '&&') as image,group_concat(ar.text2_file_alt SEPARATOR '&&') as alt,GROUP_CONCAT(ar.id) AS ar_id,group_concat(ar.text4__ SEPARATOR '&&') as text,ar.country_id,country.name  FROM ws_airports ar LEFT JOIN country ON ar.country_id=country.id WHERE active=1 GROUP BY country_id ORDER BY ar.id ASC";
          		$getairports = $Db->getall($query);
            	foreach($getairports as $airport){			
					 		//if(isset($airport['name']) && !empty($airport['name'])){ 
					 	?>
					 	<div class="col-lg-12 col-md-12 col-12"> <h2><?= $airport["name"] ?> </h2> </div>
					 	<?php	
					 		//}
							$airportids=explode(',', $airport['ar_id']);
							$airport_titles=explode('&&', $airport['title']);
							$airport_image=explode('&&', $airport['image']);
							$text=explode('&&', $airport['text']);
							// $airport_alt=explode('&&', $airport['alt']);
							foreach ($airportids as $key => $airport_id) {  
							$image = $GLOBALS['uploadairporturl'].$airport_image[$key];               
			        	?>
			        	<div class="col-lg-4 col-md-4 col-12">
			        		<div class="powering__card" style="background: url(<?= $image; ?>) center top no-repeat; background-size: cover;">
								<div class="overlay">
									<h3><?=$airport_titles[$key]?></h3>
									<p><?= (substr(strip_tags($text[$key]),0,70) !='')?substr(strip_tags($text[$key]),0,70).'...':''; ?></p>
									<a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['airport']][$airport_id] ?>">
										<svg width="66" height="66" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
											<circle cx="32.8078" cy="32.8079" r="22.7413" transform="rotate(-48.474 32.8078 32.8079)" stroke="white"/>
											<path d="M32.128 26.5641L32.1949 27.6645L37.0913 27.3673L26.8889 38.8884L27.7143 39.6193L37.9166 28.0981L38.2139 32.9945L39.3142 32.9277L38.9029 26.1528L32.128 26.5641Z" fill="white"/>
										</svg>
									</a>
								</div>
							</div>
			        	</div>
			       	 	<?php } ?>
	        			
					<?php } ?>
		</div>
	</section>

<?php $this->insert('partials/whytrip') ?> 

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"  ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"  ></script>
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.bundle.min.js" as="script"  ></script>
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"  ></script>
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"  ></script>
<?php $this->end() ?>



