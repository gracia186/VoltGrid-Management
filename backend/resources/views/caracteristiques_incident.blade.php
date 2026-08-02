<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SBEE Alert - Caractéristiques de l'incident</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800;900&amp;family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "primary-container": "#e61820",
                "surface-variant": "#fedbd6",
                "on-primary-container": "#fffbff",
                "background": "#fff8f7",
                "surface-bright": "#fff8f7",
                "on-tertiary": "#ffffff",
                "on-tertiary-fixed": "#001e2f",
                "primary": "#bb0012",
                "on-surface-variant": "#5e3f3b",
                "error": "#ba1a1a",
                "on-tertiary-container": "#fcfcff",
                "on-secondary-container": "#586377",
                "on-primary-fixed-variant": "#93000b",
                "primary-fixed-dim": "#ffb4ab",
                "on-background": "#291715",
                "secondary-fixed-dim": "#bcc7de",
                "on-primary-fixed": "#410002",
                "on-error": "#ffffff",
                "secondary-fixed": "#d8e3fb",
                "on-tertiary-fixed-variant": "#004b6f",
                "surface": "#fff8f7",
                "on-secondary-fixed": "#111c2d",
                "surface-container": "#ffe9e6",
                "inverse-primary": "#ffb4ab",
                "surface-container-highest": "#fedbd6",
                "secondary-container": "#d5e0f8",
                "outline-variant": "#e8bcb7",
                "surface-tint": "#c00013",
                "tertiary-container": "#007cb3",
                "surface-container-lowest": "#ffffff",
                "error-container": "#ffdad6",
                "tertiary-fixed-dim": "#8bceff",
                "inverse-on-surface": "#ffedea",
                "surface-container-low": "#fff0ee",
                "on-secondary-fixed-variant": "#3c475a",
                "on-error-container": "#93000a",
                "tertiary-fixed": "#c9e6ff",
                "secondary": "#545f73",
                "surface-dim": "#f5d2ce",
                "on-surface": "#291715",
                "tertiary": "#00628e",
                "surface-container-high": "#ffe2de",
                "on-primary": "#ffffff",
                "outline": "#936e6a",
                "inverse-surface": "#402b29",
                "on-secondary": "#ffffff",
                "primary-fixed": "#ffdad6"
            },
            "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "2xl": "24px",
                "full": "9999px"
            },
            "spacing": {
                "md": "16px",
                "base": "4px",
                "xs": "4px",
                "gutter": "24px",
                "margin-mobile": "16px",
                "2xl": "48px",
                "sm": "8px",
                "margin-desktop": "40px",
                "xl": "32px",
                "lg": "24px"
            },
            "fontFamily": {
                "headline-md": ["Hanken Grotesk"],
                "body-sm": ["Inter"],
                "body-lg": ["Inter"],
                "headline-sm": ["Hanken Grotesk"],
                "label-md": ["JetBrains Mono"],
                "display-lg": ["Hanken Grotesk"],
                "body-md": ["Inter"],
                "headline-lg": ["Hanken Grotesk"],
                "headline-lg-mobile": ["Hanken Grotesk"]
            },
            "fontSize": {
                "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                "label-md": ["13px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            background-color: #f8fafc;
            color: #291715;
            -webkit-font-smoothing: antialiased;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
        }
        .btn-active:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-body-md text-body-md">
<!-- Header Section -->
<header class="bg-surface-container-lowest h-16 flex items-center px-lg lg:px-margin-desktop sticky top-0 z-50 border-b border-outline-variant/30 shadow-sm">
<div class="flex items-center justify-between w-full max-w-7xl mx-auto">
<div class="flex items-center gap-lg">
<div class="flex items-center gap-sm">
<span class="text-primary font-headline-md text-headline-sm font-black tracking-tighter">SBEE Alert</span>
</div>
<h1 class="hidden md:block font-headline-sm text-headline-sm text-on-surface/80 border-l border-outline-variant/50 pl-lg">
                    Caractéristiques de l'incident
                </h1>
</div>
<nav class="flex items-center gap-md">
<button class="flex items-center gap-xs px-md py-sm font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all btn-active">


<button class="flex items-center gap-xs px-md py-sm font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all btn-active">

</button>
</nav>
</div>
</header>
<!-- Main Content Area -->
<main class="flex-1 flex flex-col items-center py-2xl px-margin-mobile">
    @if(session('success'))
    <div class="fixed top-20 right-6 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg z-50">
        {{ session('success') }}
    </div>
@endif
<div class="w-full max-w-3xl">
<!-- Central Detail Card -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-[0_2px_4px_rgba(30,41,59,0.04)] overflow-hidden transition-all hover:shadow-[0_4px_12px_rgba(30,41,59,0.08)]">
<!-- Incident Image -->
<div class="w-full h-72 relative">
<img class="w-full h-full object-cover" data-alt="A high-fidelity photo of a damaged power transformer in an urban setting, featuring burnt electrical wiring and soot marks. The lighting is natural daylight, highlighting the technical failure. The composition is clean and professional, using a realistic aesthetic that fits the SBEE Alert technical portal's minimal and operational design system." src="{{ $incident->image ? asset('storage/'.$incident->image) : asset('images/default-incident.jpg') }}">
<div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
<div class="absolute bottom-lg left-lg">
<span class="bg-primary-container text-on-primary-container px-md py-1 rounded-full text-label-md font-label-md uppercase">Urgent</span>
</div>
</div>
<!-- Card Content -->
<div class="p-lg md:p-xl space-y-lg">
<!-- Title & Basic Info -->
<div class="space-y-sm">
<h2 class="font-headline-lg text-headline-lg text-on-surface">
    {{ $incident->titre }}
</h2>
<div class="flex flex-wrap gap-md items-center">
<div class="flex items-center gap-xs text-on-surface-variant">
<span class="material-symbols-outlined text-primary">category</span>
<span>
    {{ $incident->categorie->nom ?? 'Non définie' }}
</span>
</div>
<div class="flex items-center gap-xs text-on-surface-variant">
<span class="material-symbols-outlined text-primary">calendar_today</span>
<span>
    {{ $incident->created_at->format('d F Y, H:i') }}
</span>
</div>
</div>
</div>
<!-- Description -->
<div class="space-y-sm">
<h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Description de l'incident</h3>
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
    {{ $incident->description }}
</p>
</div>
<!-- Details Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-lg pt-md border-t border-outline-variant/30">
<!-- Location -->
<div class="space-y-xs">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Localisation</span>
<div class="flex items-start gap-sm">
<span class="material-symbols-outlined text-primary mt-1">location_on</span>
<div>
<p class="font-body-md text-body-md font-bold">
    {{ $incident->localisation }}
</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rue des Palmiers, Zone Industrielle</p>
</div>
</div>
</div>
<!-- Priority & Status -->
<div class="flex flex-col gap-lg">
<div class="space-y-xs">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Priorité</span>
<div class="flex items-center gap-sm bg-error-container/30 text-on-error-container px-md py-2 rounded-xl w-fit">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">priority_high</span>
<span class="font-body-md text-body-md font-bold">
    Critique
</span>
</div>
</div>
<div class="space-y-xs">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Statut Actuel</span>
<div class="flex items-center gap-sm bg-secondary-container/30 text-on-secondary-container px-md py-2 rounded-xl w-fit border border-outline-variant/20">
<span class="material-symbols-outlined text-[20px]">engineering</span>
<span class="font-body-md text-body-md font-bold">
    {{ $incident->statut }}
</span>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Footer Action Buttons -->
<div class="mt-xl flex flex-col sm:flex-row items-center justify-center gap-lg">
   <a href="{{ route('tableau-de-bord-agent-technique') }}"
   class="w-full sm:w-auto min-w-[160px] px-xl py-md border border-outline-variant text-on-surface-variant font-headline-sm text-headline-sm rounded-2xl hover:bg-surface-container-high transition-all btn-active text-center"> <button>Retour</button>
    
</a>

<form action="{{ route('incidents.resoudre', $incident->id_incident) }}" method="POST">

    @csrf
    @method('PATCH')

    <button type="submit"
        class="w-full sm:w-auto min-w-[240px] flex items-center justify-center gap-sm px-xl py-md bg-[#ed1f24] text-white font-headline-sm rounded-2xl shadow-lg">
        
        <span class="material-symbols-outlined">
            check_circle
        </span>

        Marquer comme résolu

    </button>

</form>
</div>
</div>
</main>
<script>
        function resolveIncident() {
            const btn = document.getElementById('resolve-btn');
            const originalContent = btn.innerHTML;
            
            // Interaction feedback
            btn.innerHTML = `<span class="material-symbols-outlined animate-spin">sync</span> Traitement...`;
            btn.classList.add('opacity-80', 'pointer-events-none');
            
            setTimeout(() => {
                btn.innerHTML = `<span class="material-symbols-outlined">done_all</span> Incident Résolu`;
                btn.classList.remove('bg-[#ed1f24]');
                btn.classList.add('bg-tertiary');
                
                // Optional toast notification simulation
                const notification = document.createElement('div');
                notification.className = 'fixed bottom-lg left-1/2 -translate-x-1/2 bg-on-surface text-white px-xl py-md rounded-full shadow-xl font-label-md animate-bounce';
                notification.innerText = 'L\'incident a été marqué comme résolu avec succès.';
                document.body.appendChild(notification);
                
                setTimeout(() => notification.remove(), 3000);
            }, 1500);
        }
    </script>
</body></html>