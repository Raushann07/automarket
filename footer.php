<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$footerLang = $_SESSION['lang'] ?? 'kz';

$footerTexts = [
    'kz' => [
        'rights' => 'Барлық құқықтар қорғалған.',
        'description' => 'Автокөлік сату және сатып алу платформасы'
    ],

    'ru' => [
        'rights' => 'Все права защищены.',
        'description' => 'Платформа для покупки и продажи автомобилей'
    ],

    'en' => [
        'rights' => 'All rights reserved.',
        'description' => 'Car buying and selling platform'
    ]
];

$tFooter = $footerTexts[$footerLang] ?? $footerTexts['kz'];
?>

<style>

/* Беттің толық биіктігі */

html {
    min-height: 100%;
}

body {
    min-height: 100vh !important;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    box-sizing: border-box;
}

/* Төменгі бөлім */

#automarket-footer {
    width: 100% !important;
    box-sizing: border-box !important;
    margin: auto 0 0 0 !important;
    padding: 28px 20px !important;
    background: #edf0e3 !important;
    color: #515b32 !important;
    border-top: 1px solid #dce1d1 !important;
    text-align: center !important;
    font-family: Arial, Helvetica, sans-serif !important;
    position: static !important;
    flex-shrink: 0 !important;
}

#automarket-footer p {
    font-family: Arial, Helvetica, sans-serif !important;
    text-align: center !important;
    line-height: 1.6 !important;
    margin: 5px 0 !important;
}

#automarket-footer .footer-rights {
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #515b32 !important;
}

#automarket-footer .footer-description {
    font-size: 13px !important;
    font-weight: 400 !important;
    color: #858a75 !important;
}

/* Телефонға бейімдеу */

@media (max-width: 600px) {

    #automarket-footer {
        padding: 22px 15px !important;
    }

    #automarket-footer .footer-rights {
        font-size: 13px !important;
    }

    #automarket-footer .footer-description {
        font-size: 12px !important;
    }
}

/* Түбіртекті басып шығарғанда жасыру */

@media print {
    #automarket-footer {
        display: none !important;
    }
}

</style>

<footer id="automarket-footer">

    <p class="footer-rights">
        © 2026 AutoMarket.
        <?= $tFooter['rights'] ?>
    </p>

    <p class="footer-description">
        <?= $tFooter['description'] ?>
    </p>

</footer>