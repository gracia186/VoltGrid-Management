<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GridOps Pro - Gestion des agents techniques</title>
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
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
      .material-symbols-outlined.filled {
        font-variation-settings: "FILL" 1;
      }

      /* Agent Card Hover Effects */
      .agent-card {
        transition:
          transform 0.2s ease,
          box-shadow 0.2s ease;
      }
      .agent-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.1);
      }
    </style>
  </head>
  <body class="bg-background text-on-background min-h-screen flex font-body-md">
    <!-- Side Navigation (Web) -->
    <nav
      class="hidden md:flex flex-col py-lg px-md gap-sm bg-surface-container-lowest dark:bg-surface-container-low h-screen w-64 flex-shrink-0 border-r border-outline-variant dark:border-outline z-40 relative"
    >
      <div class="flex items-center gap-sm mb-lg px-sm">
        <span class="material-symbols-outlined text-primary text-[32px] filled"
          >bolt</span
        >
        <div class="flex flex-col">
          <span
            class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed"
            >GridOps Pro</span
          >
          <span class="font-label-md text-label-md text-secondary"
            >Enterprise Utility Manager</span
          >
        </div>
      </div>
      <div class="flex-1 overflow-y-auto flex flex-col gap-xs">
        <!-- Navigation Items from JSON -->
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
        <!-- Active State -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors scale-[0.98]"
          href="#"
        >
          <span class="material-symbols-outlined filled">engineering</span>
          Technical Agents
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">group</span>
          Users
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">assessment</span>
          Reports
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors mt-auto"
          href="#"
        >
          <span class="material-symbols-outlined">account_circle</span>
          Profile
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors"
          href="#"
        >
          <span class="material-symbols-outlined">logout</span>
          Logout
        </a>
      </div>
    </nav>
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-h-screen overflow-hidden">
      <!-- Top App Bar (Mobile & Web Contexts) -->
      <header
        class="flex justify-between items-center px-margin-desktop w-full sticky top-0 z-50 bg-surface-container-lowest dark:bg-surface-container-low h-16 shadow-sm dark:shadow-none border-b border-outline-variant dark:border-outline"
      >
        <!-- Mobile Menu Toggle (Visible only on mobile) -->
        <button
          class="md:hidden text-on-surface-variant hover:bg-surface-container-high rounded-full p-2 transition-colors"
        >
          <span class="material-symbols-outlined">menu</span>
        </button>
        <!-- Brand Logo (Mobile visibility) -->
        <div class="md:hidden flex items-center gap-sm">
          <span
            class="material-symbols-outlined text-primary text-[24px] filled"
            >bolt</span
          >
          <span
            class="font-headline-sm text-headline-sm font-extrabold text-primary dark:text-primary-fixed"
            >GridOps Pro</span
          >
        </div>
        <!-- Search Bar (Left aligned per JSON) -->
        <div class="hidden md:flex flex-1 max-w-md ml-lg">
          <div class="relative w-full">
            <span
              class="material-symbols-outlined absolute left-sm top-1/2 transform -translate-y-1/2 text-on-surface-variant"
              >search</span
            >
            <input
              class="w-full pl-xl pr-md py-xs rounded-lg border border-outline-variant bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container/25 focus:border-primary font-body-md text-body-md text-on-surface placeholder-on-surface-variant transition-all"
              placeholder="Rechercher un agent..."
              type="text"
            />
          </div>
        </div>
        <!-- Trailing Icons -->
        <div class="flex items-center gap-sm ml-auto">
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors"
          >
            <span class="material-symbols-outlined">notifications</span>
          </button>
          <button
            class="text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 transition-colors hidden sm:block"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="ml-sm w-8 h-8 rounded-full overflow-hidden border border-outline-variant"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional headshot of a corporate utility administrator. The administrator is wearing a neat blue collared shirt. The background is a blurred, bright office environment with subtle cool blue tones. The lighting is soft and even, typical of a modern corporate headshot."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKuC2uux8rvhGI0-wlQwZ4gJilIiDesA837RGkWOHLwCNxgkvO-4yl_DsuELY0hR9N72RUWRSDjuL5KOnF_PHkfqwqME2sp7tn8qNpfRandIUnra6sH1TmGIE5wZuf8NDDl8r9YLn8ygI8fiRXpKTxpGiP4jgVgzU9Dicwk0PFkGjdG9ONhV56GBWFkhcz6GqPKt9lmUEbvjCYfkPekaGlnDKcEGZ4ljXZc7_sqYrqC8UfcxZmutcCRVCJ2ww_RCoHBFR-JNxUGMh0"
            />
          </div>
        </div>
      </header>
      <!-- Page Canvas -->
      <div
        class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop bg-surface"
      >
        <!-- Page Header -->
        <div
          class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-lg gap-md"
        >
          <div>
            <h1
              class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-background mb-xs"
            >
              Gestion des agents techniques
            </h1>
            <p class="font-body-md text-body-md text-secondary">
              Supervision et affectation des équipes d'intervention sur le
              réseau.
            </p>
          </div>
          <button
            class="bg-primary-container text-on-primary font-label-md text-label-md px-md py-sm rounded flex items-center gap-xs hover:bg-primary transition-colors whitespace-nowrap"
          >
            <span class="material-symbols-outlined text-[18px]">add</span>
            Nouveau Agent
          </button>
        </div>
        <!-- Filtering & Stats Bar -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-md mb-xl">
          <!-- Stat Cards -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm"
          >
            <div class="flex items-center justify-between">
              <span
                class="font-body-sm text-body-sm text-secondary uppercase tracking-wider"
                >Agents Actifs</span
              >
              <span
                class="material-symbols-outlined text-primary-container bg-primary-fixed p-xs rounded-full"
                >group</span
              >
            </div>
            <div
              class="font-display-lg text-display-lg text-on-background mt-sm"
            >
              42
            </div>
          </div>
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm"
          >
            <div class="flex items-center justify-between">
              <span
                class="font-body-sm text-body-sm text-secondary uppercase tracking-wider"
                >Disponibles</span
              >
              <span
                class="material-symbols-outlined text-[#198754] bg-[#d1e7dd] p-xs rounded-full"
                >check_circle</span
              >
            </div>
            <div
              class="font-display-lg text-display-lg text-on-background mt-sm"
            >
              18
            </div>
          </div>
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm"
          >
            <div class="flex items-center justify-between">
              <span
                class="font-body-sm text-body-sm text-secondary uppercase tracking-wider"
                >En Intervention</span
              >
              <span
                class="material-symbols-outlined text-[#fd7e14] bg-[#ffe5d0] p-xs rounded-full"
                >engineering</span
              >
            </div>
            <div
              class="font-display-lg text-display-lg text-on-background mt-sm"
            >
              24
            </div>
          </div>
          <!-- Quick Filters -->
          <div
            class="bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm flex flex-col justify-center"
          >
            <label class="font-label-md text-label-md text-secondary mb-xs"
              >Filtrer par Spécialité</label
            >
            <select
              class="w-full border border-outline-variant rounded p-xs font-body-sm text-body-sm text-on-surface focus:ring-1 focus:ring-primary-container focus:border-primary-container outline-none"
            >
              <option>Toutes spécialités</option>
              <option>Haute Tension</option>
              <option>Maintenance Sous-station</option>
              <option>Lignes Aériennes</option>
            </select>
          </div>
        </div>
        <!-- Agents Grid (Bento/Card Layout) -->
        <div
          class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-gutter"
        >
          <!-- Agent Card 1: Available -->
          <div
            class="agent-card bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm relative overflow-hidden flex flex-col h-full"
          >
            <!-- Status Indicator Line -->
            <div class="absolute top-0 left-0 w-full h-1 bg-[#198754]"></div>
            <div class="flex items-start gap-md mb-md">
              <div
                class="w-16 h-16 rounded-full overflow-hidden border-2 border-surface flex-shrink-0"
              >
                <img
                  alt="Photo de Jean Dupont"
                  class="w-full h-full object-cover"
                  data-alt="A portrait of a male electrical technician in his late 30s. He is wearing high-visibility orange and yellow safety gear over a blue uniform. He looks confident and professional. The background is a slightly blurred, bright industrial setting with hints of metal structures. Corporate modern lighting."
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCIsRZLNdbV0bPO2H5RvUfEWrJdqACSTxP6-Yzb41mYF7uj6ojtOUnpoT1zMhooq0H6HqFxVoX-Z6HF4wiG2KKOHJXW4UIWHcj1Hq_a_ftPTPS10o5pfKPfuTb7pvM1pyuCbhmYG61T4tagV5OiAqJSpvh8PA7zsxnROCOTh1xUJTw0X_vEEM8cqSTX6Xl2vJ3W5mOtsMIF32Kbf9GFVXBxq80Tozj_RFzjRacUHW3T26NHJgz7CXg9Fy4YaX6q15i5TBAbGzg4nrFL"
                />
              </div>
              <div class="flex-1 min-w-0">
                <h3
                  class="font-headline-sm text-headline-sm text-on-background truncate"
                >
                  Jean Dupont
                </h3>
                <p
                  class="font-body-sm text-body-sm text-secondary truncate mb-xs"
                >
                  Haute Tension
                </p>
                <span
                  class="inline-flex items-center gap-xs px-2 py-0.5 rounded-full bg-[#d1e7dd] text-[#0f5132] font-label-md text-[10px]"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-[#198754]"></span>
                  Disponible
                </span>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-sm mb-md flex-1">
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Incidents affectés</span
                >
                <span
                  class="font-headline-sm text-headline-sm text-on-background"
                  >0</span
                >
              </div>
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Statistiques</span
                >
                <div class="flex items-center gap-xs">
                  <span
                    class="font-headline-sm text-headline-sm text-on-background"
                    >98</span
                  >
                  <span class="text-[10px] text-secondary">/100</span>
                </div>
              </div>
            </div>
            <div
              class="flex gap-sm mt-auto pt-sm border-t border-outline-variant/30"
            >
              <button
                class="flex-1 bg-primary-container text-on-primary font-label-md text-label-md py-sm rounded hover:bg-primary transition-colors text-center"
              >
                Affecter
              </button>
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center"
              >
                Détails
              </button>
            </div>
          </div>
          <!-- Agent Card 2: Busy/Assigned -->
          <div
            class="agent-card bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm relative overflow-hidden flex flex-col h-full"
          >
            <!-- Status Indicator Line -->
            <div class="absolute top-0 left-0 w-full h-1 bg-[#fd7e14]"></div>
            <div class="flex items-start gap-md mb-md">
              <div
                class="w-16 h-16 rounded-full overflow-hidden border-2 border-surface flex-shrink-0"
              >
                <img
                  alt="Photo de Marie Dubois"
                  class="w-full h-full object-cover"
                  data-alt="A portrait of a female utility maintenance engineer in her 40s. She is wearing a hard hat and protective safety glasses resting on her head. She wears a sturdy navy blue work jacket. Her expression is focused. The background is a bright, clear day at a utility substation. Professional corporate photography."
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlejl0tcK7Z7hREUiJOKg7UiguBwHp5AZRjAYaPSgAz95qbcOLUNtlNRfv7UcJQR1oR7wcDrjUzeNgocbah7_fb_TW2fmTIDpppaRJr3R-KJ9-YYf2QkECQqWlfwlowxp3HZObL_FIU2mSkPLBF35voqUWORvTflkiBjd9SfaJekSp3ajyswJwM7p7iZtstYy6NE8_5TQ_ho-wKgOJ_wc9auWe29QVJ3-gEMH8G6VcSesxoQF6Tf48ifDBVRPyMjaraq7FIGPYoMqb"
                />
              </div>
              <div class="flex-1 min-w-0">
                <h3
                  class="font-headline-sm text-headline-sm text-on-background truncate"
                >
                  Marie Dubois
                </h3>
                <p
                  class="font-body-sm text-body-sm text-secondary truncate mb-xs"
                >
                  Maintenance S-S
                </p>
                <span
                  class="inline-flex items-center gap-xs px-2 py-0.5 rounded-full bg-[#ffe5d0] text-[#9a4b0c] font-label-md text-[10px]"
                >
                  <span
                    class="w-1.5 h-1.5 rounded-full bg-[#fd7e14] animate-pulse"
                  ></span>
                  En Intervention
                </span>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-sm mb-md flex-1">
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Incidents affectés</span
                >
                <span
                  class="font-headline-sm text-headline-sm text-on-background"
                  >2</span
                >
              </div>
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Statistiques</span
                >
                <div class="flex items-center gap-xs">
                  <span
                    class="font-headline-sm text-headline-sm text-on-background"
                    >95</span
                  >
                  <span class="text-[10px] text-secondary">/100</span>
                </div>
              </div>
            </div>
            <div
              class="flex gap-sm mt-auto pt-sm border-t border-outline-variant/30"
            >
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center opacity-50 cursor-not-allowed"
                disabled=""
              >
                Affecter
              </button>
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center"
              >
                Détails
              </button>
            </div>
          </div>
          <!-- Agent Card 3: Available -->
          <div
            class="agent-card bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm relative overflow-hidden flex flex-col h-full"
          >
            <div class="absolute top-0 left-0 w-full h-1 bg-[#198754]"></div>
            <div class="flex items-start gap-md mb-md">
              <div
                class="w-16 h-16 rounded-full overflow-hidden border-2 border-surface flex-shrink-0"
              >
                <img
                  alt="Photo de Lucas Martin"
                  class="w-full h-full object-cover"
                  data-alt="A portrait of a young male electrical lineman in his 20s. He is wearing a bright yellow safety vest over a grey shirt. He has a friendly, approachable expression. The background is a generic bright corporate office corridor with white walls. Modern, clean lighting."
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuAEroatI8GhDBnMgt2A4wGm82VgXM79_emTqY7Pa1GtP9J0eAiND20mQCEruKlpCmpCOiFQ9dqNb3bRM6uY1wes-FULPd34NbE8O5dAAfb7hDQ-MI2jgLed_F-2eaIMwwtUpP6cSugYUT-FRsvP4pUZBeiD3rX65_obfCixEUpknDuy-cRfYa3G44TY0N-QqsVnyDtUREOmrS2wbH36HWxwEhVjynKO7mJSCT2OidHFP1-lmM8XYogTotDdsHLwX-0xcpTTL2FXSb8y"
                />
              </div>
              <div class="flex-1 min-w-0">
                <h3
                  class="font-headline-sm text-headline-sm text-on-background truncate"
                >
                  Lucas Martin
                </h3>
                <p
                  class="font-body-sm text-body-sm text-secondary truncate mb-xs"
                >
                  Lignes Aériennes
                </p>
                <span
                  class="inline-flex items-center gap-xs px-2 py-0.5 rounded-full bg-[#d1e7dd] text-[#0f5132] font-label-md text-[10px]"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-[#198754]"></span>
                  Disponible
                </span>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-sm mb-md flex-1">
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Incidents affectés</span
                >
                <span
                  class="font-headline-sm text-headline-sm text-on-background"
                  >0</span
                >
              </div>
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Statistiques</span
                >
                <div class="flex items-center gap-xs">
                  <span
                    class="font-headline-sm text-headline-sm text-on-background"
                    >89</span
                  >
                  <span class="text-[10px] text-secondary">/100</span>
                </div>
              </div>
            </div>
            <div
              class="flex gap-sm mt-auto pt-sm border-t border-outline-variant/30"
            >
              <button
                class="flex-1 bg-primary-container text-on-primary font-label-md text-label-md py-sm rounded hover:bg-primary transition-colors text-center"
              >
                Affecter
              </button>
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center"
              >
                Détails
              </button>
            </div>
          </div>
          <!-- Agent Card 4: Offline/Unavailable -->
          <div
            class="agent-card bg-surface-container-lowest border border-outline-variant rounded-lg p-md shadow-sm relative overflow-hidden flex flex-col h-full"
          >
            <div class="absolute top-0 left-0 w-full h-1 bg-[#6c757d]"></div>
            <div class="flex items-start gap-md mb-md opacity-75">
              <div
                class="w-16 h-16 rounded-full overflow-hidden border-2 border-surface flex-shrink-0 grayscale"
              >
                <img
                  alt="Photo de Bernard Leroy"
                  class="w-full h-full object-cover"
                  data-alt="A portrait of an older male utility specialist in his 50s. He wears standard dark blue utility workwear. He has a neutral expression. The background is a blurred industrial equipment room. The lighting is slightly muted but still professional and clear."
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCy39TnTc6qbk7CgzelBiB3yiIRnURYRmy9hE-ZxNAtdZNroCgo5mkJjayC9WLZShylJ0D0WtunvpVPDxEM7kaK4AH111hYWN3hf4X4qrnY1fAYkLd4uzGK1Cu8yLfO1mCwk4Yhw4Peok6JPdGfF3HToGMdRFxocNJ_m-J56sWcJexR4KvzJ_VuLgzbNwCSw7gBifK1OOD3TVQD1jLN0XHBuKI46qDNtLBm-u_RQiGdFQG-7Bo5XuoKPunBRfayXa3iSRub_UeTjlac"
                />
              </div>
              <div class="flex-1 min-w-0">
                <h3
                  class="font-headline-sm text-headline-sm text-on-background truncate"
                >
                  Bernard Leroy
                </h3>
                <p
                  class="font-body-sm text-body-sm text-secondary truncate mb-xs"
                >
                  Haute Tension
                </p>
                <span
                  class="inline-flex items-center gap-xs px-2 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-[10px]"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-[#6c757d]"></span>
                  Hors ligne
                </span>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-sm mb-md flex-1 opacity-75">
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Incidents affectés</span
                >
                <span
                  class="font-headline-sm text-headline-sm text-on-background"
                  >0</span
                >
              </div>
              <div
                class="bg-surface p-sm rounded border border-outline-variant/50"
              >
                <span
                  class="font-label-md text-[10px] text-secondary uppercase block mb-1"
                  >Statistiques</span
                >
                <div class="flex items-center gap-xs">
                  <span
                    class="font-headline-sm text-headline-sm text-on-background"
                    >99</span
                  >
                  <span class="text-[10px] text-secondary">/100</span>
                </div>
              </div>
            </div>
            <div
              class="flex gap-sm mt-auto pt-sm border-t border-outline-variant/30"
            >
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center opacity-50 cursor-not-allowed"
                disabled=""
              >
                Affecter
              </button>
              <button
                class="flex-1 border border-outline text-secondary font-label-md text-label-md py-sm rounded hover:bg-surface-container-high transition-colors text-center"
              >
                Détails
              </button>
            </div>
          </div>
        </div>
        <!-- Load More / Pagination placeholder -->
        <div class="mt-lg flex justify-center">
          <button
            class="text-primary-container font-label-md text-label-md hover:underline flex items-center gap-xs"
          >
            Voir plus d'agents
            <span class="material-symbols-outlined text-[18px]"
              >expand_more</span
            >
          </button>
        </div>
      </div>
    </main>
  </body>
</html>
