<?php
    $dir = "galerie";
    if(!is_dir($dir)){
        mkdir($dir);
    }

    if(isset($_FILES['image'])){
        $file = $_FILES['image'];
        if($file['error'] === 0){
            //aici se verifica tipul
            $allowed = ['image/jpeg','image/png','image/gif'];
            $info = getimagesize($file['tmp_name']);
            if (isset($_FILES['image'])) {
                $file = $_FILES['image'];
            }
        }
    }
    header("Location: index.php");
?>