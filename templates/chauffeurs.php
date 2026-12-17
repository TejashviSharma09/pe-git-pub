<?php
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;
 $this->layout('layouts/destination', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();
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
            <h1>All Chauffeurs</h1>
        </div>
    </section> 



<section class="servicepage clearfix">
        <div class="container">
            <div class="row">    
            <?php
            $query ="SELECT                             
                    ar.title__ as title,ar.text4__ as text,ar.text1_file as image,ar.text2_file_alt as alt, ar.id
                    FROM ws_chauffeur as ar where  ar.active=1 ORDER BY ar.id ASC ";                 
                $getCities = $Db->getall($query);   
                foreach($getCities as $chauffeur){
            ?>  
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="powering__card" style="background: url(<?= $GLOBALS['uploadchauffeururl'].$chauffeur['image']; ?>) center top no-repeat; background-size: cover;">
                            <div class="overlay">
                                <h3><?=$chauffeur['title']?></h3>
                                <p><?= (substr(strip_tags($chauffeur['text']),0,70) !='')?substr(strip_tags($chauffeur['text']),0,70).'...':''; ?></p>
                                <a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['chauffeur']][$chauffeur['id']] ?>">
                                    <svg width="66" height="66" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="32.8078" cy="32.8079" r="22.7413" transform="rotate(-48.474 32.8078 32.8079)" stroke="white"/>
                                        <path d="M32.128 26.5641L32.1949 27.6645L37.0913 27.3673L26.8889 38.8884L27.7143 39.6193L37.9166 28.0981L38.2139 32.9945L39.3142 32.9277L38.9029 26.1528L32.128 26.5641Z" fill="white"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>        
                
                        
                <?php } ?>
                
            </div>                     
        </div>
    </section>

<?php $this->insert('partials/faq') ?> 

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