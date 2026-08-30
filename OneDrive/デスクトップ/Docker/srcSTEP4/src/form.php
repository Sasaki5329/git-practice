
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>申請フォーム</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <h1>申請フォーム</h1>
     <form action="/confirm.php" method="post">
        

    <label for="name">名前：</label>
    <input type="text" id="name" name="name"><br><br>

    <label for="age">年齢：</label>
    <input type="number" id="age" name="age" min="1" max="150"><br><br>

    <label for="tel">電話番号：</label>
    <input type="text" id="tel" name="tel"><br><br>

    <label for="email">メールアドレス：</label>
    <input type="email" id="email" name="email"><br><br>

    <label for="address">住所：</label>
    <input type="text" id="address" name="address"><br><br>

    <label for="question">質問内容：</label>
    <textarea id="question" name="question" rows="4"></textarea><br><br>

    <p >性別：</p>
    <input type="radio" id="male" name="gender" value="男性">
    <label for="male">男性</label>

    <input type="radio" id="female" name="gender" value="女性">
    <label for="female">女性</label>

    <input type="radio" id="other" name="gender" value="その他">
    <label for="other">その他</label>

    <br><br>

        <button type="button" onclick="history.back()">戻る</button>

        <button type="submit">送信</button>

    </form>

</body>
</html>