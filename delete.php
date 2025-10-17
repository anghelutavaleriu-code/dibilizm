<?php
    $dir = "galerie";
    if(isset($_GET['file'])){
        $file = basename($_GET['file']);
        $path = $dir .  "/" . $file;
        if(file_exists($path)){
            unlink($path);
        }
    }
    header("Location: index.php")
?>