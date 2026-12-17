<?php global $pageData,$CCpu,$Main; ?>
<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= $GLOBALS['currentURL']; ?>"
  },
  "headline": "<?= $blog['title']; ?>",
  "description": "<?php echo substr(strip_tags($blog['text']), 0,1500); ?>",
  "image": "<?= $GLOBALS['blogurl'].$blog['image']; ?>",  
  "author": {
    "@type": "Person",
    "name": "Paris Eagle Cab",
    "url": "<?= $GLOBALS['weburl']; ?>"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Paris Eagle Cab",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= $GLOBALS['weburl']; ?>assets/images/logo.png"
    }
  },
  "datePublished": "<?= date("Y-m-d", strtotime($blog['date'])); ?>T09:00:00+00:00",
"dateModified": "<?= date("Y-m-d", strtotime($blog['date'])); ?>T09:00:00+00:00"
}

</script>