<?php
         if (isset($_COOKIE['login'])) {
               include 'views/page.php';
         }else {
           include 'views/auth/login.php';
      }

          
   