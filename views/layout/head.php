<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Perpus PAsundan</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="assets/vendors/jquery-bar-rating/css-stars.css" />
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css" />
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/demo_1/style.css" />
    <!-- End layout styles -->
    <link rel="shortcut icon" href="assets/images/favicon.png" />

    <style>
      /* Struktur Utama Card Dash */
.card-dash {
    border: none;
    /*border-radius: 20px;*/
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    z-index: 1;
}

/* Efek Hover Universal */
.card-dash:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

/* Mengatur Icon agar selalu di pojok kanan bawah */
.card-dash .icon {
    position: absolute;
    right: 15px;
    bottom: -10px; /* Sedikit tenggelam untuk estetika */
    transition: all 0.4s ease;
    z-index: -1; /* Supaya tidak menutupi teks */
}

.card-dash:hover .icon {
    transform: scale(1.2) rotate(-10deg);
    bottom: 5px;
}

/* Efek Kilauan Putih (Universal Shine) */
.card-dash::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255, 255, 255, 0.2),
        transparent
    );
    transition: 0.6s;
}

.card-dash:hover::before {
    left: 100%;
}

.card-dash.bg-danger { background: linear-gradient(135deg, #ee0979, #ff6a00) !important; }
.card-dash.bg-primary { background: linear-gradient(135deg, #00c6ff, #0072ff) !important; }
.card-dash.bg-success { background: linear-gradient(135deg, #11998e, #38ef7d) !important; }
.card-dash.bg-warning { background: linear-gradient(135deg, #f2994a, #f2c94c) !important; }
    </style>
  </head>

  
  