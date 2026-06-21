<?php
    if(isset($_SERVER['HTTPS'])){
        $protocol = "https";
    }else{
        $protocol = "http";
    }
    $host = $_SERVER['HTTP_HOST'];
    $url = $protocol."://".$host."/SI%20Laundry";
    
    echo '    
        <style>
            .navbar {
                background-color: #4BB8FA;
                padding-left: 30px;
                padding-right: 30px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .navbar-brand {
                font-weight: 700;
                color: #ffffff !important;
                letter-spacing: 1px;
            }
        </style>

        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="'.$url.'/login.php">SI LAUNDRY</a>
            </div>
        </nav>';
?>