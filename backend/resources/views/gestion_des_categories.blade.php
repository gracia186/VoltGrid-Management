<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>VoltManage Admin - Gestion des catégories</title>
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
                    "surface-container-high": "#dce9ff",
                    "on-tertiary-container": "#98805d",
                    "on-tertiary-fixed": "#271901",
                    "surface-container-low": "#eff4ff",
                    "secondary-fixed-dim": "#adc6ff",
                    "secondary-fixed": "#d8e2ff",
                    "tertiary-container": "#271901",
                    "surface-dim": "#cbdbf5",
                    "on-surface-variant": "#45464d",
                    "surface-container": "#e5eeff",
                    "on-secondary-fixed-variant": "#004395",
                    "surface-container-lowest": "#ffffff",
                    "tertiary": "#000000",
                    "secondary-container": "#2170e4",
                    "background": "#f8f9ff",
                    "surface-bright": "#f8f9ff",
                    "surface-variant": "#d3e4fe",
                    "on-secondary": "#ffffff",
                    "on-error-container": "#93000a",
                    "error-container": "#ffdad6",
                    "primary-fixed-dim": "#bec6e0",
                    "primary-fixed": "#dae2fd",
                    "tertiary-fixed": "#fcdeb5",
                    "surface-container-highest": "#d3e4fe",
                    "inverse-primary": "#bec6e0",
                    "secondary": "#0058be",
                    "on-primary": "#ffffff",
                    "on-primary-fixed": "#131b2e",
                    "on-tertiary": "#ffffff",
                    "inverse-on-surface": "#eaf1ff",
                    "error": "#ba1a1a",
                    "outline-variant": "#c6c6cd",
                    "on-secondary-container": "#fefcff",
                    "on-background": "#0b1c30",
                    "on-secondary-fixed": "#001a42",
                    "on-primary-container": "#7c839b",
                    "inverse-surface": "#213145",
                    "primary": "#000000",
                    "surface-tint": "#565e74",
                    "on-surface": "#0b1c30",
                    "tertiary-fixed-dim": "#dec29a",
                    "on-error": "#ffffff",
                    "surface": "#f8f9ff",
                    "outline": "#76777d",
                    "on-tertiary-fixed-variant": "#574425",
                    "on-primary-fixed-variant": "#3f465c"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "2xl": "48px",
                    "gutter": "24px",
                    "sm": "8px",
                    "lg": "24px",
                    "base": "4px",
                    "container-max": "1440px",
                    "md": "16px",
                    "xl": "32px",
                    "xs": "4px"
            },
            "fontFamily": {
                    "display-lg": ["Inter"],
                    "body-sm": ["Inter"],
                    "headline-md": ["Inter"],
                    "label-caps": ["Inter"],
                    "body-md": ["Inter"],
                    "title-sm": ["Inter"]
            },
            "fontSize": {
                    "display-lg": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "title-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        body {
            background-color: #f8f9ff;
            color: #0b1c30;
        }
        .sidebar-active-accent {
            position: relative;
        }
        .sidebar-active-accent::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: #0058be;
        }
    </style>
    @if(session('success'))
<div id="success-message" class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    {{ session('success') }}
</div>

<script>
    setTimeout(function() {
        document.getElementById('success-message').remove();
    }, 3000);
</script>
@endif
</head>
<body class="font-body-md text-body-md flex min-h-screen">


<!-- Fixed Side Navigation Shell -->
<aside class="fixed left-0 top-0 h-screen w-[280px] z-40 bg-surface-container-lowest border-r border-outline-variant shadow-sm flex flex-col py-lg px-md h-full">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md text-primary font-bold">GridAlert</h1>
<p class="font-label-caps text-label-caps text-on-surface-variant">Electrical Systems</p>
</div>
<nav class="flex-1 space-y-1">
<!-- Tableau de bord -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/tableau-de-bord">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-caps text-label-caps">Tableau de bord</span>
</a>
<!-- Catégories (ACTIVE) -->
<a class="flex items-center gap-md px-md py-sm rounded-lg bg-secondary-fixed text-on-secondary-fixed-variant font-bold sidebar-active-accent transition-all cursor-pointer" href="">
<span class="material-symbols-outlined" data-icon="category">category</span>
<span class="font-label-caps text-label-caps">Catégories</span>
</a>
<!-- Agents -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/gestion-des-agents">
<span class="material-symbols-outlined" data-icon="engineering">engineering</span>
<span class="font-label-caps text-label-caps">Agents</span>
</a>
<!-- Utilisateurs -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/gestion-des-utilisateurs">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-label-caps text-label-caps">Utilisateurs</span>
</a>
<!-- Profil -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/profil-administrateur">
<span class="material-symbols-outlined" data-icon="person">person</span>
<span class="font-label-caps text-label-caps">Profil</span>
</a>
</nav>
<div class="mt-auto border-t border-outline-variant pt-md">
<!-- Déconnexion -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="#">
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
<!-- Main Content Canvas -->
<main class="ml-[280px] flex-1 flex flex-col min-w-0">
<!-- Header Section -->
<header class="w-full h-16 sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant shadow-sm flex items-center justify-between px-xl">
<h2 class="font-headline-md text-headline-md font-bold text-primary">Gestion des catégories</h2>
<a href="/ajouter-categorie"> <button class="bg-secondary text-on-secondary px-lg py-sm rounded-lg flex items-center gap-sm font-label-caps text-label-caps hover:opacity-90 active:opacity-80 transition-all shadow-sm">
<span class="material-symbols-outlined" data-icon="add">add</span> 
               
           <span>Ajouter une catégorie</span> </button> </a>

</header>
<!-- Content Area -->
<div class="p-xl max-w-container-max mx-auto w-full">
<!-- Category Management Table Card -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
<table class="w-full border-collapse text-left">
<tbody class="divide-y divide-outline-variant">

@foreach($categories as $categorie)

<tr class="hover:bg-surface-container-lowest transition-colors">

<td class="px-lg py-md font-body-sm text-body-sm text-on-surface-variant">
    #CAT-{{ str_pad($categorie->id_categorie, 3, '0', STR_PAD_LEFT) }}
</td>

<td class="px-lg py-md font-title-sm text-title-sm text-on-surface">
    {{ $categorie->libelle_categorie }}
</td>

<td class="px-lg py-md text-right">

<div class="flex justify-end gap-sm">
<a href="/modifier-categorie">
  <button 
class="p-base text-secondary hover:bg-secondary-fixed rounded transition-all"
title="Modifier">

<span class="material-symbols-outlined">
edit
</span>

</button>
</a>


<button 
class="p-base text-error hover:bg-error-container rounded transition-all"
title="Supprimer">

<span class="material-symbols-outlined">
<form 
    action="{{ route('categories.destroy', $categorie->id_categorie) }}" 
    method="POST"
    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.');"
>
    @csrf
    @method('DELETE')

    <button 
        class="p-base text-error hover:bg-error-container rounded transition-all"
        title="Supprimer">

        <span class="material-symbols-outlined">
            delete
        </span>

    </button>

</form>
</span>

</button>

</div>

</td>

</tr>

@endforeach

</tbody>
</table>
</button>
</nav>
</div>
</div>
</div>
</main>
<script>
        // Simple interactive feedback for action buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                // Logic for click handling could go here
                console.log('Action triggered on element');
            });
        });
    </script>
</body></html>