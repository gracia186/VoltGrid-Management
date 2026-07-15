<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GridOps Pro - Tableau de bord</title>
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
              "code-sm": [
                "13px",
                {
                  lineHeight: "18px",
                  fontWeight: "400",
                },
              ],
              "headline-lg-mobile": [
                "24px",
                {
                  lineHeight: "32px",
                  fontWeight: "600",
                },
              ],
              "headline-md": [
                "24px",
                {
                  lineHeight: "32px",
                  fontWeight: "600",
                },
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
                {
                  lineHeight: "28px",
                  fontWeight: "600",
                },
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
              "body-md": [
                "16px",
                {
                  lineHeight: "24px",
                  fontWeight: "400",
                },
              ],
              "body-lg": [
                "18px",
                {
                  lineHeight: "28px",
                  fontWeight: "400",
                },
              ],
              "body-sm": [
                "14px",
                {
                  lineHeight: "20px",
                  fontWeight: "400",
                },
              ],
            },
          },
        },
      };
    </script>
    <style>
      body {
        background-color: #f9f9ff;
        color: #191c21;
      }
      .bento-card {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        box-shadow:
          0 4px 6px -1px rgba(0, 0, 0, 0.05),
          0 2px 4px -1px rgba(0, 0, 0, 0.03);
        overflow: hidden;
      }

      .pulse-dot {
        height: 8px;
        width: 8px;
        background-color: #dc3545;
        border-radius: 50%;
        display: inline-block;
        animation: pulse 2s infinite;
      }

      @keyframes pulse {
        0% {
          transform: scale(0.95);
          box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        }

        70% {
          transform: scale(1);
          box-shadow: 0 0 0 6px rgba(220, 53, 69, 0);
        }

        100% {
          transform: scale(0.95);
          box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
        }
      }
    </style>
  </head>
  <body
    class="flex h-screen overflow-hidden antialiased font-body-md text-body-md"
  >
    <!-- SideNavBar -->
    <aside
      class="hidden md:flex flex-col h-screen w-64 flex-shrink-0 bg-surface-container-lowest border-r border-outline-variant py-lg px-md gap-sm z-40"
    >
      <div class="flex items-center gap-sm mb-lg px-sm">
        <span
          class="material-symbols-outlined text-primary text-3xl"
          style="font-variation-settings: &quot;FILL&quot; 1"
          >electric_bolt</span
        >
        <div>
          <h1 class="font-headline-md text-headline-md font-bold text-primary">
            GridOps Pro
          </h1>
          <p class="font-label-md text-label-md text-on-surface-variant">
            Enterprise Utility Manager
          </p>
        </div>
      </div>
      <nav class="flex-1 overflow-y-auto space-y-xs">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 hover:bg-surface-container-high transition-colors scale-[0.98] transition-transform duration-150"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="dashboard"
            >dashboard</span
          >
          <span>Dashboard</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="warning"
            >warning</span
          >
          <span>Incidents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="category"
            >category</span
          >
          <span>Categories</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="engineering"
            >engineering</span
          >
          <span>Technical Agents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="group">group</span>
          <span>Users</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="assessment"
            >assessment</span
          >
          <span>Reports</span>
        </a>
      </nav>
      <div class="mt-auto border-t border-outline-variant pt-md space-y-xs">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="account_circle"
            >account_circle</span
          >
          <span>Profile</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span>Logout</span>
        </a>
      </div>
    </aside>
    <!-- Main Content Wrapper -->
    <div
      class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden bg-background"
    >
      <!-- TopNavBar -->
      <header
        class="w-full h-16 bg-surface-container-lowest border-b border-outline-variant shadow-sm flex justify-between items-center px-margin-desktop sticky top-0 z-50 flex-shrink-0"
      >
        <div class="flex items-center md:hidden gap-sm">
          <span
            class="material-symbols-outlined text-primary text-2xl"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >electric_bolt</span
          >
          <span
            class="font-headline-sm text-headline-sm font-extrabold text-primary"
            >GridOps Pro</span
          >
        </div>
        <div class="hidden md:flex items-center flex-1 max-w-md ml-lg">
          <div class="relative w-full">
            <span
              class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant"
              >search</span
            >
            <input
              class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-body-sm font-body-sm focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all"
              placeholder="Rechercher des incidents, nœuds..."
              type="text"
            />
          </div>
        </div>
        <div class="flex items-center gap-md ml-auto">
          <button
            class="relative p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors"
          >
            <span class="material-symbols-outlined" data-icon="notifications"
              >notifications</span
            >
            <span
              class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"
            ></span>
          </button>
          <button
            class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors hidden sm:block"
          >
            <span class="material-symbols-outlined" data-icon="settings"
              >settings</span
            >
          </button>
          <div
            class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant ml-sm cursor-pointer hover:opacity-80 transition-opacity"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional headshot of a corporate utility system administrator. The individual is wearing smart casual business attire, positioned against a clean, modern, well-lit office background with a slight blur. The lighting is bright and high-key, conveying a sense of enterprise reliability and modern white-label SaaS aesthetics. The mood is confident and professional."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBC1TITXGiApLm6MbaAJOsL0tiogLou8ezI9jUTNMVn7I3ye7Ep4mihjK2jaiV2wEcuasB3g8HZdt6ozTTL841y2de0J_Ffx79lSCYOSgMZwSBOIsjDAisc7NDPeaSWknk7UJCFNGnX6uWwH5J1v_yGv3IyJZgcMkqh_LTZbSpxGOL0HAds-eeoMMkE99F0ALDa4AXpDYmvgwVDcqfJsHX3oPpoM11BUBfBwTpqGacgMQVh_TDMPKzpq2jPmlbRtuRp_9JOd6uAG3i"
            />
          </div>
        </div>
      </header>
      <!-- Canvas -->
      <main class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop">
        <div class="max-w-7xl mx-auto space-y-lg">
          <div class="flex justify-between items-end mb-lg">
            <div>
              <h2
                class="font-headline-lg text-headline-lg font-bold text-on-background"
              >
                Tableau de bord
              </h2>
              <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                Aperçu en temps réel de l'état du réseau VoltGrid
              </p>
            </div>
            <button
              class="hidden sm:flex items-center gap-sm bg-primary-container text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:bg-primary transition-colors"
            >
              <span class="material-symbols-outlined text-sm">download</span>
              Rapport Mensuel
            </button>
          </div>
          <!-- Stats Bento Grid -->
          <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-sm lg:gap-md"
          >
            <div
              class="bento-card p-lg flex flex-col justify-between h-32 lg:col-span-1"
            >
              <div class="flex items-center gap-xs text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">analytics</span>
                <span class="font-label-md text-label-md">Total Incidents</span>
              </div>
              <div class="font-display-lg text-display-lg text-on-background">
                248
              </div>
            </div>
            <div
              class="bento-card p-lg flex flex-col justify-between h-32 border-l-4 border-[#0056B3]"
            >
              <div class="flex items-center justify-between">
                <span
                  class="font-label-md text-label-md text-on-surface-variant"
                  >En attente</span
                >
                <span class="material-symbols-outlined text-[#0056B3]"
                  >pending_actions</span
                >
              </div>
              <div class="flex items-baseline gap-2">
                <span
                  class="font-headline-lg text-headline-lg font-bold text-[#0056B3]"
                  >42</span
                >
              </div>
            </div>
            <div
              class="bento-card p-lg flex flex-col justify-between h-32 border-l-4 border-[#FD7E14]"
            >
              <div class="flex items-center justify-between">
                <span
                  class="font-label-md text-label-md text-on-surface-variant"
                  >En cours</span
                >
                <span class="material-symbols-outlined text-[#FD7E14]"
                  >engineering</span
                >
              </div>
              <div class="flex items-baseline gap-2">
                <span
                  class="font-headline-lg text-headline-lg font-bold text-[#FD7E14]"
                  >18</span
                >
              </div>
            </div>
            <div
              class="bento-card p-lg flex flex-col justify-between h-32 border-l-4 border-[#28A745]"
            >
              <div class="flex items-center justify-between">
                <span
                  class="font-label-md text-label-md text-on-surface-variant"
                  >Résolus</span
                >
                <span class="material-symbols-outlined text-[#28A745]"
                  >check_circle</span
                >
              </div>
              <div class="flex items-baseline gap-2">
                <span
                  class="font-headline-lg text-headline-lg font-bold text-[#28A745]"
                  >183</span
                >
              </div>
            </div>
            <div
              class="bento-card p-lg flex flex-col justify-between h-32 border-l-4 border-error"
            >
              <div class="flex items-center justify-between">
                <span
                  class="font-label-md text-label-md text-on-surface-variant"
                  >Critiques</span
                >
                <span class="material-symbols-outlined text-error"
                  >warning</span
                >
              </div>
              <div class="flex items-baseline gap-2">
                <span
                  class="font-headline-lg text-headline-lg font-bold text-error"
                  >5</span
                >
                <span class="pulse-dot ml-auto"></span>
              </div>
            </div>
          </div>
          <!-- Main Grid Layout -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
            <!-- Chart Section -->
            <div class="lg:col-span-2 space-y-lg">
              <div class="bento-card p-lg h-[400px] flex flex-col">
                <div
                  class="flex justify-between items-center mb-md border-b border-outline-variant pb-sm"
                >
                  <h3
                    class="font-headline-sm text-headline-sm font-bold text-on-background"
                  >
                    Statistiques des Incidents (Mensuel)
                  </h3>
                  <div class="flex gap-2">
                    <button
                      class="px-3 py-1 bg-surface-container-high rounded text-body-sm font-body-sm text-on-surface"
                    >
                      Ligne
                    </button>
                    <button
                      class="px-3 py-1 text-on-surface-variant text-body-sm font-body-sm hover:bg-surface-container-low rounded"
                    >
                      Barres
                    </button>
                  </div>
                </div>
                <div
                  class="flex-1 relative bg-surface-container-lowest flex items-center justify-center border border-dashed border-outline-variant rounded"
                >
                  <!-- Placeholder for Chart -->
                  <p class="text-on-surface-variant font-body-md">
                    [Graphique Ligne/Barres: Incidents par mois]
                  </p>
                </div>
              </div>
              <!-- Recent Incidents Table -->
              <div class="bento-card overflow-hidden">
                <div
                  class="p-md border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest"
                >
                  <h3
                    class="font-headline-sm text-headline-sm font-bold text-on-background"
                  >
                    Incidents Récents
                  </h3>
                  <button
                    class="text-primary font-label-md text-label-md hover:underline"
                  >
                    Voir tout
                  </button>
                </div>
                <div class="overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr
                        class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md uppercase tracking-wider"
                      >
                        <th class="p-sm pl-md">ID</th>
                        <th class="p-sm">Titre</th>
                        <th class="p-sm">Catégorie</th>
                        <th class="p-sm">Statut</th>
                        <th class="p-sm pr-md text-right">Action</th>
                      </tr>
                    </thead>
                    <tbody
                      class="font-body-sm text-body-sm divide-y divide-outline-variant"
                    >
                      <tr
                        class="hover:bg-surface-container-highest transition-colors h-12"
                      >
                        <td
                          class="p-sm pl-md font-code-sm text-on-surface-variant"
                        >
                          #VG-8092
                        </td>
                        <td class="p-sm font-bold text-on-background">
                          Surcharge Transfo Nord
                        </td>
                        <td class="p-sm">Électrique</td>
                        <td class="p-sm">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded bg-[#FFDAD6] text-[#93000A] font-label-md text-[10px]"
                          >
                            <span
                              class="w-1.5 h-1.5 rounded-full bg-[#93000A]"
                            ></span
                            >Critique
                          </span>
                        </td>
                        <td class="p-sm pr-md text-right">
                          <button
                            class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors"
                          >
                            <span class="material-symbols-outlined text-sm"
                              >visibility</span
                            >
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="hover:bg-surface-container-highest transition-colors h-12 bg-[#F8F9FA]"
                      >
                        <td
                          class="p-sm pl-md font-code-sm text-on-surface-variant"
                        >
                          #VG-8091
                        </td>
                        <td class="p-sm text-on-background">
                          Chute tension Secteur B
                        </td>
                        <td class="p-sm">Réseau</td>
                        <td class="p-sm">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded bg-[#FFE0B2] text-[#E65100] font-label-md text-[10px]"
                          >
                            <span
                              class="w-1.5 h-1.5 rounded-full bg-[#E65100]"
                            ></span
                            >En cours
                          </span>
                        </td>
                        <td class="p-sm pr-md text-right">
                          <button
                            class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors"
                          >
                            <span class="material-symbols-outlined text-sm"
                              >visibility</span
                            >
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="hover:bg-surface-container-highest transition-colors h-12"
                      >
                        <td
                          class="p-sm pl-md font-code-sm text-on-surface-variant"
                        >
                          #VG-8090
                        </td>
                        <td class="p-sm text-on-background">
                          Maintenance préventive
                        </td>
                        <td class="p-sm">Matériel</td>
                        <td class="p-sm">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded bg-[#E3F2FD] text-[#0056B3] font-label-md text-[10px]"
                          >
                            En attente
                          </span>
                        </td>
                        <td class="p-sm pr-md text-right">
                          <button
                            class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors"
                          >
                            <span class="material-symbols-outlined text-sm"
                              >visibility</span
                            >
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="hover:bg-surface-container-highest transition-colors h-12 bg-[#F8F9FA]"
                      >
                        <td
                          class="p-sm pl-md font-code-sm text-on-surface-variant"
                        >
                          #VG-8089
                        </td>
                        <td class="p-sm text-on-background">
                          Rétablissement Ligne 4
                        </td>
                        <td class="p-sm">Électrique</td>
                        <td class="p-sm">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded bg-[#E8F5E9] text-[#28A745] font-label-md text-[10px]"
                          >
                            Résolu
                          </span>
                        </td>
                        <td class="p-sm pr-md text-right">
                          <button
                            class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors"
                          >
                            <span class="material-symbols-outlined text-sm"
                              >visibility</span
                            >
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- Side Panels -->
            <div class="space-y-lg">
              <!-- Categories Doughnut -->
              <div class="bento-card p-lg flex flex-col h-[300px]">
                <h3
                  class="font-headline-sm text-headline-sm font-bold text-on-background mb-md border-b border-outline-variant pb-sm"
                >
                  Catégories
                </h3>
                <div class="flex-1 relative flex items-center justify-center">
                  <!-- Placeholder for Doughnut Chart -->
                  <div
                    class="w-32 h-32 rounded-full border-[16px] border-[#0056B3] border-r-[#FD7E14] border-b-[#28A745] border-l-[#DC3545] flex items-center justify-center"
                  >
                    <span
                      class="font-headline-sm text-headline-sm font-bold text-on-surface"
                      >100%</span
                    >
                  </div>
                </div>
                <div
                  class="mt-sm grid grid-cols-2 gap-xs text-body-sm font-body-sm text-on-surface-variant"
                >
                  <div class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-[#0056B3] rounded-full"></span
                    >Électrique
                  </div>
                  <div class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-[#FD7E14] rounded-full"></span
                    >Réseau
                  </div>
                  <div class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-[#28A745] rounded-full"></span
                    >Matériel
                  </div>
                  <div class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-[#DC3545] rounded-full"></span>Autre
                  </div>
                </div>
              </div>
              <!-- Recent Activities Timeline -->
              <div class="bento-card p-lg flex flex-col flex-1">
                <h3
                  class="font-headline-sm text-headline-sm font-bold text-on-background mb-md border-b border-outline-variant pb-sm"
                >
                  Activités récentes
                </h3>
                <div
                  class="relative pl-4 space-y-md before:absolute before:inset-y-0 before:left-[11px] before:w-[2px] before:bg-outline-variant"
                >
                  <div class="relative">
                    <span
                      class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-surface-container-lowest border-2 border-[#0056B3]"
                    ></span>
                    <p
                      class="font-body-sm text-body-sm font-bold text-on-background"
                    >
                      Ticket #VG-8092 assigné
                    </p>
                    <p
                      class="font-label-md text-label-md text-on-surface-variant"
                    >
                      À: Tech. L. Martin - Il y a 10 min
                    </p>
                  </div>
                  <div class="relative">
                    <span
                      class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-surface-container-lowest border-2 border-[#28A745]"
                    ></span>
                    <p
                      class="font-body-sm text-body-sm font-bold text-on-background"
                    >
                      Incident #VG-8089 clos
                    </p>
                    <p
                      class="font-label-md text-label-md text-on-surface-variant"
                    >
                      Par: Admin Système - Il y a 45 min
                    </p>
                  </div>
                  <div class="relative">
                    <span
                      class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-surface-container-lowest border-2 border-error"
                    ></span>
                    <p
                      class="font-body-sm text-body-sm font-bold text-on-background"
                    >
                      Alerte Critique Détectée
                    </p>
                    <p
                      class="font-label-md text-label-md text-on-surface-variant"
                    >
                      Capteur Sub-Nord - Il y a 1 h
                    </p>
                  </div>
                  <div class="relative">
                    <span
                      class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-surface-container-lowest border-2 border-outline"
                    ></span>
                    <p
                      class="font-body-sm text-body-sm font-bold text-on-background"
                    >
                      Mise à jour système v2.4
                    </p>
                    <p
                      class="font-label-md text-label-md text-on-surface-variant"
                    >
                      Auto - Il y a 3 h
                    </p>
                  </div>
                </div>
                <button
                  class="mt-md w-full py-2 text-center text-primary font-label-md text-label-md hover:bg-surface-container-high rounded transition-colors"
                >
                  Charger plus
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
