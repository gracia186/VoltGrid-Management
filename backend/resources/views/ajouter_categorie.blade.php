<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Ajouter une catégorie | GridAlert</title>
<!-- Google Fonts: Hanken Grotesk & Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@600;700&amp;family=Poppins:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
    "primary": "#ed1f24",
    "primary-container": "#ed1f24",
    "on-primary": "#ffffff",

    "secondary": "#f9a825",
    "secondary-container": "#f9a825",
    "on-secondary": "#000000",

    "tertiary": "#00cc66",
    "tertiary-container": "#00cc66",
    "on-tertiary": "#000000",

    "info": "#3b5998",

    "background": "#ffffff",
    "surface": "#ffffff",
    "surface-container-lowest": "#ffffff",

    "surface-container-low": "#f5f5f5",
    "surface-container": "#c0c0c0",
    "surface-container-high": "#999999",

    "on-surface": "#000000",
    "on-surface-variant": "#555555",

    "outline": "#c0c0c0",
    "outline-variant": "#c0c0c0",

    "error": "#ed1f24",
    "on-error": "#ffffff"
},
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "unit": "4px",
                      "gutter": "24px",
                      "stack-sm": "8px",
                      "margin-mobile": "16px",
                      "margin-desktop": "32px",
                      "container-max": "1280px",
                      "stack-md": "16px",
                      "stack-lg": "24px"
              },
              "fontFamily": {
                      "body-sm": ["Poppins"],
                      "headline-md": ["Hanken Grotesk"],
                      "headline-sm": ["Hanken Grotesk"],
                      "label-sm": ["Poppins"],
                      "body-md": ["Poppins"]
              },
              "fontSize": {
                      "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                      "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
              }
            },
          },
        }
    </script>
<style>
        body {
            background-color: #f8fafc; /* Slate 50 as per Level 0 */
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop font-body-md text-on-surface">
<!-- Main Container -->
<main class="w-full max-w-[520px] animate-in fade-in slide-in-from-bottom-4 duration-700">
<!-- Branding Anchor (Logo/Context) -->
<div class="flex justify-center mb-stack-lg">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-3xl" style="font-variation-settings: 'FILL' 1;">grid_view</span>
<span class="font-headline-sm text-headline-sm text-primary tracking-tight">GridAlert</span>
</div>
</div>
<!-- Central Card -->
<div class="bg-white border border-outline-variant rounded-xl shadow-[0_10px_15px_-3px_rgba(30,41,59,0.05)] overflow-hidden">
<!-- Card Header -->
<div class="px-gutter py-6 border-b border-outline-variant bg-surface-container-lowest">
<h1 class="font-headline-md text-headline-md text-on-surface">Ajouter une catégorie</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Créez une nouvelle classification pour vos incidents d'infrastructure.</p>
</div>
<!-- Form Content -->
<div class="p-gutter">
<form action="{{ route('categories.store') }}" class="space-y-stack-lg" method="POST">
@csrf
<!-- @csrf placeholder -->
<!-- CSRF Token -->
<!-- Input Group -->
<div class="space-y-stack-sm">
<label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider" for="nom">
                            Nom de la catégorie
                        </label>
<div class="relative">
<input class="w-full h-10 px-4 py-2 bg-white border border-outline-variant rounded text-body-md focus:ring-2 focus:ring-secondary-fixed focus:border-secondary transition-all outline-none placeholder:text-outline-variant" id="nom" name="libelle_categorie" placeholder="Entrer le nom de la catégorie" required="" type="text"/>
</div>
<p class="font-body-sm text-[11px] text-on-surface-variant italic">Exemple: Maintenance préventive, Haute tension, Réseau urbain</p>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row-reverse gap-3 pt-stack-md">
<!-- Primary Action -->
<button class="flex-1 inline-flex items-center justify-center h-10 px-6 font-label-md text-white bg-primary hover:bg-primary-container active:opacity-80 transition-all rounded shadow-sm group" type="submit">
<span>Ajouter la catégorie</span>
<span class="material-symbols-outlined ml-2 text-[18px] group-hover:translate-x-1 transition-transform">add</span>
</button>
<!-- Secondary Action -->
<a class="flex-1 inline-flex items-center justify-center h-10 px-6 font-label-md text-primary bg-white border border-outline-variant hover:bg-surface-container-low active:bg-surface-container transition-all rounded" href="/gestion-des-categories">
<span class="material-symbols-outlined mr-2 text-[18px]">arrow_back</span>
<span>Retour</span>
</a>
</div>
</form>
</div>
<!-- Card Footer Decor -->
<div class="px-gutter py-4 bg-surface-container-low flex justify-center">
<div class="flex gap-1">
<span class="w-8 h-1 bg-secondary rounded-full opacity-20"></span>
<span class="w-2 h-1 bg-secondary rounded-full opacity-20"></span>
<span class="w-2 h-1 bg-secondary rounded-full opacity-20"></span>
</div>
</div>
</div>
<!-- Utility Links -->

</main>
<!-- Micro-interaction script -->
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('nom');
            
            // Focus state visual enhancement
            input.addEventListener('focus', () => {
                input.parentElement.parentElement.classList.add('translate-y-[-2px]');
                input.parentElement.parentElement.style.transition = 'transform 0.2s ease';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.parentElement.classList.remove('translate-y-[-2px]');
            });

            // Form submission visual feedback
            const form = document.querySelector('form');
            form.addEventListener('submit', (e) => {
                const btn = form.querySelector('button[type="submit"]');
                btn.innerHTML = '<span class="material-symbols-outlined animate-spin mr-2">progress_activity</span> Traitement...';
                btn.classList.add('opacity-80', 'pointer-events-none');
            });
        });
    </script>
</body></html>