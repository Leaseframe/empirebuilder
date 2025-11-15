<?php
    
    if (isset($_SESSION['user']['id']) AND isset($_SESSION['user']['full_name'])) 
    {
        header("location: admin/index.php");
    }
    
?>