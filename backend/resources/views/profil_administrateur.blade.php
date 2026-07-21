<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GridAlert - Profil Administrateur</title>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Google Fonts - Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Theme Configuration -->
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-container-highest": "#d3e4fe",
                    "on-secondary-fixed": "#001a42",
                    "tertiary-fixed": "#fcdeb5",
                    "surface-container-lowest": "#ffffff",
                    "inverse-primary": "#bec6e0",
                    "on-secondary": "#ffffff",
                    "primary-fixed-dim": "#bec6e0",
                    "on-primary-fixed-variant": "#3f465c",
                    "surface-container-high": "#dce9ff",
                    "tertiary": "#000000",
                    "surface-bright": "#f8f9ff",
                    "on-secondary-fixed-variant": "#004395",
                    "on-error-container": "#93000a",
                    "secondary": "#0058be",
                    "surface-dim": "#cbdbf5",
                    "surface": "#f8f9ff",
                    "on-tertiary-fixed": "#271901",
                    "tertiary-fixed-dim": "#dec29a",
                    "on-surface-variant": "#45464d",
                    "tertiary-container": "#271901",
                    "outline": "#76777d",
                    "error-container": "#ffdad6",
                    "error": "#ba1a1a",
                    "surface-container": "#e5eeff",
                    "surface-tint": "#565e74",
                    "on-tertiary": "#ffffff",
                    "on-primary": "#ffffff",
                    "on-secondary-container": "#fefcff",
                    "surface-container-low": "#eff4ff",
                    "surface-variant": "#d3e4fe",
                    "on-surface": "#0b1c30",
                    "outline-variant": "#c6c6cd",
                    "on-tertiary-container": "#98805d",
                    "on-primary-fixed": "#131b2e",
                    "primary-fixed": "#dae2fd",
                    "on-background": "#0b1c30",
                    "on-tertiary-fixed-variant": "#574425",
                    "on-error": "#ffffff",
                    "inverse-surface": "#213145",
                    "on-primary-container": "#7c839b",
                    "primary": "#000000",
                    "inverse-on-surface": "#eaf1ff",
                    "secondary-fixed": "#d8e2ff",
                    "primary-container": "#131b2e",
                    "background": "#f8f9ff",
                    "secondary-fixed-dim": "#adc6ff",
                    "secondary-container": "#2170e4"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "container-max": "1440px",
                    "2xl": "48px",
                    "md": "16px",
                    "base": "4px",
                    "xs": "4px",
                    "xl": "32px",
                    "lg": "24px",
                    "sm": "8px",
                    "gutter": "24px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "body-sm": ["Inter"],
                    "headline-md": ["Inter"],
                    "title-sm": ["Inter"],
                    "display-lg": ["Inter"],
                    "label-caps": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "title-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
                    "display-lg": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .active-nav-indicator {
            width: 4px;
            height: 100%;
            background-color: #0058be;
            position: absolute;
            left: 0;
            top: 0;
        }
    </style>
</head>
<body class="bg-background text-on-surface">
<!-- Sidebar Wrapper -->
<nav class="fixed left-0 top-0 h-full w-64 bg-surface border-r border-outline-variant shadow-sm z-50 flex flex-col py-6">
<!-- Logo & Header -->
<div class="px-6 mb-8">
<h1 class="font-headline-md text-headline-md font-bold text-on-surface">GridAlert</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant opacity-70">Incident Management</p>
</div>
<!-- Navigation Links -->
<div class="flex-1 space-y-1">
<!-- Tableau de bord -->
<a class="flex items-center gap-3 px-6 py-3 text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200" href="/tableau-de-bord">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Tableau de bord</span>
</a>
<!-- Catégories -->
<a class="flex items-center gap-3 px-6 py-3 text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200" href="/gestion-des-categories">
<span class="material-symbols-outlined">category</span>
<span class="font-body-md text-body-md">Catégories</span>
</a>
<!-- Agents -->
<a class="flex items-center gap-3 px-6 py-3 text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200" href="/gestion-des-agents">
<span class="material-symbols-outlined">engineering</span>
<span class="font-body-md text-body-md">Agents</span>
</a>
<!-- Utilisateurs -->
<a class="flex items-center gap-3 px-6 py-3 text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200" href="/gestion-des-utilisateurs">
<span class="material-symbols-outlined">group</span>
<span class="font-body-md text-body-md">Utilisateurs</span>
</a>
<!-- Profil (ACTIVE) -->
<a class="relative flex items-center gap-3 px-6 py-3 text-secondary font-bold bg-surface-container-highest transition-colors duration-200" href="#">
<div class="active-nav-indicator"></div>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">person</span>
<span class="font-body-md text-body-md">Profil</span>
</a>
</div>
<!-- Logout Bottom -->
<div class="pt-6 border-t border-outline-variant">
<a class="flex items-center gap-3 px-6 py-3 text-error hover:bg-error-container transition-colors duration-200" href="#">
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
</nav>
<!-- Top AppBar (Simulated Context) -->
<header class="fixed top-0 right-0 left-64 h-16 bg-surface/80 backdrop-blur-md border-b border-outline-variant z-40 flex items-center justify-between px-gutter">
<div class="flex items-center">
<span class="text-on-surface-variant font-body-sm">Admin / Paramètres</span>
</div>
<div class="flex items-center gap-4">
<button class="text-on-surface-variant hover:text-secondary p-2 transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="text-on-surface-variant hover:text-secondary p-2 transition-colors">
<span class="material-symbols-outlined">settings</span>
</button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-64 mt-16 p-xl min-h-[calc(100vh-64px)] flex flex-col items-center">
    @if(session('success'))
<div id="success-message"
     class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">
    {{ session('success') }}
</div>

<script>
    setTimeout(() => {
        const message = document.getElementById('success-message');

        if(message){
            message.style.transition = "opacity 0.5s ease";
            message.style.opacity = "0";

            setTimeout(() => {
                message.remove();
            }, 500);
        }
    }, 3000);
</script>
@endif
<!-- Header Section -->
<div class="w-full max-w-4xl mb-lg">
<h2 class="font-display-lg text-display-lg text-on-surface">Profil Administrateur</h2>
<div class="h-1 w-16 bg-secondary mt-base rounded-full"></div>
</div>
<!-- Central Profile Card -->
<section class="w-full max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-xl shadow-[0_2px_4px_rgba(0,0,0,0.04)] overflow-hidden">
<!-- Card Header Pattern -->
<div class="h-32 bg-secondary flex items-end px-xl pb-base overflow-hidden relative">
<!-- Abstract visual texture -->
<div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
<div class="bg-surface-container-lowest rounded-full p-1 translate-y-12 shadow-sm">
<img class="w-24 h-24 rounded-full object-cover border-2 border-surface" data-alt="A professional headshot of a middle-aged male administrator with a calm and confident expression. He is wearing a modern charcoal suit and glasses. The lighting is soft and corporate, with a clean, high-key office background in shades of light blue and slate gray, reflecting a professional and high-reliability atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBnvZcsQCqUbPij7myJ6AElPodbRV_isDL-8v_ExRXqfweieys_-EBMzYzT6696h45JFMFrQRmzbKUwMECOcd6VDjfSL4YfEC7wJkXn3XA391QwKG8ae217w2qGkGorxJp2kmZKLhuHK9mik0X9OskBq6UZv-8h59TK0NqHOZgXokglm6SRVZq6bVl21hcYyW9EncPO161zrn9XzKpDB7tmrmKrbbXW8tjHRJLTa_BKPZTGcj0marWH_rc4LtjsZnsL-cif4-d_VfI"/>
</div>
</div>
<!-- Profile Info Content -->
<div class="px-xl pt-16 pb-xl">
<div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
<!-- Identity Section -->
<div class="space-y-6">
<div>
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-base block">Rôle de l'utilisateur</label>
<span class="inline-flex items-center px-3 py-1 bg-secondary-fixed text-on-secondary-fixed font-body-sm font-semibold rounded-lg">
<span class="material-symbols-outlined text-[18px] mr-2" style="font-variation-settings: 'FILL' 1;">shield_person</span>
                                Administrateur
                            </span>
</div>
<div class="grid grid-cols-2 gap-gutter">
<div>
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-base block">Prénom</label>
<p class="font-body-md text-body-md text-on-surface font-semibold">{{ $admin->prenom }}</p>
</div>
<div>
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-base block">Nom</label>
<p class="font-body-md text-body-md text-on-surface font-semibold">{{ $admin->nom }}</p>
</div>
</div>
<div>
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-base block">Adresse Email</label>
<div class="flex items-center gap-2 text-on-surface">
<span class="material-symbols-outlined text-on-surface-variant">mail</span>
<p class="font-body-md text-body-md font-semibold">{{ $admin->email }}</p>
</div>
</div>
</div>
<!-- Security & Actions Section -->
<div class="bg-surface-container-low rounded-lg p-lg border border-outline-variant/30 flex flex-col justify-center gap-md">
<h3 class="font-title-sm text-title-sm text-on-surface mb-sm">Actions de gestion</h3>
<!-- Primary Action -->
 <a  href="{{ route('admin.edit') }}">
    <button class="flex items-center justify-center gap-2 w-full bg-secondary text-on-secondary px-lg py-3 rounded-lg font-body-md font-semibold hover:bg-secondary-container transition-all active:scale-[0.98]">
<span class="material-symbols-outlined">edit</span> <span>Modifier le profil</span>
                           
                        </button>
 </a>

<!-- Secondary Action -->
<button class="flex items-center justify-center gap-2 w-full bg-surface-container-lowest border border-outline text-on-surface px-lg py-3 rounded-lg font-body-md font-semibold hover:bg-surface-variant transition-all active:scale-[0.98]">
<span class="material-symbols-outlined">lock_reset</span>
                            Changer le mot de passe
                        </button>
<div class="mt-base">
<p class="font-body-sm text-body-sm text-on-surface-variant text-center opacity-60">
                               Dernière modification le 
{{ $admin->updated_at->format('d/m/Y à H:i') }}
                            </p>
</div>
</div>
</div>
</div>
</section>
<!-- Footer Note -->
<div class="mt-xl text-center">
<p class="font-body-sm text-body-sm text-on-surface-variant italic">
                GridAlert Incident Management System v2.4.0 — Accès Sécurisé
            </p>
</div>
</main>
<script>
        // Simple micro-interaction for buttons
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Inject some subtle hover effects for navigation
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', () => {
                if(!link.classList.contains('text-secondary')) {
                    link.style.paddingLeft = '1.75rem';
                }
            });
            link.addEventListener('mouseleave', () => {
                if(!link.classList.contains('text-secondary')) {
                    link.style.paddingLeft = '1.5rem';
                }
            });
        });
    </script>
</body></html>