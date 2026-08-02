<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Déclarer un incident - SBEE</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "on-tertiary": "#ffffff",
                "on-primary": "#ffffff",
                "surface-container-highest": "#e2e2e2",
                "inverse-on-surface": "#f1f1f1",
                "background": "#f9f9f9",
                "on-secondary-fixed": "#1a1c1c",
                "surface-bright": "#f9f9f9",
                "secondary-container": "#e0dfdf",
                "surface-container-lowest": "#ffffff",
                "tertiary-fixed-dim": "#c8c6c6",
                "on-primary-fixed": "#410002",
                "on-primary-fixed-variant": "#93000b",
                "on-error": "#ffffff",
                "on-surface": "#1b1b1b",
                "tertiary": "#5c5c5c",
                "primary": "#ed1f24",
                "outline-variant": "#e8bcb7",
                "outline": "#c0c0c0",
                "surface-container-low": "#f3f3f3",
                "surface-container": "#eeeeee",
                "inverse-primary": "#ffb4ab",
                "tertiary-container": "#757474",
                "on-tertiary-container": "#fefcfc",
                "on-background": "#1b1b1b",
                "on-surface-variant": "#5e3f3b",
                "secondary-fixed-dim": "#c6c6c6",
                "on-secondary-fixed-variant": "#464747",
                "surface-tint": "#c00013",
                "secondary": "#5d5e5f",
                "error": "#ba1a1a",
                "surface-container-high": "#e8e8e8",
                "on-secondary": "#ffffff",
                "surface": "#f9f9f9",
                "primary-container": "#e61820",
                "surface-variant": "#e2e2e2",
                "on-secondary-container": "#626363",
                "on-error-container": "#93000a",
                "error-container": "#ffdad6",
                "primary-fixed-dim": "#ffb4ab",
                "tertiary-fixed": "#e4e2e2",
                "on-tertiary-fixed-variant": "#464747",
                "secondary-fixed": "#e3e2e2",
                "surface-dim": "#dadada",
                "on-primary-container": "#fffbff",
                "primary-fixed": "#ffdad6",
                "on-tertiary-fixed": "#1b1c1c",
                "inverse-surface": "#303030"
            },
            "borderRadius": {
                "DEFAULT": "0.125rem",
                "lg": "0.25rem",
                "xl": "0.5rem",
                "full": "0.75rem"
            },
            "spacing": {
                "margin-mobile": "1.25rem",
                "container-max": "640px",
                "section-gap": "4rem",
                "gutter": "1rem",
                "element-gap": "1.5rem"
            },
            "fontFamily": {
                "label-md": ["Be Vietnam Pro"],
                "body-lg": ["Be Vietnam Pro"],
                "headline-lg": ["Be Vietnam Pro"],
                "headline-md": ["Be Vietnam Pro"],
                "caption": ["Be Vietnam Pro"],
                "body-md": ["Be Vietnam Pro"]
            },
            "fontSize": {
                "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                "headline-lg": ["40px", {"lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                "caption": ["12px", {"lineHeight": "16px", "fontWeight": "400"}],
                "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
            }
          }
        }
      }
    </script>
<style>
        body {
            background-color: #f9f9f9;
            -webkit-font-smoothing: antialiased;
        }
        .form-input-focus:focus {
            outline: none;
            border-color: #ed1f24;
            box-shadow: 0 0 0 1px #ed1f24;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .upload-zone {
            transition: all 0.2s ease-in-out;
            border: 2px dashed #c0c0c0;
        }
        .upload-zone:hover {
            border-color: #ed1f24;
            background-color: #fef1f1;
        }
    </style>
</head>
<body class="font-body-md text-on-surface">
 @if(session('success'))
    <div id="success-message"
        class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 
               bg-green-600 text-white px-8 py-4 rounded-xl shadow-lg 
               z-50 text-center font-semibold transition-opacity duration-500">

        {{ session('success') }}

    </div>

    <script>
        setTimeout(() => {
            const message = document.getElementById('success-message');

            if (message) {
                message.style.opacity = '0';

                setTimeout(() => {
                    message.remove();
                }, 500);
            }

        }, 2000);
    </script>
@endif
<main class="min-h-screen flex flex-col items-center py-section-gap px-margin-mobile">
<!-- Header / Logo Section -->
<header class="w-full max-w-container-max flex flex-col items-center mb-element-gap">
<img alt="SBEE Logo" class="w-24 h-24 mb-gutter object-contain" src="https://lh3.googleusercontent.com/aida/AP1WRLvTe0PvJCXvG1fACIYfJzk3rEw_7NyKPaApoUdUAQgsBlP225bd2UYmq0wKPRtT1OMEaCI9a0jXN5RicIReDXbGEznDwIMKOFlXSu6UAY-zIEFFYVuJGGYaMn7eLwplNXGlOwcTJP4Vd8vpez3SbIhAHTN9pMpnN9QHeExYAJlE_ZriLPmyCm7TDJ1V6H3j97Y_6f0R_u9H8BZJSUCYP7arihBqFEn0Ksg9Boq2p0fZkzlQ0yWm4QXurA"/>
<h1 class="font-headline-md text-headline-md text-on-surface text-center">Déclarer un incident</h1>
</header>
<!-- Incident Reporting Form -->
<section class="w-full max-w-container-max bg-white p-8 border border-outline rounded-sm">
<form class="space-y-element-gap"
      action="{{ route('incident.invite.store') }}"
      enctype="multipart/form-data"
      method="POST">

    @csrf


    <!-- Nom -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-element-gap">

        <div class="flex flex-col">
            <label class="font-label-md text-label-md text-tertiary mb-2">
                Nom<span class="text-red-600">*</span>
            </label>

            <input 
                class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
                name="nom"
                placeholder="Ex: Kouandété"
                type="text"
                required>
        </div>


        <!-- Prénom -->
        <div class="flex flex-col">
            <label class="font-label-md text-label-md text-tertiary mb-2">
                Prénom<span class="text-red-600">*</span>
            </label>

            <input 
                class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
                name="prenom"
                placeholder="Ex: Sègbé"
                type="text"
                required>
        </div>

    </div>



    <!-- Email -->

    <div class="flex flex-col">

        <label class="font-label-md text-label-md text-tertiary mb-2">
            Télephone<span class="text-red-600">*</span>
        </label>

        <input 
            class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
            name="telephone"
            placeholder="Ex:0166422327"
            type="text"
            required>

    </div>




    <!-- Titre -->

    <div class="flex flex-col">

        <label class="font-label-md text-label-md text-tertiary mb-2">
            Titre de l'incident
        </label>

        <input 
            class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
            name="titre"
            placeholder="Description courte de l'incident (facultative)"
            type="text"
            >

    </div>





    <!-- Catégorie + priorité -->

    <div class="grid grid-cols-1 md:grid-cols-2 gap-element-gap">


        <div class="flex flex-col">

            <label class="font-label-md text-label-md text-tertiary mb-2">
                Catégorie de l'incident
            </label>


            <select 
                class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
                id="categorie"
                name="id_categorie"
                >


                <option disabled selected value="">
                    Choisir une catégorie
                </option>


                @foreach($categories as $categorie)

                    <option value="{{ $categorie->id_categorie }}">
                        {{ $categorie->libelle_categorie}}
                    </option>

                @endforeach


            </select>


        </div>




        <div class="flex flex-col">


            <label class="font-label-md text-label-md text-tertiary mb-2">
                Priorité de l'incident
            </label>


            <select 
                class="h-12 border border-outline rounded-sm px-4 font-body-md form-input-focus bg-transparent"
                name="priorite_incident"
                >


                <option value="Faible">
                    Faible
                </option>


                <option value="Moyenne" selected>
                    Moyenne
                </option>


                <option value="Élevée">
                    Élevée
                </option>


            </select>


        </div>


    </div>





    <!-- Localisation -->


    <div class="flex flex-col">

        <label class="font-label-md text-label-md text-tertiary mb-2">
            Localisation
        </label>


        <div class="relative">


            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-tertiary">
                location_on
            </span>


            <input
                class="h-12 w-full border border-outline rounded-sm pl-10 pr-4 font-body-md form-input-focus bg-transparent"
                name="localisation"
                placeholder="Quartier, Ville, Points de repère..."
                >
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">


        </div>


    </div>





    <!-- Description -->


    <div class="flex flex-col">


        <label class="font-label-md text-label-md text-tertiary mb-2">
            Description détaillée<span class="text-red-600">*</span>
        </label>


        <textarea
            class="border border-outline rounded-sm p-4 font-body-md form-input-focus bg-transparent resize-none"
            name="description"
            placeholder="Expliquez précisément la situation observée..."
            rows="5"
            required></textarea>


    </div>





    <!-- Image -->


    <div class="flex flex-col">


        <label class="font-label-md text-label-md text-tertiary mb-2">
            Image de l'incident
        </label>


        <div class="upload-zone rounded-sm p-8 flex flex-col items-center justify-center text-center cursor-pointer">


            <span class="material-symbols-outlined text-4xl text-tertiary mb-2">
                cloud_upload
            </span>


            <p class="font-body-md text-tertiary">
                Cliquez pour ajouter une photo
            </p>


            <p class="font-caption text-secondary mt-1">
                PNG, JPG ou JPEG (max. 10MB)
            </p>


            <input 
                accept="image/*"
                class="mt-4"
                name="image"
                type="file">


        </div>


    </div>






    <!-- Bouton -->


    <button 
        class="w-full h-14 bg-primary text-white font-label-md rounded-sm hover:opacity-90 transition-opacity"
        type="submit">

        Déclarer l'incident

    </button>



</form>
</section>
<!-- Secondary Action Section -->
<footer class="w-full max-w-container-max flex justify-center mt-element-gap">
<a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors flex items-center gap-1" href="/connexion">
                Déjà un compte ? 
                <span class="underline">Se connecter</span>
</a>
</footer>
</main>
<script>
        // Simple micro-interactions for the upload zone
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');

        dropzone.addEventListener('click', () => {
            fileInput.click();
        });

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-primary', 'bg-red-50');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-primary', 'bg-red-50');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-primary', 'bg-red-50');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect();
            }
        });

        fileInput.addEventListener('change', handleFileSelect);

        function handleFileSelect() {
            if (fileInput.files && fileInput.files[0]) {
                const fileName = fileInput.files[0].name;
                const uploadText = dropzone.querySelector('p');
                uploadText.textContent = `Fichier sélectionné : ${fileName}`;
                uploadText.classList.add('text-primary', 'font-bold');
            }
        }

        // Form submission feedback (mock)
        const form = document.getElementById('incidentForm');
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> Envoi en cours...';
            btn.disabled = true;
            
            setTimeout(() => {
                alert('Merci. Votre incident a été enregistré avec succès. Nos équipes vont intervenir dans les plus brefs délais.');
                btn.innerHTML = 'Déclarer l\'incident';
                btn.disabled = false;
                form.reset();
                const uploadText = dropzone.querySelector('p');
                uploadText.textContent = 'Cliquez ou glissez une photo ici';
                uploadText.classList.remove('text-primary', 'font-bold');
            }, 1500);
        });
    </script>
    <script>
if (navigator.geolocation) {

    navigator.geolocation.getCurrentPosition(

        function(position) {

            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;

            console.log("Latitude :", position.coords.latitude);
            console.log("Longitude :", position.coords.longitude);

        },

        function(error) {

            console.log("Impossible d'obtenir la localisation.");

        }

    );

}
</script>
</body></html>