<!DOCTYPE html>

<html lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Modifier la catégorie - GridAlert</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@600;700&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-container": "#fefcff",
                        "surface-container": "#eceef0",
                        "on-secondary": "#ffffff",
                        "primary": "#091426",
                        "secondary-fixed": "#d8e2ff",
                        "on-tertiary-fixed-variant": "#564427",
                        "tertiary-fixed": "#fadfb8",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#ddc39d",
                        "surface-tint": "#545f73",
                        "on-surface-variant": "#45474c",
                        "on-error": "#ffffff",
                        "on-background": "#191c1e",
                        "tertiary-container": "#35260c",
                        "error": "#ba1a1a",
                        "on-tertiary-container": "#a38c6a",
                        "surface-variant": "#e0e3e5",
                        "outline": "#75777d",
                        "on-primary-container": "#8590a6",
                        "background": "#f7f9fb",
                        "on-secondary-fixed": "#001a42",
                        "on-tertiary": "#ffffff",
                        "inverse-surface": "#2d3133",
                        "surface": "#f7f9fb",
                        "error-container": "#ffdad6",
                        "surface-container-high": "#e6e8ea",
                        "on-tertiary-fixed": "#271902",
                        "on-secondary-fixed-variant": "#004395",
                        "surface-bright": "#f7f9fb",
                        "secondary": "#0058be",
                        "on-primary-fixed": "#111c2d",
                        "surface-dim": "#d8dadc",
                        "surface-container-highest": "#e0e3e5",
                        "inverse-primary": "#bcc7de",
                        "secondary-container": "#2170e4",
                        "outline-variant": "#c5c6cd",
                        "on-primary-fixed-variant": "#3c475a",
                        "tertiary": "#1e1200",
                        "on-surface": "#191c1e",
                        "primary-container": "#1e293b",
                        "inverse-on-surface": "#eff1f3",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#adc6ff",
                        "primary-fixed-dim": "#bcc7de",
                        "primary-fixed": "#d8e3fb",
                        "on-error-container": "#93000a"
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
                        "body-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-sm": ["Hanken Grotesk"]
                    }
                }
            }
        }
    </script>
<style>
        body {
            font-family: 'Inter', sans-serif;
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