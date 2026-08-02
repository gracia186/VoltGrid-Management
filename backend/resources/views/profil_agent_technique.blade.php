<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Profil Agent Technique - SBEE Alert</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Hanken+Grotesk:wght@600;700;900&amp;family=JetBrains+Mono:wght@500&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&amp;family=Inter:wght@100..900&amp;family=JetBrains+Mono:wght@100..900&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "tertiary-fixed-dim": "#8bceff",
                    "on-secondary-fixed-variant": "#3c475a",
                    "inverse-surface": "#402b29",
                    "on-tertiary-container": "#fcfcff",
                    "primary": "#bb0012",
                    "surface-container-lowest": "#ffffff",
                    "on-error": "#ffffff",
                    "tertiary-fixed": "#c9e6ff",
                    "surface-container-high": "#ffe2de",
                    "error-container": "#ffdad6",
                    "surface-container-low": "#fff0ee",
                    "secondary-fixed": "#d8e3fb",
                    "on-background": "#291715",
                    "error": "#ba1a1a",
                    "on-primary": "#ffffff",
                    "tertiary": "#00628e",
                    "outline": "#936e6a",
                    "surface-container": "#ffe9e6",
                    "secondary-fixed-dim": "#bcc7de",
                    "on-surface": "#291715",
                    "on-secondary-fixed": "#111c2d",
                    "secondary": "#545f73",
                    "surface-variant": "#fedbd6",
                    "on-primary-fixed-variant": "#93000b",
                    "surface-dim": "#f5d2ce",
                    "primary-fixed": "#ffdad6",
                    "on-surface-variant": "#5e3f3b",
                    "surface-container-highest": "#fedbd6",
                    "surface-bright": "#fff8f7",
                    "primary-fixed-dim": "#ffb4ab",
                    "on-secondary-container": "#586377",
                    "on-tertiary-fixed": "#001e2f",
                    "background": "#fff8f7",
                    "secondary-container": "#d5e0f8",
                    "on-tertiary": "#ffffff",
                    "inverse-primary": "#ffb4ab",
                    "tertiary-container": "#007cb3",
                    "surface": "#fff8f7",
                    "on-error-container": "#93000a",
                    "on-secondary": "#ffffff",
                    "inverse-on-surface": "#ffedea",
                    "outline-variant": "#e8bcb7",
                    "on-primary-fixed": "#410002",
                    "primary-container": "#e61820",
                    "on-primary-container": "#fffbff",
                    "on-tertiary-fixed-variant": "#004b6f",
                    "surface-tint": "#c00013"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "md": "16px",
                    "2xl": "48px",
                    "sm": "8px",
                    "gutter": "24px",
                    "margin-mobile": "16px",
                    "xl": "32px",
                    "margin-desktop": "40px",
                    "lg": "24px",
                    "base": "4px",
                    "xs": "4px"
            },
            "fontFamily": {
                    "display-lg": ["Hanken Grotesk"],
                    "label-md": ["JetBrains Mono"],
                    "headline-md": ["Hanken Grotesk"],
                    "headline-sm": ["Hanken Grotesk"],
                    "body-sm": ["Inter"],
                    "headline-lg": ["Hanken Grotesk"],
                    "body-md": ["Inter"],
                    "headline-lg-mobile": ["Hanken Grotesk"],
                    "body-lg": ["Inter"]
            },
            "fontSize": {
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-md": ["13px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
        }
        .transition-all-custom {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        body {
            background-color: #f8fafc; /* Level 0 Background from Style Guidance */
        }
    </style>
</head>
<body class="font-body-md text-on-surface">
<!-- TopNavBar (Shared Component) -->
<nav class="bg-surface docked full-width top-0 border-b border-outline-variant shadow-sm flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop h-16 sticky z-50">
<div class="flex items-center gap-4">
<button class="flex items-center gap-2 text-on-surface-variant hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg active:scale-95 transition-transform duration-100">
<span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
<span class="hidden md:inline font-body-md">Retour</span>
</button>
<div class="font-headline-sm text-headline-sm font-black text-primary">SBEE Alert</div>
</div>
<div class="flex items-center gap-4">
<button class="flex items-center gap-2 text-on-surface-variant hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg active:scale-95 transition-transform duration-100">
<span class="hidden md:inline font-body-md">Déconnexion</span>
<span class="material-symbols-outlined" data-icon="logout">logout</span>
</button>
</div>
</nav>
<main class="max-w-4xl mx-auto py-12 px-margin-mobile md:px-margin-desktop">
<!-- Profile View Section -->
<section class="transition-all-custom" id="profile-view">
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
<!-- Header Accent -->
<div class="h-32 bg-gradient-to-r from-primary to-primary-container opacity-90 relative">

</div>
<div class="px-8 pb-12 -mt-16 relative z-10 flex flex-col items-center">
<!-- Profile Photo -->
<div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden bg-surface-variant mb-6">
<img class="w-full h-full object-cover" data-alt="A professional studio portrait of a West African male technical engineer wearing a crisp white collared shirt, looking confidently into the camera. The lighting is soft and high-key, maintaining a clean and modern professional aesthetic suitable for a high-end SaaS platform. The background is a minimalist light gray studio setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYax1V8C2NiIu4nMtBBOnLhRY3HCyfUHnEi3CdemGNPg01qFkVKtH6vQ6US8Ka_bKi6m01xAUCa6nrNY5D04PwsMbwA7rQEGVwiZf8tdaAJ4OL3-zdnoTq2EFwdLeBLlOjcu9x8G0tBVxbHiV38ZQQ29M6pLN3KaO4opKsjs3551QLVcj_v10TvU-j0yHDljt8EGiiw1xSWl7RJB7A5xr3k_55F4fO2i5pXB9tVxUUpl3kuakMBoOY"/>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-1">Koffi Mensah</h1>
<p class="font-label-md text-label-md text-primary bg-primary-fixed px-3 py-1 rounded-full mb-8">AGENT TECHNIQUE NIV. 3</p>
<!-- Info Grid -->
<div class="w-full grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12 mb-10">
<div class="flex items-start gap-4">
<div class="p-3 bg-surface-container-low rounded-xl text-primary">
<span class="material-symbols-outlined" data-icon="person">person</span>
</div>
<div>
<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Nom Complet</label>
<p class="font-body-lg text-on-surface">Koffi Mensah</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="p-3 bg-surface-container-low rounded-xl text-primary">
<span class="material-symbols-outlined" data-icon="mail">mail</span>
</div>
<div>
<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Email Professionnel</label>
<p class="font-body-lg text-on-surface">k.mensah@sbee.bj</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="p-3 bg-surface-container-low rounded-xl text-primary">
<span class="material-symbols-outlined" data-icon="call">call</span>
</div>
<div>
<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Téléphone</label>
<p class="font-body-lg text-on-surface">+229 21 00 00 00</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="p-3 bg-surface-container-low rounded-xl text-primary">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
</div>
<div>
<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Matricule</label>
<p class="font-body-lg text-on-surface">SBEE-2024-8842</p>
</div>
</div>
<div class="flex items-start gap-4 md:col-span-2">
<div class="p-3 bg-surface-container-low rounded-xl text-primary">
<span class="material-symbols-outlined" data-icon="bolt">bolt</span>
</div>
<div>
<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Spécialité</label>
<p class="font-body-lg text-on-surface">Maintenance Haute Tension &amp; Réseaux Intelligents</p>
</div>
</div>
</div>
<button class="flex items-center gap-2 bg-primary text-on-primary font-bold py-3 px-8 rounded-full shadow-lg shadow-primary/20 hover:bg-primary-container hover:text-on-primary-container transition-all-custom active:scale-95" onclick="toggleEditMode()">
<span class="material-symbols-outlined" data-icon="edit">edit</span>
                        Modifier mes informations
                    </button>
</div>
</div>
</section>
<!-- Edit Form Section (Hidden by default) -->
<section class="hidden transition-all-custom scale-95 opacity-0" id="edit-view">
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 md:p-12">
<div class="flex items-center gap-4 mb-10">
<button class="p-2 hover:bg-surface-container-low rounded-full transition-colors" onclick="toggleEditMode()">
<span class="material-symbols-outlined" data-icon="close">close</span>
</button>
<h2 class="font-headline-md text-headline-md">Modifier le profil</h2>
</div>
<form class="space-y-8" onsubmit="event.preventDefault(); toggleEditMode();">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-2">
<label class="text-sm font-bold text-on-surface" for="nom">Nom</label>
<input class="rounded-xl border-slate-300 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all-custom font-body-md py-3 px-4" id="nom" type="text" value="Mensah"/>
</div>
<div class="flex flex-col gap-2">
<label class="text-sm font-bold text-on-surface" for="prenom">Prénom</label>
<input class="rounded-xl border-slate-300 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all-custom font-body-md py-3 px-4" id="prenom" type="text" value="Koffi"/>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="text-sm font-bold text-on-surface" for="email">Email Professionnel</label>
<input class="rounded-xl border-slate-300 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all-custom font-body-md py-3 px-4" id="email" type="email" value="k.mensah@sbee.bj"/>
</div>
<div class="flex flex-col gap-2">
<label class="text-sm font-bold text-on-surface" for="tel">Téléphone</label>
<input class="rounded-xl border-slate-300 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all-custom font-body-md py-3 px-4" id="tel" type="tel" value="+229 21 00 00 00"/>
</div>
<div class="flex flex-col gap-2">
<label class="text-sm font-bold text-on-surface" for="password">Mot de passe</label>
<div class="relative">
<input class="w-full rounded-xl border-slate-300 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all-custom font-body-md py-3 px-4" id="password" type="password" value="********"/>
<button class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant" type="button">
<span class="material-symbols-outlined" data-icon="visibility">visibility</span>
</button>
</div>
<p class="text-xs text-on-surface-variant">Laissez vide pour conserver le mot de passe actuel.</p>
</div>
<div class="pt-6 flex flex-col md:flex-row items-center gap-4">
<button class="w-full md:w-auto bg-primary text-on-primary font-bold py-3 px-10 rounded-xl hover:bg-primary-container hover:text-on-primary-container transition-all-custom active:scale-95" type="submit">
                            Enregistrer les modifications
                        </button>
<button class="w-full md:w-auto border border-slate-300 text-on-surface font-bold py-3 px-10 rounded-xl hover:bg-surface-container-low transition-all-custom active:scale-95" onclick="toggleEditMode()" type="button">
                            Annuler
                        </button>
</div>
</form>
</div>
</section>
<!-- Activity Feed (Functional Minimalist Pattern) -->
<section class="mt-8">
<div class="flex items-center justify-between mb-4">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Dernières Activités</h3>
<span class="text-sm font-label-md text-primary cursor-pointer hover:underline">Voir tout</span>
</div>
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
<div class="divide-y divide-slate-100">
<div class="p-4 flex items-center gap-4 hover:bg-surface-container-low transition-colors">
<div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="check_circle">check_circle</span>
</div>
<div class="flex-1">
<p class="font-body-md font-semibold text-on-surface">Incident #4292 Résolu</p>
<p class="text-xs text-on-surface-variant">Poste de transformation Cotonou Centre</p>
</div>
<span class="text-xs font-label-md text-on-surface-variant">Il y a 2h</span>
</div>
<div class="p-4 flex items-center gap-4 hover:bg-surface-container-low transition-colors">
<div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="description">description</span>
</div>
<div class="flex-1">
<p class="font-body-md font-semibold text-on-surface">Rapport hebdomadaire soumis</p>
<p class="text-xs text-on-surface-variant">Secteur Nord-Ouest</p>
</div>
<span class="text-xs font-label-md text-on-surface-variant">Hier</span>
</div>
</div>
</div>
</section>
</main>
<script>
        function toggleEditMode() {
            const profileView = document.getElementById('profile-view');
            const editView = document.getElementById('edit-view');

            if (editView.classList.contains('hidden')) {
                // To Edit Mode
                profileView.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    profileView.classList.add('hidden');
                    editView.classList.remove('hidden');
                    // Force reflow
                    editView.offsetHeight;
                    editView.classList.remove('scale-95', 'opacity-0');
                    editView.classList.add('scale-100', 'opacity-100');
                }, 300);
            } else {
                // Back to Profile Mode
                editView.classList.remove('scale-100', 'opacity-100');
                editView.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    editView.classList.add('hidden');
                    profileView.classList.remove('hidden');
                    // Force reflow
                    profileView.offsetHeight;
                    profileView.classList.remove('scale-95', 'opacity-0');
                    profileView.classList.add('scale-100', 'opacity-100');
                }, 300);
            }
        }
    </script>
</body></html>