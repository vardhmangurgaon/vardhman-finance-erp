<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VARDHMAN FINANCE ERP')</title>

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

            z-index:1000;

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

            color:#fff;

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

            min-height:100vh;

        }

        /* Header */

        .topbar{

            background:#fff;

            padding:15px 25px;

            position:sticky;

            top:0;

            z-index:999;

            box-shadow:0 3px 10px rgba(0,0,0,.08);

        }

        .content{

            padding:25px;

        }

        .card{

            border:none;

            border-radius:14px;

            box-shadow:0 6px 18px rgba(0,0,0,.08);

        }

        .card-header{

            border-radius:14px 14px 0 0 !important;

        }

        .btn-primary{

            background:#0B4EA2;

            border:none;

        }

        .btn-primary:hover{

            background:#083b7d;

        }

        .table thead{

            background:#0B4EA2;

            color:#fff;

        }

        .footer{

            text-align:center;

            padding:18px;

            color:#666;

            font-size:14px;

        }

        @media(max-width:768px){

            .sidebar{

                position:relative;

                width:100%;

                height:auto;

            }

            .main{

                margin-left:0;

            }

        }

    </style>

    @stack('styles')

</head>

<body>

@include('partials.sidebar')

<div class="main">

    @include('partials.header')

    <div class="content">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        @yield('content')

    </div>

    @include('partials.footer')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Additional page scripts (Required for Razorpay) --}}
@stack('scripts')

</body>

</html>