<!DOCTYPE html>

<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Tableau de bord Client - GridOps Pro</title>
    <!-- Material Symbols -->
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap"
      rel="stylesheet"
    />
    <style>
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
      .icon-fill {
        font-variation-settings:
          "FILL" 1,
          "wght" 400;
      }
    </style>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-error-container": "#93000a",
              "surface-dim": "#d9d9e2",
              "surface-bright": "#f9f9ff",
              "outline-variant": "#c2c6d4",
              "on-primary": "#ffffff",
              "on-secondary-fixed-variant": "#3f484f",
              "on-secondary-fixed": "#141d23",
              "on-primary-fixed-variant": "#004491",
              "secondary-fixed": "#dbe4ed",
              "secondary-fixed-dim": "#bfc8d0",
              "on-background": "#191c21",
              "tertiary-fixed-dim": "#ffb694",
              "on-surface-variant": "#424752",
              background: "#f9f9ff",
              tertiary: "#722b00",
              "surface-container-high": "#e7e8f0",
              "tertiary-container": "#983c00",
              "on-tertiary-fixed": "#351000",
              "on-tertiary-container": "#ffc2a7",
              "primary-container": "#0056b3",
              "surface-container-highest": "#e1e2ea",
              "tertiary-fixed": "#ffdbcc",
              "surface-tint": "#115cb9",
              "secondary-container": "#d8e1ea",
              "error-container": "#ffdad6",
              "surface-container-low": "#f2f3fc",
              "on-tertiary": "#ffffff",
              "on-secondary": "#ffffff",
              "on-primary-container": "#bbd0ff",
              "on-primary-fixed": "#001a40",
              "surface-variant": "#e1e2ea",
              outline: "#727784",
              "on-tertiary-fixed-variant": "#7b2f00",
              "surface-container-lowest": "#ffffff",
              "on-error": "#ffffff",
              "on-secondary-container": "#5b646b",
              secondary: "#575f67",
              "inverse-on-surface": "#f0f0f9",
              error: "#ba1a1a",
              "primary-fixed": "#d7e2ff",
              "inverse-primary": "#acc7ff",
              "inverse-surface": "#2e3037",
              "primary-fixed-dim": "#acc7ff",
              surface: "#f9f9ff",
              "on-surface": "#191c21",
              primary: "#003f87",
              "surface-container": "#ededf6",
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
              "headline-lg-mobile": ["Inter"],
              "headline-md": ["Inter"],
              "headline-lg": ["Inter"],
              "headline-sm": ["Inter"],
              "label-md": ["Inter"],
              "display-lg": ["Inter"],
              "body-md": ["Inter"],
              "body-lg": ["Inter"],
              "body-sm": ["Inter"],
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
    #success-message {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        background-color: #198754;
        color: white;
        padding: 15px 25px;
        border-radius: 5px;
        font-weight: bold;
    }
</style>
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
  </head>
  
  <body
    class="bg-background text-on-surface h-screen w-full flex overflow-hidden font-body-md"
  >

    <!-- SideNavBar (Shared Component) -->
    <nav
      class="bg-surface-container-lowest border-r border-outline-variant h-screen w-64 flex-shrink-0 flex-col py-lg px-md gap-sm hidden md:flex"
    >
      <!-- Header -->
      <div class="mb-lg px-sm">
        <div class="flex items-center gap-sm mb-xs">
          <div
            class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0"
          >
            <span class="material-symbols-outlined icon-fill">bolt</span>
          </div>
          <div>
            <h1
              class="font-headline-sm text-headline-sm font-bold text-primary"
            >
              GridAlert
            </h1>
          </div>
        </div>
        <p class="font-label-md text-label-md text-on-surface-variant">
          Enterprise Utility Manager
        </p>
      </div>
      <!-- Navigation Tabs -->
      <div class="flex flex-col gap-xs w-full">
        <!-- Active Tab: Dashboard -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">dashboard</span>
          <span>Tableau de bord</span>
        </a>
        <!-- Inactive Tabs -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="/declarer-incident"
        >
          <span class="material-symbols-outlined">warning</span>
          <span>Incidents</span>
        </a>
     
        <div class="mt-auto flex flex-col gap-xs pt-lg">
          <a
            class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
            href="/profil-client"
          >
            <span class="material-symbols-outlined">account_circle</span>
            <span>Profil</span>
          </a>
          <form action="{{ route('deconnexion') }}" method="POST">
            @csrf
            <button 
                type="submit"
                class="w-full flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
            >
                <span class="material-symbols-outlined">logout</span>
                <span>Déconnexion</span>
            </button>
          </form>
        </div>
      </div>
    </nav>
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
      <!-- TopNavBar (Shared Component) -->
      <header
        class="bg-surface-container-lowest border-b border-outline-variant shadow-sm w-full h-16 flex justify-between items-center px-margin-desktop sticky top-0 z-50"
      >
        <!-- Mobile Brand / Search placeholder -->
        <div class="flex items-center gap-md">
          <button
            class="md:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full"
          >
            <span class="material-symbols-outlined">menu</span>
          </button>
          <div
            class="md:hidden font-headline-sm text-headline-sm font-extrabold text-primary"
          >
            GridAlert
          </div>
          <!-- Search Bar (on_left) -->
          <div class="hidden md:flex relative items-center">
            <span class="material-symbols-outlined absolute left-3 text-outline"
              >search</span
            >
            <input
              class="pl-10 pr-4 py-2 bg-surface-container rounded-full border-none text-body-sm font-body-sm focus:ring-2 focus:ring-primary-container focus:outline-none w-64"
              placeholder="Rechercher..."
              type="text"
            />
          </div>
        </div>
        <!-- Trailing Icons -->
        <div class="flex items-center gap-sm text-on-surface-variant">
          <button
            class="p-2 hover:bg-surface-container-high rounded-full transition-colors relative"
          >
            <span class="material-symbols-outlined">notifications</span>
            <span
              class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"
            ></span>
          </button>
          <button
            class="p-2 hover:bg-surface-container-high rounded-full transition-colors"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="ml-sm w-8 h-8 rounded-full overflow-hidden border border-outline-variant bg-surface-container-high flex items-center justify-center"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional corporate headshot of a female utility manager with short dark hair, wearing a white collared shirt, set against a neutral grey office background with soft, diffused studio lighting."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuBscVpIs0QPJ9nWnwhHKAXjdbA37Nmvpzic2ZC3tc7BAPHpMJEGBkoWtwcNwbE211p9xQJMP2HlQkQUxRYjHEMhFcEzjsSgBK95Kd3hf4E6bnTfGdlPK5s-qZxscNG5Vq4lROPQonfO3n0jPxr16SSXSDNNcV6NDM9dUNI2ctLmJoNvTAhRBXF5ij6HAI3eNDR0Nym7092HQekYfpsZ1g9V8zKE8oQ7fmZ5GYFof1fj21TgKBDob44VQ88s7Qikzec_28ghhMDmcylj"
            />
          </div>
        </div>
      </header>
      <!-- Canvas -->
      <main
        class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop bg-surface"
      >
        <div class="max-w-6xl mx-auto flex flex-col gap-lg">
          <!-- Page Header -->
          <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-md"
          >
            <div>
              <h2
                class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface"
              >
                Tableau de bord Client
              </h2>
              <p
                class="font-body-md text-body-md text-on-surface-variant mt-xs"
              >
                Bienvenue. Gérez et suivez vos déclarations d'infrastructure
                réseau.
              </p>
            </div>
          </div>
          <!-- Main Grid Layout -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
            <!-- Left Column: CTA & Active Status (2 cols wide on large screens) -->
            <div class="lg:col-span-2 flex flex-col gap-gutter">
              <!-- Primary CTA Banner -->
              <div
                class="bg-primary flex flex-col sm:flex-row items-center justify-between p-lg rounded-xl shadow-sm relative overflow-hidden"
              >
                <!-- Abstract decorative background element -->
                <div
                  class="absolute top-0 right-0 w-64 h-64 bg-primary-fixed opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"
                ></div>
                <div class="relative z-10 mb-md sm:mb-0">
                  <h3
                    class="font-headline-md text-headline-md font-bold text-on-primary"
                  >
                    Signaler une anomalie réseau
                  </h3>
                  <p
                    class="font-body-sm text-body-sm text-primary-fixed mt-xs max-w-md"
                  >
                    Déclarez une panne de courant, un équipement endommagé ou
                    une urgence pour une intervention technique rapide.
                  </p>
                </div>
                <button
                  class="relative z-10 bg-on-primary text-primary font-label-md text-label-md uppercase tracking-wider px-xl py-sm rounded-full shadow-sm hover:bg-surface-bright transition-colors active:scale-[0.98] whitespace-nowrap flex items-center gap-xs"
                >
                  <span class="material-symbols-outlined">add_circle</span><a href="/declarer-incident">Déclarer un incident</a>
                  
                </button>
              </div>
              <!-- Active Incident Tracker -->
              <section
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden"
              >
                <div
                  class="border-b border-outline-variant px-lg py-md bg-surface-container-lowest flex justify-between items-center"
                >
                  <h3
                    class="font-headline-sm text-headline-sm font-bold text-on-surface"
                  >
                    Mes incidents déclarés (En cours)
                  </h3>
                  <span
                    class="bg-error-container text-on-error-container font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-xs"
                  >
                    <span
                      class="w-2 h-2 rounded-full bg-error animate-pulse"
                    ></span>
                    1 Actif
                  </span>
                </div>
                <div class="p-lg">
                  <div class="flex flex-col gap-sm">
                    <div class="flex justify-between items-start mb-md">
                      <div>
                        <p
                          class="font-label-md text-label-md text-outline uppercase tracking-wider"
                        >
                          INC-2023-8472
                        </p>
                        <h4
                          class="font-headline-sm text-headline-sm font-semibold text-on-surface mt-xs"
                        >
                          Câble sectionné - Secteur Nord
                        </h4>
                        <p
                          class="font-body-sm text-body-sm text-on-surface-variant mt-xs"
                        >
                          Signalé le 12 Oct 2023, 14:30
                        </p>
                      </div>
                    </div>
                    <!-- Status Timeline -->
                    <div class="relative mt-md">
                      <div
                        class="absolute top-4 left-4 right-4 h-0.5 bg-surface-container-highest z-0"
                      ></div>
                      <div
                        class="absolute top-4 left-4 w-1/2 h-0.5 bg-primary z-0"
                      ></div>
                      <div class="flex justify-between relative z-10">
                        <!-- Step 1: Done -->
                        <div class="flex flex-col items-center gap-sm">
                          <div
                            class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center border-4 border-surface-container-lowest"
                          >
                            <span class="material-symbols-outlined text-[16px]"
                              >check</span
                            >
                          </div>
                          <span
                            class="font-label-md text-label-md text-on-surface"
                            >Reçu</span
                          >
                        </div>
                        <!-- Step 2: Active -->
                        <div class="flex flex-col items-center gap-sm">
                          <div
                            class="w-8 h-8 rounded-full bg-surface-container-lowest border-4 border-primary text-primary flex items-center justify-center"
                          >
                            <span
                              class="w-2 h-2 rounded-full bg-primary"
                            ></span>
                          </div>
                          <span
                            class="font-label-md text-label-md text-primary font-bold"
                            >En diagnostic</span
                          >
                        </div>
                        <!-- Step 3: Pending -->
                        <div class="flex flex-col items-center gap-sm">
                          <div
                            class="w-8 h-8 rounded-full bg-surface-container-highest border-4 border-surface-container-lowest text-outline flex items-center justify-center"
                          >
                            <span class="material-symbols-outlined text-[16px]"
                              >build</span
                            >
                          </div>
                          <span class="font-label-md text-label-md text-outline"
                            >Intervention</span
                          >
                        </div>
                        <!-- Step 4: Pending -->
                        <div class="flex flex-col items-center gap-sm">
                          <div
                            class="w-8 h-8 rounded-full bg-surface-container-highest border-4 border-surface-container-lowest text-outline flex items-center justify-center"
                          >
                            <span class="material-symbols-outlined text-[16px]"
                              >task_alt</span
                            >
                          </div>
                          <span class="font-label-md text-label-md text-outline"
                            >Résolu</span
                          >
                        </div>
                      </div>
                    </div>
                    <div
                      class="mt-lg bg-surface-container p-md rounded-lg border border-outline-variant"
                    >
                      <p
                        class="font-body-sm text-body-sm text-on-surface-variant flex items-start gap-sm"
                      >
                        <span
                          class="material-symbols-outlined text-primary text-[20px]"
                          >info</span
                        >
                        Une équipe technique a été assignée et est en route vers
                        la localisation indiquée. Temps estimé: 45 min.
                      </p>
                    </div>
                  </div>
                </div>
              </section>
            </div>
            <!-- Right Column: Quick Stats or Info -->
            <div class="flex flex-col gap-gutter">
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-lg"
              >
                <h3
                  class="font-headline-sm text-headline-sm font-bold text-on-surface mb-md"
                >
                  Résumé de compte
                </h3>
                <div class="flex flex-col gap-md">
                  <div
                    class="flex justify-between items-center py-sm border-b border-surface-container-highest"
                  >
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Déclarations totales</span
                    >
                    <span
                      class="font-headline-md text-headline-md font-bold text-on-surface"
                      >{{ $declarationsTotales }}</span
                    >
                  </div>
                  <div
                    class="flex justify-between items-center py-sm border-b border-surface-container-highest"
                  >
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Résolus ce mois</span
                    >
                    <span
                      class="font-headline-md text-headline-md font-bold text-on-surface"
                      >{{ $resolusCeMois }}</span
                    >
                  </div>
                  <div class="flex justify-between items-center py-sm">
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Qualité réseau</span
                    >
                    <span
                      class="text-primary font-label-md text-label-md bg-primary-fixed px-2 py-1 rounded-md"
                      >Optimale</span
                    >
                  </div>
                </div>
              </div>
              <!-- Map Placeholder Widget -->
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden flex-1 min-h-[200px] relative"
              >
                <div
                  class="bg-cover bg-center w-full h-full absolute inset-0"
                  data-alt="A highly detailed top-down view of a modern geographic information system map interface. The map displays a stylized urban grid in a high-contrast light mode aesthetic, with crisp grey roads on a very pale background. Several glowing red and blue markers indicate utility infrastructure nodes. The overall mood is technical, precise, and professional, typical of an enterprise dispatch dashboard."
                  style="
                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuAOn2zVewyIL5n_hxjulz4eEZb4IMvw9aMwtBXXMoD2Ct19ejRaEr9HyABq9bhE525iAkplU9a5_rWNUPKiOiT85wd-xcG7OwMzbUYU3VVWxtfZLWJ1QkeGn3_SboUkOJqS4LofBVuF6R05xMu4BmCk35aibRi8L4JI7XjJ3d8mRwzHGIhLU1p4mfi5LgZh16Xa2AS_Oa2CNWX1CtJYJ0wmxD6FxSQtJjrYqso7h3N_YEUFNRrVuzHvNsIRQytt3vR6HbfhPD_GRAcZ&quot;);
                  "
                ></div>
                <div
                  class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest/90 to-transparent flex items-end p-md"
                >
                  <span
                    class="font-label-md text-label-md text-on-surface font-bold bg-surface/80 backdrop-blur-sm px-2 py-1 rounded"
                    >Zone de couverture actuelle</span
                  >
                </div>
              </div>
            </div>
          </div>
          <!-- History Table Section -->
          <section
            class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden mt-sm"
          >
            <div
              class="border-b border-outline-variant px-lg py-md bg-surface-container-lowest flex justify-between items-center"
            >
              <h3
                class="font-headline-sm text-headline-sm font-bold text-on-surface"
              >
                Historique des déclarations
              </h3>
              <button
                class="text-primary font-label-md text-label-md flex items-center gap-xs hover:bg-surface-container-high px-3 py-2 rounded-lg transition-colors"
              >
                <span class="material-symbols-outlined text-[18px]"
                  >filter_list</span
                >
                Filtrer
              </button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr
                    class="bg-surface-container border-b border-outline-variant"
                  >
                    <th
                      class="px-lg py-sm font-label-md text-label-md text-outline uppercase tracking-wider"
                    >
                      ID Incident
                    </th>
                    <th
                      class="px-lg py-sm font-label-md text-label-md text-outline uppercase tracking-wider"
                    >
                      Date
                    </th>
                    <th
                      class="px-lg py-sm font-label-md text-label-md text-outline uppercase tracking-wider"
                    >
                      Type
                    </th>
                    <th
                      class="px-lg py-sm font-label-md text-label-md text-outline uppercase tracking-wider"
                    >
                      Statut
                    </th>
                  </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm text-on-surface">
                  <tr
                    class="border-b border-surface-container-highest hover:bg-surface-container-lowest transition-colors h-[48px]"
                  >
                    <td
                      class="px-lg py-sm font-code-sm text-on-surface-variant"
                    >
                      INC-2023-8102
                    </td>
                    <td class="px-lg py-sm">05 Sep 2023</td>
                    <td class="px-lg py-sm">Panne locale</td>
                    <td class="px-lg py-sm">
                      <span
                        class="bg-secondary-container text-on-secondary-container font-label-md text-[11px] px-2 py-1 rounded-full border border-outline-variant/30"
                        >Résolu</span
                      >
                    </td>
                  </tr>
                  <tr
                    class="bg-surface-container/30 border-b border-surface-container-highest hover:bg-surface-container-lowest transition-colors h-[48px]"
                  >
                    <td
                      class="px-lg py-sm font-code-sm text-on-surface-variant"
                    >
                      INC-2023-7934
                    </td>
                    <td class="px-lg py-sm">18 Aou 2023</td>
                    <td class="px-lg py-sm">Équipement dégradé</td>
                    <td class="px-lg py-sm">
                      <span
                        class="bg-secondary-container text-on-secondary-container font-label-md text-[11px] px-2 py-1 rounded-full border border-outline-variant/30"
                        >Résolu</span
                      >
                    </td>
                  </tr>
                  <tr
                    class="border-b border-surface-container-highest hover:bg-surface-container-lowest transition-colors h-[48px]"
                  >
                    <td
                      class="px-lg py-sm font-code-sm text-on-surface-variant"
                    >
                      INC-2023-7551
                    </td>
                    <td class="px-lg py-sm">02 Jul 2023</td>
                    <td class="px-lg py-sm">Fluctuation tension</td>
                    <td class="px-lg py-sm">
                      <span
                        class="bg-secondary-container text-on-secondary-container font-label-md text-[11px] px-2 py-1 rounded-full border border-outline-variant/30"
                        >Résolu</span
                      >
                    </td>
                  </tr>
                  <tr
                    class="bg-surface-container/30 hover:bg-surface-container-lowest transition-colors h-[48px]"
                  >
                    <td
                      class="px-lg py-sm font-code-sm text-on-surface-variant"
                    >
                      INC-2023-7120
                    </td>
                    <td class="px-lg py-sm">14 Jun 2023</td>
                    <td class="px-lg py-sm">Panne locale</td>
                    <td class="px-lg py-sm">
                      <span
                        class="bg-secondary-container text-on-secondary-container font-label-md text-[11px] px-2 py-1 rounded-full border border-outline-variant/30"
                        >Résolu</span
                      >
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
    </div>
    <script>
    setTimeout(() => {
        let message = document.getElementById('success-message');

        if (message) {
            message.style.display = "none";
        }
    }, 3000);
  </script>
  </body>
</html>
