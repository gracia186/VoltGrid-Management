<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Modifier le profil</title>
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&amp;family=JetBrains+Mono:wght@500&amp;family=Poppins:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&amp;family=JetBrains+Mono:wght@100..900&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-surface-variant": "#5e3f3b",
                    "surface-tint": "#c00013",
                    "on-tertiary": "#ffffff",
                    "tertiary": "#00628e",
                    "inverse-on-surface": "#ffedea",
                    "outline": "#936e6a",
                    "surface-dim": "#f5d2ce",
                    "on-primary-fixed": "#410002",
                    "outline-variant": "#e8bcb7",
                    "surface-container-lowest": "#ffffff",
                    "error-container": "#ffdad6",
                    "on-background": "#291715",
                    "tertiary-container": "#007cb3",
                    "surface-variant": "#fedbd6",
                    "surface-bright": "#fff8f7",
                    "on-tertiary-fixed-variant": "#004b6f",
                    "secondary-fixed-dim": "#afc6ff",
                    "on-error-container": "#93000a",
                    "secondary-container": "#9bb8fe",
                    "on-primary-fixed-variant": "#93000b",
                    "on-primary-container": "#fffbff",
                    "on-tertiary-fixed": "#001e2f",
                    "surface-container": "#ffe9e6",
                    "on-secondary-container": "#284785",
                    "on-tertiary-container": "#fcfcff",
                    "surface": "#fff8f7",
                    "surface-container-high": "#ffe2de",
                    "primary-fixed-dim": "#ffb4ab",
                    "on-surface": "#291715",
                    "secondary": "#3f5d9c",
                    "tertiary-fixed-dim": "#8bceff",
                    "on-secondary-fixed": "#001944",
                    "on-secondary-fixed-variant": "#254583",
                    "on-secondary": "#ffffff",
                    "primary-container": "#e61820",
                    "inverse-surface": "#402b29",
                    "on-error": "#ffffff",
                    "error": "#ba1a1a",
                    "inverse-primary": "#ffb4ab",
                    "primary": "#bb0012",
                    "tertiary-fixed": "#c9e6ff",
                    "primary-fixed": "#ffdad6",
                    "surface-container-highest": "#fedbd6",
                    "background": "#fff8f7",
                    "on-primary": "#ffffff",
                    "surface-container-low": "#fff0ee",
                    "secondary-fixed": "#d9e2ff",
                    "brand-red": "#ed1f24",
                    "brand-grey-border": "#c0c0c0",
                    "brand-grey-text": "#555555"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "lg": "24px",
                    "gutter": "24px",
                    "xl": "32px",
                    "md": "16px",
                    "base": "4px",
                    "margin-mobile": "16px",
                    "margin-desktop": "40px",
                    "container-max": "1440px",
                    "xs": "4px",
                    "sm": "8px"
            },
            "fontFamily": {
                    "poppins": ["Poppins", "sans-serif"],
                    "label-md": ["JetBrains Mono"],
                    "body-sm": ["Hanken Grotesk"],
                    "body-lg": ["Hanken Grotesk"],
                    "headline-lg-mobile": ["Hanken Grotesk"],
                    "label-sm": ["JetBrains Mono"],
                    "headline-md": ["Hanken Grotesk"],
                    "headline-lg": ["Hanken Grotesk"],
                    "headline-sm": ["Hanken Grotesk"],
                    "body-md": ["Hanken Grotesk"]
            },
            "fontSize": {
                    "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                    "label-sm": ["10px", {"lineHeight": "14px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8F9FA;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        input:focus {
            outline: none;
            border-color: #ed1f24 !important;
            border-width: 2px !important;
        }
        .btn-interaction:active {
            transform: scale(0.98);
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
    </style>
</head>
<body class="flex flex-col min-h-screen text-on-surface">
<!-- Top AppBar Component -->
<header class="bg-surface dark:bg-background border-b border-outline-variant dark:border-on-surface-variant top-0 sticky z-50">
<div class="flex items-center w-full px-margin-desktop h-16 relative max-w-container-max mx-auto">
<!-- Leading Item: Back Button -->
<button class="flex items-center gap-2 text-brand-grey-text hover:bg-surface-container-low transition-colors px-2 py-1 rounded active:scale-95 transition-transform" onclick="window.history.back()">
<span class="material-symbols-outlined text-brand-red" data-icon="arrow_back">arrow_back</span>
<span class="font-body-md text-body-md">Retour</span>
</button>
<!-- Centered Title -->
<div class="absolute left-1/2 -translate-x-1/2 w-max max-w-[60%] text-center">
    <h1 class="font-headline-sm text-headline-sm font-bold text-on-surface dark:text-on-background truncate">
        Modifier le profil
    </h1>
</div>
</div>
</header>


<!-- Main Content -->
<main class="flex-grow flex flex-col items-center justify-start py-xl px-margin-desktop">

<div class="w-full max-w-2xl mx-auto">


<div class="mb-10 text-center">

<h2 class="font-headline-md text-headline-md text-on-surface">
    Modifier mes informations personnelles
</h2>

<p class="mt-2 text-[#555555] font-body-md">
    Mettez à jour vos informations de contact professionnelles
</p>

</div>



<!-- Form Card -->
<div class="bg-white border border-[#c0c0c0] rounded-xl shadow-sm w-full overflow-hidden">


<div class="p-xl">


<form class="space-y-10" method="POST" action="{{ route('profil-client.update') }}">

@csrf
@method('PUT')


<!-- Nom et prénom -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">


    <!-- Nom -->
    <div class="flex flex-col gap-3">

        <label class="text-sm font-medium text-[#555555]" for="nom">
            Nom
        </label>

        <input
        type="text"
        id="nom"
        name="nom"
        value="{{ $utilisateur->nom }}"
        class="w-full h-12 px-4 py-2 border border-[#c0c0c0] rounded-lg font-body-md text-black focus:ring-2 focus:ring-[#ed1f24] outline-none"
        />

    </div>



    <!-- Prénom -->
    <div class="flex flex-col gap-3">

        <label class="text-sm font-medium text-[#555555]" for="prenom">
            Prénom
        </label>

        <input
        type="text"
        id="prenom"
        name="prenom"
        value="{{ $utilisateur->prenom }}"
        class="w-full h-12 px-4 py-2 border border-[#c0c0c0] rounded-lg font-body-md text-black focus:ring-2 focus:ring-[#ed1f24] outline-none"
        />

    </div>


</div>



<!-- Email -->
<div class="flex flex-col gap-3 mt-8">

    <label class="text-sm font-medium text-[#555555]" for="email">
        Email professionnel
    </label>

    <input
    type="email"
    id="email"
    name="email"
    value="{{ $utilisateur->email }}"
    class="w-full h-12 px-4 py-2 border border-[#c0c0c0] rounded-lg font-body-md text-black focus:ring-2 focus:ring-[#ed1f24] outline-none"
    />

</div>





<!-- Boutons -->

<div class="pt-8 mt-8 flex flex-col md:flex-row gap-4 items-center justify-end border-t border-[#c0c0c0]">


    <!-- Annuler -->

    <button
    type="button"
    onclick="window.history.back()"
    class="w-full md:w-auto px-8 h-14 border border-[#c0c0c0] text-[#555555] font-medium rounded-lg flex items-center justify-center hover:bg-gray-100 transition-all"
    >

    Annuler

    </button>



    <!-- Enregistrer -->

    <button
    type="submit"
    class="w-full md:w-auto px-8 h-14 bg-[#ed1f24] text-white font-semibold rounded-lg flex items-center justify-center shadow-md hover:opacity-90 transition-all"
    >

    Enregistrer les modifications

    </button>



</div>


</form>

</div>


</div>



</div>


</main>
<!-- Visual Polish: Status Chip (Floating Subtle Notification) -->
<div class="fixed bottom-margin-desktop left-1/2 -translate-x-1/2 transform scale-0 opacity-0 transition-all duration-300 z-50" id="toast">
<div class="bg-inverse-surface text-inverse-on-surface px-lg py-sm rounded-full flex items-center gap-sm shadow-lg">
<span class="material-symbols-outlined text-sm" data-icon="check_circle">check_circle</span>
@if(session('success'))
<div class="fixed bottom-margin-desktop left-1/2 -translate-x-1/2 transform z-50">
    <div class="bg-green-600 text-white px-lg py-sm rounded-full flex items-center gap-sm shadow-lg">
        <span class="material-symbols-outlined text-sm">
            check_circle
        </span>

        <span class="font-label-md">
            {{ session('success') }}
        </span>
    </div>
</div>
@endif
</div>
</div>
<script>
        // Micro-interaction for form submission
     
        });
    </script>
</body></html>