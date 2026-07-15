<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Gestion des incidents - GridOps Pro</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap"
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
  <body class="bg-surface text-on-surface font-body-md min-h-screen flex">
    <!-- SideNavBar -->
    <nav
      class="bg-surface-container-lowest border-r border-outline-variant h-screen w-64 flex-shrink-0 flex flex-col py-lg px-md gap-sm hidden md:flex"
    >
      <div class="mb-lg">
        <h1 class="font-headline-md text-headline-md font-bold text-primary">
          GridOps Pro
        </h1>
        <p class="font-label-md text-label-md text-secondary">
          Enterprise Utility Manager
        </p>
      </div>
      <a
        class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
        data-icon="dashboard"
        href="#"
      >
        <span class="material-symbols-outlined">dashboard</span>
        Dashboard
      </a>
      <a
        class="flex items-center gap-sm p-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 transition-transform duration-150 scale-[0.98]"
        data-icon="warning"
        href="#"
      >
        <span class="material-symbols-outlined">warning</span>
        Incidents
      </a>
      <a
        class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
        data-icon="category"
        href="#"
      >
        <span class="material-symbols-outlined">category</span>
        Categories
      </a>
      <a
        class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
        data-icon="engineering"
        href="#"
      >
        <span class="material-symbols-outlined">engineering</span>
        Technical Agents
      </a>
      <a
        class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
        data-icon="group"
        href="#"
      >
        <span class="material-symbols-outlined">group</span>
        Users
      </a>
      <a
        class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
        data-icon="assessment"
        href="#"
      >
        <span class="material-symbols-outlined">assessment</span>
        Reports
      </a>
      <div class="mt-auto flex flex-col gap-sm">
        <a
          class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
          data-icon="account_circle"
          href="#"
        >
          <span class="material-symbols-outlined">account_circle</span>
          Profile
        </a>
        <a
          class="flex items-center gap-sm p-sm rounded-lg hover:bg-surface-container-high transition-colors text-secondary font-body-md"
          data-icon="logout"
          href="#"
        >
          <span class="material-symbols-outlined">logout</span>
          Logout
        </a>
      </div>
    </nav>
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen max-w-full overflow-hidden">
      <!-- TopNavBar -->
      <header
        class="bg-surface-container-lowest w-full h-16 border-b border-outline-variant shadow-sm flex justify-between items-center px-margin-desktop sticky top-0 z-50"
      >
        <div class="flex items-center gap-md">
          <button
            class="md:hidden text-on-surface-variant hover:bg-surface-container-high rounded-full p-2"
          >
            <span class="material-symbols-outlined">menu</span>
          </button>
          <div class="hidden md:flex items-center relative">
            <span
              class="material-symbols-outlined absolute left-sm text-outline"
              >search</span
            >
            <input
              class="pl-xl pr-sm py-xs border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none font-body-sm text-body-sm w-64"
              placeholder="Rechercher..."
              type="text"
            />
          </div>
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="text-on-surface-variant hover:bg-surface-container-high rounded-full p-2 transition-colors relative"
            data-icon="notifications"
          >
            <span class="material-symbols-outlined">notifications</span>
            <span
              class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"
            ></span>
          </button>
          <button
            class="text-on-surface-variant hover:bg-surface-container-high rounded-full p-2 transition-colors"
            data-icon="settings"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="w-8 h-8 rounded-full bg-secondary-container ml-md overflow-hidden border border-outline-variant"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional headshot of a corporate utility manager in light uniform, set against a bright, modern, white-themed office environment. Professional lighting."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBcAO2SmwQSkTDaM2uVBaIsMJgbjJxFQ89pAcROHhfDZ1jFp8mi4f_I-yv9YAFxF_vDLu5MVQWor6CRUKyH8mPxmiHgC6YEzpFYe55qiYwTH4gI-3gYyfWJsRTeX3QdlwOL3-mya09Laa96t-QxV0KIzQMypN382Efb78h4l7LtHU5gUtlK3Hu10PDm6mGBdPnGcPSOsXQ3kS6QUmhCc2kC7BjnYkrIKXF_WTC9bkzycOhybZx6-01V0Zb2syJTzv7wYUbCsgayTve"
            />
          </div>
        </div>
      </header>
      <!-- Canvas -->
      <main
        class="flex-1 p-margin-mobile md:p-margin-desktop overflow-auto bg-surface"
      >
        <!-- Header Section -->
        <div
          class="flex flex-col md:flex-row justify-between items-start md:items-center mb-lg gap-md"
        >
          <div>
            <h2
              class="font-headline-lg text-headline-lg text-on-background mb-xs"
            >
              Gestion des incidents
            </h2>
            <p class="font-body-md text-body-md text-secondary">
              Aperçu en temps réel des alertes du réseau.
            </p>
          </div>
          <div class="flex gap-sm w-full md:w-auto">
            <button
              class="flex-1 md:flex-none flex items-center justify-center gap-xs px-md py-sm border border-outline-variant text-secondary rounded-lg hover:bg-surface-container-high transition-colors font-label-md text-label-md bg-surface-container-lowest"
            >
              <span class="material-symbols-outlined text-[18px]"
                >download</span
              >
              Exporter
            </button>
            <button
              class="flex-1 md:flex-none flex items-center justify-center gap-xs px-md py-sm bg-[#0056B3] text-on-primary rounded-lg hover:bg-primary-container/90 transition-colors font-label-md text-label-md shadow-sm"
            >
              <span class="material-symbols-outlined text-[18px]">add</span>
              Nouvel incident
            </button>
          </div>
        </div>
        <!-- Filters & Search Bar -->
        <div
          class="bg-surface-container-lowest border border-outline-variant rounded-lg p-md mb-lg shadow-[0_4px_12px_rgba(0,0,0,0.02)] flex flex-col md:flex-row gap-md items-center justify-between"
        >
          <div class="relative w-full md:w-1/3">
            <span
              class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline"
              >search</span
            >
            <input
              class="w-full pl-xl pr-sm py-sm border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none font-body-sm text-body-sm transition-shadow"
              placeholder="Rechercher par ID, Titre..."
              type="text"
            />
          </div>
          <div
            class="flex gap-sm w-full md:w-auto overflow-x-auto pb-1 md:pb-0 hide-scrollbar"
          >
            <div class="flex items-center gap-xs">
              <span
                class="font-label-md text-label-md text-secondary whitespace-nowrap"
                >Statut:</span
              >
              <select
                class="border border-outline-variant rounded-lg py-sm px-md bg-surface font-body-sm text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"
              >
                <option>Tous</option>
                <option>En cours</option>
                <option>Résolu</option>
                <option>En attente</option>
              </select>
            </div>
            <div class="flex items-center gap-xs">
              <span
                class="font-label-md text-label-md text-secondary whitespace-nowrap"
                >Priorité:</span
              >
              <select
                class="border border-outline-variant rounded-lg py-sm px-md bg-surface font-body-sm text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"
              >
                <option>Toutes</option>
                <option>Critique</option>
                <option>Élevée</option>
                <option>Moyenne</option>
                <option>Basse</option>
              </select>
            </div>
            <button
              class="flex items-center justify-center p-sm border border-outline-variant rounded-lg hover:bg-surface-container-high transition-colors text-secondary"
              title="Plus de filtres"
            >
              <span class="material-symbols-outlined text-[20px]"
                >filter_list</span
              >
            </button>
          </div>
        </div>
        <!-- Data Table -->
        <div
          class="bg-surface-container-lowest border border-outline-variant rounded-lg shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden"
        >
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
              <thead>
                <tr
                  class="bg-surface-container-low border-b border-outline-variant"
                >
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold w-24"
                  >
                    ID
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Titre
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Catégorie
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Priorité
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Statut
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Agent Assigné
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold"
                  >
                    Date
                  </th>
                  <th
                    class="p-md font-label-md text-label-md text-secondary font-semibold text-center w-24"
                  >
                    Actions
                  </th>
                </tr>
              </thead>
              <tbody
                class="font-body-sm text-body-sm text-on-surface divide-y divide-outline-variant"
              >
                <!-- Row 1 -->
                <tr
                  class="hover:bg-surface-container-high transition-colors group"
                >
                  <td class="p-md font-code-sm text-code-sm text-secondary">
                    #INC-4921
                  </td>
                  <td class="p-md font-medium text-on-background">
                    Surcharge Transformateur Sub-Nord
                  </td>
                  <td class="p-md text-on-surface-variant">Électrique</td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-[#FFDAD6] text-[#93000A] font-label-md text-label-md gap-xs"
                    >
                      <span
                        class="w-2 h-2 rounded-full bg-[#BA1A1A] animate-pulse"
                      ></span>
                      Critique
                    </span>
                  </td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-md text-label-md"
                      >En cours</span
                    >
                  </td>
                  <td class="p-md flex items-center gap-xs">
                    <div
                      class="w-6 h-6 rounded-full bg-outline-variant overflow-hidden"
                    >
                      <img
                        class="w-full h-full object-cover"
                        data-alt="Small headshot portrait of a male field engineer wearing a hardhat in a bright setting."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKVoqfLNhhTYU3QgAV5vOqO0SkrdQZLJMCafsvvpxaZHzGhzYuo3Ug7xsdzmtYFC3DzZhrtBB1AYx6zdiLSt96bwcJROqDqoiwzRHtOB8nFooGTJXANtn1hf-IajdJOexLHUb2qr3DhnOy3bWAttjl-gaBCQ_W0_4g4yrIs-YE_SF1YsAdfuL3yCOsyPQIUyIqK9dcaqO46sEyrr6lSABs5_0tx3FClV04gPqdj4gkUC57z1qYngnL1gRIogelO9Gis7eM_uOS_An4"
                      />
                    </div>
                    M. Dubois
                  </td>
                  <td class="p-md text-on-surface-variant">
                    12 Oct 2023, 14:32
                  </td>
                  <td class="p-md text-center">
                    <button
                      class="text-secondary hover:text-primary transition-colors p-1"
                      title="Voir détails"
                    >
                      <span class="material-symbols-outlined text-[20px]"
                        >visibility</span
                      >
                    </button>
                  </td>
                </tr>
                <!-- Row 2 -->
                <tr
                  class="hover:bg-surface-container-high transition-colors bg-[#F8F9FA] group"
                >
                  <td class="p-md font-code-sm text-code-sm text-secondary">
                    #INC-4920
                  </td>
                  <td class="p-md font-medium text-on-background">
                    Coupure Ligne HT L-45
                  </td>
                  <td class="p-md text-on-surface-variant">Réseau</td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-[#FFDBCB] text-[#7B2F00] font-label-md text-label-md"
                      >Élevée</span
                    >
                  </td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-md text-label-md"
                      >Investig.</span
                    >
                  </td>
                  <td class="p-md flex items-center gap-xs">
                    <div
                      class="w-6 h-6 rounded-full bg-outline-variant overflow-hidden"
                    >
                      <img
                        class="w-full h-full object-cover"
                        data-alt="Small headshot portrait of a female operations technician in professional modern uniform."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJqX6WobGU49EkgfwlfRRSaC3R3395KZKqRRzjgh_XiN462cxfKnSBK9L_iOxZE3V4d8E6ucjUsr2K7QFGdUPOZohXbkNJRMHFLrD0xCQtwl3HqIYOVP-wkJLonpXJJd-1Iu9l4GdrozpZyUw_pivmyw2rJWMJ0gFXathCKledPrL3subNgjiWfIsPZ77mSPj_Dx2_xl57zbh-s5ummCLz_V0v4vGWGyCVf6ZbDEGF3NwuolaV3nme6NsBbDQLfdvG7nxbjpITxSpD"
                      />
                    </div>
                    S. Leroy
                  </td>
                  <td class="p-md text-on-surface-variant">
                    12 Oct 2023, 11:15
                  </td>
                  <td class="p-md text-center">
                    <button
                      class="text-secondary hover:text-primary transition-colors p-1"
                      title="Voir détails"
                    >
                      <span class="material-symbols-outlined text-[20px]"
                        >visibility</span
                      >
                    </button>
                  </td>
                </tr>
                <!-- Row 3 -->
                <tr
                  class="hover:bg-surface-container-high transition-colors group"
                >
                  <td class="p-md font-code-sm text-code-sm text-secondary">
                    #INC-4919
                  </td>
                  <td class="p-md font-medium text-on-background">
                    Anomalie Capteur Pression P-2
                  </td>
                  <td class="p-md text-on-surface-variant">Télémétrie</td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-surface-variant text-on-surface-variant font-label-md text-label-md"
                      >Moyenne</span
                    >
                  </td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-md text-label-md"
                      >En attente</span
                    >
                  </td>
                  <td class="p-md text-secondary italic">Non assigné</td>
                  <td class="p-md text-on-surface-variant">
                    11 Oct 2023, 09:45
                  </td>
                  <td class="p-md text-center">
                    <button
                      class="text-secondary hover:text-primary transition-colors p-1"
                      title="Voir détails"
                    >
                      <span class="material-symbols-outlined text-[20px]"
                        >visibility</span
                      >
                    </button>
                  </td>
                </tr>
                <!-- Row 4 -->
                <tr
                  class="hover:bg-surface-container-high transition-colors bg-[#F8F9FA] group"
                >
                  <td class="p-md font-code-sm text-code-sm text-secondary">
                    #INC-4918
                  </td>
                  <td class="p-md font-medium text-on-background">
                    Maintenance Préventive Pompe M-1
                  </td>
                  <td class="p-md text-on-surface-variant">Mécanique</td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-surface-container text-secondary font-label-md text-label-md"
                      >Basse</span
                    >
                  </td>
                  <td class="p-md">
                    <span
                      class="inline-flex items-center px-2 py-1 rounded-full bg-[#E6F4EA] text-[#137333] font-label-md text-label-md"
                      >Résolu</span
                    >
                  </td>
                  <td class="p-md flex items-center gap-xs">
                    <div
                      class="w-6 h-6 rounded-full bg-outline-variant overflow-hidden flex items-center justify-center text-[10px] text-white bg-primary"
                    >
                      J
                    </div>
                    J. Martin
                  </td>
                  <td class="p-md text-on-surface-variant">
                    10 Oct 2023, 16:20
                  </td>
                  <td class="p-md text-center">
                    <button
                      class="text-secondary hover:text-primary transition-colors p-1"
                      title="Voir détails"
                    >
                      <span class="material-symbols-outlined text-[20px]"
                        >visibility</span
                      >
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- Pagination -->
          <div
            class="border-t border-outline-variant p-sm flex items-center justify-between bg-surface-container-lowest"
          >
            <div class="font-body-sm text-body-sm text-secondary pl-sm">
              Affichage 1-4 de 128 incidents
            </div>
            <div class="flex items-center gap-xs pr-sm">
              <button
                class="p-1 rounded hover:bg-surface-container-high text-secondary disabled:opacity-50"
                disabled=""
              >
                <span class="material-symbols-outlined">chevron_left</span>
              </button>
              <button
                class="w-8 h-8 rounded bg-primary-container/10 text-primary font-label-md text-label-md flex items-center justify-center"
              >
                1
              </button>
              <button
                class="w-8 h-8 rounded hover:bg-surface-container-high text-secondary font-label-md text-label-md flex items-center justify-center"
              >
                2
              </button>
              <button
                class="w-8 h-8 rounded hover:bg-surface-container-high text-secondary font-label-md text-label-md flex items-center justify-center"
              >
                3
              </button>
              <span class="text-secondary px-1">...</span>
              <button
                class="w-8 h-8 rounded hover:bg-surface-container-high text-secondary font-label-md text-label-md flex items-center justify-center"
              >
                12
              </button>
              <button
                class="p-1 rounded hover:bg-surface-container-high text-secondary"
              >
                <span class="material-symbols-outlined">chevron_right</span>
              </button>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
