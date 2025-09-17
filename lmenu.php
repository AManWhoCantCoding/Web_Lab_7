<?php
require "data.php";
foreach($data as $menuitem => $value){
    echo "<a href='?gr=".$menuitem."' class='list-group-item list-group-item-action'>".$menuitem."</a>";
}
?>
