
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

$totalCars = (int)$pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$currentLang = $_SESSION['lang'] ?? 'kz';

$pageTitle = [
    'kz' => 'AutoMarket — Басты бет',
    'ru' => 'AutoMarket — Главная',
    'en' => 'AutoMarket — Home'
];

$htmlLang = $currentLang === 'kz' ? 'kk' : $currentLang;
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle[$currentLang] ?? $pageTitle['kz'] ?></title>
    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body.home-page {
            margin: 0;
            background: #f5f6f0;
            color: #343a29;
            font-family: Arial, sans-serif;
        }

        .home-hero {
            margin: 22px auto 0;
            width: 94%;
            max-width: 1350px;
            min-height: 410px;
            padding: 55px 6%;
            border-radius: 28px;
            background: linear-gradient(120deg, #343c2b, #697746);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            color: white;
            overflow: hidden;
            position: relative;
        }

        .home-hero::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: 25%;
            top: -180px;
        }

        .hero-left {
            max-width: 570px;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 15px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }

        .hero-left h1 {
            font-size: clamp(34px, 4vw, 53px);
            line-height: 1.13;
            margin: 0 0 18px;
            font-weight: 750;
        }

        .hero-left h1 span {
            color: #dce7b8;
        }

        .hero-left p {
            color: #e2e6d9;
            font-size: 16px;
            line-height: 1.7;
            max-width: 460px;
            margin-bottom: 28px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-buttons a {
            text-decoration: none;
            padding: 14px 23px;
            border-radius: 13px;
            font-weight: bold;
            transition: .25s;
        }

        .hero-main-btn {
            background: #e5edce;
            color: #39432c;
        }

        .hero-main-btn:hover {
            background: white;
            transform: translateY(-3px);
        }

        .hero-second-btn {
            color: white;
            border: 1px solid rgba(255,255,255,.4);
        }

        .hero-second-btn:hover {
            background: rgba(255,255,255,.12);
        }

        .hero-right {
            width: 340px;
            min-width: 280px;
            position: relative;
            z-index: 1;
        }

        .choice-card {
            padding: 25px;
            border-radius: 23px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 40px rgba(0,0,0,.12);
        }

        .choice-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .choice-tag {
            font-size: 12px;
            background: #e5edce;
            color: #39432c;
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .choice-number {
            font-size: 12px;
            color: #e2e6d9;
        }

        .choice-symbol {
            width: 66px;
            height: 66px;
            border-radius: 20px;
            background: rgba(255,255,255,.13);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .choice-card h2 {
            font-size: 25px;
            margin: 0 0 8px;
        }

        .choice-card p {
            color: #e0e5d5;
            font-size: 14px;
            margin: 0 0 22px;
        }

        .choice-bottom {
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .choice-bottom span {
            font-size: 13px;
            color: #e0e5d5;
        }

        .choice-bottom strong {
            font-size: 18px;
            color: #e5edce;
        }

        .home-stats {
            width: 88%;
            max-width: 1150px;
            margin: -32px auto 55px;
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e9ebdf;
            padding: 23px;
            border-radius: 19px;
            box-shadow: 0 8px 25px rgba(42,50,29,.06);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: #eef1e5;
            color: #697746;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-card strong {
            display: block;
            font-size: 24px;
            color: #39432c;
        }

        .stat-card span {
            display: block;
            color: #888d7e;
            font-size: 13px;
            margin-top: 4px;
        }

        .home-section {
            max-width: 1150px;
            width: 88%;
            margin: 0 auto 65px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-heading small {
            color: #82905c;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-size: 30px;
            margin: 10px 0;
            color: #343a29;
        }

        .section-heading p {
            color: #858a7b;
            font-size: 14px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            padding: 27px;
            border: 1px solid #e9ebdf;
            border-radius: 21px;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(42,50,29,.09);
            border-color: #cbd3b3;
        }

        .feature-icon {
            width: 53px;
            height: 53px;
            border-radius: 17px;
            background: #eef1e5;
            color: #697746;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin: 0 0 10px;
            font-size: 19px;
        }

        .feature-card p {
            color: #858a7b;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .steps-section {
            background: #e9eddf;
            padding: 48px 6%;
            border-radius: 25px;
            margin-bottom: 65px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }

        .step-card {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .step-number {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background: #697746;
            color: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .step-card h3 {
            margin: 3px 0 8px;
            font-size: 17px;
        }

        .step-card p {
            color: #747b68;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .home-cta {
            max-width: 1150px;
            width: 88%;
            margin: 0 auto 65px;
            background: #39432e;
            color: white;
            padding: 38px;
            border-radius: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .home-cta h2 {
            margin: 0 0 9px;
            font-size: 25px;
        }

        .home-cta p {
            margin: 0;
            color: #d6ddca;
            font-size: 14px;
        }

        .home-cta a {
            display: inline-block;
            background: #e5edce;
            color: #39432c;
            text-decoration: none;
            padding: 14px 23px;
            border-radius: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .home-cta a:hover {
            background: white;
            transform: translateY(-3px);
        }

        @media (max-width: 850px) {
            .home-hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 45px 7%;
            }

            .hero-right {
                width: 100%;
            }

            .home-stats {
                margin-top: 20px;
                grid-template-columns: 1fr;
            }

            .feature-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .home-cta {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 500px) {
            .home-hero {
                width: 96%;
                border-radius: 20px;
            }

            .home-section,
            .home-stats,
            .home-cta {
                width: 92%;
            }

            .home-hero h1 {
                font-size: 34px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .home-cta {
                padding: 27px;
            }
        }
    </style>
</head>

<body class="home-page">

<?php include 'header.php'; ?>

<section class="home-hero">

    <div class="hero-left">
        <div class="hero-label">AUTOMARKET • ONLINE PLATFORM</div>

        <h1>
            <?= $t['hero_title'] ?>
            <span><?= $t['hero_title2'] ?></span>
        </h1>

        <p><?= $t['hero_desc'] ?></p>

        <div class="hero-buttons">
            <a href="cars.php" class="hero-main-btn">
                <?= $t['view_cars'] ?> →
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add_car.php" class="hero-second-btn">
                    <?= $t['add_vehicle'] ?>
                </a>
            <?php else: ?>
                <a href="register.php" class="hero-second-btn">
                    <?= $t['register'] ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="hero-right">
        <div class="choice-card">

            <div class="choice-top">
                <span class="choice-tag"><?= $t['platform'] ?></span>
                <span class="choice-number">01 / 03</span>
            </div>

            <div class="choice-symbol">
                <svg viewBox="0 0 100 65" width="65" height="45"
                     xmlns="http://www.w3.org/2000/svg"
                     aria-label="AutoMarket көлік логотипі">
                    <path d="M8 42 L18 27 Q21 23 30 23 L42 22 L54 11 Q58 8 67 9 L79 11 Q85 12 90 22 L97 36"
                          fill="none" stroke="#e5edce" stroke-width="4"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7 40 Q3 42 4 49 L13 49 M87 49 L97 49"
                          fill="none" stroke="#e5edce" stroke-width="4"
                          stroke-linecap="round"/>
                    <path d="M5 42 L95 42 L95 50 L87 50 M17 50 L76 50"
                          fill="none" stroke="#e5edce" stroke-width="4"
                          stroke-linecap="round"/>
                    <circle cx="27" cy="50" r="7" fill="#e5edce"/>
                    <circle cx="79" cy="50" r="7" fill="#e5edce"/>
                </svg>
            </div>

            <h2>AutoMarket</h2>
            <p><?= $t['platform_desc'] ?></p>

            <div class="choice-bottom">
                <span><?= $t['trust'] ?></span>
                <strong>24/7</strong>
            </div>

        </div>
    </div>

</section>

<section class="home-stats">

    <div class="stat-card">
        <div class="stat-icon">⌕</div>
        <div>
            <strong><?= $totalCars ?></strong>
            <span><?= $t['published'] ?></span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">♙</div>
        <div>
            <strong><?= $totalUsers ?></strong>
            <span><?= $t['users'] ?></span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">♡</div>
        <div>
            <strong>24/7</strong>
            <span><?= $t['available'] ?></span>
        </div>
    </div>

</section>

<section class="home-section">

    <div class="section-heading">
        <small><?= $t['advantages'] ?></small>
        <h2><?= $t['features'] ?></h2>
        <p><?= $t['features_desc'] ?></p>
    </div>

    <div class="feature-grid">

        <div class="feature-card">
            <div class="feature-icon">⌕</div>
            <h3><?= $t['fast_search'] ?></h3>
            <p><?= $t['fast_desc'] ?></p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">♡</div>
            <h3><?= $t['favorites'] ?></h3>
            <p><?= $t['favorite_desc'] ?></p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">＋</div>
            <h3><?= $t['sell'] ?></h3>
            <p><?= $t['sell_desc'] ?></p>
        </div>

    </div>

</section>

<section class="home-section steps-section">

    <div class="section-heading">
        <small><?= $t['three_steps'] ?></small>
        <h2><?= $t['how_to'] ?></h2>
    </div>

    <div class="steps-grid">

        <div class="step-card">
            <div class="step-number">01</div>
            <div>
                <h3><?= $t['step_register'] ?></h3>
                <p><?= $t['step_register_desc'] ?></p>
            </div>
        </div>

        <div class="step-card">
            <div class="step-number">02</div>
            <div>
                <h3><?= $t['step_search'] ?></h3>
                <p><?= $t['step_search_desc'] ?></p>
            </div>
        </div>

        <div class="step-card">
            <div class="step-number">03</div>
            <div>
                <h3><?= $t['step_publish'] ?></h3>
                <p><?= $t['step_publish_desc'] ?></p>
            </div>
        </div>

    </div>

</section>

<section class="home-cta">

    <div>
        <h2><?= $t['start'] ?></h2>
        <p><?= $t['start_desc'] ?></p>
    </div>

    <a href="cars.php"><?= $t['see_cars'] ?> →</a>

</section>

<?php include 'footer.php'; ?>

</body>
</html>
