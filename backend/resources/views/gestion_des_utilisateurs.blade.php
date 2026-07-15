<!doctype html>

<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Gestion des utilisateurs - GridOps Pro</title>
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
    <style>
      body {
        font-family: "Inter", sans-serif;
        background-color: #f9f9ff;
      }
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
    </style>
  </head>
  <body
    class="bg-background text-on-background antialiased flex h-screen overflow-hidden"
  >
    <!-- SideNavBar -->
    <nav
      class="bg-surface-container-lowest dark:bg-surface-container-low border-r border-outline-variant dark:border-outline h-screen w-64 flex-shrink-0 flex flex-col py-lg px-md gap-sm hidden md:flex"
    >
      <div class="mb-lg px-sm">
        <h1
          class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed"
        >
          GridOps Pro
        </h1>
        <p class="font-label-md text-label-md text-secondary">
          Enterprise Utility Manager
        </p>
      </div>
      <div class="flex-1 overflow-y-auto flex flex-col gap-xs">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">dashboard</span>
          Dashboard
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">warning</span>
          Incidents
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">category</span>
          Categories
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">engineering</span>
          Technical Agents
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors scale-[0.98] transition-transform duration-150"
          href="#"
        >
          <span
            class="material-symbols-outlined"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >group</span
          >
          Users
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">assessment</span>
          Reports
        </a>
      </div>
      <div
        class="mt-auto border-t border-outline-variant/50 pt-sm flex flex-col gap-xs"
      >
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">account_circle</span>
          Profile
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-error"
          href="#"
        >
          <span class="material-symbols-outlined">logout</span>
          Logout
        </a>
      </div>
    </nav>
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- TopNavBar -->
      <header
        class="bg-surface-container-lowest dark:bg-surface-container-low shadow-sm dark:shadow-none w-full h-16 flex justify-between items-center px-margin-desktop sticky top-0 z-50"
      >
        <div class="flex items-center gap-md">
          <button
            class="md:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full"
          >
            <span class="material-symbols-outlined">menu</span>
          </button>
          <h2
            class="font-headline-sm text-headline-sm font-extrabold text-primary dark:text-primary-fixed md:hidden"
          >
            GridOps Pro
          </h2>
        </div>
        <div
          class="flex-1 max-w-xl mx-lg hidden md:flex items-center bg-surface-container rounded-full px-4 py-2 border border-outline-variant focus-within:ring-2 focus-within:ring-primary-container/25 focus-within:border-primary-container transition-all"
        >
          <span class="material-symbols-outlined text-outline mr-2"
            >search</span
          >
          <input
            class="bg-transparent border-none outline-none w-full text-body-md text-on-surface placeholder:text-outline p-0 focus:ring-0"
            placeholder="Rechercher des utilisateurs..."
            type="text"
          />
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="p-2 text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full transition-colors"
          >
            <span class="material-symbols-outlined">notifications</span>
          </button>
          <button
            class="p-2 text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full transition-colors"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="w-8 h-8 rounded-full overflow-hidden ml-2 border border-outline-variant bg-surface-container-high"
          >
            <img
              class="w-full h-full object-cover"
              data-alt="Professional headshot of a corporate user administrator, sharp focus, modern office background, soft natural lighting, high resolution, corporate aesthetic, subtle smile, wearing a dark blazer over a light shirt."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_alh1knOxLCBEQUO97P9fUOEXqkG07mAwniaAr3pwztIDFrn70uRAlb6Kul5fsBxdx1ve1Z5WWa9MLBCr8DHLV6S5SkiFeZedfxzq2FGhcZyfBS8pUH_qevsz7f4ZDLoCMVOuSClE8VEkhuweQJCWM9YDfREUgICdWCm4vnfYnoARIxrr5FtXLHlIuYoWtd1l9e2Hl-4wJml8F4ckB0ugJK_Fd4jA65e0nPP7UtdoSD2zM1ThNcH_foEPBcEBlYJe6WA9ijIcbIqi"
            />
          </div>
        </div>
      </header>
      <!-- Canvas -->
      <main
        class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop bg-background"
      >
        <div class="max-w-[1400px] mx-auto space-y-lg">
          <!-- Page Header -->
          <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-md"
          >
            <div>
              <h1
                class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-background"
              >
                Gestion des utilisateurs
              </h1>
              <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                Gérez les accès, rôles et statuts de votre personnel.
              </p>
            </div>
            <button
              class="bg-primary-container hover:bg-surface-tint text-on-primary px-lg py-2.5 rounded-lg font-label-md text-label-md uppercase tracking-wider flex items-center gap-2 shadow-sm transition-colors self-start sm:self-auto"
            >
              <span class="material-symbols-outlined text-[18px]">add</span>
              Ajouter un utilisateur
            </button>
          </div>
          <!-- Filters & Search Bar (Mobile/Tablet focus, secondary on desktop) -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md shadow-[0_4px_12px_rgba(0,0,0,0.02)] flex flex-col lg:flex-row gap-md items-center justify-between"
          >
            <div
              class="w-full lg:w-1/3 flex items-center bg-surface-container rounded-lg px-3 py-2 border border-outline-variant/50 focus-within:border-primary-container transition-all"
            >
              <span
                class="material-symbols-outlined text-outline mr-2 text-[20px]"
                >search</span
              >
              <input
                class="bg-transparent border-none outline-none w-full text-body-md text-on-surface placeholder:text-outline p-0 focus:ring-0"
                placeholder="Rechercher par nom, email..."
                type="text"
              />
            </div>
            <div
              class="w-full lg:w-auto flex items-center gap-md overflow-x-auto pb-1 lg:pb-0 hide-scrollbar"
            >
              <span
                class="font-label-md text-label-md text-on-surface-variant whitespace-nowrap"
                >Filtrer par Rôle:</span
              >
              <button
                class="px-3 py-1.5 rounded-full bg-primary-container/10 text-primary-container border border-primary-container/20 font-label-md text-label-md whitespace-nowrap"
              >
                Tous
              </button>
              <button
                class="px-3 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant border border-outline-variant/50 font-label-md text-label-md whitespace-nowrap transition-colors"
              >
                Admin
              </button>
              <button
                class="px-3 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant border border-outline-variant/50 font-label-md text-label-md whitespace-nowrap transition-colors"
              >
                Agent
              </button>
              <button
                class="px-3 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant border border-outline-variant/50 font-label-md text-label-md whitespace-nowrap transition-colors"
              >
                Client
              </button>
            </div>
          </div>
          <!-- User Table Card -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden"
          >
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr
                    class="border-b border-outline-variant bg-surface-container-low/50"
                  >
                    <th
                      class="py-3 px-md font-label-md text-label-md text-on-surface-variant uppercase"
                    >
                      Utilisateur
                    </th>
                    <th
                      class="py-3 px-md font-label-md text-label-md text-on-surface-variant uppercase"
                    >
                      Contact
                    </th>
                    <th
                      class="py-3 px-md font-label-md text-label-md text-on-surface-variant uppercase"
                    >
                      Rôle
                    </th>
                    <th
                      class="py-3 px-md font-label-md text-label-md text-on-surface-variant uppercase"
                    >
                      Statut
                    </th>
                    <th
                      class="py-3 px-md font-label-md text-label-md text-on-surface-variant uppercase text-right"
                    >
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50">
                  <!-- Row 1 -->
                  <tr
                    class="hover:bg-surface-container-low/30 transition-colors group"
                  >
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-3">
                        <div
                          class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold text-body-lg"
                        >
                          JD
                        </div>
                        <div>
                          <div
                            class="font-body-md text-on-surface font-semibold"
                          >
                            Jean Dupont
                          </div>
                        </div>
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <div class="font-body-sm text-on-surface">
                        jean.dupont@gridops.fr
                      </div>
                      <div class="font-body-sm text-secondary">
                        +33 6 12 34 56 78
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <span
                        class="inline-flex items-center px-2 py-1 rounded-md bg-surface-dim text-on-surface-variant font-code-sm text-code-sm"
                        >Admin</span
                      >
                    </td>
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-[#198754]"></div>
                        <span class="font-body-sm text-on-surface">Actif</span>
                      </div>
                    </td>
                    <td class="py-3 px-md text-right">
                      <button
                        class="p-1.5 text-secondary hover:text-primary hover:bg-primary-fixed rounded transition-colors"
                        title="Modifier"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >edit</span
                        >
                      </button>
                      <button
                        class="p-1.5 text-secondary hover:text-error hover:bg-error-container rounded transition-colors ml-1"
                        title="Supprimer"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >delete</span
                        >
                      </button>
                    </td>
                  </tr>
                  <!-- Row 2 -->
                  <tr
                    class="bg-surface-bright hover:bg-surface-container-low/30 transition-colors group"
                  >
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-3">
                        <div
                          class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center font-bold text-body-lg"
                        >
                          ML
                        </div>
                        <div>
                          <div
                            class="font-body-md text-on-surface font-semibold"
                          >
                            Marie Leroy
                          </div>
                        </div>
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <div class="font-body-sm text-on-surface">
                        m.leroy@tech.gridops.fr
                      </div>
                      <div class="font-body-sm text-secondary">
                        +33 7 89 01 23 45
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <span
                        class="inline-flex items-center px-2 py-1 rounded-md bg-surface-dim text-on-surface-variant font-code-sm text-code-sm"
                        >Agent</span
                      >
                    </td>
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-[#198754]"></div>
                        <span class="font-body-sm text-on-surface">Actif</span>
                      </div>
                    </td>
                    <td class="py-3 px-md text-right">
                      <button
                        class="p-1.5 text-secondary hover:text-primary hover:bg-primary-fixed rounded transition-colors"
                        title="Modifier"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >edit</span
                        >
                      </button>
                      <button
                        class="p-1.5 text-secondary hover:text-error hover:bg-error-container rounded transition-colors ml-1"
                        title="Supprimer"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >delete</span
                        >
                      </button>
                    </td>
                  </tr>
                  <!-- Row 3 -->
                  <tr
                    class="hover:bg-surface-container-low/30 transition-colors group"
                  >
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-3">
                        <div
                          class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant border border-outline-variant flex items-center justify-center font-bold text-body-lg"
                        >
                          PB
                        </div>
                        <div>
                          <div
                            class="font-body-md text-secondary font-semibold"
                          >
                            Pierre Bernard
                          </div>
                        </div>
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <div class="font-body-sm text-secondary">
                        p.bernard@client.com
                      </div>
                      <div class="font-body-sm text-outline">
                        +33 6 55 44 33 22
                      </div>
                    </td>
                    <td class="py-3 px-md">
                      <span
                        class="inline-flex items-center px-2 py-1 rounded-md bg-surface-dim text-on-surface-variant font-code-sm text-code-sm"
                        >Client</span
                      >
                    </td>
                    <td class="py-3 px-md">
                      <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-outline"></div>
                        <span class="font-body-sm text-secondary">Inactif</span>
                      </div>
                    </td>
                    <td class="py-3 px-md text-right">
                      <button
                        class="p-1.5 text-secondary hover:text-primary hover:bg-primary-fixed rounded transition-colors"
                        title="Modifier"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >edit</span
                        >
                      </button>
                      <button
                        class="p-1.5 text-secondary hover:text-error hover:bg-error-container rounded transition-colors ml-1"
                        title="Supprimer"
                      >
                        <span class="material-symbols-outlined text-[20px]"
                          >delete</span
                        >
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- Pagination -->
            <div
              class="border-t border-outline-variant bg-surface-container-lowest p-sm px-md flex items-center justify-between"
            >
              <span class="font-body-sm text-secondary"
                >Affichage de 1 à 3 sur 24 utilisateurs</span
              >
              <div class="flex gap-1">
                <button
                  class="p-1 text-outline hover:text-on-surface hover:bg-surface-container rounded disabled:opacity-50"
                  disabled=""
                >
                  <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button
                  class="p-1 px-3 text-on-primary bg-primary-container rounded font-label-md"
                >
                  1
                </button>
                <button
                  class="p-1 px-3 text-on-surface hover:bg-surface-container rounded font-label-md"
                >
                  2
                </button>
                <button
                  class="p-1 px-3 text-on-surface hover:bg-surface-container rounded font-label-md"
                >
                  3
                </button>
                <button
                  class="p-1 text-on-surface hover:bg-surface-container rounded"
                >
                  <span class="material-symbols-outlined">chevron_right</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <style>
      .hide-scrollbar::-webkit-scrollbar {
        display: none;
      }
      .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
      }
    </style>
  </body>
</html>
