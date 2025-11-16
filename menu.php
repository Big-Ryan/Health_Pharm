
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .lien{
            height: 300px;
        }
        .long{
            height: 95%;
            margin: 70px;
            border-radius: 15px;
        }

    </style>
</head>

<body class="bg-green-200">

    <?php include("header.html");?>

    <!-- Contenu principal -->
    <main class="container mx-auto py-20">

        <!-- Texte explicatif -->
        <section class="text-center mb-12 menu">
            <h2 class="text-3xl font-bold text-green-600 mb-4"> MENU PRINCIPAL </h2>
            <p class="text-lg text-gray-700 mb-4">Gérez vos médicaments, vos fournisseurs et suivez les mouvements de médicaments dans votre pharmacie.</p>
            <p class="text-lg text-gray-700 mb-4">Cliquez sur une des options ci-dessous pour commencer.</p>
        </section>

        <!-- Liens vers les parties principales -->
        <section class="space-y-8">
            <div class="flex flex-col md:flex-row items-center lien">
                <a href="medicament.php" class="bg-white text-green-600 py-4 px-6 rounded-md text-2xl font-bold text-center hover:bg-green-100 transition duration-300 ease-in-out flex-1 order-2 md:order-1 long">
                    Gestion des médicaments
                    <p class="text-xl text-gray-500 mt-2"><br><br>Ajoutez, modifiez et supprimez des médicaments dans votre inventaire.</p>
                </a>
                <img src="images/med.png" alt="Gestion des médicaments" class="h-32 w-32 object-cover rounded-lg flex-1 order-1 md:order-2 mb-4 md:mb-0 long">
            </div>
            <div class="flex flex-col md:flex-row items-center lien">
                <img src="images/four.png" alt="Gestion des fournisseurs" class="h-32 long w-32 object-cover rounded-lg flex-1 mb-4 md:mb-0">
                <a href="fournisseur.php" class="bg-white text-green-600 py-4 px-6 long rounded-md text-2xl font-bold text-center hover:bg-green-100 transition duration-300 ease-in-out flex-1">
                    Gestion des fournisseurs
                    <p class="text-xl text-gray-500 mt-2"><br><br>Gérez les informations de vos fournisseurs et vos commandes.</p>
                </a>
            </div>
            <div class="flex flex-col md:flex-row items-center lien">
                <a href="mouvement.php" class="bg-white text-green-600 py-4 px-6 long rounded-md text-2xl font-bold text-center hover:bg-green-100 transition duration-300 ease-in-out flex-1 order-2 md:order-1">
                    Mouvements des médicaments
                    <p class="text-xl text-gray-500 mt-2"><br><br>Suivez les achats et les ventes de médicaments dans votre pharmacie.</p>
                </a>
                <img src="images/mouv.png" alt="Mouvements des médicaments" class="long h-32 w-32 object-cover rounded-lg flex-1 order-1 md:order-2 mb-4 md:mb-0">
            </div>
        </section>
    </main>

    <?php include("footer.html");?>

</body>

</html>
