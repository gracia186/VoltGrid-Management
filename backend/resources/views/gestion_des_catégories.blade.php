<!DOCTYPE html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Gestion des Catégories - GridOps Pro</title>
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
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <style>
      @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap");
    </style>
  </head>
  <body class="bg-background text-on-background font-body-md min-h-screen flex">
    <!-- SideNavBar -->
    <nav
      class="bg-surface-container-lowest border-r border-outline-variant h-screen w-64 flex-shrink-0 flex flex-col py-lg px-md gap-sm hidden md:flex"
    >
      <div class="mb-xl flex items-center gap-sm">
        <div
          class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary font-headline-sm"
        >
          <span
            class="material-symbols-outlined"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >grid_view</span
          >
        </div>
        <div>
          <h1 class="font-headline-sm text-headline-sm font-bold text-primary">
            GridOps Pro
          </h1>
          <p class="font-label-md text-label-md text-secondary">
            Enterprise Utility Manager
          </p>
        </div>
      </div>
      <div class="flex flex-col gap-xs flex-1">
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">dashboard</span>
          <span>Dashboard</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">warning</span>
          <span>Incidents</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 transition-transform duration-150"
          href="#"
        >
          <span class="material-symbols-outlined">category</span>
          <span>Categories</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">engineering</span>
          <span>Technical Agents</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">group</span>
          <span>Users</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">assessment</span>
          <span>Reports</span>
        </a>
      </div>
      <div
        class="mt-auto flex flex-col gap-xs pt-md border-t border-outline-variant"
      >
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">account_circle</span>
          <span>Profile</span>
        </a>
        <a
          class="flex items-center gap-sm px-md py-sm rounded-lg text-error font-body-md hover:bg-error-container transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </nav>
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- TopNavBar -->
      <header
        class="bg-surface-container-lowest w-full h-16 border-b border-outline-variant shadow-sm flex justify-between items-center px-margin-desktop sticky top-0 z-50"
      >
        <div class="flex items-center gap-md">
          <button
            class="md:hidden text-on-surface-variant p-2 rounded-full hover:bg-surface-container-high"
          >
            <span class="material-symbols-outlined">menu</span>
          </button>
          <div
            class="font-headline-sm text-headline-sm font-extrabold text-primary md:hidden"
          >
            GridOps Pro
          </div>
          <div class="hidden md:flex relative items-center">
            <span
              class="material-symbols-outlined absolute left-3 text-on-surface-variant"
              >search</span
            >
            <input
              class="pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary w-64"
              placeholder="Rechercher..."
              type="text"
            />
          </div>
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="text-on-surface-variant hover:bg-surface-container-high rounded-full p-2 transition-colors"
          >
            <span class="material-symbols-outlined">notifications</span>
          </button>
          <button
            class="text-on-surface-variant hover:bg-surface-container-high rounded-full p-2 transition-colors"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="w-8 h-8 rounded-full bg-primary-container overflow-hidden ml-md border border-outline-variant cursor-pointer"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional headshot portrait of a utility system administrator. The image features a middle-aged individual wearing a neat, high-visibility vest over a collared shirt. The lighting is bright and even, typical of a modern corporate office environment. The background is a slightly blurred, light-colored modern office space, conveying a sense of corporate professionalism and reliability."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5tPpxrbFbqFS3iaviERZigJ_cmMJqzY2P3u-BDa3hcKvSmqXopkLarn-kMm7sdNRB01PGu91yo1X00hiX0gQ0JX3ItGefn3HacgCMVS6b_gkAT-sljZyBGggSiMwB6lb2hTO-btGe2e0hR-tkClk7AtnWmuTt8B3OPoqhbBTuVxjZfNHlrsmw1JSfpq6crPSq2Mg3zyfi4EFCGfRyn7v9jO7W3mcZCHuj07RGNLMKCqqimapv7x66-LWDPHx3jP0RHEnXsdsxk0dz"
            />
          </div>
        </div>
      </header>
      <!-- Page Content -->
      <main
        class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop bg-surface"
      >
        <div class="max-w-7xl mx-auto space-y-lg">
          <!-- Page Header -->
          <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-md"
          >
            <div>
              <h2
                class="font-headline-lg text-headline-lg font-bold text-on-background"
              >
                Gestion des catégories
              </h2>
              <p
                class="font-body-md text-body-md text-on-surface-variant mt-xs"
              >
                Superviser et configurer les classifications d'incidents du
                réseau.
              </p>
            </div>
            <button
              class="bg-primary text-on-primary font-label-md text-label-md px-lg py-sm rounded-lg shadow-sm hover:bg-primary/90 transition-colors flex items-center gap-xs w-full sm:w-auto justify-center"
            >
              <span class="material-symbols-outlined" style="font-size: 18px"
                >add</span
              >
              Ajouter une catégorie
            </button>
          </div>
          <!-- Stats Overview -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg flex items-center gap-md"
            >
              <div
                class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center text-primary"
              >
                <span
                  class="material-symbols-outlined"
                  style="font-variation-settings: &quot;FILL&quot; 1"
                  >dataset</span
                >
              </div>
              <div>
                <p
                  class="font-label-md text-label-md text-secondary uppercase tracking-wider"
                >
                  Total Catégories
                </p>
                <p
                  class="font-headline-md text-headline-md font-bold text-on-background"
                >
                  12
                </p>
              </div>
            </div>
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg flex items-center gap-md"
            >
              <div
                class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center text-error"
              >
                <span
                  class="material-symbols-outlined"
                  style="font-variation-settings: &quot;FILL&quot; 1"
                  >warning</span
                >
              </div>
              <div>
                <p
                  class="font-label-md text-label-md text-secondary uppercase tracking-wider"
                >
                  Incidents Actifs
                </p>
                <p
                  class="font-headline-md text-headline-md font-bold text-on-background"
                >
                  34
                </p>
              </div>
            </div>
          </div>
          <!-- Categories List -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden"
          >
            <div
              class="p-md border-b border-outline-variant bg-surface-container-low flex justify-between items-center"
            >
              <h3
                class="font-headline-sm text-headline-sm font-semibold text-on-background"
              >
                Catégories Actives
              </h3>
              <div class="relative">
                <span
                  class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm"
                  >filter_list</span
                >
                <select
                  class="pl-9 pr-8 py-1.5 bg-surface-container-lowest border border-outline-variant rounded-md font-body-sm text-body-sm text-on-surface-variant focus:outline-none focus:border-primary appearance-none cursor-pointer"
                >
                  <option>Tous les statuts</option>
                  <option>Actif</option>
                  <option>Inactif</option>
                </select>
              </div>
            </div>
            <div class="divide-y divide-outline-variant">
              <!-- Category Row 1 -->
              <div
                class="p-lg flex flex-col md:flex-row md:items-center justify-between gap-md hover:bg-surface-bright transition-colors group"
              >
                <div class="flex items-start gap-md">
                  <div
                    class="w-10 h-10 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center mt-1"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="font-variation-settings: &quot;FILL&quot; 1"
                      >bolt</span
                    >
                  </div>
                  <div>
                    <h4
                      class="font-headline-sm text-headline-sm font-semibold text-on-background"
                    >
                      Électrique
                    </h4>
                    <p
                      class="font-body-sm text-body-sm text-on-surface-variant mt-xs max-w-xl"
                    >
                      Pannes de transformateurs, ruptures de lignes haute
                      tension, et problèmes d'alimentation générale.
                    </p>
                    <div class="flex items-center gap-xs mt-sm">
                      <span
                        class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-secondary-container/50 text-on-secondary-container font-label-md text-xs"
                      >
                        <span class="material-symbols-outlined text-[14px]"
                          >confirmation_number</span
                        >
                        15 incidents en cours
                      </span>
                    </div>
                  </div>
                </div>
                <div
                  class="flex items-center gap-sm md:opacity-0 group-hover:opacity-100 transition-opacity"
                >
                  <button
                    class="p-2 text-secondary hover:text-primary hover:bg-primary-container/10 rounded-md transition-colors"
                    title="Éditer"
                  >
                    <span class="material-symbols-outlined">edit</span>
                  </button>
                  <button
                    class="p-2 text-secondary hover:text-error hover:bg-error-container/50 rounded-md transition-colors"
                    title="Supprimer"
                  >
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </div>
              </div>
              <!-- Category Row 2 -->
              <div
                class="p-lg flex flex-col md:flex-row md:items-center justify-between gap-md hover:bg-surface-bright transition-colors group bg-surface-container-low/30"
              >
                <div class="flex items-start gap-md">
                  <div
                    class="w-10 h-10 rounded-lg bg-tertiary-container/20 text-tertiary flex items-center justify-center mt-1"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="font-variation-settings: &quot;FILL&quot; 1"
                      >router</span
                    >
                  </div>
                  <div>
                    <h4
                      class="font-headline-sm text-headline-sm font-semibold text-on-background"
                    >
                      Réseau &amp; Télécom
                    </h4>
                    <p
                      class="font-body-sm text-body-sm text-on-surface-variant mt-xs max-w-xl"
                    >
                      Perte de signal SCADA, pannes de communication entre les
                      sous-stations.
                    </p>
                    <div class="flex items-center gap-xs mt-sm">
                      <span
                        class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-secondary-container/50 text-on-secondary-container font-label-md text-xs"
                      >
                        <span class="material-symbols-outlined text-[14px]"
                          >confirmation_number</span
                        >
                        8 incidents en cours
                      </span>
                    </div>
                  </div>
                </div>
                <div
                  class="flex items-center gap-sm md:opacity-0 group-hover:opacity-100 transition-opacity"
                >
                  <button
                    class="p-2 text-secondary hover:text-primary hover:bg-primary-container/10 rounded-md transition-colors"
                    title="Éditer"
                  >
                    <span class="material-symbols-outlined">edit</span>
                  </button>
                  <button
                    class="p-2 text-secondary hover:text-error hover:bg-error-container/50 rounded-md transition-colors"
                    title="Supprimer"
                  >
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </div>
              </div>
              <!-- Category Row 3 -->
              <div
                class="p-lg flex flex-col md:flex-row md:items-center justify-between gap-md hover:bg-surface-bright transition-colors group"
              >
                <div class="flex items-start gap-md">
                  <div
                    class="w-10 h-10 rounded-lg bg-surface-variant text-on-surface-variant flex items-center justify-center mt-1"
                  >
                    <span
                      class="material-symbols-outlined"
                      style="font-variation-settings: &quot;FILL&quot; 1"
                      >precision_manufacturing</span
                    >
                  </div>
                  <div>
                    <h4
                      class="font-headline-sm text-headline-sm font-semibold text-on-background"
                    >
                      Équipement Matériel
                    </h4>
                    <p
                      class="font-body-sm text-body-sm text-on-surface-variant mt-xs max-w-xl"
                    >
                      Défaillances mécaniques, usure physique des
                      infrastructures physiques.
                    </p>
                    <div class="flex items-center gap-xs mt-sm">
                      <span
                        class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-secondary-container/50 text-on-secondary-container font-label-md text-xs"
                      >
                        <span class="material-symbols-outlined text-[14px]"
                          >confirmation_number</span
                        >
                        11 incidents en cours
                      </span>
                    </div>
                  </div>
                </div>
                <div
                  class="flex items-center gap-sm md:opacity-0 group-hover:opacity-100 transition-opacity"
                >
                  <button
                    class="p-2 text-secondary hover:text-primary hover:bg-primary-container/10 rounded-md transition-colors"
                    title="Éditer"
                  >
                    <span class="material-symbols-outlined">edit</span>
                  </button>
                  <button
                    class="p-2 text-secondary hover:text-error hover:bg-error-container/50 rounded-md transition-colors"
                    title="Supprimer"
                  >
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
