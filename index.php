<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #1c1c1c;
            color: #ebebeb;
        }
        form {
            margin: auto;
            width: 200px;
            padding: 20px;
        }
        label, input, button {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <form action="logowanie.php" method="post">
        <label for="username">Nazwa użytkownika: </label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Hasło: </label>
        <input type="password" id="password" name="password" required>
        <br>
        <button type="submit">Zaloguj się</button>
    </form>
</body>
</html>