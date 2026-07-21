<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GridAlert - Gestion des agents</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9ff;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "on-primary-fixed-variant": "#3f465c",
                      "surface-variant": "#d3e4fe",
                      "inverse-on-surface": "#eaf1ff",
                      "surface-dim": "#cbdbf5",
                      "on-background": "#0b1c30",
                      "on-secondary-fixed-variant": "#004395",
                      "secondary-fixed": "#d8e2ff",
                      "on-tertiary-fixed": "#271901",
                      "on-tertiary": "#ffffff",
                      "on-primary-container": "#7c839b",
                      "tertiary": "#000000",
                      "on-secondary": "#ffffff",
                      "on-surface-variant": "#45464d",
                      "surface-container-low": "#eff4ff",
                      "surface-container-high": "#dce9ff",
                      "on-tertiary-fixed-variant": "#574425",
                      "on-primary": "#ffffff",
                      "error-container": "#ffdad6",
                      "surface-container": "#e5eeff",
                      "tertiary-container": "#271901",
                      "surface-bright": "#f8f9ff",
                      "inverse-surface": "#213145",
                      "tertiary-fixed-dim": "#dec29a",
                      "surface": "#f8f9ff",
                      "on-error": "#ffffff",
                      "on-primary-fixed": "#131b2e",
                      "secondary-container": "#2170e4",
                      "outline-variant": "#c6c6cd",
                      "secondary": "#0058be",
                      "on-surface": "#0b1c30",
                      "on-error-container": "#93000a",
                      "error": "#ba1a1a",
                      "surface-tint": "#565e74",
                      "primary": "#000000",
                      "primary-container": "#131b2e",
                      "on-secondary-container": "#fefcff",
                      "inverse-primary": "#bec6e0",
                      "background": "#f8f9ff",
                      "tertiary-fixed": "#fcdeb5",
                      "surface-container-lowest": "#ffffff",
                      "on-tertiary-container": "#98805d",
                      "primary-fixed": "#dae2fd",
                      "primary-fixed-dim": "#bec6e0",
                      "secondary-fixed-dim": "#adc6ff",
                      "on-secondary-fixed": "#001a42",
                      "outline": "#76777d",
                      "surface-container-highest": "#d3e4fe"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "xs": "4px",
                      "container-max": "1440px",
                      "2xl": "48px",
                      "lg": "24px",
                      "xl": "32px",
                      "sm": "8px",
                      "base": "4px",
                      "md": "16px",
                      "gutter": "24px"
              },
              "fontFamily": {
                      "body-sm": ["Inter"],
                      "body-md": ["Inter"],
                      "title-sm": ["Inter"],
                      "display-lg": ["Inter"],
                      "display-lg-mobile": ["Inter"],
                      "label-caps": ["Inter"],
                      "headline-md": ["Inter"]
              },
              "fontSize": {
                      "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "title-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
                      "display-lg": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "display-lg-mobile": ["28px", {"lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
              }
            },
          },
        }
      </script>

</head>
<body class="bg-background text-on-surface">
<!-- Sidebar Navigation Shell -->
<aside class="fixed left-0 top-0 h-full w-[280px] bg-surface-container-lowest border-r border-outline-variant shadow-sm flex flex-col py-lg z-50">
<!-- Brand Header -->
<div class="px-xl mb-2xl">
<div class="flex items-center gap-md">
<div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-white">
<span class="material-symbols-outlined">bolt</span>
</div>
<div>
<h1 class="text-headline-md font-headline-md text-on-surface leading-none">GridAlert</h1>
<p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mt-1">Electrical Management</p>
</div>
</div>
</div>
<!-- Navigation Links -->
<nav class="flex-grow space-y-1">
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container transition-colors duration-200" href="/tableau-de-bord">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Tableau de bord</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container transition-colors duration-200" href="/gestion-des-categories">
<span class="material-symbols-outlined" data-icon="category">category</span>
<span class="font-body-md text-body-md">Catégories</span>
</a>
<!-- Active State: Agents -->
<a class="flex items-center gap-md px-md py-sm text-secondary font-bold border-l-4 border-secondary bg-surface-container-low" href="/gestion-des agents">
<span class="material-symbols-outlined" data-icon="engineering">engineering</span>
<span class="font-body-md text-body-md">Agents</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container transition-colors duration-200" href="/gestion-des-utilisateurs">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-body-md text-body-md">Utilisateurs</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container transition-colors duration-200" href="/profil-administrateur">
<span class="material-symbols-outlined" data-icon="person">person</span>
<span class="font-body-md text-body-md">Profil</span>
</a>
</nav>
<!-- Footer Actions -->
<div class="pt-lg border-t border-outline-variant">
<a class="flex items-center gap-md px-md py-sm text-error hover:bg-error-container/20 transition-colors duration-200" href="#">

    
<form action="{{ route('deconnexion') }}" method="POST">
@csrf
  <button 
      type="submit"
      class="w-full flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
  >
      <span class="material-symbols-outlined">logout</span>
      <span>Déconnexion</span>
  </button>
</a>
</form>
</a>
</div>
</aside>
<!-- Top Navigation Bar -->
<header class="fixed top-0 right-0 w-[calc(100%-280px)] h-16 bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center px-gutter z-40 shadow-sm">
<div class="flex items-center bg-surface-container-low rounded-full px-md py-xs w-96 border border-outline-variant/30">
<span class="material-symbols-outlined text-outline">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-sm font-body-sm w-full placeholder:text-outline" placeholder="Rechercher un agent..." type="text"/>

</div>
<div class="flex items-center gap-md">
<button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined">settings</span>
</button>
<div class="flex items-center gap-sm ml-sm">
<img class="w-8 h-8 rounded-full border border-secondary/20 object-cover" data-alt="Close-up portrait of a professional African American electrical engineer wearing a blue button-down shirt and a calm confident expression. The background is a clean bright office setting with soft natural light, following a modern professional SaaS aesthetic with cool blue and white tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGwkRek38ZpbybMJs85E-6YMlt38JDVTHbCrObaeRDpMiFIC_NqluuQCQ9L1HWP1UNE-pcKFd-it1aG5_P9PLTTR4qnypo6uj7mZciPMDpUSsv5yHVrr_3nQH7r2onSY5JDTRG5eT9XRr5Tx2k4vZlbfrAIETlIKXglgnJIMbm6Q6DfIbMu2Nqq01EXR1_PVV-hSJ9O7pMg1Nzx_2YDkESjJ_pcYK33punGNkjebEqsgLV8qFhnSzNnSo5ZXWkzfxMtz75joY6YJ0"/>
<div class="hidden lg:block">
<p class="text-label-caps font-label-caps text-on-surface leading-none">Admin GridAlert</p>
<p class="text-[10px] text-on-surface-variant">Super Administrateur</p>
</div>
</div>
</div>
</header>
<!-- Main Content Area -->
<main class="ml-[280px] pt-16 min-h-screen">
    @if(session('success'))
<div id="success-message" 
     class="fixed top-20 left-1/2 -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    {{ session('success') }}
</div>

<script>
    setTimeout(() => {
        document.getElementById('success-message').style.display = 'none';
    }, 3000);
</script>
@endif
    
<div class="p-xl max-w-container-max mx-auto">
<!-- Page Header -->
<div class="flex justify-between items-end mb-xl">
<div>
<nav class="flex items-center gap-xs text-on-surface-variant text-label-caps mb-xs">
<span>Dashboard</span>
<span class="material-symbols-outlined text-[12px]">chevron_right</span>
<span class="text-secondary">Gestion des agents</span>
</nav>
<h2 class="font-display-lg text-display-lg text-on-surface">Gestion des agents</h2>
</div>
<a href="/ajouter-agent"><button class="flex items-center gap-sm bg-secondary text-on-secondary px-lg py-md rounded-lg font-title-sm text-title-sm hover:bg-secondary/90 active:scale-[0.98] transition-all shadow-md">
<span class="material-symbols-outlined">add</span> <span> Ajouter un agent</span>
                     
                </button></a>

</div>
<!-- Content Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full border-collapse">
<tbody class="divide-y divide-outline-variant/30">

@foreach($agents as $agent)

<tr class="hover:bg-surface-container-low transition-colors group">

    <td class="px-lg py-md text-body-sm text-on-surface-variant">
        #AG-{{ $agent->id_utilisateur }}
    </td>

    <td class="px-lg py-md text-body-md text-on-surface font-semibold">
        {{ $agent->nom }}
    </td>

    <td class="px-lg py-md text-body-md text-on-surface">
        {{ $agent->prenom }}
    </td>

    <td class="px-lg py-md text-body-sm text-on-surface-variant">
        {{ $agent->email }}
    </td>


    <td class="px-lg py-md text-right">

        <div class="flex justify-end gap-xs">

            <!-- Modifier l'utilisateur agent -->
            <a href="{{ route('agents.edit', $agent->id_utilisateur) }}"
            class="p-xs text-on-surface-variant hover:text-secondary hover:bg-secondary/10 rounded transition-all">

                <span class="material-symbols-outlined">
                    edit
                </span>

            </a>


            <!-- Supprimer l'utilisateur agent -->
            <form action="{{ route('agents.destroy', $agent->id_utilisateur) }}"
            method="POST">

                @csrf
                @method('DELETE')

                <button type="submit"
                onclick="return confirm('Voulez-vous supprimer cet agent ?')"
                class="p-xs text-on-surface-variant hover:text-error hover:bg-error/10 rounded transition-all">

                    <span class="material-symbols-outlined">
                        delete
                    </span>

                </button>

            </form>

        </div>

    </td>

</tr>

@endforeach

</tbody>
</main>
<!-- JavaScript for micro-interactions -->
<script>
        // Simple hover effect log for buttons
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mousedown', () => {
                btn.style.transform = 'scale(0.96)';
            });
            btn.addEventListener('mouseup', () => {
                btn.style.transform = 'scale(1)';
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'scale(1)';
            });
        });
    </script>
</body></html>