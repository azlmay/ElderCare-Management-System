<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElderCare Management System</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #782986;
            --secondary-color: #9358ac;
            --accent-color: #b583c9;
            --light-bg: #f6e7f1;
            --mid-bg: #e5c8e5;
        }

        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, var(--mid-bg) 40%, var(--accent-color) 70%, var(--secondary-color) 90%, var(--primary-color) 100%) !important;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #782986 0%, #9358ac 100%);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link,
        .navbar-custom .navbar-toggler-icon {
            color: #fff !important;
        }

        .navbar-custom .nav-link.active,
        .navbar-custom .nav-link:focus,
        .navbar-custom .nav-link:hover {
            color: #b583c9 !important;
        }

        .btn-custom {
            background: linear-gradient(90deg, #b583c9 0%, #9358ac 100%);
            color: #fff;
            border: none;
        }

        .btn-custom:hover {
            background: linear-gradient(90deg, #9358ac 0%, #782986 100%);
            color: #fff;
        }

        .form-label {
            color: #782986;
            font-weight: 500;
        }

        .section-title,
        .display-4,
        h1,
        h2,
        h3,
        h4,
        h5 {
            color: #782986;
        }

        .card {
            border: none;
            box-shadow: 0 8px 32px 0 rgba(120, 41, 134, 0.10);
        }

        .footer {
            background: linear-gradient(90deg, #782986 0%, #9358ac 100%);
            color: #fff;
        }

        .footer a {
            color: #e5c8e5;
        }

        .footer a:hover {
            color: #fff;
        }
    </style>
</head>

<body>