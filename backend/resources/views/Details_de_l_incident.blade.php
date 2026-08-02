<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Détails de l'incident - GridAlert</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
"colors": {
    "primary": "#ed1f24",
    "primary-container": "#ed1f24",
    "on-primary": "#ffffff",

    "tertiary": "#00cc66",
    "tertiary-container": "#00cc66",
    "on-tertiary": "#000000",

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
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px",
            },
            spacing: {
              sm: "8px",
              xs: "4px",
              base: "8px",
              "margin-desktop": "32px",
              lg: "24px",
              xl: "32px",
              gutter: "24px",
              "margin-mobile": "16px",
              md: "16px",
            },
            fontFamily: {
              "code-sm": ["monospace"],
              "headline-lg-mobile": ["Poppins"],
              "headline-md": ["Poppins"],
              "headline-lg": ["Poppins"],
              "headline-sm": ["Poppins"],
              "label-md": ["Poppins"],
              "display-lg": ["Poppins"],
              "body-md": ["Poppins"],
              "body-lg": ["Poppins"],
              "body-sm": ["Poppins"],
            },
            fontSize: {
              "code-sm": ["13px", { lineHeight: "18px", fontWeight: "400" }],
              "headline-lg-mobile": [
                "24px",
                { lineHeight: "32px", fontWeight: "600" },
              ],
              "headline-md": [
                "24px",
                { lineHeight: "32px", fontWeight: "600" },
              ],
              "headline-lg": [
                "32px",
                {
                  lineHeight: "40px",
                  letterSpacing: "-0.01em",
                  fontWeight: "600",
                },
              ],
              "headline-sm": [
                "20px",
                { lineHeight: "28px", fontWeight: "600" },
              ],
              "label-md": [
                "12px",
                {
                  lineHeight: "16px",
                  letterSpacing: "0.05em",
                  fontWeight: "600",
                },
              ],
              "display-lg": [
                "48px",
                {
                  lineHeight: "60px",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
              "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
            },
          },
        },
      };
    </script>
    <style>
      body {
        font-family: "Inter", sans-serif;
      }
    </style>
  </head>
  <body class="bg-background text-on-background min-h-screen flex w-full">
   
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
      <!-- TopNavBar (Mobile mainly, or contextual header on desktop) -->
      <header
        class="md:hidden flex justify-between items-center px-margin-mobile w-full sticky top-0 z-50 bg-surface-container-lowest dark:bg-surface-container-low w-full h-16 border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none"
      >
        <div class="flex items-center gap-sm">
          <span
            class="material-symbols-outlined text-primary cursor-pointer active:scale-95 transition-transform"
            >menu</span
          >
          <span
            class="font-headline-sm text-headline-sm font-extrabold text-primary dark:text-primary-fixed"
            >GridOps Pro</span
          >
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors active:opacity-80"
          >
            <span class="material-symbols-outlined">notifications</span>
          </button>
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors active:opacity-80"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <img
            alt="User Administrator Avatar"
            class="w-8 h-8 rounded-full border border-outline-variant ml-sm"
            data-alt="A small circular avatar of a professional software administrator wearing glasses in a brightly lit office setting."
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzBtx-Z7t1wLf0UanFCXjgRLJ4ZDYsA4JAPTcl9cZUbB3kxSTnZqbpU20vldzYr9ysfw6RGYagSDFvwCp2EtDaoAx-Pt7czJURgE_UlAwyOzVdEau1kyEhdcoU5vp20zRyTq_BN_fjwix2VtzSzqWK5qnEpbc674RHwAKoscKL1yMVDHLG40pjQHyb4KuuPOrySqHMuYZWORMMGP7-kze2OSt5GCC8g4-hIfGCX8swyQCvNiRMmiKtgw105teNJFsHfK1mrBwEBP-2"
          />
        </div>
      </header>
      <!-- Contextual Header (Desktop) -->
      <header
        class="hidden md:flex justify-between items-center px-margin-desktop w-full sticky top-0 z-40 bg-surface-container-lowest dark:bg-surface-container-low w-full h-16 border-b border-outline-variant dark:border-outline"
      >
        <div class="flex items-center gap-md">
          <a
            class="text-secondary hover:text-primary transition-colors flex items-center gap-xs text-body-sm font-body-sm"
            href="/tableau-de-bord"
          >
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Retour à la liste
          </a>
          <div class="h-6 w-px bg-outline-variant"></div>
          <h2 class="font-headline-sm text-headline-sm text-on-surface">
            INC-2023-1045
          </h2>
          <span
            class="bg-error-container text-on-error-container px-2 py-1 rounded-DEFAULT text-label-md font-label-md flex items-center gap-xs"
          >
            <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
            Critique
          </span>
        </div>
        <div class="flex items-center gap-sm">
     
          <div class="flex items-center gap-sm">

            <form action="{{ route('incidents.resoudre', $incident->id_incident) }}" method="POST">
                @csrf
                @method('PATCH')

                <button
                  type="submit"
                  class="px-md py-sm bg-primary-container text-on-primary rounded-lg text-body-sm font-body-sm font-bold shadow-sm hover:opacity-90 transition-opacity flex items-center gap-xs"
                >
                  <span class="material-symbols-outlined text-[18px]">gavel</span>
                  Résoudre
                </button>

            </form>

        </div>
        </div>
      </header>
      <!-- Scrollable Content Canvas -->
      <main
        class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop bg-background"
      >
        <div class="max-w-7xl mx-auto flex flex-col gap-lg md:gap-xl">
          <!-- Header / Title Section -->
          <div class="flex flex-col gap-sm md:hidden mb-sm">
            <h1
              class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface"
            >
              Détails de l'incident
            </h1>
            <p class="font-body-md text-body-md text-secondary">
              Rapport complet et historique d'intervention.
            </p>
          </div>
          <div class="hidden md:flex flex-col gap-xs mb-md">
            <h1 class="font-headline-lg text-headline-lg text-on-surface">
              Détails de l'incident
            </h1>
            <p class="font-body-lg text-body-lg text-secondary">
              Analyse approfondie de la panne réseau INC-2023-1045.
            </p>
          </div>
          <!-- Bento Grid Layout -->
          <div class="grid grid-cols-1 md:grid-cols-12 gap-lg">
            <!-- Main Info Column -->
            <div class="col-span-1 md:col-span-8 flex flex-col gap-lg">
              <!-- Core Info Card -->
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)] relative overflow-hidden"
              >
                <!-- Top accent line -->
                <div class="absolute top-0 left-0 w-full h-1 bg-error"></div>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface mb-md pb-sm border-b border-outline-variant"
                >
                  Informations Générales
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-md gap-x-lg">
                  <div>
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Titre
                    </p>
                    <p
                      class="font-body-md text-body-md text-on-surface font-semibold"
                    >
                     {{ $incident->titre }}
                    </p>
                  </div>
                  <div>
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Catégorie
                    </p>
                    <p
                      class="font-body-md text-body-md text-on-surface flex items-center gap-xs"
                    >
                      <span
                        class="material-symbols-outlined text-tertiary text-sm"
                        >bolt</span
                      >
                     {{ $incident->categorie->libelle_categorie }}
                    </p>
                  </div>
                  <div>
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Date de Signalement
                    </p>
                    <p class="font-body-md text-body-md text-on-surface">
                    {{ $incident->created_at->format('d/m/Y à H:i') }}
                    </p>
                  </div>
                  <div>
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Localisation
                    </p>
                    <p
                      class="font-body-md text-body-md text-on-surface flex items-center gap-xs"
                    >
                      <span
                        class="material-symbols-outlined text-secondary text-sm"
                        >location_on</span
                      >
                    {{ $incident->localisation }}
                    </p>
                  </div>
                  <div class="sm:col-span-2">
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Description
                    </p>
                    <p
                    
                        class="font-body-md text-body-md text-on-surface bg-surface-container-low p-md rounded-DEFAULT border border-outline-variant leading-relaxed break-words"
                      >   
                    
                     {{ $incident->description }}
                    </p>
                  </div>
                </div>
              </div>
              <!-- Photos Gallery -->
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
              >
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface mb-md pb-sm border-b border-outline-variant flex justify-between items-center"
                >
                  Photos jointes
                  <span
                    class="text-body-sm text-secondary bg-surface-container py-1 px-2 rounded-DEFAULT"
                    >1 fichier</span
                  >
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-md">
                  <div
                    class="aspect-video rounded-DEFAULT overflow-visible border border-outline-variant relative group cursor-pointer"
                  >
                   <img
                        alt="Images de l'incident "
                        class="w-full h-full object-cover object-center transition-transform duration-300 group-hover:scale-150 cursor-zoom-in"
                        data-alt="..."
                        src="{{ asset('storage/' . $incident->image) }}"
                        onclick="this.classList.toggle('scale-150')"
                      />
                    <div
                      class="absolute inset-0  opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center"
                    >
                      <span
                        class="material-symbols-outlined text-white"
                        style="font-variation-settings: &quot;FILL&quot; 1"
                        >zoom_in</span
                      >
                    </div>
                  </div>
                
                    <div
                      class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center"
                    >
                      <span
                        class="material-symbols-outlined text-white"
                        style="font-variation-settings: &quot;FILL&quot; 1"
                        >zoom_in</span
                      >
                    </div>
                  </div>
                
                </div>
              </div>
            </div>
            <!-- Sidebar Column -->
            <div class="col-span-1 md:col-span-4 flex flex-col gap-lg">
              <!-- Assigned Agent Info -->
            
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
