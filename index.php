<?php require_once __DIR__ . '/includes/init.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
     <?php  include('includes/link.php')?>
     
</head>    
<body id="home" class="body--with-announcement-banner body--relative preload-sticky page--home with-image no-touch background--image-dark">
    <?php  include('includes/header.php')?>
    <?php  include('landing.php')?>
      <?php  include('includes/footer.php')?>
  


<!-- Blog Hover Zoom (Keeps UX Smooth) -->
<script>
    document.querySelectorAll("#sparqlean-blogs img").forEach(img => {
        img.parentElement.addEventListener("mouseenter", () => img.style.transform = "scale(1.1)");
        img.parentElement.addEventListener("mouseleave", () => img.style.transform = "scale(1)");
    });
</script>

</body>
</html>