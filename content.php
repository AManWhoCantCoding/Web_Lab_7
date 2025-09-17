<?php
require_once "data.php";
$cag = $_GET['gr'];
if(!$cag || !array_key_exists($cag, $data)){
    $keys=array_keys($data);
    header("Location: .?gr=".($keys[0]));
}
$man = $data[$cag];

foreach($man as $mankey=>$manval){
    echo "<h5 class='bg-primary text-white p-2 rounded mt-3'>$mankey</h5>";
    echo "<div class='row'>";
    foreach($manval as $prod){
        $imgFile = "images/products/" . strtolower(str_replace(" ", "-", $prod)) . ".jpg";

        echo "<div class='col-md-3 col-sm-6 mb-3'>";
        echo "<div class='card h-100 text-center shadow-sm'>";
        if(file_exists($imgFile)){
            echo "<img src='".$imgFile."' class='card-img-top p-2' alt='".$prod."' style='max-height:150px; object-fit:contain;'>";
        }
        echo "<div class='card-body p-2'>";
        echo "<h6 class='card-title'>".$prod."</h6>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
}
?>
