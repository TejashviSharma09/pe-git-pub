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
            <h1>All Cities</h1>
        </div>
    </section> 



<section class="destinationpage clearfix">
        <div class="container">
            <div class="row">    
            <?php
            $query ="SELECT                             
                    a.id, 
                    a.title_".$CCpu->lang." as title,
                    a.id
                    FROM ws_chauffeur as a where  a.active='1'";                    
            $getCities = $Db->getall($query);   
            $citieschunk = array_chunk($getCities,5);
            foreach($citieschunk as $cities){
                ?>
                <div class="col-lg-4 col-md-4 col-12">
                    <!-- <h2> services First </h2> -->
                    <ul>
                <?
                foreach($cities as $city){
            ?>          
                    <li><a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['city']][$city['id']] ?>"><?=$city['title']?></a></li>
                        
                <?php } ?>
                </ul>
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