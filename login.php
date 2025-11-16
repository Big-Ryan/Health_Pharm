<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        #form{
            margin: 9% auto;
        }
        #p_lien{
            margin-top: 30px;
        }
        
    </style>
</head>

<body class="bg-green-200">

    <!-- Header -->
    <header class="bg-green-600 text-white text-center py-4">
        <h1 class="text-xl font-bold">HealthPharm</h1>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto py-8">
        <section class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md" id="form">
            <h2 class="text-2xl font-bold text-green-600 mb-4 text-center">Connexion</h2>
            <form method="POST" class="space-y-4">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" required>
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="mot_de_passe" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" id="password" name="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" required>
                </div>

                <!-- Bouton de connexion -->
                <div>
                    <button type="submit" name="envoyer" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:bg-green-700">Se connecter</button>
                </div>

                <p class="text-center" id="p_lien">Pas de compte ? <a href="register.php" class="text-green-800" id="lien">Enregistrez-vous</a> </p>
            </form>
            <?php include("backend/login.php"); ?>
        </section>
    </main>

</body>

</html>
