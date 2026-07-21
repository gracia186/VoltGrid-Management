<!DOCTYPE html><html class="light" lang="fr"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">try{
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "on-primary-fixed-variant": "#0040a2",
                "surface-container-high": "#e0e8ff",
                "surface-container-lowest": "#ffffff",
                "error": "#ba1a1a",
                "secondary": "#535f73",
                "on-error-container": "#93000a",
                "surface": "#f9f9ff",
                "outline-variant": "#c3c6d6",
                "on-primary-container": "#c4d2ff",
                "inverse-on-surface": "#edf0ff",
                "tertiary-fixed-dim": "#bec7d2",
                "primary-fixed-dim": "#b2c5ff",
                "surface-bright": "#f9f9ff",
                "surface-tint": "#0c56d0",
                "surface-dim": "#cadaff",
                "surface-container-highest": "#d7e2ff",
                "on-tertiary-container": "#cbd4df",
                "on-secondary": "#ffffff",
                "inverse-surface": "#1d3052",
                "surface-container": "#e8edff",
                "on-background": "#041b3c",
                "on-error": "#ffffff",
                "tertiary": "#3c454d",
                "on-surface": "#041b3c",
                "on-secondary-fixed": "#101c2d",
                "primary": "#003d9b",
                "secondary-container": "#d4e0f8",
                "surface-container-low": "#f1f3ff",
                "on-tertiary-fixed-variant": "#3f4850",
                "primary-fixed": "#dae2ff",
                "on-primary-fixed": "#001848",
                "on-surface-variant": "#434654",
                "surface-variant": "#d7e2ff",
                "on-secondary-container": "#576377",
                "tertiary-container": "#535c65",
                "secondary-fixed": "#d7e3fb",
                "on-primary": "#ffffff",
                "error-container": "#ffdad6",
                "secondary-fixed-dim": "#bbc7de",
                "on-secondary-fixed-variant": "#3b475b",
                "outline": "#737685",
                "inverse-primary": "#b2c5ff",
                "on-tertiary-fixed": "#141c24",
                "on-tertiary": "#ffffff",
                "background": "#f9f9ff",
                "primary-container": "#0052cc",
                "tertiary-fixed": "#dae3ee"
            },
            "borderRadius": {
                "DEFAULT": "0.125rem",
                "lg": "0.25rem",
                "xl": "0.5rem",
                "full": "0.75rem"
            },
            "spacing": {
                "xl": "32px",
                "base": "4px",
                "lg": "24px",
                "gutter": "20px",
                "margin-mobile": "16px",
                "xs": "4px",
                "md": "16px",
                "sm": "8px",
                "margin-desktop": "40px"
            },
            "fontFamily": {
                "label-sm": ["Inter"],
                "headline-md": ["Inter"],
                "body-md": ["Inter"],
                "headline-sm": ["Inter"],
                "body-lg": ["Inter"],
                "body-sm": ["Inter"],
                "headline-lg": ["Inter"],
                "label-md": ["Inter"],
                "headline-lg-mobile": ["Inter"]
            },
            "fontSize": {
                "label-sm": ["11px", {"lineHeight": "14px", "fontWeight": "500"}],
                "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                "headline-sm": ["16px", {"lineHeight": "24px", "fontWeight": "600"}],
                "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                "body-sm": ["13px", {"lineHeight": "18px", "fontWeight": "400"}],
                "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600"}],
                "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                "headline-lg-mobile": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
            }
          }
        }
      }
    }catch(_e){}</script>

</head>
<body class="bg-surface min-h-screen flex flex-col items-center">
    <!-- Header / Top Navigation -->
    <header class="w-full top-0 sticky bg-surface border-b border-outline-variant z-50">
        <div class="flex items-center px-md h-16 w-full max-w-[1440px] mx-auto">
            <a class="flex items-center gap-2 cursor-pointer active:opacity-70 transition-all duration-150 hover:bg-surface-container-high px-sm py-2 rounded" href="javascript:history.back()">
                <span class="material-symbols-outlined text-primary" data-icon="arrow_back" data-original-icon="arrow_back">arrow_back</span>
                <span class="text-label-md font-label-md text-on-surface-variant">Retour</span>
            </a>
            <div class="ml-lg border-l border-outline-variant pl-lg">
                <h1 class="text-headline-sm font-headline-sm font-semibold text-on-surface">Administration / Nouvel Agent Technique</h1>
            </div>
        </div>
    </header>

    <!-- Main Content Canvas -->
    <main class="w-full max-w-[1440px] px-md md:px-margin-desktop py-xl flex-1 flex justify-center items-center">
        <div class="w-full max-w-4xl bg-surface-container-lowest border border-outline-variant rounded-xl shadow-lg overflow-hidden flex flex-col md:flex-row">
            
            <!-- Information Panel (Sidebar-like visual within the card) -->
            <div class="md:w-1/3 bg-primary/[0.03] p-xl border-b md:border-b-0 md:border-r border-outline-variant flex flex-col justify-center">
                <div class="space-y-md">
                    <div class="w-12 h-12 bg-primary-container/10 rounded-full flex items-center justify-center mb-lg">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="person_add" data-original-icon="person_add">person_add</span>
                    </div>
                    <h2 class="text-headline-md text-primary">Nouveau Profil</h2>
                    <p class="text-body-md text-on-surface-variant leading-relaxed">
                        Créez un compte d'accès pour un nouvel agent technique du service maintenance. 
                    </p>
                    <div class="pt-lg space-y-sm">
                        <div class="flex items-start gap-2 text-label-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-primary" data-icon="check_circle">check_circle</span>
                            Accès immédiat au tableau de bord
                        </div>
                        <div class="flex items-start gap-2 text-label-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-primary" data-icon="check_circle">check_circle</span>
                            Notification d'identifiants par email
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Area -->
            <div class="md:w-2/3 p-xl">

                @if(session('success'))
<div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
    {{ session('success') }}
</div>

<script>
    setTimeout(() => {
        document.getElementById('success-message').style.display = 'none';
    }, 3000);
</script>
@endif
                <form action="{{ route('agents.store') }}" class="space-y-xl" method="POST">
                @csrf
                    <!-- Laravel Blade Directives -->
                 
                    <input name="role" type="hidden" value="agent technique">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                        <!-- Nom -->
                        <div class="flex flex-col space-y-base">
                            <label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider" for="nom">Nom</label>
                            <input class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline/50 text-body-md font-body-md" id="nom" name="nom" placeholder="Ex: Martin" required="" type="text">
                        </div>
                        <!-- Prenom -->
                        <div class="flex flex-col space-y-base">
                            <label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider" for="prenom">Prénom</label>
                            <input class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline/50 text-body-md font-body-md" id="prenom" name="prenom" placeholder="Ex: Jean" required="" type="text">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col space-y-base">
                        <label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider" for="email">Email Professionnel</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-md text-outline">
                                <span class="material-symbols-outlined text-[20px]" data-icon="mail">mail</span>
                            </span>
                            <input class="w-full h-12 pl-xl pr-md bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline/50 text-body-md font-body-md" id="email" name="email" placeholder="jean.martin@entreprise.com" required="" type="email">
                        </div>
                    </div>

                    <!-- Mot de passe -->
                    <div class="flex flex-col space-y-base">
                        <label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider" for="mot_de_passe">Mot de passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-md text-outline">
                                <span class="material-symbols-outlined text-[20px]" data-icon="lock">lock</span>
                            </span>
                            <input class="w-full h-12 pl-xl pr-xl bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline/50 text-body-md font-body-md" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required="" type="password">
                            <button class="absolute inset-y-0 right-0 flex items-center pr-md text-outline hover:text-primary transition-colors" id="togglePassword" type="button">
                                <span class="material-symbols-outlined text-[20px]" data-icon="visibility">visibility</span>
                            </button>
                        </div>
                        <p class="text-[11px] text-on-surface-variant/70 italic">Sécurité : 8 caractères minimum requis.</p>
                    </div><div class="flex flex-col space-y-base">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider" for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-md text-outline">
<span class="material-symbols-outlined text-[20px]" data-icon="lock">lock</span>
</span>
<input class="w-full h-12 pl-xl pr-xl bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline/50 text-body-md font-body-md" id="password_confirmation" name="mot_de_passe_confirmation" placeholder="••••••••" required="" type="password">
<button class="absolute inset-y-0 right-0 flex items-center pr-md text-outline hover:text-primary transition-colors" onclick="const input = this.previousElementSibling; const icon = this.querySelector('.material-symbols-outlined'); if (input.type === 'password') { input.type = 'text'; icon.textContent = 'visibility_off'; } else { input.type = 'password'; icon.textContent = 'visibility'; }" type="button">
<span class="material-symbols-outlined text-[20px]" data-icon="visibility">visibility</span>
</button>
</div>
</div>

                    <!-- Form Actions -->
                    <div class="pt-xl border-t border-outline-variant/50 flex items-center justify-end gap-md">
                        <button class="px-lg h-12 text-secondary font-semibold text-body-md rounded-lg hover:bg-secondary/5 transition-colors cursor-pointer active:opacity-70" type="reset">
                            Réinitialiser
                        </button>
                        <button class="bg-primary-container text-on-primary px-xl h-12 rounded-lg font-semibold text-body-md shadow-sm hover:opacity-90 active:scale-[0.98] transition-all flex items-center gap-2" type="submit">
                            <span class="material-symbols-outlined text-[20px]" data-icon="person_add">person_add</span>
                            Confirmer la création
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer Decoration -->
    <footer class="w-full max-w-[1440px] px-md py-lg mt-auto">
        <div class="flex flex-col md:flex-row justify-between items-center opacity-40 border-t border-outline-variant pt-md">
            <p class="text-label-sm font-label-sm text-on-surface">Système de Gestion des Incidents v2.4</p>
            <div class="flex gap-md mt-sm md:mt-0">
                <span class="text-label-sm font-label-sm">Sécurité SSL 256-bit</span>
                <span class="text-label-sm font-label-sm">Conformité RGPD</span>
            </div>
        </div></footer></body></html>