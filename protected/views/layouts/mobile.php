<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="theme-color" content="#1f3a5f" />
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/attendance.css" />
    <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/vendor/jquery.js"></script>
</head>
<body class="attendance-mobile">
    <header class="att-header">
        <strong>RAPERIND</strong> MOTOR
        <span class="att-header-right"><?php echo CHtml::link('Keluar', Yii::app()->getModule('user')->logoutUrl); ?></span>
    </header>
    <main class="att-main">
        <?php echo $content; ?>
    </main>
</body>
</html>
