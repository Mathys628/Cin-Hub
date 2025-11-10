<html>
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>cinehub</title>
    @vite('resources/css/app.css')
</head>

<body style="font-family: 'Inter', Arial, Helvetica, sans-serif; background-color: #111827; color: #e5e7eb; margin: 0; padding: 0;">

    <x-header></x-header>
    <x-navigation></x-navigation>

    <h1 style="text-align: center; color: #6366f1; margin-top: 50px; font-size: 2rem; letter-spacing: 1px;">
        Nous contacter
    </h1>

    <form action="/submit_contact" method="POST"
          style="max-width: 500px; background: #1f2937; margin: 40px auto; padding: 40px; border-radius: 12px; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);">

        <label for="name" style="display: block; font-weight: 600; margin-bottom: 8px; color: #e5e7eb;">Nom :</label>
        <input type="text" id="name" name="name" required
               style="width: 100%; padding: 12px; margin-bottom: 25px; border: 1px solid #374151; border-radius: 6px; font-size: 15px; background-color: #111827; color: #f3f4f6;">

        <label for="email" style="display: block; font-weight: 600; margin-bottom: 8px; color: #e5e7eb;">Email :</label>
        <input type="email" id="email" name="email" required
               style="width: 100%; padding: 12px; margin-bottom: 25px; border: 1px solid #374151; border-radius: 6px; font-size: 15px; background-color: #111827; color: #f3f4f6;">

        <label for="message" style="display: block; font-weight: 600; margin-bottom: 8px; color: #e5e7eb;">Message :</label>
        <textarea id="message" name="message" rows="4" required
                  style="width: 100%; padding: 12px; margin-bottom: 25px; border: 1px solid #374151; border-radius: 6px; font-size: 15px; background-color: #111827; color: #f3f4f6;"></textarea>

        <button type="submit"
                style="display: block; width: 100%; background-color: #6366f1; color: white; border: none; padding: 14px 20px; font-size: 16px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background-color 0.3s ease;">
            Envoyer
        </button>
    </form>

    <x-footer></x-footer>
</body>
</html>
