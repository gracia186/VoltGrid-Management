<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SBEE Alert - Affectation Agent</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=JetBrains+Mono:wght@500&amp;family=Manrope:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "sbee-red": "#ed1f24",
                        "surface-container-lowest": "#ffffff",
                        "surface-dim": "#d9dadb",
                        "error-container": "#ffdad6",
                        "on-surface-variant": "#434654",
                        "background": "#f8f9fa",
                        "surface-bright": "#f8f9fa",
                        "on-tertiary-fixed-variant": "#394761",
                        "on-tertiary-container": "#c5d3f4",
                        "primary-fixed": "#dae2ff",
                        "surface-container-low": "#f3f4f5",
                        "secondary-container": "#00d2fd",
                        "on-secondary-container": "#005669",
                        "on-primary-fixed-variant": "#0040a2",
                        "tertiary-container": "#4d5b77",
                        "primary": "#003d9b",
                        "on-secondary-fixed-variant": "#004e5f",
                        "surface-container": "#edeeef",
                        "surface-variant": "#e1e3e4",
                        "on-primary": "#ffffff",
                        "primary-fixed-dim": "#b2c5ff",
                        "surface-container-highest": "#e1e3e4",
                        "secondary": "#00677e",
                        "secondary-fixed": "#b4ebff",
                        "error": "#ba1a1a",
                        "on-background": "#191c1d",
                        "tertiary": "#36445e",
                        "on-primary-container": "#c4d2ff",
                        "tertiary-fixed": "#d7e2ff",
                        "outline-variant": "#c3c6d6",
                        "on-surface": "#191c1d",
                        "on-secondary": "#ffffff",
                        "on-error": "#ffffff",
                        "tertiary-fixed-dim": "#b9c7e7",
                        "on-tertiary-fixed": "#0c1b34",
                        "on-primary-fixed": "#001848",
                        "primary-container": "#0052cc",
                        "inverse-surface": "#2e3132",
                        "secondary-fixed-dim": "#3cd7ff",
                        "surface-tint": "#0c56d0",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#e7e8e9",
                        "on-tertiary": "#ffffff",
                        "outline": "#737685",
                        "inverse-on-surface": "#f0f1f2",
                        "inverse-primary": "#b2c5ff",
                        "surface": "#f8f9fa",
                        "on-secondary-fixed": "#001f27"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "16px",
                        "container-padding": "48px",
                        "stack-lg": "40px",
                        "base": "8px",
                        "stack-sm": "4px",
                        "stack-md": "16px"
                    },
                    "fontFamily": {
                        "title-lg": ["Manrope"],
                        "headline-lg-mobile": ["Manrope"],
                        "body-lg": ["Inter"],
                        "display-lg": ["Manrope"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Manrope"],
                        "label-md": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "title-lg": ["22px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "display-lg": ["57px", { "lineHeight": "64px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-lg": ["40px", { "lineHeight": "48px", "fontWeight": "800" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.5px", "fontWeight": "500" }]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .soft-elevation {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.04);
        }
        .agent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }
    </style>
</head>
<body class="font-body-md text-on-surface">
<!-- TopAppBar -->
<header class="w-full top-0 sticky z-50 bg-surface/90 backdrop-blur-md flex justify-between items-center px-container-padding h-20 border-b border-outline-variant/30">
<div class="flex items-center gap-4">
<h1 class="font-title-lg text-title-lg font-extrabold text-[#ed1f24] tracking-tight">SBEE Alert</h1>
</div>
<div class="flex items-center">
<button class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-surface-container-high transition-colors active:scale-95 duration-200">
<span class="material-symbols-outlined text-on-surface-variant">more_vert</span>
</button>
</div>
</header>
<main class="px-container-padding py-stack-lg max-w-7xl mx-auto">
<!-- Title & Info Section -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
<section class="flex-1">
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-2">Affecter un agent à l'incident</h2>
<p class="text-on-surface-variant text-lg">Sélectionnez le technicien approprié pour intervenir sur cette panne.</p>
</section>
<!-- Incident Card -->


</article>
</div>
<!-- Section Header -->
<div class="mb-stack-md flex items-center gap-4">
<h4 class="font-title-lg text-title-lg text-on-surface">Titre de l'incident</h4>
<div class="h-[1px] bg-outline-variant flex-1"></div>
</div>
<!-- Agent List (Grid Layout) -->
<div class="agent-grid pb-24">
<!-- Agent Item -->
<!-- Incident -->
<article class="bg-surface-container-lowest p-6 rounded-xl soft-elevation border-l-[6px] border-primary flex-1 max-w-xl">
    <span class="text-label-md text-primary font-bold uppercase tracking-widest mb-2 block">
        Incident Actif
    </span>

    <h3 class="font-title-lg text-title-lg text-on-surface leading-tight">
        {{ $incident->titre }}
    </h3>
</article>

</div>

<!-- Section Header -->
<div class="mb-stack-md flex items-center gap-4">
    <h4 class="font-title-lg text-title-lg text-on-surface">
        Agents disponibles
    </h4>
    <div class="h-[1px] bg-outline-variant flex-1"></div>
</div>

<!-- Agent List -->
<div class="agent-grid pb-24">

    @foreach($agents as $agent)

    <div class="bg-surface-container-lowest p-6 rounded-xl soft-elevation flex flex-col items-center text-center transition-all hover:-translate-y-1 hover:shadow-md border border-transparent hover:border-outline-variant/30">

        <div class="w-20 h-20 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline-variant overflow-hidden mb-4">
            <span class="material-symbols-outlined text-outline text-5xl">
                account_circle
            </span>
        </div>

        <div class="mb-6">
            <p class="font-title-lg text-[18px] text-on-surface font-bold">
                {{ $agent->prenom }} {{ $agent->nom }}
            </p>

            <p class="text-on-surface-variant text-sm">
                Agent technique
            </p>
        </div>

        <form action="{{ route('incidents.affecter.agent.store', $incident->id_incident) }}" method="POST">

            @csrf

            <input
                type="hidden"
                name="id_agent"
                value="{{ $agent->id_utilisateur }}">

            <button
                type="submit"
                onclick="return confirm('Voulez-vous vraiment affecter cet agent à cet incident ?')"
                class="w-full bg-[#ed1f24] text-white rounded-lg px-6 py-3 font-body-md font-bold hover:bg-[#c4191d] transition-all active:scale-95 shadow-sm">

                Affecter l'agent

            </button>

        </form>

    </div>

    @endforeach

</div>
</div>
</main>
<script>
        // Micro-interactions for buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.innerText.includes("Affecter l'agent")) {
                    const originalText = this.innerText;
                    this.innerText = 'Affectation...';
                    this.classList.replace('bg-[#ed1f24]', 'bg-secondary');
                    setTimeout(() => {
                        this.innerText = originalText;
                        this.classList.replace('bg-secondary', 'bg-[#ed1f24]');
                    }, 1500);
                }
            });
        });
    </script>
</body></html>