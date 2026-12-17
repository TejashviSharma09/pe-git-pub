<?php global $pageData,$CCpu,$Main; ?>
<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home - Paris Eagle Cab",
      "item": "<?= $GLOBALS['weburl']; ?>"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "<?= $page_data['banner_text']; ?>",
      "item": "<?= $GLOBALS['currentURL']; ?>"
    }
  ]
}
</script>