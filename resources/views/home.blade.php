<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>No777 | Premium Gaming Platform</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-gold: #ffb800;
            --dark-body: #0f1012;
            --dark-card: #1c1e22;
            --text-gray: #9ba3af;
            --glass: rgba(255, 255, 255, 0.05);
        }

        /* Global Styling */
        body {
            background: var(--dark-body);
            color: #fff;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding-bottom: 90px;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        /* Smooth Scroll for Categories */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* --- Header --- */
        .header {
            background: rgba(15, 16, 18, 0.9);
            backdrop-filter: blur(12px);
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #2d2f34;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--primary-gold);
            text-decoration: none;
            letter-spacing: -1px;
        }

        .btn-login {
            color: var(--primary-gold);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-right: 15px;
        }

        .btn-reg {
            background: var(--primary-gold);
            color: #000;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 8px;
            text-decoration: none;
        }

        /* --- Banner --- */
        .banner-container {
            padding: 12px;
        }

        .promo-card {
            border-radius: 15px;
            overflow: hidden;
            aspect-ratio: 16 / 8;
            border: 1px solid #333;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .promo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- Categories --- */
        .categories-wrapper {
            display: flex;
            overflow-x: auto;
            gap: 25px;
            padding: 10px 16px;
            margin-bottom: 5px;
        }

        .cat-item {
            text-align: center;
            min-width: 55px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .cat-item i {
            font-size: 22px;
            color: var(--text-gray);
            display: block;
            margin-bottom: 5px;
        }

        .cat-item span {
            font-size: 11px;
            color: var(--text-gray);
            font-weight: 500;
        }

        .cat-item.active i,
        .cat-item.active span {
            color: var(--primary-gold);
        }

        /* --- Game Grid --- */
        .section-header {
            padding: 15px 16px 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h2 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .game-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 0 12px;
        }

        .game-card {
            background: var(--dark-card);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #2d2f34;
            position: relative;
            transition: 0.3s;
        }

        .game-card:active {
            transform: scale(0.95);
        }

        .game-card img {
            width: 100%;
            aspect-ratio: 1 / 1.2;
            object-fit: cover;
        }

        .game-footer {
            padding: 8px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            background: rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
        }

        .hot-tag {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(255, 0, 0, 0.8);
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 800;
        }

        /* --- Navigation --- */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #161719;
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            border-top: 1px solid #2d2f34;
            z-index: 1000;
        }

        .nav-item {
            text-align: center;
            color: var(--text-gray);
            text-decoration: none;
            flex: 1;
        }

        .nav-item i {
            font-size: 20px;
            display: block;
            margin-bottom: 4px;
        }

        .nav-item span {
            font-size: 10px;
            font-weight: 500;
        }

        .nav-item.active {
            color: var(--primary-gold);
        }

        .wa-btn {
            position: fixed;
            bottom: 100px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 999;
        }

        /* Tablet/Desktop Tweaks */
        @media (min-width: 768px) {
            .game-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .promo-card {
                aspect-ratio: 16 / 5;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <a href="{{ url('/') }}" class="logo">No777</a>

        <div>
            <a href="{{ route('login') }}" class="btn-login">Login</a>

            <a href="{{ route('register') }}" class="btn-reg">Register</a>
        </div>
    </header>
    <div class="banner-container">
        <div class="promo-card">
            <img src="{{ asset('assets/img/imgi_57_1976261427337670658 (1).jpeg') }}" alt="Promotional Banner">
        </div>
    </div>

    <div class="categories-wrapper no-scrollbar">
        <a href="#" class="cat-item active"><i class="fa-solid fa-fire"></i><span>Hot</span></a>
        <a href="#" class="cat-item"><i class="fa-solid fa-dice"></i><span>Slots</span></a>
        <a href="#" class="cat-item"><i class="fa-solid fa-spade"></i><span>Cards</span></a>
        <a href="#" class="cat-item"><i class="fa-solid fa-trophy"></i><span>Sports</span></a>
        <a href="#" class="cat-item"><i class="fa-solid fa-fish"></i><span>Fishing</span></a>
    </div>

    <div class="section-header">
        <h2>🔥 Popular Games</h2>
        <a href="#" style="color: var(--text-gray); font-size: 12px; text-decoration: none;">See All</a>
    </div>

    <div class="game-grid">
        <div class="game-card">
            <span class="hot-tag">HOT</span>
            <a href="{{ route('game.aviator') }}" class="text-decoration-none text-white">
                <img src="{{ asset('assets/img/imgi_88_custom_PKR.jpeg') }}" alt="Aviator">
                <div class="game-footer" style="color: #ff4d4d;">Aviator</div>
            </a>
        </div>

        <div class="game-card">
            <img src="https://via.placeholder.com/150x180/222/fff?text=JILI+Slot" alt="Game">
            <div class="game-footer">JILI Slot</div>
        </div>

        <div class="game-card">
            <img src="https://via.placeholder.com/150x180/333/fff?text=Cricket" alt="Game">
            <div class="game-footer">Cricket</div>
        </div>

        <div class="game-card">
            <img src="https://via.placeholder.com/150x180/444/fff?text=Crazy+7" alt="Game">
            <div class="game-footer">Crazy 7</div>
        </div>
    </div>

    <a href="https://wa.me/YOUR_NUMBER" class="wa-btn">
        <i class="fa-brands fa-whatsapp" style="font-size: 30px; color: #fff;"></i>
    </a>

    <nav class="bottom-nav">
        <a href="/" class="nav-item active">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="/promotion" class="nav-item">
            <i class="fa-solid fa-gift"></i>
            <span>Offers</span>
        </a>
        <a href="/wallet" class="nav-item">
            <i class="fa-solid fa-wallet"></i>
            <span>Wallet</span>
        </a>
        <a href="/profile" class="nav-item">
            <i class="fa-solid fa-user"></i>
            <span>Account</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>