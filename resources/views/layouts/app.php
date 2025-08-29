<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo $description ?? 'شركة سهم القابضة التجارية - شركة استثمارية سعودية رائدة'; ?>">
    <meta name="keywords" content="<?php echo $keywords ?? 'سهم القابضة, استثمار, السعودية, شهم المالية, محفظة رقمية'; ?>">
    
    <title><?php echo $title ?? 'سهم القابضة التجارية'; ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/custom.css'); ?>">
    
    <?php if (isset($extra_head)) echo $extra_head; ?>
</head>

<body>
    <div class="fixed-page-background">
        <div class="fixed-page-background_img"></div>
    </div>
    <div class="blur"></div>
    
    <div class="page-wrapper">
        <?php include 'partials/navbar.php'; ?>
        
        <main class="mx-auto">
            <?php if (isset($content)) echo $content; ?>
        </main>
        
        <?php include 'partials/footer.php'; ?>
    </div>
    
    <!-- Custom JavaScript -->
    <script src="<?php echo asset('js/app.js'); ?>"></script>
    <?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
