<?php 

global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;

?>
<?php $layout->push('scripthead') ?>

<?php $layout->insert('partials/breadcrumbschema',['page_data'=>$page_data]) ?> 
 <?php  $this->insert('partials/trackingcode') ?> 
<?php $layout->end() ?>

<section class="airportwrap clearfix">
  <div class="container">
    <div class="row align-items-center justify-content-between flex-column-reverse flex-md-row">
      <div class="col-lg-5 col-md-6 col-12">
        <?=  ($page_data['title'])?"<h2>".$page_data['title']."</h2>":"" ?>
        <?= ($page_data['text'])?$page_data['text']:"" ?>
      </div>
      <div class="col-lg-6 col-md-6 col-12">
        <div class="airport-thumb"><img src="<?= $imageurl.$page_data['text1_file'] ?>" class="img-fluid" loading="eager" alt="<?php echo (!empty($page_data['text1_file_alt'])?$page_data['text1_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
      </div>
    </div>
  </div>
</section>
  

<section class="airportwrap clearfix">
  <div class="container">
    <div class="row align-items-center justify-content-between flex-column-reverse flex-md-row">
      <div class="col-lg-6 col-md-6 col-12">
        <div class="airport-thumb"><img src="<?= $imageurl.$page_data['text2_file'] ?>" class="img-fluid" loading="eager" alt="<?php echo (!empty($page_data['text1_file_alt'])?$page_data['text1_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
      </div>
      <div class="col-lg-5 col-md-6 col-12">
        <?php echo  ($page_data['title1'])?"<h2>".$page_data['title1']."</h2>":"" ?>
        <?php echo ($page_data['text1'])?"<p> ".$page_data['text1']."</p> ":"" ?>  
      </div>
    </div>
  </div>
</section>
  
<section class="airportwrap clearfix bg-white">
  <div class="container">
    <div class="row align-items-center justify-content-between">
      <div class="col-lg-5 col-md-6 col-12">
        <?php echo  ($page_data['title2'])?"<h2>".$page_data['title2']."</h2>":"" ?>
        <?php echo ($page_data['text2'])?"<p> ".$page_data['text2']."</p> ":"" ?>  
      </div>
      <div class="col-lg-6 col-md-6 col-12">
        <div class="airport-thumb"><img src="<?= $imageurl.$page_data['text3_file'] ?>" class="img-fluid" loading="eager" alt="<?php echo (!empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
      </div>
    </div>
  </div>
</section>
  
<section class="airportwrap clearfix">
  <div class="container">
    <div class="row align-items-center justify-content-between flex-column-reverse flex-md-row">
      <div class="col-lg-6 col-md-6 col-12">
        <div class="airport-thumb"><img src="<?= $imageurl.$page_data['text4_file'] ?>" class="img-fluid" loading="eager" alt="<?php echo (!empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
      </div>
      <div class="col-lg-5 col-md-6 col-12">
        <?php echo  ($page_data['title3'])?"<h2>".$page_data['title3']."</h2>":"" ?>
        <?php echo ($page_data['text3'])?"<p> ".$page_data['text3']."</p> ":"" ?>  
      </div>
    </div>
  </div>
</section>
  
<section class="airportwrap clearfix bg-white">
  <div class="container">
    <div class="row align-items-center justify-content-between">
      <!-- <div class="col-lg-6 col-md-6 col-12">
        <div class="airport-thumb"> <img src="<?= $imageurl.$page_data['text4_file'] ?>" class="img-fluid" loading="eager" alt="<?php echo (!empty($page_data['text4_file_alt'])?$page_data['text4_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
      </div>
      <div class="col-lg-5 col-md-6 col-12"> -->
        <div>
        <?php echo ($page_data['text5'])?"<p> ".$page_data['text5']."</p> ":"" ?>  
      </div>
      <!-- </div> -->
    </div>
  </div>
</section>
  