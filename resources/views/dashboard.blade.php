<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #6A9E2C;
            min-height: 100vh;
            padding: 20px;
        }
        
        .navbar {
            background: white;
            padding: 20px 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .navbar h2 {
            color: #6A9E2C;
            font-size: 24px;
        }
        
        .logout-btn {
            background: #ffcf21ff;
            color: #000000ff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: #b89c1eff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 68, 68, 0.3);
        }
        
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
        }
        
        .user-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .avatar-container {
            position: relative;
        }
        
        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #6A9E2C;
            object-fit: cover;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .default-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6A9E2C, #E8BF00);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 700;
            color: white;
            border: 4px solid #6A9E2C;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .user-info h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 5px;
        }
        
        .user-greeting {
            color: #6A9E2C;
            font-size: 18px;
            font-weight: 600;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 25px;
            border-radius: 15px;
            border-left: 5px solid #6A9E2C;
            transition: all 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .info-card.google-card {
            border-left-color: #E8BF00;
        }
        
        .info-label {
            color: #666;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        
        .info-value {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            word-break: break-word;
        }
        
        .badge {
            display: inline-block;
            padding: 6px 12px;
            background: #6A9E2C;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .badge.google-badge {
            background: #ffcf21ff;
            color: #333;
        }
        
        .stats-container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        
        .stats-header {
            color: #333;
            font-size: 20px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 600;
        }
        
        .stat-value {
            color: #6A9E2C;
            font-weight: 700;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>My Dashboard</h2>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
    
    <div class="dashboard-container">
        @if($user)
            <div class="welcome-card">
                <div class="user-header">
                    <div class="avatar-container">
                        @if($user->avatar)
                            <img src="{{ $user->avatar }}" alt="Avatar" class="user-avatar">
                        @else
                            <div class="default-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="user-info">
                        <div class="user-greeting">Welcome back,</div>
                        <h1>{{ $user->name }}!</h1>
                        @if($user->google_id)
                            <span class="badge google-badge">🔗 Linked with Google</span>
                        @else
                            <span class="badge">Email Account</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-label">Email Address</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-label">User ID</div>
                        <div class="info-value">#{{ $user->id }}</div>
                    </div>
                    
                    @if($user->google_id)
                        <div class="info-card google-card">
                            <div class="info-label">Google ID</div>
                            <div class="info-value">{{ $user->google_id }}</div>
                        </div>
                    @endif
                    
                    <div class="info-card">
                        <div class="info-label">Member Since</div>
                        <div class="info-value">{{ $user->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
            
        @else
            <div class="welcome-card">
                <p style="text-align: center; color: #666; font-size: 18px;">
                    No user data available. Please log in.
                </p>
            </div>
        @endif
    </div>
</body>
</html>