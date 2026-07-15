<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Détails de l'incident - GridOps Pro</title>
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
      }
    </style>
  </head>
  <body class="bg-background text-on-background min-h-screen flex w-full">
    <!-- SideNavBar -->
    <nav
      class="hidden md:flex bg-surface-container-lowest dark:bg-surface-container-low h-screen w-64 flex-shrink-0 border-r border-outline-variant dark:border-outline flex flex-col py-lg px-md gap-sm"
    >
      <div class="mb-xl px-sm">
        <div class="flex items-center gap-sm">
          <img
            alt="Utility Grid Logo"
            class="w-8 h-8 rounded-DEFAULT"
            data-alt="A minimalist, corporate enterprise software logo featuring a stylized power grid or network node in shades of deep blue and crisp white. High-contrast, clean lines, professional utility aesthetic."
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCW3GXZSy1Aw7TudxIllxys_JptjiSb2xvCGRMa2UXtsPGuF12n2U8zwiZHYOP73ykBW5CY7-SMH6nqucGMHwxxzVgU4DPjLG37Mao6msucSn8COU8sBJD-sKTGDU7JY_9ILcxNwswxlW8XtWV9vdsg2piqxa91tA0juVdlQ9MwPyNk_n_Xyw1C-qCsiM1lBnR1mRYh8pm9sXkhiCjPFH1n45l505_X-BzbHZUb-HiLFew1GY-V81r9ntFSWeoUTWsk2GL-EqB9i6Gd"
          />
          <div>
            <h1
              class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed"
            >
              GridOps Pro
            </h1>
            <p class="font-label-md text-label-md text-secondary">
              Enterprise Utility Manager
            </p>
          </div>
        </div>
      </div>
      <div class="flex-1 flex flex-col gap-xs overflow-y-auto">
        <!-- Inactive -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >dashboard</span
          >
          <span>Dashboard</span>
        </a>
        <!-- Active (Incidents context) -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-secondary-container/30 transition-colors group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-primary"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >warning</span
          >
          <span>Incidents</span>
        </a>
        <!-- Inactive -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >category</span
          >
          <span>Categories</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >engineering</span
          >
          <span>Technical Agents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >group</span
          >
          <span>Users</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >assessment</span
          >
          <span>Reports</span>
        </a>
      </div>
      <div
        class="mt-auto border-t border-outline-variant dark:border-outline pt-sm flex flex-col gap-xs"
      >
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span
            class="material-symbols-outlined text-secondary group-hover:text-primary"
            >account_circle</span
          >
          <span>Profile</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group text-error hover:text-error-container hover:bg-error/10"
          href="#"
        >
          <span class="material-symbols-outlined text-error">logout</span>
          <span>Logout</span>
        </a>
      </div>
    </nav>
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
            href="#"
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
          <button
            class="px-md py-sm border border-outline rounded-lg text-body-sm font-body-sm text-on-surface hover:bg-surface-variant transition-colors flex items-center gap-xs"
          >
            <span class="material-symbols-outlined text-[18px]">edit</span>
            Modifier
          </button>
          <button
            class="px-md py-sm bg-primary-container text-on-primary rounded-lg text-body-sm font-body-sm font-bold shadow-sm hover:opacity-90 transition-opacity flex items-center gap-xs"
          >
            <span class="material-symbols-outlined text-[18px]">gavel</span>
            Résoudre
          </button>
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
                      Défaillance du transformateur principal - Secteur Nord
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
                      Infrastructure Électrique
                    </p>
                  </div>
                  <div>
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Date de Signalement
                    </p>
                    <p class="font-body-md text-body-md text-on-surface">
                      24 Oct 2023, 08:45 AM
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
                      Sous-station Alpha, Bloc 4
                    </p>
                  </div>
                  <div class="sm:col-span-2">
                    <p
                      class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-xs"
                    >
                      Description
                    </p>
                    <p
                      class="font-body-md text-body-md text-on-surface bg-surface-container-low p-md rounded-DEFAULT border border-outline-variant leading-relaxed"
                    >
                      Une surtension inattendue a provoqué le déclenchement des
                      disjoncteurs principaux de la sous-station Alpha. Les
                      systèmes de refroidissement secondaires signalent des
                      températures anormalement élevées. Risque imminent de
                      coupure de courant pour environ 15 000 foyers si non
                      résolu dans les 2 heures.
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
                    >3 fichiers</span
                  >
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-md">
                  <div
                    class="aspect-video rounded-DEFAULT overflow-hidden border border-outline-variant relative group cursor-pointer"
                  >
                    <img
                      alt="Dommage transformateur 1"
                      class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                      data-alt="A high-resolution close-up photo of a large industrial electrical transformer in a substation. The metal casing shows signs of scorch marks and smoke damage. Bright overcast daylight lighting."
                      src="https://lh3.googleusercontent.com/aida-public/AB6AXuBbo8urcA2x9_MJPDYoBt9guXmQJzwY1-5DIIy-FvBUVuXXKon9Yv_W3FuVadDMdv_fNcGry-msy-ktm2kyjqI8_FM0piiPJhnqpGHOXE1y1eILp_mIXnJ8BgECxx6c3O_Wllb5b2V7f_rKROrSQAuY7SRhGaBGCqn07Et43Jd4qXOEIS4rnAtLJgRxpJ3btWl2ADQcYZjq18OdaLqeDno9BlG_NDPGCI4tGSRKgwWg3URukN98AfpWUtVgoJUF1FzJALsmuyjfoh6C"
                    />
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
                  <div
                    class="aspect-video rounded-DEFAULT overflow-hidden border border-outline-variant relative group cursor-pointer"
                  >
                    <img
                      alt="Panneau de contrôle"
                      class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                      data-alt="A digital display panel in an industrial control room showing critical alert warnings in bright red and orange text. High contrast, clinical environment, shallow depth of field."
                      src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKCNr8qEHwmI4M8KQX6oJXcntIbHIFoNIm3Zj3SB5S1r2zin82dgUzMXdHoiNHDyYr7w8XsKN4MiwPZYF8MdZ-MT6crXhnBGiBkYh5LjUs_cKW-1rJfyHudJQ-svEkRPVHyl2THdToLuLq5pUcEDtXbvkb1pCHP91kEDeNtPa7I9ht2BQJDJLDzlE1CHW0R3IIGJN9HjKXsEzxxqRn7D6zuu6TfJdbcQKPfYhnzjwZqQ6A0xg4l3qPB64qqAqeknRlesdcK-_yiRJL"
                    />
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
                  <div
                    class="aspect-video rounded-DEFAULT bg-surface-container flex flex-col items-center justify-center border border-dashed border-outline-variant cursor-pointer hover:bg-surface-container-high transition-colors"
                  >
                    <span
                      class="material-symbols-outlined text-secondary text-3xl mb-xs"
                      >add_a_photo</span
                    >
                    <span class="text-label-md font-label-md text-secondary"
                      >Ajouter</span
                    >
                  </div>
                </div>
              </div>
            </div>
            <!-- Sidebar Column -->
            <div class="col-span-1 md:col-span-4 flex flex-col gap-lg">
              <!-- Assigned Agent Info -->
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
              >
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface mb-md pb-sm border-b border-outline-variant"
                >
                  Agent Assigné
                </h3>
                <div class="flex items-center gap-md mb-md">
                  <img
                    alt="Agent technique"
                    class="w-16 h-16 rounded-full border-2 border-primary-container object-cover"
                    data-alt="A professional headshot of a middle-aged male technical engineer wearing a safety helmet and high-visibility vest. The background is a slightly blurred industrial setting. Bright, clear lighting."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0Dei2BaGuMV_PvTxL55P9gfnTfsI2x8TZWF0ca4agxLcEse9lTyTEQ5_e1G7rHQjkfKjxd9e5LNnzR_d4p3WMf4_h__L3uWOhx0bG_iU6KHL3j_qZaC6h_4flShgtz7QemIItIsZ9_MTohD7r_0Q5ig6nIaLS0O4w46hEPqX1HCf3zJmQJ_qng5ruk9wmeOMoLwyrBFqDtkV9xWj5lC5jdEnDVxTe9g_qSuCHqQbPPlNYeoFrpR_ykJTnEkTUPMdLcZhmAE0lEG2s"
                  />
                  <div>
                    <p
                      class="font-body-lg text-body-lg font-bold text-on-surface"
                    >
                      Jean-Luc Moreau
                    </p>
                    <p class="font-body-sm text-body-sm text-secondary">
                      Ingénieur Haute Tension Senior
                    </p>
                  </div>
                </div>
                <div class="flex flex-col gap-sm">
                  <div
                    class="flex justify-between items-center p-sm bg-surface-container-low rounded-DEFAULT"
                  >
                    <span
                      class="text-body-sm font-body-sm text-secondary flex items-center gap-xs"
                      ><span class="material-symbols-outlined text-sm"
                        >call</span
                      >
                      Contact</span
                    >
                    <span
                      class="text-body-sm font-body-sm text-on-surface font-code-sm"
                      >+33 6 12 34 56 78</span
                    >
                  </div>
                  <div
                    class="flex justify-between items-center p-sm bg-surface-container-low rounded-DEFAULT"
                  >
                    <span
                      class="text-body-sm font-body-sm text-secondary flex items-center gap-xs"
                      ><span class="material-symbols-outlined text-sm"
                        >timer</span
                      >
                      Temps sur site</span
                    >
                    <span class="text-body-sm font-body-sm text-on-surface"
                      >1h 45m</span
                    >
                  </div>
                </div>
              </div>
              <!-- Status Timeline -->
              <div
                class="bg-surface-container-lowest border border-outline-variant rounded-lg p-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)]"
              >
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface mb-md pb-sm border-b border-outline-variant"
                >
                  Historique
                </h3>
                <div class="relative pl-sm">
                  <!-- Vertical Line -->
                  <div
                    class="absolute left-[15px] top-2 bottom-2 w-[2px] bg-outline-variant"
                  ></div>
                  <div class="flex flex-col gap-md">
                    <!-- Timeline Item (Current) -->
                    <div class="relative pl-lg">
                      <div
                        class="absolute left-[-5px] top-1 w-3 h-3 rounded-full bg-error border-2 border-white dark:border-surface-container-lowest shadow-sm z-10"
                      ></div>
                      <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-secondary"
                          >Aujourd'hui, 10:30 AM</span
                        >
                        <span
                          class="font-body-sm text-body-sm font-bold text-on-surface"
                          >Intervention en cours</span
                        >
                        <span class="font-body-sm text-body-sm text-secondary"
                          >Équipe technique sur place effectuant des tests
                          diagnostiques.</span
                        >
                      </div>
                    </div>
                    <!-- Timeline Item -->
                    <div class="relative pl-lg">
                      <div
                        class="absolute left-[-5px] top-1 w-3 h-3 rounded-full bg-primary border-2 border-white dark:border-surface-container-lowest z-10"
                      ></div>
                      <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-secondary"
                          >Aujourd'hui, 09:15 AM</span
                        >
                        <span
                          class="font-body-sm text-body-sm font-bold text-on-surface"
                          >Agent Assigné</span
                        >
                        <span class="font-body-sm text-body-sm text-secondary"
                          >Jean-Luc Moreau a été dépêché sur le site.</span
                        >
                      </div>
                    </div>
                    <!-- Timeline Item -->
                    <div class="relative pl-lg">
                      <div
                        class="absolute left-[-5px] top-1 w-3 h-3 rounded-full bg-outline border-2 border-white dark:border-surface-container-lowest z-10"
                      ></div>
                      <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-secondary"
                          >Aujourd'hui, 08:45 AM</span
                        >
                        <span
                          class="font-body-sm text-body-sm font-bold text-on-surface"
                          >Incident Signalé</span
                        >
                        <span class="font-body-sm text-body-sm text-secondary"
                          >Alerte automatique du système SCADA.</span
                        >
                      </div>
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
