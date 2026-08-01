<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>VARDHMAN FINANCE ERP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f4f7fb;
    font-family:Segoe UI,Tahoma,sans-serif;
}

/* Sidebar */

.sidebar{

    width:250px;
    position:fixed;
    top:0;
    left:0;
    bottom:0;

    background:#0B4EA2;

    color:#fff;

    overflow-y:auto;

    box-shadow:3px 0 12px rgba(0,0,0,.15);

}

.sidebar h2{

    text-align:center;

    padding:22px;

    font-size:22px;

    font-weight:bold;

    border-bottom:1px solid rgba(255,255,255,.15);

}

.sidebar a{

    display:block;

    color:white;

    text-decoration:none;

    padding:14px 20px;

    transition:.25s;

    font-size:15px;

}

.sidebar a i{

    width:28px;

}

.sidebar a:hover{

    background:#1565C0;

    padding-left:30px;

}

/* Main */

.main{

    margin-left:250px;

}

/* Top Bar */

.topbar{

    background:#ffffff;

    padding:15px 30px;

    position:sticky;

    top:0;

    z-index:1000;

    box-shadow:0 3px 10px rgba(0,0,0,.08);

}

.topbar h4{

    margin:0;

    color:#0B4EA2;

    font-weight:bold;

}

/* Content */

.content{

    padding:25px;

}

/* Cards */

.card{

    border:none;

    border-radius:14px;

    box-shadow:0 6px 18px rgba(0,0,0,.08);

    margin-bottom:20px;

}

.card-header{

    border-radius:14px 14px 0 0 !important;

}

/* Buttons */

.btn-primary{

    background:#0B4EA2;

    border:none;

}

.btn-primary:hover{

    background:#083b7d;

}

/* Tables */

.table{

    background:white;

}

.table thead{

    background:#0B4EA2;

    color:white;

}

.table th{

    vertical-align:middle;

}

.table td{

    vertical-align:middle;

}

/* Dashboard Cards */

.dashboard-card{

    border-radius:15px;

    color:white;

    padding:25px;

}

.dashboard-card h2{

    font-weight:bold;

}

.dashboard-card i{

    font-size:42px;

    opacity:.25;

}

/* Footer */

.footer{

    padding:20px;

    text-align:center;

    color:#666;

}

/* Mobile */

@media(max-width:768px){

.sidebar{

    width:100%;

    position:relative;

    height:auto;

}

.main{

    margin-left:0;

}

}

</style>

</head>

<body>

@include('partials.sidebar')

<div class="main">

@include('partials.header')

<div class="content">

@yield('content')

</div>

@include('partials.footer')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>