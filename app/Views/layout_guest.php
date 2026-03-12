<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>ChatOnAir</title>
    <link rel="stylesheet" href="/ChatOnAir/public/css/style.css?v=<?= time() ?>">

</head>

<body class="guest">

    <main>
        <?= $content ?>
    </main>

    <script>
        window.csrfToken = "<?= \App\Core\Session::csrfToken() ?>";
    </script>

</body>

</html>