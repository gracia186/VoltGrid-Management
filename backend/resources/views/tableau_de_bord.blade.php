<!DOCTYPE html><html class="light" lang="fr"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>SafetyTrack - Dashboard Administrateur</title>
<!-- Google Fonts: Inter -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&amp;display=swap" rel="stylesheet">
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
                        "sidebar-width": "280px",
                        "container-max": "1440px",
                        "base": "4px",
                        "xs": "0.25rem",
                        "lg": "1.5rem",
                        "xl": "2rem",
                        "gutter": "24px",
                        "sm": "0.5rem",
                        "md": "1rem"
                    },
                    "fontFamily": {
                        "headline-sm": ["Poppins"],
                        "headline-md": ["Poppins"],
                        "display-lg": ["Poppins"],
                        "body-md": ["Poppins"],
                        "label-md": ["Poppins"],
                        "display-lg-mobile": ["Poppins"],
                        "body-lg": ["Poppins"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "display-lg": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "display-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .sidebar-active {
            border-left: 4px solid #2563eb;
            background-color: #eff6ff;
            color: #1e40af;
        }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="text-on-surface bg-surface">
<!-- Fixed Sidebar -->
 <!-- Fixed Sidebar -->
<!-- Fixed Sidebar -->
<!-- Fixed Sidebar -->
<aside class="fixed top-0 left-0 h-screen w-sidebar-width bg-surface-container-lowest border-r border-outline-variant shadow-lg flex flex-col z-50">

    <!-- Logo -->
    <div class="px-xl py-xl border-b border-outline-variant">
        <h1 class="font-headline-md text-headline-md text-primary font-bold">
            SBEE Alert
        </h1>
        <p class="text-label-md text-on-surface-variant uppercase">
            Administration
        </p>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 py-lg px-md space-y-2">

        <!-- Tableau de bord -->
        <a href="{{ route('tableau-de-bord') }}"
            class="flex items-center gap-md px-md py-3 rounded-lg transition
            {{ request()->routeIs('tableau-de-bord') ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Tableau de bord</span>
        </a>

        <!-- Catégories -->
        <a href="/gestion-des-categories"
            class="flex items-center gap-md px-md py-3 rounded-lg transition
            {{ request()->is('gestion-des-categories*') ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined">category</span>
            <span>Catégories</span>
        </a>

        <!-- Agents -->
        <a href="{{ route('agents.index') }}"
            class="flex items-center gap-md px-md py-3 rounded-lg transition
            {{ request()->routeIs('agents.*') ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined">engineering</span>
            <span>Agents</span>
        </a>

        <!-- Utilisateurs -->
        <a href="{{ route('utilisateurs.index') }}"
            class="flex items-center gap-md px-md py-3 rounded-lg transition
            {{ request()->routeIs('utilisateurs.*') ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined">groups</span>
            <span>Utilisateurs</span>
        </a>

        <!-- Profil -->
        <a href="{{ route('admin.profil') }}"
            class="flex items-center gap-md px-md py-3 rounded-lg transition
            {{ request()->routeIs('admin.profil') ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined">person</span>
            <span>Mon profil</span>
        </a>

    </nav>

    <!-- Déconnexion -->
    <div class="p-md border-t border-outline-variant">

        <form action="{{ route('deconnexion') }}" method="POST">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-md px-md py-3 rounded-lg text-red-600 hover:bg-red-50 transition">

                <span class="material-symbols-outlined">
                    logout
                </span>

                <span>Déconnexion</span>

            </button>

        </form>

    </div>

</aside>


</a>
</div>
</aside>
<!-- Top Bar -->
<header class="fixed top-0 right-0 w-[calc(100%-280px)] h-16 bg-surface-container-lowest shadow-sm flex justify-between items-center px-xl z-40">
    <div>
<form action="{{ route('tableau-de-bord') }}" method="GET" class="flex items-center flex-1 max-w-xl gap-2">

    <div class="relative w-full">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">
            search
        </span>

        <input
            type="text"
            name="recherche"
            value="{{ request('recherche') }}"
            placeholder="Rechercher un incident, un client..."
            class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-body-md focus:ring-2 focus:ring-primary-container outline-none transition-all">
    </div>

    <button
        type="submit"
        class="px-5 py-2 bg-secondary text-white rounded-full hover:bg-blue-700 transition">
        Rechercher
    </button>

</form>
</div>
<div class="flex items-center gap-lg">
<div class="flex items-center gap-md pl-lg border-l border-outline-variant">
<div class="text-right hidden sm:block">
<p class="font-label-md text-label-md text-on-surface font-bold">Admin Principal</p>
<p class="text-[10px] text-outline uppercase tracking-tighter">Super Utilisateur</p>
</div>
<div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary-container shadow-sm">
<img class="w-full h-full object-cover" data-alt="Professional studio portrait of a corporate male administrator in a light grey suit, soft cinematic office lighting, blurred background of a modern tech workspace with blue accents, hyper-realistic, 8k resolution, clean and trustworthy aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_TjoiaruYx2qPI8Rh33GtEoiLY5RMB59pr3lnn3iswqYyflyL5fVgekbPZuZVZ_mKh4vpsMfNrjjLUQfr-gAEq5WujxDjvM318MkDiz3XoMWz8N9st4395eWtKiEV5gWO0eAho_Q4mWAdf57YdvoSdDsfY3KfjmHq3Oh0NRgRPiTWihsF1EEmwObRuKPwaHWd18Y4brsajYD8J92-qLA-4sc8-418q0F6t2gIPduo54ocR1VOjrdrsy56ysMtVpl7SU25NlJeZvZG">
</div>
</div>
</div>
</header>
<!-- Main Content Area -->

<main class="ml-sidebar-width pt-16 min-h-screen">
<div class="p-xl max-w-container-max mx-auto">
@if(session('success'))
    <div id="success-message" class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            document.getElementById('success-message').style.display = 'none';
        }, 3000);
    </script>
@endif
<!-- Welcome Header -->
<div class="mb-xl">
<h2 class="font-display-lg text-display-lg text-on-surface">Tableau de Bord</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">Suivi en temps réel de la sécurité électrique du réseau.</p>
</div>
<!-- Stats Cards Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-lg mb-xl mt-lg">
<!-- Total Incidents -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-sm border border-outline-variant/30 hover:shadow-md transition-all group" style="transform: translateY(0px);">
<div class="flex justify-between items-start mb-md space-y-sm">
<div class="p-3 bg-primary-container/10 rounded-lg group-hover:bg-primary-container group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary">analytics</span>
</div>
</div>
<p class="text-on-surface-variant font-label-md text-label-md mb-xs">Total Incidents</p>
<h3 class="text-display-lg font-display-lg text-on-surface">{{ $totalIncidents }}</h3>
</div>
<!-- En attente -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-sm border border-outline-variant/30 hover:shadow-md transition-all group">
<div class="flex justify-between items-start mb-md space-y-sm">
<div class="p-3 bg-tertiary-container/10 rounded-lg group-hover:bg-tertiary-container group-hover:text-on-tertiary transition-colors">
<span class="material-symbols-outlined text-tertiary group-hover:text-on-tertiary">hourglass_empty</span>
</div>
</div>
<p class="text-on-surface-variant font-label-md text-label-md mb-xs">En attente</p>
<h3 class="text-display-lg font-display-lg text-on-surface">{{ $incidentsEnAttente }}</h3>
</div>
<!-- En cours -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-sm border border-outline-variant/30 hover:shadow-md transition-all group">
<div class="flex justify-between items-start mb-md space-y-sm">
<div class="p-3 bg-secondary-container/20 rounded-lg group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-on-secondary-container group-hover:text-on-primary">engineering</span>
</div>
</div>
<p class="text-on-surface-variant font-label-md text-label-md mb-xs">En cours</p>
<h3 class="text-display-lg font-display-lg text-on-surface">{{$incidentsEnCours}}</h3>
</div>
<!-- Résolus -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-sm border border-outline-variant/30 hover:shadow-md transition-all group">
<div class="flex justify-between items-start mb-md space-y-sm">
<div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-600 transition-colors">
<span class="material-symbols-outlined text-green-600 group-hover:text-white">task_alt</span>
</div>
</div>
<p class="text-on-surface-variant font-label-md text-label-md mb-xs">Résolus</p>
<h3 class="text-display-lg font-display-lg text-on-surface">{{$incidentsRésolus}}</h3>
</div>
</div>
<!-- Incident Management Section -->
<section class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden">
<!-- Header with Filters -->
<div class="p-lg border-b border-outline-variant/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-md">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Liste des Incidents</h3>
<p class="text-body-md text-on-surface-variant">Gérez et suivez les rapports d'anomalies électriques.</p>
</div>
<div class="flex items-center gap-md w-full md:w-auto">
<div class="relative flex-1 md:flex-none">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">filter_list</span>
<form method="GET" action="{{ url('/tableau-de-bord') }}">
    <div class="relative">

        <select
            name="statut"
            onchange="this.form.submit()"
            class="pl-10 pr-10 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-body-md focus:ring-2 focus:ring-primary-container outline-none appearance-none transition-all cursor-pointer">

            <option value="" {{ request('statut') == '' ? 'selected' : '' }}>
                Tous les statuts
            </option>

            <option value="En attente" {{ request('statut') == 'En attente' ? 'selected' : '' }}>
                En attente
            </option>

            <option value="En Cours" {{ request('statut') == 'En Cours' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="Résolu" {{ request('statut') == 'Résolu' ? 'selected' : '' }}>
                Résolus
            </option>

        </select>

    </div>
</form>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-sm">expand_more</span>
</div>
<a href="/declarer-admin">
    <button class="bg-primary text-on-primary px-lg py-2 rounded-lg font-body-md flex items-center gap-sm hover:bg-primary-container transition-all active:scale-95"><span class="material-symbols-outlined text-sm">add</span>
    <span>Ajouter un incident</span>
</button>
</a>

</div>
</div>
<!-- Modern Data Table -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider">ID</th>
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider">Client</th>
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider">Catégorie</th>
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider">Date</th>
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider">Statut</th>
<th class="px-lg py-md text-label-md font-label-md text-outline uppercase tracking-wider text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/30">

@foreach($incidents as $incident)

<tr class="hover:bg-surface-container-low transition-colors group">

   <td class="px-lg py-md">
    <span class="font-body-md font-bold text-primary">

        @if($incident->id_utilisateur)

            #CLI-{{ $incident->id_utilisateur }}

        @else

            {{ $incident->reference_invite }}

        @endif

    </span>
</td>

    <td class="px-lg py-md">
        <div class="flex items-center gap-sm">

            <div class="w-8 h-8 rounded-full bg-secondary-container/30 flex items-center justify-center text-primary font-bold text-xs">
                {{ strtoupper(substr($incident->utilisateur->nom ?? 'I', 0, 2)) }}
            </div>

            <span class="font-body-md text-on-surface">
              @if($incident->id_utilisateur)

    {{ $incident->utilisateur->nom }}
    {{ $incident->utilisateur->prenom }}

@else

    {{ $incident->nom_declarant }}
    {{ $incident->prenom_declarant }}

@endif
            </span>

        </div>
    </td>


    <td class="px-lg py-md">
        <span class="font-body-md text-on-surface-variant">
          {{ $incident->categorie->libelle_categorie ?? 'Sans catégorie' }}
        </span>
    </td>


    <td class="px-lg py-md">
        <span class="font-body-md text-on-surface-variant">
            {{ $incident->created_at->format('d/m/Y') }}
        </span>
    </td>


    <td class="px-lg py-md">

        @if($incident->statut == 'En attente')

            <span class="inline-flex items-center gap-1 px-3 py-1 bg-tertiary-container/10 text-tertiary font-bold text-xs rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-tertiary animate-pulse"></span>
                En attente
            </span>


        @elseif($incident->statut == 'En cours')

            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-container/10 text-primary-container font-bold text-xs rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                En cours
            </span>


        @elseif($incident->statut == 'Résolu')

            <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 font-bold text-xs rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                Résolu
            </span>

        @endif

    </td>


    <td class="px-lg py-md text-right">

        <div class="flex items-center justify-end gap-xs">

                <a href="{{ route('incidents.show', $incident->id_incident) }}"
            class="p-2 hover:bg-surface-container-high rounded-full transition-all text-on-secondary-container"
            title="Voir">

              <span class="material-symbols-outlined text-sm">
                  visibility
              </span>

          </a>


            <a href="{{ route('incidents.edit', $incident->id_incident) }}"
            class="p-2 hover:bg-surface-container-high rounded-full transition-all text-primary"
            title="Modifier">

            <span class="material-symbols-outlined text-sm">
                    edit
            </span>

            </a>

            <form action="{{ route('incidents.destroy', $incident->id_incident) }}" method="POST">
            @csrf
            @method('DELETE')

            <button 
                class="p-2 hover:bg-error-container/50 rounded-full transition-all text-error" 
                title="Supprimer"
                type="submit">
                <span class="material-symbols-outlined text-sm">
                    delete
                </span>
            </button>
                <a href="{{ route('incidents.affecter.agent', $incident->id_incident) }}"
                class="text-blue-600 hover:text-blue-800">
                    👤
                </a>
            </form>

        </div>

    </td>

</tr>


@endforeach

</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="p-lg border-t border-outline-variant/30 flex justify-between items-center bg-surface-container-low/20">
<p class="text-body-md text-on-surface-variant">Affichage de {{ $incidents->firstItem() ?? 0 }} à {{ $incidents->lastItem() ?? 0 }} sur {{ $totalIncidents }}  incidents</p>
<div class="flex items-center gap-xs">
@if ($incidents->hasPages())
<div class="flex items-center justify-center gap-2">

    {{-- Bouton précédent --}}
    @if ($incidents->onFirstPage())
        <button disabled
            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant opacity-50">
            <span class="material-symbols-outlined">chevron_left</span>
        </button>
    @else
        <a href="{{ $incidents->previousPageUrl() }}"
            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low transition-all">
            <span class="material-symbols-outlined">chevron_left</span>
        </a>
    @endif


    {{-- Numéros de pages --}}
    @foreach ($incidents->getUrlRange(1, $incidents->lastPage()) as $page => $url)

        @if ($page == $incidents->currentPage())
            <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold">
                {{ $page }}
            </button>
        @else
            <a href="{{ $url }}"
                class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low transition-all">
                {{ $page }}
            </a>
        @endif

    @endforeach


    {{-- Bouton suivant --}}
    @if ($incidents->hasMorePages())
        <a href="{{ $incidents->nextPageUrl() }}"
            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low transition-all">
            <span class="material-symbols-outlined">chevron_right</span>
        </a>
    @else
        <button disabled
            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant opacity-50">
            <span class="material-symbols-outlined">chevron_right</span>
        </button>
    @endif

</div>
@endif
</div>
</div>
</section>
<!-- Secondary Analytics (Bento Style) -->
<div class="grid grid-cols-1 gap-lg mt-lg">
<!-- Activity Map Placeholder -->
<!-- Recent Activity Feed -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-lg">
<div class="grid grid-cols-1 gap-lg mt-lg">

    <!-- Recent Activity Feed -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-lg">

        <h4 class="font-headline-sm text-headline-sm mb-md">
            Activité Récente
        </h4>


        <div class="space-y-sm">

            @foreach($activitesRecentes as $activite)

            <div class="flex gap-md">

                <span class="mt-1 w-2 h-2 bg-primary rounded-full flex-shrink-0"></span>

                <p class="text-body-md text-on-surface">

                    Nouvel incident signalé par 
                   <span class="font-bold">

    @if($activite->utilisateur)

        {{ $activite->utilisateur->nom }}
        {{ $activite->utilisateur->prenom }}

    @else

        {{ $activite->nom_declarant }}
        {{ $activite->prenom_declarant }}

    @endif

</span>

                    <span class="block text-xs text-outline">
                        {{ $activite->created_at->diffForHumans() }}
                    </span>

                </p>

            </div>

            @endforeach



            @foreach($actionsAdmin as $action)

            <div class="flex gap-md">

                <span class="mt-1 w-2 h-2 bg-green-600 rounded-full flex-shrink-0"></span>

                <p class="text-body-md text-on-surface">

                    {{ $action->action }}

                    <span class="block text-xs text-outline">
                        Par 
                        <span class="font-bold">
                            {{ $action->utilisateur->nom ?? 'Administrateur' }}
                        </span>
                        · {{ $action->created_at->diffForHumans() }}
                    </span>

                </p>

            </div>

            @endforeach
            @foreach($actionsAgent as $action)

<div class="flex gap-md">

    <span class="mt-1 w-2 h-2 bg-blue-600 rounded-full flex-shrink-0"></span>

    <p class="text-body-md text-on-surface">

        {{ $action->action }}

        <span class="block text-xs text-outline">
            Par
            <span class="font-bold">
                {{ $action->agent->nom ?? 'Agent technique' }}
            </span>
            · {{ $action->created_at->diffForHumans() }}
        </span>

    </p>

</div>

@endforeach


        </div>


        <button class="w-full mt-lg py-2 border border-outline-variant text-on-surface-variant font-body-md rounded-lg hover:bg-surface-container-low transition-colors">
            Voir tout l'historique
        </button>


    </div>

</div>
</div>
</div>

</main>
<script>
        // Micro-interactions and effects
        document.addEventListener('DOMContentLoaded', () => {
            console.log('SafetyTrack UI Loaded');
            
            // Example of a simple hover scale for cards
            const cards = document.querySelectorAll('.grid > div');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-4px)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });
        });
    </script>


</body></html>