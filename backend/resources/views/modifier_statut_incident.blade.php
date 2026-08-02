<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GridAlert - Modifier le statut de l'incident</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "gutter": "24px",
                    "base": "8px",
                    "margin-mobile": "16px",
                    "sm": "12px",
                    "xl": "32px",
                    "xs": "4px",
                    "container-max": "1280px",
                    "md": "16px",
                    "lg": "24px"
            },
            "fontFamily": {
                    "headline-sm": ["Poppins"],
                    "body-sm": ["Poppins"],
                    "body-lg": ["Poppins"],
                    "headline-md": ["Poppins"],
                    "label-md": ["JetBrains Mono"],
                    "label-sm": ["JetBrains Mono"],
                    "body-md": ["Poppins"],
                    "headline-lg-mobile": ["Poppins"],
                    "headline-lg": ["Poppins"],
                    "display-lg": ["Poppins"]
            },
            "fontSize": {
                    "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "label-md": ["13px", {"lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500"}],
                    "label-sm": ["11px", {"lineHeight": "14px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .status-badge {
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background text-on-surface font-body-md min-h-screen pb-24">
<!-- TopAppBar -->
<header class="fixed top-0 w-full bg-surface z-50 border-b border-outline-variant flex items-center justify-between px-margin-mobile h-16">
<div class="flex items-center gap-4">
<a href="{{ url('/tableau-de-bord') }}"
   class="active:scale-95 transition-transform p-2 -ml-2 rounded-full hover:bg-surface-container-highest">

    <span class="material-symbols-outlined text-primary">
        arrow_back
    </span>

</a>
<h1 class="font-headline-sm text-headline-sm text-on-surface truncate">Modifier le statut de l'incident</h1>
</div>
<button class="active:scale-95 transition-transform p-2 -mr-2 rounded-full hover:bg-surface-container-highest">
<span class="material-symbols-outlined text-primary">more_vert</span>
</button>
</header>
<main class="pt-24 px-margin-mobile max-w-lg mx-auto">
<!-- Central Incident Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] overflow-hidden">
<!-- Card Header Area -->
<div class="p-lg border-b border-outline-variant bg-surface-container-low flex justify-between items-start">
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-1">ID INCIDENT</p>
<p class="font-label-md text-label-md text-primary font-semibold">{{ $incident->id_incident }}</p>
</div>
<div class="bg-orange-50 text-orange-700 px-3 py-1 rounded-full border border-orange-200">
<span class="status-badge">{{ $incident->statut}}</span>
</div>
</div>
<!-- Card Content: Read-only Fields -->
<div class="p-lg space-y-6">
<div class="grid grid-cols-2 gap-y-6">
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-1">CLIENT</p>
<p class="font-body-md text-body-md text-on-surface font-medium">{{ $incident->utilisateur->nom ?? 'Inconnu'}}  {{ $incident->utilisateur->prenom ?? 'Inconnu'}}</p>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-1">CATEGORIE</p>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">router</span>
<p class="font-body-md text-body-md text-on-surface font-medium">{{ $incident->categorie->libelle_categorie}}</p>
</div>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-1">DATE DE CRÉATION</p>
<p class="font-body-md text-body-md text-on-surface font-medium">{{ $incident->created_at->format('d/m/Y') }}</p>
</div>
</div>
<!-- Input Field: Dropdown -->
<form action="{{ route('incidents.update', $incident->id_incident) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="pt-2">
    <label class="block font-label-md text-label-md text-on-surface mb-2" for="new_status">Nouveau statut</label>
    <div class="relative">
    <select class="w-full h-14 bg-white border border-outline rounded-lg px-4 font-body-md appearance-none focus:ring-2 focus:ring-primary focus:border-primary-container outline-none transition-all" id="new_status" name="statut">
    <option selected="" value="En attente">En attente</option>
    <option value="En cours">En cours</option>
    <option value="Résolu">Résolu</option>
    </select>
    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-outline">
    <span class="material-symbols-outlined">expand_more</span>
    </div>
    </div>
    </div>
    </div>
    <!-- Action Buttons Area -->
    <div class="px-lg pb-lg flex justify-end gap-3">
    <button class="h-10 px-6 font-body-md text-primary border border-outline rounded-lg hover:bg-surface-container-highest active:scale-95 transition-all">
                        Annuler
                    </button>
    <button class="h-10 px-6 font-body-md bg-primary text-white rounded-lg shadow-sm hover:bg-primary-container active:scale-95 transition-all" type="submit">
                        Enregistrer
                    </button>
    </div>
    </form>
</div>
<!-- Atmospheric Background Element -->
<div class="mt-12 opacity-40">
<div class="flex flex-col items-center justify-center text-outline-variant">
<span class="material-symbols-outlined text-6xl mb-2">shield_with_heart</span>
<p class="font-label-sm text-label-sm">GridAlert Incident Management Ecosystem</p>
</div>
</div>
</main>
<!-- BottomNavBar -->
<nav class="fixed bottom-0 w-full z-50 flex justify-around items-center py-3 px-2 bg-surface-container shadow-sm">
<a class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-5 py-1 transition-all" href="#">
<span class="material-symbols-outlined">emergency_share</span>
<span class="font-label-sm text-label-sm">Incidents</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant px-5 py-1 hover:text-primary transition-all" href="#">
<span class="material-symbols-outlined">groups</span>
<span class="font-label-sm text-label-sm">Équipes</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant px-5 py-1 hover:text-primary transition-all" href="#">
<span class="material-symbols-outlined">notifications_active</span>
<span class="font-label-sm text-label-sm">Alertes</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant px-5 py-1 hover:text-primary transition-all" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-label-sm text-label-sm">Paramètres</span>
</a>
</nav>
<script>
        // Simple Interaction logic for demo
        document.querySelector('select').addEventListener('change', function(e) {
            console.log('New status selected:', e.target.value);
        });

        const saveBtn = document.querySelectorAll('button')[2];
        saveBtn.addEventListener('click', () => {
            saveBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-sm">refresh</span> Enregistrement...';
            setTimeout(() => {
                saveBtn.innerHTML = 'Enregistrer';
                alert('Statut mis à jour avec succès.');
            }, 1000);
        });
    </script>
</body></html>