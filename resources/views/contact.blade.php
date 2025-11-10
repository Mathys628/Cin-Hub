<html>
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>cinehub</title>
    @vite('resources/css/app.css')
</head>
<body>
<x-header></x-header>
<x-navigation></x-navigation>

<h1>nous contacter</h1>

<form action="/submit_contact" method="POST">
    <label for="name">Nom :</label>
    <input type="text" id="name" name="name" required><br><br>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br><br>

    <label for="message">Message :</label><br>
    <textarea id="message" name="message" rows="4" cols="50" required></textarea><br><br>

    <button type="submit">Envoyer</button>
</form>
<x-footer></x-footer>
</body>
</html>
