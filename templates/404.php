
<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?= $GLOBALS['cssurl'] ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>styles.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl'] ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<div id="content" >            

    <div id="page">

        <div class="container">

                

                <div class="function">

                    

                    <div class="page-error" style="text-align:center;">

                        <img src="<?= $GLOBALS['imageurl'] ?>404.png" class="img-responsive" />

                    </div>                    

                    <div class="clear"></div>                    

                    <div align="center">

                        <div class="btn btn-orange button"> 

                            <a href="<?= $link['home'] ?>">

                                <?= $GLOBALS['ar_define_langterms']['MSG_ALL_GO_TO_HOME_PAGE']?>

                            </a>

                            

                        </div>

                    </div>

                    

                </div>

            

        </div>

    </div>

</div>

</br>

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl'] ?>jquery-1.11.1.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>bootstrap.bundle.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>custom.js" as="script" ></script>

<?php $this->end() ?>

