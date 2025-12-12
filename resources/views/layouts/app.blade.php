<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Employee Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .form-control, .form-select {
            font-size: 14px;
            padding: 6px 10px;
            background: #fff;
        }
        label {
            font-weight: 600;
            font-size: 14px;
        }
        .card {
            border-radius: 10px;
        }

        /* Header style */
        .topbar {
            background: #0d6efd;
            padding: 12px 0;
            color: #fff;
        }

        /* Footer style */
        .footer {
            background: #f1f1f1;
            padding: 10px;
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>

<body class="bg-light">

    <!-- HEADER -->
    <div class="topbar text-center">
        <h5 class="m-0">Employee Management System</h5>
    </div>

    <!-- PAGE CONTENT -->
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © {{ date('Y') }} Your Company Name. All Rights Reserved.
    </div>

</body>
</html>
