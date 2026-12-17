<?php global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks;       

 ?>
 <?php
    if(isset($faq_type)){
        $dataget=mysqli_query($db,"SELECT * FROM ws_faq where active='1' and faq_title='".$page_data['id']."' and page_type='".$faq_type."' and active='1'");   
         $faqschemavalidate = ["@context"=>"https://schema.org","@type"=>"FAQPage"];
    }else{
        if(isset($type) && $type =='faq'){
            $dataget=mysqli_query($db,"SELECT * FROM ws_footer_faq where active='1'");           
        }else{
            $dataget=mysqli_query($db,"SELECT * FROM ws_footer_faq where active='1' limit 10");                   
        }

        
    }                        
    $rowcount=mysqli_num_rows($dataget);            
if($rowcount>0){    
   
?>
<!-- FAQs -->
<section class="faqs py-5">
    <div class="container">
        <div id="accordion" class="accordion">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-6 col-12 mt-4"> 
                    <h2 class="col text-center m-0 text-dark">Frequently Asked Questions</h2>
                    <div class="accordion faq2 accordion-flush" id="accordionfaq">
                <?php
                    $i=1;    
                    foreach($dataget as $value){
                        if(isset($faq_type)){
                            $faqschemavalidate["mainEntity"][]=[
                                "@type"=>"Question",
                                "name"=>$value['title_'.$CCpu->lang],
                                "acceptedAnswer"=>[
                                    "@type"=>"Answer",
                                    "text"=> $value['text_'.$CCpu->lang]
                                ]
                            ];
                        }
                ?>
                <div class="accordion-item p-0 bg-transparent">
                    <h3 class="accordion-header"> 
                        <button class="accordion-button lead-sm fw-medium px-0 py-4 bg-transparent shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>" aria-expanded="false" aria-controls="faq<?php echo $i; ?>">
                            <?php echo $value['title_'.$CCpu->lang];?>
                        </button>                            
                    </h3>
                    <div id="faq<?php echo $i; ?>" class="accordion-collapse active collapse" data-bs-parent="#accordionfaq">
                        <div class="accordion-body px-0 pt-0">
                            <?php echo $value['text_'.$CCpu->lang];?>
                        </div>
                    </div>
                </div>
                <?php
                     $i++;   
                    }
                ?>
                    </div>
                </div>
            </div>
        </div>
		<?php if(!(isset($type) && $type =='faq')){ ?>
		<div class="text-center">
			<a href="<?= $defaultLinks['faq'] ?>" class="btn btn-primary fw-semibold rounded-pill px-4 pt-2 pb-2 mt-4">View All FAQs</a>
		</div>
		<?php } ?>
    </div>
</section>

<?php 
if(isset($faq_type)){
    $layout->push('scripthead') ?>
    <script type="application/ld+json">
         <?php echo json_encode($faqschemavalidate); ?>
    </script>
    <?php $layout->end() ?>

<?php } } ?>


