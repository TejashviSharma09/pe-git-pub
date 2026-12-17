<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$recentBlogQuery = "SELECT a.id,    
      a.page_title_".$CCpu->lang." AS page_title,     
      a.title_".$CCpu->lang." as title,     
      a.text_".$CCpu->lang." as text,
      a.image,
      a.date,
      b.cpu,
      a.page_title_".$CCpu->lang." AS page_title from ws_news as a left join ws_cpu as b on (b.elem_id=a.id and b.page_id=25 and b.lang='".$CCpu->lang."') WHERE a.active='1' ORDER BY id desc  limit 3";
        
$recentBlog = $Db->getall($recentBlogQuery); 

?>

<!-- Recent Blog -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="mb-3 fs-5 fw-bold text-black"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A34']?></h3>      
    <div class="row">
      <?php                   
        foreach ($recentBlog as $elm) {   
          $orgDate= $elm['date'];  
          $newDate = date("F jS, Y", strtotime($orgDate));
      ?>

         <div class="col-lg-4 col-md-4 col-12">
    <div class="bg-white p-3 rounded-3">
        <a href="<?= $GLOBALS['weburl'].ltrim($elm['cpu'],'/'); ?>" class="text-decoration-none">
            <div class="blogHeader" style="background: url(<?= $GLOBALS['blogurl'].$elm['image']; ?>) center top no-repeat; background-size: cover;"></div>
        </a>
        <h4 class="text-black fs-4 fw-bold mb-3 mt-2">
            <a href="<?= $GLOBALS['weburl'].ltrim($elm['cpu'],'/'); ?>" class="text-decoration-none text-black">
                <?=trim_text( $elm['page_title'], 90 ) ?>
            </a>
        </h4>
        <p class="mb-3"><?=trim_text( $elm['text'], 90 ) ?></p>
        <a href="<?= $GLOBALS['weburl'].ltrim($elm['cpu'],'/'); ?>" class="btn btn-primary rounded-pill fw-bolder text-uppercase fs-6">view detail</a>
    </div>
</div>
      <?php   
        }
      ?>      
    </div>
  </div>
</section>  