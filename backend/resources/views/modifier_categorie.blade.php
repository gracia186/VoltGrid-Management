<!DOCTYPE html>

<html lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Modifier la catégorie - GridAlert</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@600;700&family=Poppins:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&family=Poppins:wght@100..900&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                   "colors": {
    "primary": "#ed1f24",
    "primary-container": "#ed1f24",
    "on-primary": "#ffffff",

    "secondary": "#ed1f24",
    "secondary-container": "#ed1f24",
    "on-secondary": "#ffffff",

    "tertiary": "#00cc66",
    "tertiary-container": "#00cc66",
    "on-tertiary": "#ffffff",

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
                        "stack-sm": "8px",
                        "gutter": "24px",
                        "unit": "4px",
                        "stack-lg": "24px",
                        "stack-md": "16px",
                        "container-max": "1280px",
                        "margin-mobile": "16px",
                        "margin-desktop": "32px"
                    },
                    "fontFamily": {
                        "headline-md": ["Hanken Grotesk"],
                        "display-lg": ["Hanken Grotesk"],
                        "body-sm": ["Poppins"],
                        "label-md": ["Poppins"],
                        "label-sm": ["Poppins"],
                        "body-md": ["Poppins"],
                        "body-lg": ["Poppins"],
                        "headline-sm": ["Hanken Grotesk"]
                    }
                }
            }
        }
    </script>
<style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc; /* Slate 50 from Style Guidance */
        }
        h1, h2, h3 {
            font-family: 'Hanken Grotesk', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-ring:focus {
            box-shadow: 0 0 0 2px #dbeafe; /* Blue 100 ring */
            border-color: #2563eb; /* Blue 600 border */
        }
    </style>
</head>
<body class="bg-surface min-h-screen flex items-center justify-center p-4">
<!-- Main Container (Focused View: No Navigation) -->
<div class="w-full max-w-[640px]">
<!-- Minimal Back Navigation for Focused Views -->
<div class="mb-stack-lg">
<button class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors duration-200">
<span class="material-symbols-outlined text-xl">arrow_back</span>
<span class="text-label-md"> <a href="/gestion-des-categories">Retour</a>  </span>
</button>
</div>
<!-- Central Card: SHARED COMPONENT ADAPTATION -->
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg shadow-sm overflow-hidden">
<!-- Header Section -->
<div class="p-stack-lg border-b border-surface-variant bg-surface-container-low/50">
<div class="flex items-center gap-4">
<div class="p-2 bg-primary rounded-lg text-on-primary">
<span class="material-symbols-outlined">category</span>
</div>
<div>
<h1 class="text-headline-md text-primary">Modifier la catégorie</h1>
<p class="text-body-sm text-on-surface-variant mt-1">Édition des paramètres d'infrastructure réseau.</p>
</div>
</div>
</div>
<!-- Form Content -->
<form action="#" class="p-stack-lg" method="POST">
<div class="space-y-stack-lg">
<!-- Single Input Field -->
<div class="flex flex-col gap-stack-sm">
<label class="text-label-sm uppercase tracking-wider text-on-surface-variant font-semibold" for="category_label">
                            Libellé de la catégorie
                        </label>
<input class="h-10 px-4 rounded border border-outline-variant bg-surface-container-lowest text-primary text-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="category_label" name="category_label" placeholder="Entrez le nom de la catégorie" type="text" value="Maintenance Haute Tension"/>
</div>
</div>
<!-- Footer / Action Buttons -->
<div class="mt-stack-lg pt-stack-lg border-t border-surface-variant flex items-center justify-end gap-stack-md">
<button class="px-6 h-10 rounded text-primary border border-outline-variant hover:bg-surface-container-low font-semibold text-label-md transition-colors duration-200" type="button">
                        Retour
                    </button>
<button class="px-6 h-10 rounded bg-primary text-on-primary hover:bg-primary/90 font-semibold text-label-md transition-colors duration-200 shadow-sm active:transform active:scale-[0.98]" type="submit">
                        Enregistrer les modifications
                    </button>
</div>
</form>
</div>
<!-- Subtle Branding Footer -->
<div class="mt-stack-md flex justify-center items-center gap-2 opacity-30 grayscale pointer-events-none">
<span class="material-symbols-outlined text-lg">bolt</span>
<span class="text-label-sm font-bold tracking-tighter">GRIDALERT INFRA</span>
</div>
</div>
<!-- Background Atmospheric Effect (Vanilla JS Micro-interaction) -->
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const card = document.querySelector('.bg-surface-container-lowest');
            
            // Subtle lift effect on the card based on mouse position
            document.addEventListener('mousemove', (e) => {
                const xAxis = (window.innerWidth / 2 - e.pageX) / 100;
                const yAxis = (window.innerHeight / 2 - e.pageY) / 100;
                card.style.transform = `translate(${xAxis}px, ${yAxis}px)`;
            });

            // Focus interaction for the input
            const input = document.getElementById('category_label');
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('scale-[1.01]');
                input.parentElement.style.transition = 'all 0.2s ease-out';
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('scale-[1.01]');
            });
        });
    </script>
</body></html>