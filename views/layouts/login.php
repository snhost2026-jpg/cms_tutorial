<?php
use yii\helpers\Html;

$companyLogo = Yii::$app->params['companyLogo'] ?? '/uploads/logo.png';

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Login') ?></title>

    <?php $this->head() ?>

    <style>
        :root {
            --fx-ink: #1b1b3a;
            --fx-muted: #6b6a80;
            --fx-line: #e8e6f0;
            --fx-bg: #f8f7fc;
            --fx-surface: #ffffff;
            --fx-brand: #5b3fd9;
            --fx-brand-dark: #4a31b8;
            --fx-brand-soft: #f1eeff;
            --fx-brand-line: #d9d2ff;
            --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
            --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
            --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
            --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
            --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
        }

        body {
            background: var(--fx-bg);
            color: var(--fx-ink);
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: .95rem;
            line-height: 1.6;
            font-variant-numeric: tabular-nums;
        }

        *:focus-visible {
            outline: 2px solid var(--fx-brand);
            outline-offset: 2px;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .login-area {
            width: 100%;
            max-width: 440px;
            border: 1px solid var(--fx-line);
            border-radius: 18px;
            box-shadow: var(--fx-shadow);
            background: var(--fx-surface);
            overflow: hidden;
        }

        .brand-card {
            background: var(--fx-surface);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid var(--fx-line);
        }

        .brand-logo-wrap {
            flex: 0 0 auto;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 12px;
        }

        .brand-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--fx-ink);
        }

        .brand-subtitle {
            margin: 2px 0 0;
            font-size: .8rem;
            color: var(--fx-muted);
        }

        .login-card {
            background: #fff;
            overflow: hidden;
        }

        @media (max-width: 576px) {
            .login-wrapper {
                padding: 25px 12px;
            }
        }
    </style>
</head>

<body>
<?php $this->beginBody() ?>

<div class="login-wrapper">
    <div class="login-area">

        <!-- BRAND CARD -->
        <div class="brand-card">
            <div class="brand-logo-wrap">
                <img src="<?= Html::encode($companyLogo) ?>" alt="<?= Html::encode(Yii::$app->name) ?> logo" class="brand-logo" onerror="this.style.display='none'">
            </div>
            <div>
                <h1 class="brand-title"><?= Html::encode(Yii::$app->name) ?></h1>
                <div class="brand-subtitle">Enterprise Access Portal</div>
            </div>
        </div>

        <!-- LOGIN FORM -->
        <div class="login-card">
            <?= $content ?>
        </div>

    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
