
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Ajoutez ici vos styles personnalisés si nécessaire */

        .logo{
            width: 350px;
            height: 325px;
        }
        .background{
            /*padding: 100px;*/
            background-image: url('images/bgdh2.jpeg');
            background-size:cover;
            margin-bottom: 50px;
        }
        #nos-services{
            text-align: center;
            margin: 50px;
        }
        *{
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-green-200">

    <!-- Header -->
    <header class="bg-green-600 text-white py-4">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo et Nom de l'application -->
            <div>
                <h1 class="text-xl font-bold">HealthPharm</h1>
                <p class="text-sm">Votre solution de gestion de pharmacie</p>
            </div>
            <!-- Menu pour les liens de navigation -->
            <nav class="hidden md:flex space-x-4">
                <a href="login.php" class="text-white hover:text-green-300">Connexion</a>
                <a href="register.php" class="text-white hover:text-green-300">Inscription</a>
                <a href="#nos-services" class="text-white hover:text-green-300">Nos services</a>
                <a href="#contactez-nous" class="text-white hover:text-green-300">Nous contacter</a>
            </nav>
            <!-- Menu pour mobile -->
            <div class="md:hidden">
                <button id="mobile-menu-toggle" class="text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <!--main class="container mx-auto py-20 relative"-->
        
        <!-- Logo et Bouton d'accès -->
        <section class="relative h-screen background">
            
            <div class="absolute inset-0 flex flex-col justify-center items-center bg-black bg-opacity-50 text-white bout">
                <img src="images/logo-rbg.png" alt="Feature 3" class="h-32 w-32 object-cover rounded-lg logo">
                <h2 class="text-4xl font-bold mb-4">Bienvenue sur HealthPharm</h2>
                <p class="text-gray-200 mb-8 text-center"> Votre pharmacie H24 equipée. Controlez la disponibilité des medicaments en temps réel!</p>
                <a href="login.php" class="bg-green-600 text-white p-3 rounded-full hover:bg-red-700"> Connectez-vous !</a>
            </div>
        </section>

        <!-- Fonctionnalités -->

        <h3 class="text-2xl font-bold text-green-600 mb-2" id="nos-services"> Nos services </h2>
        <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            
            <div class="bg-white p-6 rounded-lg shadow-md relative flex flex-col items-center">
                <h3 class="text-xl font-bold text-green-600 mb-2">Gestion de Stock</h3>
                <p class="text-gray-700 text-center mb-4">Consultez, mettez à jour et suivez vos stocks de manière efficace.</p>
                <img src="images/medoc.png" alt="Feature 1" class="h-32 w-32 object-cover rounded-lg">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md relative flex flex-col items-center">
                <h3 class="text-xl font-bold text-green-600 mb-2">Gestion des Utilisateurs</h3>
                <p class="text-gray-700 text-center mb-4">Gérez les comptes des pharmaciens et les droits d'accès.</p>
                <img src="images/pharmacien.png" alt="Feature 2" class="h-32 w-32 object-cover rounded-lg">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md relative flex flex-col items-center">
                <h3 class="text-xl font-bold text-green-600 mb-2">Commandes et Fournisseurs</h3>
                <p class="text-gray-700 text-center mb-4">Enregistrez les commandes et gérez les informations de vos fournisseurs.</p>
                <img src="images/pharmacie.png" alt="Feature 3" class="h-32 w-32 object-cover rounded-lg">
            </div>
        </section>

        <!-- Nous contacter -->
        <section id="contactez-nous" class="bg-green-600 text-white py-16 text-center">
            <h2 class="text-3xl font-bold mb-4">Nous contacter</h2>
            <p class="text-lg mb-8">Besoin d'aide ou d'informations supplémentaires ? Contactez-nous dès maintenant.</p>
            <a href="mailto:contact@healthpharm.com" class="bg-white text-green-600 py-2 px-6 rounded-full text-lg font-bold hover:bg-green-100 transition duration-300 ease-in-out">Envoyer un email</a>
        </section>
    <!--/main-->

    <!-- Pied de page -->
    <footer class="bg-green-600 text-white text-center py-4 mt-8">
        <p>&copy; 2024 HealthPharm. Tous droits réservés.</p>
    </footer>

    <!-- Script pour le menu mobile -->
    <script>
        document.getElementById('mobile-menu-toggle').addEventListener('click', function () {
            var nav = document.querySelector('nav');
            nav.classList.toggle('hidden');
        });
    </script>

</body>

</html>
