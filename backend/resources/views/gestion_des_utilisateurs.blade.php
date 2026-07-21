<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GridAlert - Gestion des utilisateurs</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-secondary-fixed": "#001a42",
                    "surface-bright": "#f8f9ff",
                    "outline": "#76777d",
                    "surface-tint": "#565e74",
                    "on-secondary-container": "#fefcff",
                    "surface-container-lowest": "#ffffff",
                    "secondary-container": "#2170e4",
                    "on-primary": "#ffffff",
                    "on-tertiary-fixed-variant": "#574425",
                    "background": "#f8f9ff",
                    "on-tertiary-container": "#98805d",
                    "error-container": "#ffdad6",
                    "primary-fixed": "#dae2fd",
                    "secondary-fixed": "#d8e2ff",
                    "secondary": "#0058be",
                    "on-primary-fixed-variant": "#3f465c",
                    "on-error": "#ffffff",
                    "tertiary-container": "#271901",
                    "secondary-fixed-dim": "#adc6ff",
                    "on-surface": "#0b1c30",
                    "primary-container": "#131b2e",
                    "primary": "#000000",
                    "surface": "#f8f9ff",
                    "inverse-surface": "#213145",
                    "tertiary-fixed": "#fcdeb5",
                    "surface-container-low": "#eff4ff",
                    "on-secondary": "#ffffff",
                    "inverse-primary": "#bec6e0",
                    "error": "#ba1a1a",
                    "surface-variant": "#d3e4fe",
                    "surface-dim": "#cbdbf5",
                    "on-tertiary-fixed": "#271901",
                    "on-background": "#0b1c30",
                    "outline-variant": "#c6c6cd",
                    "on-error-container": "#93000a",
                    "tertiary-fixed-dim": "#dec29a",
                    "on-secondary-fixed-variant": "#004395",
                    "on-primary-container": "#7c839b",
                    "inverse-on-surface": "#eaf1ff",
                    "surface-container-high": "#dce9ff",
                    "surface-container": "#e5eeff",
                    "on-surface-variant": "#45464d",
                    "surface-container-highest": "#d3e4fe",
                    "tertiary": "#000000",
                    "on-primary-fixed": "#131b2e",
                    "on-tertiary": "#ffffff",
                    "primary-fixed-dim": "#bec6e0"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "2xl": "48px",
                    "lg": "24px",
                    "gutter": "24px",
                    "md": "16px",
                    "xl": "32px",
                    "container-max": "1440px",
                    "sm": "8px",
                    "xs": "4px",
                    "base": "4px"
            },
            "fontFamily": {
                    "display-lg": ["Inter"],
                    "body-sm": ["Inter"],
                    "title-sm": ["Inter"],
                    "label-caps": ["Inter"],
                    "headline-md": ["Inter"],
                    "display-lg-mobile": ["Inter"],
                    "body-md": ["Inter"]
            },
            "fontSize": {
                    "display-lg": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "title-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "display-lg-mobile": ["28px", {"lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body {
            background-color: #f8fafe; /* Level 0 Background */
        }
    </style>
</head>
<body class="font-body-md text-on-surface">
<!-- SideNavBar Anchor -->
<aside class="fixed left-0 top-0 h-full w-[280px] bg-surface-container-lowest dark:bg-primary-container border-r border-outline-variant dark:border-outline shadow-sm flex flex-col py-lg z-50">
<div class="px-lg mb-xl">
<div class="flex items-center gap-md">
<div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-white shadow-md">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h1 class="text-headline-md font-headline-md text-on-surface dark:text-on-primary-container leading-none">GridAlert</h1>
<p class="text-[10px] font-label-caps text-on-surface-variant uppercase tracking-widest mt-1">Electrical Management</p>
</div>
</div>
</div>
<nav class="flex-1 flex flex-col gap-xs px-sm">
<!-- Tableau de bord -->
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant dark:text-on-primary-container hover:bg-surface-container dark:hover:bg-inverse-surface rounded-lg transition-colors duration-200" href="/tableau-de-bord">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md">Tableau de bord</span>
</a>
<!-- Catégories -->
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant dark:text-on-primary-container hover:bg-surface-container dark:hover:bg-inverse-surface rounded-lg transition-colors duration-200" href="/gestion-des-categories">
<span class="material-symbols-outlined">category</span>
<span class="font-body-md">Catégories</span>
</a>
<!-- Agents -->
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant dark:text-on-primary-container hover:bg-surface-container dark:hover:bg-inverse-surface rounded-lg transition-colors duration-200" href="/gestion-des-agents">
<span class="material-symbols-outlined">engineering</span>
<span class="font-body-md">Agents</span>
</a>
<!-- Utilisateurs (ACTIVE) -->
<a class="flex items-center gap-md px-md py-sm text-secondary dark:text-secondary-fixed-dim font-bold border-l-4 border-secondary bg-surface-container-low dark:bg-surface-variant transition-colors duration-200" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">group</span>
<span class="font-body-md">Utilisateurs</span>
</a>
<!-- Profil -->
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant dark:text-on-primary-container hover:bg-surface-container dark:hover:bg-inverse-surface rounded-lg transition-colors duration-200" href="/profil-administrateur">
<span class="material-symbols-outlined">person</span>
<span class="font-body-md">Profil</span>
</a>
</nav>
<div class="mt-auto px-sm pt-lg border-t border-outline-variant">
<a class="flex items-center gap-md px-md py-sm text-error hover:bg-error-container/20 rounded-lg transition-colors duration-200" href="#">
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
<!-- TopNavBar Placeholder (for consistent spacing) -->
<header class="fixed top-0 right-0 w-[calc(100%-280px)] h-16 bg-surface-container-lowest dark:bg-primary-container border-b border-outline-variant dark:border-outline shadow-sm flex justify-between items-center px-gutter z-40">
<div class="flex items-center gap-md">
<span class="material-symbols-outlined text-outline">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md w-64" disabled="" placeholder="Rechercher..." type="text"/>
</div>
<div class="flex items-center gap-lg">
<button class="text-on-surface-variant hover:text-secondary transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-0 right-0 w-2 h-2 bg-error rounded-full border-2 border-surface-container-lowest"></span>
</button>
<button class="text-on-surface-variant hover:text-secondary transition-colors">
<span class="material-symbols-outlined">settings</span>
</button>
<div class="flex items-center gap-sm ml-sm">
<div class="text-right">
<p class="text-body-sm font-bold leading-none">Admin Grid</p>
<p class="text-[10px] text-outline">Super Administrateur</p>
</div>
<img class="w-10 h-10 rounded-full border border-outline-variant" data-alt="Professional headshot of a mature technology administrator in a bright office setting, soft natural lighting, high-end corporate portrait style. The image uses a clean white background with subtle blue lens flare to match the GridAlert brand aesthetic. Sharp focus on eyes, wearing professional business attire." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQ2TFGRS8d_uPfxbXAQFf4PbEFJwr_jP2pFESYqXsfrhoDzs0BwiumILkblEZk-y4UUrgJk46HZevByAiE6kVLOQA7B__meu3ESIn_CmW6x1MahyhhscqTHR0E6Acmktg9xW4mUuucq2TjlZi5DA6-mB07ad7Puo0ecV-_n9d0pLoMD4RdPva2RGdmXTNEEkyhPgNe8Qr2bwS1bUbC3U_leoY9rTCvtqRAKvkOJJw8t-SxiGn5Q00JiaknJuOUByLjqXZEMww-yHQ"/>
</div>
</div>
</header>
<!-- Main Content Area -->
<main class="ml-[280px] pt-16 min-h-screen bg-surface">
<div class="px-gutter py-xl max-w-container-max mx-auto">
<!-- Header Section -->
<div class="flex justify-between items-center mb-xl">
<div>
<h2 class="font-display-lg text-display-lg text-on-surface">Gestion des utilisateurs</h2>
<p class="text-body-md text-on-surface-variant mt-sm">Administrez les accès et rôles de vos collaborateurs sur la plateforme.</p>
</div>

</div>
<!-- Table Container -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider">ID</th>
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider">Nom</th>
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider">Prénom</th>
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider">Email</th>
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider">Rôle</th>
<th class="px-lg py-md text-label-caps text-on-surface-variant uppercase tracking-wider text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">

@foreach($utilisateurs as $utilisateur)

<tr class="hover:bg-surface-bright transition-colors">

<td class="px-lg py-md text-body-sm font-bold text-outline">
    #USR-{{ $utilisateur->id_utilisateur }}
</td>

<td class="px-lg py-md text-body-md font-bold">
    {{ $utilisateur->nom }}
</td>

<td class="px-lg py-md text-body-md">
    {{ $utilisateur->prenom }}
</td>

<td class="px-lg py-md text-body-sm text-on-surface-variant">
    {{ $utilisateur->email }}
</td>


<td class="px-lg py-md">

@if($utilisateur->role == 'admin')

<span class="bg-secondary-container/10 text-secondary px-sm py-xs rounded text-[11px] font-bold uppercase tracking-tight">
    Administrateur
</span>

@elseif($utilisateur->role == 'agent')

<span class="bg-surface-variant text-on-surface-variant px-sm py-xs rounded text-[11px] font-bold uppercase tracking-tight">
    Agent Terrain
</span>

@else

<span class="bg-surface-container text-on-surface-variant px-sm py-xs rounded text-[11px] font-bold uppercase tracking-tight">
    Client
</span>

@endif

</td>


<td class="px-lg py-md text-right">

<div class="flex justify-end gap-md">


<!-- Suppression uniquement -->

<form action="{{ route('utilisateurs.destroy', $utilisateur->id_utilisateur) }}" method="POST">

@csrf
@method('DELETE')

<button 
type="submit"
onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"
class="p-base hover:bg-error-container/20 rounded-md text-on-surface-variant hover:text-error transition-colors"
title="Supprimer">

<span class="material-symbols-outlined text-[20px]">
delete
</span>

</button>

</form>


</div>

</td>

</tr>


@endforeach

</tbody>
</table>
<!-- Pagination Footer -->
<div class="px-lg py-md bg-surface-container-low flex justify-between items-center border-t border-outline-variant">

<p class="text-body-sm text-outline">
    Affichage de {{ $utilisateurs->firstItem() }} à {{ $utilisateurs->lastItem() }} 
    sur {{ $utilisateurs->total() }} utilisateurs
</p>


<div class="flex items-center gap-sm">


{{-- Bouton précédent --}}
@if($utilisateurs->onFirstPage())

<button 
class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant opacity-50"
disabled>

<span class="material-symbols-outlined text-[18px]">
chevron_left
</span>

</button>

@else

<a href="{{ $utilisateurs->previousPageUrl() }}"
class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container">

<span class="material-symbols-outlined text-[18px]">
chevron_left
</span>

</a>

@endif



{{-- Numéros des pages --}}
@foreach($utilisateurs->getUrlRange(1, $utilisateurs->lastPage()) as $page => $url)

@if($page == $utilisateurs->currentPage())

<button class="w-8 h-8 flex items-center justify-center rounded border border-secondary bg-secondary text-on-secondary font-bold text-body-sm">
    {{ $page }}
</button>

@else

<a href="{{ $url }}"
class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container text-body-sm">
    {{ $page }}
</a>

@endif

@endforeach



{{-- Bouton suivant --}}
@if($utilisateurs->hasMorePages())

<a href="{{ $utilisateurs->nextPageUrl() }}"
class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container">

<span class="material-symbols-outlined text-[18px]">
chevron_right
</span>

</a>

@else

<button 
class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant opacity-50"
disabled>

<span class="material-symbols-outlined text-[18px]">
chevron_right
</span>

</button>

@endif


</div>
</div>
</div>
</div>
</div>
</main>
<script>
        // Simple UI Micro-interactions
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('click', () => {
                // In a real app, this might navigate to user details
            });
        });

        // Tooltip emulation logic
        document.querySelectorAll('button[title]').forEach(btn => {
            btn.addEventListener('mouseenter', (e) => {
                // Logic to show custom styled tooltips could go here
            });
        });
    </script>
</body></html>