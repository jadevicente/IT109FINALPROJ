<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .video-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover; /* makes it cover nicely */
        z-index: -1; /* sends behind everything */
    }
        .main-container {
            border: 4px solid #FFCC00; 
            border-radius: 25px;
            padding: 20px;
            max-width: 900px;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .register-container {
            flex: 1;
            max-width: 400px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
         .right-section {
            flex: 1; /* This takes the right half */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .right-section img {
            width: 400px;
            height: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #E8BF00;
            font-size: 32px;
            font-weight: 700;
        }
        
        .logo p {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #E8BF00;
            box-shadow: 0 0 0 4px rgba(232, 191, 0, 0.1);
        }
        
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: #E8BF00;
            color: #333;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #d4ab00;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(232, 191, 0, 0.3);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #999;
            font-size: 14px;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }
        
        .divider span {
            padding: 0 15px;
        }
        
        .btn-google {
            width: 100%;
            padding: 14px;
            background: white;
            color: #333;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        
        .btn-google:hover {
            border-color: #E8BF00;
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-google img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            display: inline-block;
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }
        
        .login-link a {
            color: #E8BF00;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c33;
        }

/* Tablet and smaller (≤ 992px) */
@media (max-width: 992px) {
    .main-container {
        flex-direction: column;     /* stack vertically */
        align-items: center;
        justify-content: center;
        gap: 30px;
        padding: 30px;
    }

    .register-container {
        max-width: 100%;
        width: 100%;
        order: 2;                  /* form BELOW logo */
    }

    .right-section {
        order: 1;                  /* logo ABOVE form */
        text-align: center;
    }

    .right-section img {
        width: 300px;
    }
}

/* Mobile phones (≤ 600px) */
@media (max-width: 600px) {
    body {
        padding: 10px;
    }

    .main-container {
        padding: 20px;
        border-width: 2px;
        gap: 20px;
    }

    .register-container {
        padding: 25px;
        border-radius: 15px;
        width: 100%;
    }

    .right-section img {
        width: 300px;
    }

    .btn-primary,
    .btn-google {
        padding: 12px;
        font-size: 14px;
    }

    .logo h1 {
        font-size: 26px;
    }
}

    </style>
</head>
<body>
    <div class="main-container">

        <video class="video-bg" autoplay muted loop playsinline>
            <source src="/images/background/inside_lib.mp4" type="video/mp4">
        </video>

    <div class="register-container">
        <div class="logo">
            <h1>Create Account</h1>
            <p>Sign up to get started</p>
        </div>
        
        @if($errors->any())
            <div class="error-message">
                <ul style="margin-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            
            <button type="submit" class="btn-primary">Create Account</button>
        </form>
        
        <div class="divider">
            <span>OR</span>
        </div>
        
        <a href="{{ route('google.redirect') }}" class="btn-google">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google Logo">
            Sign up with Google
        </a>
        
        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Sign In</a>
        </div>
    </div>
       <!-- RIGHT SIDE SECTION -->
        <div class="right-section">
            <img src="{{ asset('images/logos/BugsayNotes.png') }}" alt="Logo">
        </div>
    </div>
</body>
</html>