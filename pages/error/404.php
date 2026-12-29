
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50">

    <main class="min-h-screen flex items-center justify-center px-6">

        <div class="max-w-xl text-center">

            <p class="text-indigo-600 font-semibold tracking-widest uppercase">
                Erreur 404
            </p>

            <h1 class="text-8xl md:text-9xl font-extrabold text-indigo-600 mt-4">
                404
            </h1>

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-6">
                Page introuvable
            </h2>

            <p class="text-gray-500 text-lg mt-4">
                Désolé, la page que vous recherchez n'existe pas
                ou a été déplacée.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4 mt-8">

                <a href="index.php"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white 
                           font-medium px-6 py-3 rounded-lg transition">
                    Retour à l'accueil
                </a>

                <button onclick="history.back()"
                    class="border border-gray-300 hover:bg-gray-100
                           text-gray-700 font-medium px-6 py-3 
                           rounded-lg transition cursor-pointer">
                    &larr; Page précédente
                </button>

            </div>

        </div>

    </main>

</body>

</html>
