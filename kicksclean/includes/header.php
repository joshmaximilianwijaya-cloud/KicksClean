<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'KicksClean'; ?></title>
    <?php
    $css_file = file_exists('assets/css/style.css') ? 'assets/css/style.css' : '../assets/css/style.css';
    $css_version = file_exists($css_file) ? filemtime($css_file) : time();
    ?>
    <link rel="stylesheet" href="<?php echo (file_exists('assets/css/style.css')) ? '' : '../'; ?>assets/css/style.css?v=<?php echo $css_version; ?>">
    <script src="<?php echo (file_exists('assets/js/script.js')) ? '' : '../'; ?>assets/js/script.js" defer></script>
</head>
<body>