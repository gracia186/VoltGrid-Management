<!doctype html>

<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Tableau de bord Agent - GridOps Pro</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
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
  </head>
  <body
    class="bg-background text-on-background font-body-md antialiased flex h-screen overflow-hidden"
  >
    <!-- SideNavBar -->
    <aside
      class="bg-surface-container-lowest dark:bg-surface-container-low h-screen w-64 flex-shrink-0 border-r border-outline-variant dark:border-outline flex flex-col py-lg px-md gap-sm hidden md:flex"
    >
      <div class="mb-lg px-sm">
        <h1
          class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed"
        >
          GridOps Pro
        </h1>
        <p class="font-body-sm text-body-sm text-secondary mt-xs">
          Enterprise Utility Manager
        </p>
      </div>
      <nav class="flex-1 space-y-sm">
        <!-- Active Tab -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors active:scale-[0.98] transition-transform duration-150"
          href="#"
        >
          <span
            class="material-symbols-outlined"
            data-icon="engineering"
            data-weight="fill"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >engineering</span
          >
          <span class="font-label-md text-label-md">Technical Agents</span>
        </a>
        <!-- Inactive Tabs -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="dashboard"
            >dashboard</span
          >
          <span class="font-label-md text-label-md">Dashboard</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="warning"
            >warning</span
          >
          <span class="font-label-md text-label-md">Incidents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="category"
            >category</span
          >
          <span class="font-label-md text-label-md">Categories</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="group">group</span>
          <span class="font-label-md text-label-md">Users</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="assessment"
            >assessment</span
          >
          <span class="font-label-md text-label-md">Reports</span>
        </a>
      </nav>
      <div class="mt-auto pt-md border-t border-outline-variant space-y-sm">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="account_circle"
            >account_circle</span
          >
          <span class="font-label-md text-label-md">Profile</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span class="font-label-md text-label-md">Logout</span>
        </a>
      </div>
    </aside>
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-surface">
      <!-- TopNavBar -->
      <header
        class="bg-surface-container-lowest dark:bg-surface-container-low w-full h-16 shadow-sm dark:shadow-none flex justify-between items-center px-margin-desktop sticky top-0 z-50"
      >
        <div class="flex items-center gap-md md:hidden">
          <h1
            class="font-headline-sm text-headline-sm font-extrabold text-primary dark:text-primary-fixed"
          >
            GridOps Pro
          </h1>
        </div>
        <div
          class="hidden md:flex flex-1 items-center max-w-md bg-surface-container-highest rounded-lg px-md py-xs border border-outline-variant"
        >
          <span class="material-symbols-outlined text-on-surface-variant mr-sm"
            >search</span
          >
          <input
            class="bg-transparent border-none w-full text-body-md font-body-md text-on-surface focus:ring-0 placeholder-on-surface-variant"
            placeholder="Rechercher..."
            type="text"
          />
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors active:opacity-80"
          >
            <span class="material-symbols-outlined" data-icon="notifications"
              >notifications</span
            >
          </button>
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors active:opacity-80"
          >
            <span class="material-symbols-outlined" data-icon="settings"
              >settings</span
            >
          </button>
          <div
            class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center ml-sm overflow-hidden"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional headshot of a technical utility agent in uniform, bright lighting, corporate white-label style, isolated on a light grey background."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuC81xkLtUtj2KDOSfpcEitsPmkTUfCrqhoKFZXGM5IPmHyM0MTIhNgpYUTCBVtB880Rr6axheaiETIsi7TqJtKMOxS5JzHhBHE5GJoxiBU1kkAO2oBYmWdhOFg3nN6bdAZrk5LGkpmL8OA275rWeXD0I76T2sPnKPNExLytcZMkJjmQXwLq4HVkQ6d6hyB8D32MJIfDyjq9DfrWvtqGpwwjavMDqosXHNfuMM1xjvmXwvqk24JK3cvx5oEIj3IpOm6yccLpxI_VReEt"
            />
          </div>
        </div>
      </header>
      <!-- Canvas -->
      <div class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop">
        <div class="max-w-7xl mx-auto space-y-lg">
          <!-- Page Header -->
          <div>
            <h2
              class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface"
            >
              Tableau de bord Agent
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-xs">
              Aperçu quotidien et interventions assignées.
            </p>
          </div>
          <!-- Urgent Highlight Card -->
          <div
            class="bg-error-container rounded-lg border border-error/20 p-lg shadow-[0_4px_12px_rgba(186,26,26,0.1)] flex flex-col md:flex-row items-start md:items-center justify-between gap-md relative overflow-hidden"
          >
            <div
              class="absolute inset-0 bg-gradient-to-r from-error/5 to-transparent pointer-events-none"
            ></div>
            <div class="flex items-start gap-md relative z-10">
              <div
                class="w-12 h-12 rounded-full bg-error text-on-error flex items-center justify-center flex-shrink-0 shadow-sm"
              >
                <span
                  class="material-symbols-outlined"
                  data-icon="warning"
                  data-weight="fill"
                  style="font-variation-settings: &quot;FILL&quot; 1"
                  >warning</span
                >
              </div>
              <div>
                <h3
                  class="font-headline-sm text-headline-sm text-on-error-container"
                >
                  Intervention Critique Requise
                </h3>
                <p
                  class="font-body-md text-body-md text-on-error-container/80 mt-xs"
                >
                  Défaillance du transformateur principal - Secteur Nord.
                  Réponse immédiate nécessaire.
                </p>
                <div class="flex gap-sm mt-sm">
                  <span
                    class="bg-error text-on-error px-2 py-1 rounded font-label-md text-label-md flex items-center gap-xs"
                  >
                    <span
                      class="w-2 h-2 rounded-full bg-on-error animate-pulse"
                    ></span>
                    CRITIQUE
                  </span>
                  <span
                    class="bg-surface/50 text-on-error-container px-2 py-1 rounded font-label-md text-label-md"
                    >ID: INC-8492</span
                  >
                </div>
              </div>
            </div>
            <button
              class="bg-error text-on-error hover:bg-error/90 font-label-md text-label-md px-lg py-md rounded-lg transition-colors whitespace-nowrap shadow-sm relative z-10 w-full md:w-auto"
            >
              Voir les détails
            </button>
          </div>
          <!-- Stats Bento Grid -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-md md:gap-gutter">
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
            >
              <div class="flex justify-between items-start mb-md">
                <h3
                  class="font-label-md text-label-md text-secondary uppercase tracking-wider"
                >
                  Interventions Terminées
                </h3>
                <span class="material-symbols-outlined text-secondary"
                  >check_circle</span
                >
              </div>
              <div class="flex items-baseline gap-sm">
                <span class="font-display-lg text-display-lg text-on-surface"
                  >12</span
                >
                <span class="font-body-sm text-body-sm text-primary"
                  >+3 aujourd'hui</span
                >
              </div>
            </div>
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
            >
              <div class="flex justify-between items-start mb-md">
                <h3
                  class="font-label-md text-label-md text-secondary uppercase tracking-wider"
                >
                  Interventions à Venir
                </h3>
                <span class="material-symbols-outlined text-secondary"
                  >schedule</span
                >
              </div>
              <div class="flex items-baseline gap-sm">
                <span class="font-display-lg text-display-lg text-on-surface"
                  >5</span
                >
                <span class="font-body-sm text-body-sm text-on-surface-variant"
                  >Reste de la journée</span
                >
              </div>
            </div>
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
            >
              <div class="flex justify-between items-start mb-md">
                <h3
                  class="font-label-md text-label-md text-secondary uppercase tracking-wider"
                >
                  Temps Moyen de Résolution
                </h3>
                <span class="material-symbols-outlined text-secondary"
                  >timer</span
                >
              </div>
              <div class="flex items-baseline gap-sm">
                <span class="font-display-lg text-display-lg text-on-surface"
                  >45m</span
                >
                <span class="font-body-sm text-body-sm text-on-surface-variant"
                  >-5m vs hier</span
                >
              </div>
            </div>
          </div>
          <!-- Assigned Incidents List -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)] overflow-hidden"
          >
            <div
              class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-bright"
            >
              <h3 class="font-headline-sm text-headline-sm text-on-surface">
                Mes incidents assignés
              </h3>
              <button
                class="text-primary hover:bg-primary-container/10 p-2 rounded-lg transition-colors flex items-center gap-xs font-label-md text-label-md"
              >
                <span class="material-symbols-outlined" data-icon="filter_list"
                  >filter_list</span
                >
                Filtrer
              </button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr
                    class="bg-surface-container-low border-b border-outline-variant"
                  >
                    <th
                      class="p-md font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider"
                    >
                      ID Incident
                    </th>
                    <th
                      class="p-md font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider"
                    >
                      Priorité
                    </th>
                    <th
                      class="p-md font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider"
                    >
                      Description
                    </th>
                    <th
                      class="p-md font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider"
                    >
                      Localisation
                    </th>
                    <th
                      class="p-md font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider text-right"
                    >
                      Action
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr
                    class="hover:bg-surface-container-high transition-colors group h-[48px]"
                  >
                    <td
                      class="p-md font-code-sm text-code-sm text-on-surface-variant"
                    >
                      INC-8493
                    </td>
                    <td class="p-md">
                      <span
                        class="bg-primary-container text-on-primary-container px-2 py-1 rounded font-label-md text-label-md"
                        >Haute</span
                      >
                    </td>
                    <td class="p-md font-body-sm text-body-sm text-on-surface">
                      Réinitialisation de disjoncteur
                    </td>
                    <td
                      class="p-md font-body-sm text-body-sm text-on-surface-variant flex items-center gap-xs"
                    >
                      <span class="material-symbols-outlined text-[16px]"
                        >location_on</span
                      >
                      Sous-station B
                    </td>
                    <td class="p-md text-right">
                      <button
                        class="text-primary hover:text-primary-fixed-dim font-label-md text-label-md"
                      >
                        Gérer
                      </button>
                    </td>
                  </tr>
                  <tr
                    class="bg-surface-bright hover:bg-surface-container-high transition-colors group h-[48px]"
                  >
                    <td
                      class="p-md font-code-sm text-code-sm text-on-surface-variant"
                    >
                      INC-8494
                    </td>
                    <td class="p-md">
                      <span
                        class="bg-surface-variant text-on-surface-variant px-2 py-1 rounded font-label-md text-label-md"
                        >Moyenne</span
                      >
                    </td>
                    <td class="p-md font-body-sm text-body-sm text-on-surface">
                      Inspection de ligne
                    </td>
                    <td
                      class="p-md font-body-sm text-body-sm text-on-surface-variant flex items-center gap-xs"
                    >
                      <span class="material-symbols-outlined text-[16px]"
                        >location_on</span
                      >
                      Rue Principale
                    </td>
                    <td class="p-md text-right">
                      <button
                        class="text-primary hover:text-primary-fixed-dim font-label-md text-label-md"
                      >
                        Gérer
                      </button>
                    </td>
                  </tr>
                  <tr
                    class="hover:bg-surface-container-high transition-colors group h-[48px]"
                  >
                    <td
                      class="p-md font-code-sm text-code-sm text-on-surface-variant"
                    >
                      INC-8495
                    </td>
                    <td class="p-md">
                      <span
                        class="bg-surface-variant text-on-surface-variant px-2 py-1 rounded font-label-md text-label-md"
                        >Basse</span
                      >
                    </td>
                    <td class="p-md font-body-sm text-body-sm text-on-surface">
                      Maintenance préventive
                    </td>
                    <td
                      class="p-md font-body-sm text-body-sm text-on-surface-variant flex items-center gap-xs"
                    >
                      <span class="material-symbols-outlined text-[16px]"
                        >location_on</span
                      >
                      Zone Est
                    </td>
                    <td class="p-md text-right">
                      <button
                        class="text-primary hover:text-primary-fixed-dim font-label-md text-label-md"
                      >
                        Gérer
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>
