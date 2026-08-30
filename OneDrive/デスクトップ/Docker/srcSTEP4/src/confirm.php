<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
$age = htmlspecialchars($_POST['age'] ?? '', ENT_QUOTES, 'UTF-8');
$tel = htmlspecialchars($_POST['tel'] ?? '', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8');
$question = htmlspecialchars($_POST['question'] ?? '', ENT_QUOTES, 'UTF-8');
$gender = htmlspecialchars($_POST['gender'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>確認画面</h1>
    <form action="complete.php" method="post">
        <dl>
            <dt>名前：</dt>
            <dd><?= $name ?></dd>
            <dt>年齢：</dt>
            <dd><?= $age ?></dd>
            <dt>電話番号：</dt>
            <dd><?= $tel ?></dd>
            <dt>メールアドレス：</dt>
            <dd><?= $email ?></dd>
            <dt>住所：</dt>
            <dd><?= $address ?></dd>
            <dt>質問内容：</dt>
            <dd><?= nl2br($question) ?></dd>
            <dt>性別：</dt>
            <dd><?= $gender ?></dd>
        </dl>

        <input type="hidden" name="name" value="<?= $name ?>">
        <input type="hidden" name="age" value="<?= $age ?>">
        <input type="hidden" name="tel" value="<?= $tel ?>">
        <input type="hidden" name="email" value="<?= $email ?>">
        <input type="hidden" name="address" value="<?= $address ?>">
        <input type="hidden" name="question" value="<?= $question ?>">
        <input type="hidden" name="gender" value="<?= $gender ?>">

        <button type="button" onclick="history.back()">戻る</button>
        <button type="submit">送信</button>
    </form>

</body>
</html>
