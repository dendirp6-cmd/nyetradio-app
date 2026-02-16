<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NyetRadio - Premium Dashboard</title>
    <link rel="icon" type="image/png" href="https://files.catbox.moe/rse57p.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --neon-cyan: #00f2ff;
            --neon-yellow: #facc15;
            --neon-pink: #ff00ff;
            --dark-navy: #020617;
            --card-bg: rgba(30, 41, 59, 0.9);
        }

        /* SMOOTH SCROLLING */
        html {
            scroll-behavior: smooth;
        }

        /* CRT & SCANLINE EFFECTS */
        .crt-overlay { 
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; 
            background: radial-gradient(circle, rgba(18,16,16,0) 50%, rgba(0,0,0,0.25) 100%); 
            opacity: 0.15; pointer-events: none; z-index: 9999; 
        }
        .scanlines { 
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; 
            background: linear-gradient(rgba(18,16,16,0) 50%, rgba(0,0,0,0.1) 50%); 
            background-size: 100% 3px; pointer-events: none; z-index: 10000; 
        }

        body { 
            background: #020617; 
            color: white; 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            display: flex; 
            justify-content: center;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* CONTAINER APLIKASI (MOBILE FIRST) */
        .container-app { 
            max-width: 480px; 
            width: 100%; 
            min-height: 100vh; 
            background: #0f172a; 
            position: relative; 
            box-shadow: 0 0 100px rgba(0,0,0,0.8);
            border-left: 1px solid rgba(255,255,255,0.05);
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        /* GLOBAL UTILITIES */
        ::-webkit-scrollbar {
            display: none; /* Sembunyikan scrollbar untuk estetika clean */
        }

        .header { 
            padding: 25px 20px; 
            background: linear-gradient(to bottom, #1e293b, #0f172a); 
            border-bottom-left-radius: 30px; 
            border-bottom-right-radius: 30px;
            display: flex; 
            justify-content: space-between; 
            align-items: flex-start;
        }

        /* MODAL CUSTOMIZATION */
        .modal-content {
            background: #1e293b; 
            border-radius: 25px; 
            border: 1px solid var(--neon-cyan); 
            color: white;
            backdrop-filter: blur(15px);
        }

        .modal-header { border-bottom: 1px solid rgba(0,242,255,0.1); }
        .modal-footer { border-top: 1px solid rgba(0,242,255,0.1); }

    </style>
</head>
<body>
    <div class="crt-overlay"></div>
    <div class="scanlines"></div>

    <div class="container-app">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>