<?php
    $dir = "galerie";
    if (isset($_GET['file'])){
        $file = basename($_GET['file']);
        $path = $dir . "/" . $file;
        if(file_exists($path)){
            header("Content-Disposition: attachment: filename=\"$file\"");
            header("Content-Type: application/octet-stream");
            readfile($path);
        }
    }
?>