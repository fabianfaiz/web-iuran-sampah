<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Iuran Sampah Desa Balongbesuk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/all.min.css'); ?>">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027 0%, #1a3a2a 40%, #203a43 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(46,158,91,0.2) 0%, transparent 70%);
            top: -100px; left: -100px;
            animation: pulse 6s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(26,107,60,0.15) 0%, transparent 70%);
            bottom: -100px; right: -100px;
            animation: pulse 8s ease-in-out infinite reverse;
        }
        @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.1)} }

        .login-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }
        .logo-circle {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #2e9e5b, #1a6b3c);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 24px rgba(46,158,91,0.4);
        }
        h1.login-title {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: .25rem;
        }
        .login-subtitle {
            color: rgba(255,255,255,.55);
            font-size: .85rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        .form-label { color: rgba(255,255,255,.8); font-size:.85rem; font-weight:500; }
        .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            border-radius: 10px;
            padding: .65rem 1rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.12);
            border-color: #2e9e5b;
            box-shadow: 0 0 0 3px rgba(46,158,91,0.25);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255,255,255,.3); }
        .input-group-text {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.2);
            border-right: none;
            color: rgba(255,255,255,.5);
        }
        .btn-login {
            background: linear-gradient(135deg, #2e9e5b, #1a6b3c);
            border: none;
            border-radius: 10px;
            padding: .75rem;
            font-weight: 600;
            letter-spacing: .5px;
            transition: all .3s;
            box-shadow: 0 4px 15px rgba(46,158,91,0.4);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(46,158,91,0.5); }
        .alert-danger { background: rgba(220,53,69,.15); border-color: rgba(220,53,69,.3); color: #f8d7da; border-radius: 10px; font-size:.85rem; }
        .divider { display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; }
        .divider::before, .divider::after { content:''; flex:1; height:1px; background:rgba(255,255,255,.15); }
        .divider span { color: rgba(255,255,255,.3); font-size:.8rem; }
        .role-badges { display: flex; gap:.5rem; flex-wrap: wrap; justify-content: center; }
        .role-badge { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 8px; padding: .3rem .8rem; color: rgba(255,255,255,.5); font-size:.75rem; }
        .floating-icons { position:absolute; width:100%; height:100%; top:0; left:0; pointer-events:none; overflow:hidden; z-index:1; }
        .fi { position:absolute; opacity:.05; animation: floatup 12s linear infinite; font-size:2rem; color:#2e9e5b; }
        .fi:nth-child(1){left:10%;animation-delay:0s;animation-duration:12s}
        .fi:nth-child(2){left:30%;animation-delay:3s;animation-duration:9s}
        .fi:nth-child(3){left:60%;animation-delay:1s;animation-duration:15s}
        .fi:nth-child(4){left:80%;animation-delay:5s;animation-duration:11s}
        @keyframes floatup {0%{transform:translateY(110vh) rotate(0deg);opacity:0} 10%{opacity:.05} 90%{opacity:.05} 100%{transform:translateY(-10vh) rotate(360deg);opacity:0}}
    </style>
</head>
<body>
    <div class="floating-icons">
        <i class="fi fas fa-trash-alt"></i>
        <i class="fi fas fa-recycle"></i>
        <i class="fi fas fa-leaf"></i>
        <i class="fi fas fa-seedling"></i>
    </div>

    <div class="login-card">
        <div class="logo-circle">
            <i class="fas fa-trash-alt text-white" style="font-size:28px"></i>
        </div>
        <h1 class="login-title">Iuran Sampah Desa</h1>
        <p class="login-subtitle">Desa Balongbesuk</p>

        <?php if (session('success')): ?>
            <div class="alert alert-success mb-3" style="background:rgba(40,167,69,.15);border-color:rgba(40,167,69,.3);color:#d4edda;border-radius:10px;font-size:.85rem">
                <i class="fas fa-check-circle me-2"></i><?php echo session('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($errors->any()): ?>
            <div class="alert alert-danger mb-3">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $errors->first(); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo route('login.post'); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Email / Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="login" id="login" class="form-control"
                           placeholder="admin atau admin@sampah.desa"
                           value="<?php echo old('login'); ?>" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login btn-primary w-100 text-white">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
            </button>
        </form>

        <div class="role-badges mt-4">
            <span class="role-badge"><i class="fas fa-shield-alt me-1"></i>Admin</span>
        </div>
    </div>

    <script src="<?php echo asset('js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>
