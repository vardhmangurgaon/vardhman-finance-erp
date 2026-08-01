<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>VARDHMAN FINANCE ERP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:Segoe UI,Tahoma,sans-serif;
}

.sidebar{

    position:fixed;
    top:0;
    left:0;

    width:250px;
    height:100vh;

    background:#0B4EA2;
    color:white;

}

.content{

    margin-left:250px;

}

.card{

    border:none;
    border-radius:12px;

}

</style>

</head>

<body>

@include('partials.sidebar')

<div class="content">

@include('partials.header')

<div class="container-fluid mt-4">

@yield('content')

</div>

</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>