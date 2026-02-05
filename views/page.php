<?php

include 'layout/head.php';
include 'layout/sidebar.php';
include 'layout/navbar.php';

//konten disini
if (isset($_GET['page']))   {
    $page=$_GET['page'];

    if (isset($_GET['file'])) {
        $file=$_GET['file'];
        include "pages/$page/$file.php";
    }else{
        include "pages/$page/$page.php";
    }
}else{
    include "pages/dashboard/dashboard.php";
}

include 'layout/footer.php';
include 'layout/foot.php';
