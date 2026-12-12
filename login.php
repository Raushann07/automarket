
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Тілді таңдау
$allowedLanguages = ['kz', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';
$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$loginTexts = [
    'kz' => [
        'title' => 'Жүйеге кіру',
        'intro' => 'Жеке кабинетке кіру үшін email мен құпиясөзіңізді енгізіңіз.',
        'security' => 'Қауіпсіздік қатесі! Сұраныс қабылданбады.',
        'email_error' => 'Email мекенжайын дұрыс енгізіңіз.',
        'password_error' => 'Құпиясөзді енгізіңіз.',
        'login_error' => 'Email немесе құпиясөз қате.',
        'email' => 'Email',
        'password' => 'Құпиясөз',
        'password_placeholder' => 'Құпиясөзіңіз',
        'button' => 'Кіру',
        'account' => 'Аккаунтыңыз жоқ па?',
        'register' => 'Тіркелу'
    ],

    'ru' => [
        'title' => 'Вход в систему',
        'intro' => 'Введите email и пароль, чтобы войти в личный кабинет.',
        'security' => 'Ошибка безопасности! Запрос отклонён.',
        'email_error' => 'Введите корректный адрес Email.',
        'password_error' => 'Введите пароль.',
        'login_error' => 'Неверный Email или пароль.',
        'email' => 'Email',
        'password' => 'Пароль',
        'password_placeholder' => 'Введите пароль',
        'button' => 'Войти',
        'account' => 'Нет аккаунта?',
        'register' => 'Зарегистрироваться'
    ],

    'en' => [
        'title' => 'Log in',
        'intro' => 'Enter your email and password to access your account.',
        'security' => 'Security error! Request rejected.',
        'email_error' => 'Please enter a valid Email address.',
        'password_error' => 'Please enter your password.',
        'login_error' => 'Incorrect email or password.',
        'email' => 'Email',
        'password' => 'Password',
        'password_placeholder' => 'Enter your password',
        'button' => 'Log in',
        'account' => 'Don’t have an account?',
        'register' => 'Register'
    ]
];

$tLogin = $loginTexts[$lang];

require_once 'db.php';

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !isset($_SESSION['login_token']) ||
        !hash_equals($_SESSION['login_token'], $token)
    ) {
        die($tLogin['security']);
    }

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = $tLogin['email_error'];

    } elseif ($password === "") {
        $message = $tLogin['password_error'];

    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION['role'] = $user['role'];

            unset($_SESSION['login_token']);

            header("Location: index.php");
            exit;

        } else {
            $message = $tLogin['login_error'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $tLogin['title'] ?> | AutoMarket</title>

    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #202938;
        }

        .container {
            max-width: 540px;
            margin: 55px auto;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 20px #0000000d;
        }

        h1 {
            margin-bottom: 10px;
        }

        .intro {
            color: #788394;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #dfe3e9;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #ed4d3d;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 7px;
            background: #ed4d3d;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #d93d30;
        }

        .message {
            padding: 12px;
            background: #fff0ec;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .bottom {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
        }

        .bottom a {
            color: #ed4d3d;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                margin: 30px 15px;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="container">

    <h1><?= $tLogin['title'] ?></h1>

    <p class="intro">
        <?= $tLogin['intro'] ?>
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['login_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label><?= $tLogin['email'] ?></label>
        <input
            type="email"
            name="email"
            placeholder="name@example.com"
            required
        >

        <label><?= $tLogin['password'] ?></label>
        <input
            type="password"
            name="password"
            placeholder="<?= $tLogin['password_placeholder'] ?>"
            required
        >

        <button type="submit"><?= $tLogin['button'] ?></button>

    </form>

    <p class="bottom">
        <?= $tLogin['account'] ?>
        <a href="register.php?lang=<?= urlencode($lang) ?>"><?= $tLogin['register'] ?></a>
    </p>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
