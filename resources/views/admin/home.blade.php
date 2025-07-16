<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Animate.css for fade-in effects -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Custom Styles -->
    <style>
        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            overflow: hidden;
        }
        .dashboard-container {
            max-width: 700px;
            margin: auto;
            margin-top: 12%;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 600;
        }
        .btn-logout {
            margin-top: 30px;
        }
        .blur-bg {
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>

    <div class="dashboard-container text-center animate__animated animate__fadeInDown blur-bg">
        <h1 class="welcome-title">Welcome, {{ $admin->name }}</h1>
        <p class="lead mt-3">You are logged into the Admin Panel</p>

        <div class="mt-4">
            <a href="#" class="btn btn-outline-light me-2">View Users</a>
            <a href="#" class="btn btn-outline-light me-2">Manage Settings</a>
            <a href="#" class="btn btn-outline-light">Reports</a>
        </div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="btn-logout">
            @csrf
            <button type="submit" class="btn btn-danger btn-lg">Logout</button>
        </form>
    </div>

</body>
</html>
