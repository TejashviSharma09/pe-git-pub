<?php 
global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks;       

// print_r($GLOBALS['writelink']);
// print_r($defaultLinks);die;

$query =  "SELECT a.image, a.text1_file, a.text2_file, a.text3_file, a.text4_file, a.text1_file_alt, a.text2_file_alt,a.text3_file_alt,a.text4_file_alt,a.id,a.title_".$CCpu->lang." as title FROM ws_tours as a where a.active='1' and a.top_tour='1' order by id desc limit  3";
$toptours =mysqli_query($db,$query);
$rowcount=mysqli_num_rows($toptours);
if($rowcount>0){     

	?>   

	<section class="py-5">
		<div class="container py-md-4">
			<div class="d-flex flex-row flex-wrap gap-3 mb-4 align-items-center justify-content-between">
				<h2 class="text-dark fs-1 fw-semibold">Top cities</h2>
				<p class="text-6a mb-0">*PRICE FOR MAXIMUM 8 PASSENGERS ONLY</p> 
				<div class="slider cities-slider">
					<?php
			            foreach($toptours as $key=>$tour){
			            	$link = $CCpu->writelink($GLOBALS['writelink']['tour'],$tour['id']);
			                if($tour['image']){
			                    $image= $tour['image'];
			                }else{
			                    for ($i=1; $i < 5; $i++) { 
			                        $key='text'.$i.'_file';
			                        if($tour[$key]){
			                            $image= $tour[$key];
			                            break;
			                        }
			                    }
			                }
			        ?>
					<div>
						<div class="city__card">
							<div class="card-thumb round overflow-hidden position-relative" >
								<img src="<?= $GLOBALS['uploadtoururl'].$image; ?>" alt="thumbnail" class="img-fluid w-100" loading="lazy" width="219" height="462">
								<div class="position-absolute top-0 start-0 w-100 h-100 p-3 d-flex justify-content-end align-items-end" style="background-color: #00000024;"> 
									<a href="<?= ($link)?$link:'javascript:void(0)'; ?>" class="btn btn-primary rounded-pill py-2 small fw-bold text-uppercase" style="font-size: .875rem;">
										<span>View More</span> 
									</a>
								</div>
							</div>
							<div class=" pt-3 d-flex flex-row flex-wrap justify-content-between">
								<h3 class="lead-sm fw-semibold title"><?= $tour['title'] ?>  (4 hours)</h3>
								<p class="mb-0 price fw-medium small">300€ ONLY</p>
							</div>
						</div>
					</div> 
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
<?php } ?>

