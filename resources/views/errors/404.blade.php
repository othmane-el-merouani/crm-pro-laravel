<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found</title>
    <link id="bootstrap-css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
          onerror="this.href='{{ asset('css/bootstrap.min.css') }}'">
    <style>
        body {
            background: #0a0a0f;
            color: #f0f0f5;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .error-number {
            font-size: 120px;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #6c63ff, #ff6584);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 16px;
        }
        .error-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .error-subtitle {
            color: #6b6b80;
            font-size: 15px;
            margin-bottom: 32px;
        }
        .btn-home {
            background: #6c63ff;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-home:hover { opacity: 0.85; color: white; }
    </style>
</head>
<body>
    <div>
        <div class="error-number">404</div>
        <div class="error-title">Page Not Found</div>
        <div class="error-subtitle">
            The page you're looking for doesn't exist or you don't have access to it.
        </div>
        @if(session('user_role') === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn-home">
                ← Back to Dashboard
            </a>
        @elseif(session('user_role') === 'employee')
            <a href="{{ route('employee.dashboard') }}" class="btn-home">
                ← Back to Dashboard
            </a>
        @elseif(session('user_role') === 'client')
            <a href="{{ route('client.dashboard') }}" class="btn-home">
                ← Back to Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-home">
                ← Back to Login
            </a>
        @endif
    </div>
</body>
</html>