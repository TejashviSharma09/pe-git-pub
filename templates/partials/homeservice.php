<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;
?>


<? 
$getservices = $Db->getall("SELECT title_".$CCpu->lang." as title,text__ as text,id,top_service,text1_file,text2_file,text3_file,text4_file FROM ws_services WHERE active=1 and our_service= '1' ");
if($getservices){
?>
<!--  HOME SERVICE -->
<section class="our__services clearfix">
    <div class="container">
        <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_OUR_SERVICES_HOMEPAGE']?></h2>
    </div>
    <div class="slider service-slider">
        <?php
            
            foreach($getservices as $key=>$service){ 
                $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['service']][$service['id']];
                $title = $service['title'];
                $image= $GLOBALS['uploadserviceurl'].($service['text1_file']?$service['text1_file']:(($service['text2_file'])?$page_data['text2_file']:($service['text3_file']?$service['text3_file']:($service['text4_file']?$service['text4_file']:''))));
                $text = $service['text'];
        ?>
            <div>
                <div class="powering__card" style="background: url(<?= $image ?>) center top no-repeat; background-size:cover" loading="eager">
                    <div class="overlay">
                        <h3><?= $title  ?></h3>
                        <p><?= substr(strip_tags($text),0,70).'...' ?></p>
                        <a href="<?= $inlink ?>">
                            <svg width="66" height="66" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32.8078" cy="32.8079" r="22.7413" transform="rotate(-48.474 32.8078 32.8079)" stroke="white"/>
                                <path d="M32.128 26.5641L32.1949 27.6645L37.0913 27.3673L26.8889 38.8884L27.7143 39.6193L37.9166 28.0981L38.2139 32.9945L39.3142 32.9277L38.9029 26.1528L32.128 26.5641Z" fill="white"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        <?  } ?>     
    </div>

    <div class="container text-center">
        <a href="services" class="more-btn" target="_blank">More Services 
            <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.15074 3.08359L9.11525 4.09089L13.5976 4.24893L3.30384 13.8416L3.99102 14.579L14.2848 4.98633L14.1268 9.46866L15.1341 9.5042L15.3527 3.30222L9.15074 3.08359Z"/>
            </svg>
        </a>
    </div>
</section>  
<?
} 

?>



