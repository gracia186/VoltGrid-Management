<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error-container": "#93000a",
                    "outline-variant": "#c5c6cd",
                    "surface-container": "#eceef0",
                    "on-tertiary-fixed-variant": "#004c6e",
                    "on-surface-variant": "#45474c",
                    "surface-dim": "#d8dadc",
                    "on-surface": "#191c1e",
                    "surface": "#f7f9fb",
                    "inverse-primary": "#bcc7de",
                    "on-secondary": "#ffffff",
                    "tertiary": "#001624",
                    "background": "#f7f9fb",
                    "primary": "#091426",
                    "secondary-fixed-dim": "#adc6ff",
                    "surface-container-low": "#f2f4f6",
                    "on-secondary-fixed": "#001a42",
                    "on-tertiary-container": "#0099d9",
                    "error": "#ba1a1a",
                    "on-error": "#ffffff",
                    "primary-fixed-dim": "#bcc7de",
                    "on-primary-fixed": "#111c2d",
                    "surface-container-highest": "#e0e3e5",
                    "surface-variant": "#e0e3e5",
                    "secondary": "#0058be",
                    "primary-container": "#1e293b",
                    "tertiary-fixed-dim": "#89ceff",
                    "tertiary-container": "#002c42",
                    "secondary-container": "#2170e4",
                    "primary-fixed": "#d8e3fb",
                    "on-secondary-fixed-variant": "#004395",
                    "tertiary-fixed": "#c9e6ff",
                    "on-tertiary": "#ffffff",
                    "on-primary": "#ffffff",
                    "on-secondary-container": "#fefcff",
                    "on-tertiary-fixed": "#001e2f",
                    "surface-container-lowest": "#ffffff",
                    "secondary-fixed": "#d8e2ff",
                    "surface-bright": "#f7f9fb",
                    "on-primary-container": "#8590a6",
                    "inverse-surface": "#2d3133",
                    "surface-tint": "#545f73",
                    "surface-container-high": "#e6e8ea",
                    "on-background": "#191c1e",
                    "on-primary-fixed-variant": "#3c475a",
                    "outline": "#75777d",
                    "inverse-on-surface": "#eff1f3",
                    "error-container": "#ffdad6"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "sm": "16px",
                    "lg": "40px",
                    "base": "4px",
                    "xs": "8px",
                    "container-max": "1440px",
                    "xl": "64px",
                    "md": "24px",
                    "gutter": "24px"
            },
            "fontFamily": {
                    "body-lg": ["Inter"],
                    "headline-sm": ["Inter"],
                    "headline-lg": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-lg-mobile": ["Inter"],
                    "display-lg": ["Inter"],
                    "body-md": ["Inter"],
                    "mono-data": ["monospace"],
                    "label-sm": ["Inter"],
                    "headline-md": ["Inter"],
                    "body-sm": ["Inter"]
            },
            "fontSize": {
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-sm": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.2", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "mono-data": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "label-sm": ["12px", {"lineHeight": "1", "fontWeight": "500"}],
                    "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "body-sm": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .custom-shadow {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body class="text-on-surface min-h-screen bg-background">
<main class="w-full max-w-2xl mx-auto py-xl px-md">
<!-- Desktop Breadcrumb/Nav -->
<div class="mb-lg">
<button class="inline-flex items-center gap-xs text-primary hover:text-secondary transition-colors group" onclick="window.history.back()">
<span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
<span class="font-label-md text-label-md group-hover:underline">Retour au tableau de bord</span>
</button>
</div>
<!-- Desktop Header -->
<div class="mb-lg">
<h1 class="font-headline-lg text-headline-lg text-primary">Modifier l'agent</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-xs">Mettez à jour les informations d'identification et de sécurité de l'agent technique.</p>
</div>
<!-- Main Form Card -->
<div class="bg-surface-container-lowest rounded-xl custom-shadow border border-outline-variant overflow-hidden">
<!-- Card Header -->
<div class="p-lg border-b border-outline-variant bg-surface-bright">
<div class="flex items-center gap-md">
<div class="h-14 w-14 rounded-full bg-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-3xl" data-icon="person">person</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Informations de l'agent</h2>
<div class="mt-base flex items-center gap-xs">
<span class="inline-flex items-center px-xs py-0.5 rounded text-xs font-medium bg-secondary-fixed text-on-secondary-fixed">
                                ID: #GR-8842
                            </span>
<span class="text-on-surface-variant text-label-sm font-label-sm">• Actif</span>
</div>
</div>
</div>
</div>
<!-- Form Content -->
<!-- Form Content -->
<form action="{{ route('agents.update', $agent->id_utilisateur) }}" method="POST" class="p-lg space-y-lg">

    @csrf
    @method('PATCH')

    <!-- Identity Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">

        <div class="flex flex-col gap-xs">
            <label class="font-label-md text-label-md text-on-surface" for="prenom">
                Prénom
            </label>

            <input
                class="w-full h-11 px-sm rounded-lg border border-outline-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all font-body-md text-body-md bg-white"
                id="prenom"
                name="prenom"
                type="text"
                value="{{ old('prenom', $agent->prenom) }}"
                required>
        </div>

        <div class="flex flex-col gap-xs">
            <label class="font-label-md text-label-md text-on-surface" for="nom">
                Nom
            </label>

            <input
                class="w-full h-11 px-sm rounded-lg border border-outline-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all font-body-md text-body-md bg-white"
                id="nom"
                name="nom"
                type="text"
                value="{{ old('nom', $agent->nom) }}"
                required>
        </div>

        <div class="flex flex-col gap-xs md:col-span-2">
            <label class="font-label-md text-label-md text-on-surface" for="email">
                Email professionnel
            </label>

            <input
                class="w-full h-11 px-sm rounded-lg border border-outline-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all font-body-md text-body-md bg-white"
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $agent->email) }}"
                required>
        </div>

    </div>

    <!-- Password Section -->
    <div class="pt-lg border-t border-outline-variant">

        <h3 class="font-headline-sm text-headline-sm text-primary mb-md">
            Sécurité du compte
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">

            <div class="flex flex-col gap-xs">
                <label class="font-label-md text-label-md text-on-surface" for="mot_de_passe">
                    Nouveau mot de passe
                    <span class="text-on-surface-variant font-normal">(facultatif)</span>
                </label>

                <div class="relative">

                    <input
                        class="w-full h-11 pl-sm pr-11 rounded-lg border border-outline-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all font-body-md text-body-md bg-white"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        type="password"
                        placeholder="••••••••">

                    <button
                        type="button"
                        onclick="togglePassword('mot_de_passe', this)"
                        class="absolute right-xs top-1/2 -translate-y-1/2 p-xs text-on-surface-variant hover:text-primary transition-colors">

                        <span class="material-symbols-outlined">
                            visibility
                        </span>

                    </button>

                </div>
            </div>

            <div class="flex flex-col gap-xs">

                <label class="font-label-md text-label-md text-on-surface" for="mot_de_passe_confirmation">
                    Confirmer le mot de passe
                </label>

                <div class="relative">

                    <input
                        class="w-full h-11 pl-sm pr-11 rounded-lg border border-outline-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all font-body-md text-body-md bg-white"
                        id="mot_de_passe_confirmation"
                        name="mot_de_passe_confirmation"
                        type="password"
                        placeholder="••••••••">

                    <button
                        type="button"
                        onclick="togglePassword('mot_de_passe_confirmation', this)"
                        class="absolute right-xs top-1/2 -translate-y-1/2 p-xs text-on-surface-variant hover:text-primary transition-colors">

                        <span class="material-symbols-outlined">
                            visibility
                        </span>

                    </button>

                </div>
            </div>

        </div>

    </div>

    <!-- Footer Action Buttons -->
    <div class="pt-lg flex items-center justify-end gap-sm border-t border-outline-variant">

        <button
            type="button"
            onclick="window.history.back()"
            class="h-11 px-lg font-label-md text-label-md text-primary border border-outline-variant rounded-lg hover:bg-surface-container-low active:scale-95 transition-all">

            Annuler

        </button>

        <button
            type="submit"
            class="h-11 px-lg font-label-md text-label-md text-white bg-secondary rounded-lg hover:bg-secondary-container active:scale-95 transition-all shadow-sm flex items-center justify-center gap-xs">

            <span>Enregistrer les modifications</span>

        </button>

    </div>

</form>
</div>
<!-- Helpful Footer Information -->
<p class="mt-md text-center text-body-sm text-on-surface-variant">
            Dernière modification le 12 Octobre 2023 à 14:32 par l'administrateur.
        </p>
</main>
<script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('.material-symbols-outlined');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
                icon.setAttribute('data-icon', 'visibility_off');
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
                icon.setAttribute('data-icon', 'visibility');
            }
        }

        // Form submission prevention for demo
      
         
    </script>
</body></html>