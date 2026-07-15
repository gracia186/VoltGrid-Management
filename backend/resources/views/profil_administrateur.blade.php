<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Profil Administrateur - GridOps Pro</title>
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
      .glass-panel {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(222, 226, 230, 0.6);
        box-shadow:
          0 4px 6px -1px rgba(0, 0, 0, 0.05),
          0 2px 4px -1px rgba(0, 0, 0, 0.03);
      }
      .input-glow:focus {
        outline: none;
        border-color: transparent;
        box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.25);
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
    class="bg-background text-on-background font-body-md min-h-screen flex flex-col md:flex-row antialiased"
  >
    <!-- SideNavBar (Desktop) -->
    <nav
      class="hidden md:flex flex-col py-lg px-md gap-sm bg-surface-container-lowest dark:bg-surface-container-low h-screen w-64 flex-shrink-0 border-r border-outline-variant dark:border-outline"
    >
      <div class="mb-xl px-sm">
        <h1
          class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed"
        >
          GridOps Pro
        </h1>
        <p class="font-label-md text-label-md text-on-surface-variant">
          Enterprise Utility Manager
        </p>
      </div>
      <div class="flex-1 flex flex-col gap-xs overflow-y-auto">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="dashboard"
            >dashboard</span
          >
          <span>Dashboard</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="warning"
            >warning</span
          >
          <span>Incidents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="category"
            >category</span
          >
          <span>Categories</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="engineering"
            >engineering</span
          >
          <span>Technical Agents</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="group">group</span>
          <span>Users</span>
        </a>
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="assessment"
            >assessment</span
          >
          <span>Reports</span>
        </a>
        <!-- Active State -->
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-primary font-bold border-r-4 border-primary bg-secondary-container/30 group"
          href="#"
          style="transform: scale(0.98); transition: transform 150ms"
        >
          <span
            class="material-symbols-outlined"
            data-icon="account_circle"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >account_circle</span
          >
          <span>Profile</span>
        </a>
      </div>
      <div class="mt-auto pt-lg">
        <a
          class="flex items-center gap-md px-md py-sm rounded-lg hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors text-secondary font-body-md group"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span>Logout</span>
        </a>
      </div>
    </nav>
    <!-- Main Content Canvas -->
    <div
      class="flex-1 flex flex-col min-h-screen max-w-[1600px] mx-auto w-full"
    >
      <!-- TopNavBar (Mobile & Desktop Header Area) -->
      <header
        class="flex justify-between items-center px-margin-desktop w-full sticky top-0 z-50 bg-surface-container-lowest dark:bg-surface-container-low h-16 border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none"
      >
        <div class="flex items-center gap-md md:hidden">
          <span class="material-symbols-outlined text-primary cursor-pointer"
            >menu</span
          >
          <span
            class="font-headline-sm text-headline-sm font-extrabold text-primary dark:text-primary-fixed"
            >GridOps Pro</span
          >
        </div>
        <div class="hidden md:flex items-center flex-1">
          <!-- Search could go here -->
        </div>
        <div class="flex items-center gap-sm">
          <button
            class="hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 text-on-surface-variant transition-opacity hover:opacity-80"
          >
            <span class="material-symbols-outlined" data-icon="notifications"
              >notifications</span
            >
          </button>
          <button
            class="hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-full p-2 text-on-surface-variant transition-opacity hover:opacity-80"
          >
            <span class="material-symbols-outlined" data-icon="settings"
              >settings</span
            >
          </button>
          <div
            class="w-8 h-8 rounded-full overflow-hidden ml-sm border border-outline-variant"
          >
            <img
              alt="User Administrator Avatar"
              class="w-full h-full object-cover"
              data-alt="A professional corporate headshot of a system administrator in a clean, modern white-light office setting. The lighting is soft and high-key, conveying a sense of reliability and technical expertise suitable for an enterprise utility management platform. The color palette features neutral tones with subtle blue accents."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuDhIRWjo_Z0D0Hv0qX01NluBvba9ICkbBNjRYnSNFCAC12Wp4WL3yBc-FQFRMFXE9F05edLVNixVlSX_OHORtSs_GoumItDyvBCju3wDsPlttSEQv2-QUVh3IbAkBWHOE9cVFjZRwiJyCGwccjfZI-hOf5zV0f8bYKx5CZmi4z86Z7ZQYQUWVTZjPTSp6TT36B17yxGh6kZ9KPH5WGndN2k3BRNDLjzD37jKDtq-X_fJDIQxLledCKf8zZKHuEGInYAiGObhAjMCRLu"
            />
          </div>
        </div>
      </header>
      <!-- Profile Content -->
      <main
        class="flex-1 p-margin-mobile md:p-margin-desktop overflow-y-auto bg-surface"
      >
        <!-- Page Header -->
        <div class="mb-lg">
          <h2
            class="font-headline-lg text-headline-lg md:font-display-lg md:text-display-lg text-on-background mb-xs"
          >
            Profil Administrateur
          </h2>
          <p class="font-body-md text-body-md text-on-surface-variant">
            Gérez vos informations personnelles et les paramètres de sécurité de
            votre compte.
          </p>
        </div>
        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg">
          <!-- Left Column (Avatar & Quick Info) -->
          <div class="lg:col-span-4 flex flex-col gap-lg">
            <!-- User Identity Card -->
            <div
              class="glass-panel rounded-xl p-lg flex flex-col items-center text-center"
            >
              <div class="relative mb-md">
                <div
                  class="w-32 h-32 rounded-full overflow-hidden border-4 border-surface-container-lowest shadow-sm"
                >
                  <img
                    alt="Admin Profile Picture"
                    class="w-full h-full object-cover"
                    data-alt="A close-up, high-quality profile portrait of an enterprise IT administrator. The aesthetic is clean, corporate, and modern, illuminated by bright, cool-toned white light that matches a modern UI interface. Subtle hints of 'primary blue' (#003f87) are visible in the crisp background blur, emphasizing professional authority."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCs4K9qmGLeCdgIcOyd5d24CTIo9NsMg00S8sJbpsiVbyfPAfgfpr6UT9LeWQkJM9WIxqnZZ_tBjhURVfwmUQ-jXNv70nh21M1F6qdUdDHxQZt7B1vZYYZyjJ7mNBOlQUuyuTPYbrOZBkNFRsq3WLSjnheVdJR-y6cnFipdyA4PZYSIifFPMmAq2VgoDmv2NKx4QnEPmtaHn8jpERwK7sMVMVUe84FjUuYz6tS-1uxRhqNFPpRrpRjTpybcvijOU7zJj61vLLkxBE0"
                  />
                </div>
                <button
                  class="absolute bottom-0 right-0 bg-primary-container text-on-primary rounded-full p-2 shadow-sm hover:bg-primary transition-colors"
                >
                  <span
                    class="material-symbols-outlined text-sm"
                    data-icon="photo_camera"
                    >photo_camera</span
                  >
                </button>
              </div>
              <h3
                class="font-headline-md text-headline-md text-on-background mb-xs"
              >
                Jean Dupont
              </h3>
              <div
                class="inline-flex items-center gap-xs px-sm py-xs bg-surface-container-high rounded-full mb-md"
              >
                <span
                  class="material-symbols-outlined text-[16px] text-primary"
                  data-icon="admin_panel_settings"
                  >admin_panel_settings</span
                >
                <span
                  class="font-label-md text-label-md text-on-surface-variant"
                  >Super Administrateur</span
                >
              </div>
              <div
                class="w-full border-t border-outline-variant/50 pt-md mt-sm flex flex-col gap-sm text-left"
              >
                <div class="flex items-center gap-sm text-on-surface-variant">
                  <span
                    class="material-symbols-outlined text-[20px]"
                    data-icon="mail"
                    >mail</span
                  >
                  <span class="font-body-sm text-body-sm"
                    >jean.dupont@gridops.pro</span
                  >
                </div>
                <div class="flex items-center gap-sm text-on-surface-variant">
                  <span
                    class="material-symbols-outlined text-[20px]"
                    data-icon="location_on"
                    >location_on</span
                  >
                  <span class="font-body-sm text-body-sm">Paris, France</span>
                </div>
                <div class="flex items-center gap-sm text-on-surface-variant">
                  <span
                    class="material-symbols-outlined text-[20px]"
                    data-icon="domain"
                    >domain</span
                  >
                  <span class="font-body-sm text-body-sm"
                    >Département IT Central</span
                  >
                </div>
              </div>
            </div>
            <!-- System Status Card -->
            <div
              class="bg-surface-container-lowest rounded-xl p-lg border border-outline-variant/50 shadow-sm"
            >
              <h4
                class="font-headline-sm text-headline-sm text-on-background mb-md flex items-center gap-sm"
              >
                <span
                  class="material-symbols-outlined text-secondary"
                  data-icon="speed"
                  >speed</span
                >
                Statut du Système
              </h4>
              <div class="flex flex-col gap-sm">
                <div
                  class="flex justify-between items-center p-sm bg-surface-container-low rounded-lg"
                >
                  <span
                    class="font-body-sm text-body-sm text-on-surface-variant"
                    >Dernière connexion</span
                  >
                  <span class="font-code-sm text-code-sm text-on-background"
                    >Aujourd'hui, 08:45</span
                  >
                </div>
                <div
                  class="flex justify-between items-center p-sm bg-surface-container-low rounded-lg"
                >
                  <span
                    class="font-body-sm text-body-sm text-on-surface-variant"
                    >Niveau d'accès</span
                  >
                  <span
                    class="font-label-md text-label-md text-primary bg-primary-container/10 px-2 py-1 rounded"
                    >Niveau 5 (Global)</span
                  >
                </div>
              </div>
            </div>
          </div>
          <!-- Right Column (Forms & Settings) -->
          <div class="lg:col-span-8 flex flex-col gap-lg">
            <!-- Edit Profile Form -->
            <div
              class="bg-surface-container-lowest rounded-xl border border-outline-variant/50 shadow-sm overflow-hidden"
            >
              <div
                class="p-lg border-b border-outline-variant/50 flex justify-between items-center"
              >
                <h3
                  class="font-headline-sm text-headline-sm text-on-background"
                >
                  Informations personnelles
                </h3>
                <button
                  class="text-primary font-label-md text-label-md hover:underline flex items-center gap-xs"
                >
                  <span
                    class="material-symbols-outlined text-[18px]"
                    data-icon="edit"
                    >edit</span
                  >
                  Modifier le profil
                </button>
              </div>
              <div class="p-lg">
                <form class="grid grid-cols-1 md:grid-cols-2 gap-md">
                  <div class="flex flex-col gap-xs">
                    <label
                      class="font-label-md text-label-md text-on-surface-variant"
                      for="firstName"
                      >Prénom</label
                    >
                    <input
                      class="font-body-md text-body-md bg-surface-container-lowest border border-outline rounded-lg px-sm py-2 text-on-background input-glow transition-shadow"
                      disabled=""
                      id="firstName"
                      type="text"
                      value="Jean"
                    />
                  </div>
                  <div class="flex flex-col gap-xs">
                    <label
                      class="font-label-md text-label-md text-on-surface-variant"
                      for="lastName"
                      >Nom</label
                    >
                    <input
                      class="font-body-md text-body-md bg-surface-container-lowest border border-outline rounded-lg px-sm py-2 text-on-background input-glow transition-shadow"
                      disabled=""
                      id="lastName"
                      type="text"
                      value="Dupont"
                    />
                  </div>
                  <div class="flex flex-col gap-xs md:col-span-2">
                    <label
                      class="font-label-md text-label-md text-on-surface-variant"
                      for="email"
                      >Adresse Email Professionnelle</label
                    >
                    <div class="relative">
                      <span
                        class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]"
                        data-icon="mail"
                        >mail</span
                      >
                      <input
                        class="font-body-md text-body-md bg-surface-container-lowest border border-outline rounded-lg pl-xl pr-sm py-2 w-full text-on-background input-glow transition-shadow"
                        disabled=""
                        id="email"
                        type="email"
                        value="jean.dupont@gridops.pro"
                      />
                    </div>
                  </div>
                  <div class="flex flex-col gap-xs md:col-span-2">
                    <label
                      class="font-label-md text-label-md text-on-surface-variant"
                      for="phone"
                      >Numéro d'Urgence (Astreinte)</label
                    >
                    <div class="relative">
                      <span
                        class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]"
                        data-icon="phone"
                        >phone</span
                      >
                      <input
                        class="font-body-md text-body-md bg-surface-container-lowest border border-outline rounded-lg pl-xl pr-sm py-2 w-full text-on-background input-glow transition-shadow"
                        disabled=""
                        id="phone"
                        type="tel"
                        value="+33 6 12 34 56 78"
                      />
                    </div>
                  </div>
                </form>
                <div
                  class="mt-lg flex justify-end hidden"
                  id="saveProfileActions"
                >
                  <button
                    class="px-lg py-2 rounded-lg font-label-md text-label-md text-secondary border border-outline hover:bg-surface-container-high transition-colors mr-sm"
                  >
                    Annuler
                  </button>
                  <button
                    class="px-lg py-2 rounded-lg font-label-md text-label-md bg-primary-container text-on-primary hover:bg-primary transition-colors"
                  >
                    Enregistrer
                  </button>
                </div>
              </div>
            </div>
            <!-- Security Settings Bento Box -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
              <!-- Password Section -->
              <div
                class="bg-surface-container-lowest rounded-xl border border-outline-variant/50 shadow-sm p-lg flex flex-col"
              >
                <div class="flex items-center gap-sm mb-md">
                  <span
                    class="material-symbols-outlined text-primary"
                    data-icon="lock"
                    >lock</span
                  >
                  <h3
                    class="font-headline-sm text-headline-sm text-on-background"
                  >
                    Sécurité
                  </h3>
                </div>
                <p
                  class="font-body-sm text-body-sm text-on-surface-variant mb-md"
                >
                  Dernière modification du mot de passe il y a 45 jours.
                  Renouvellement requis dans 45 jours.
                </p>
                <button
                  class="mt-auto w-full px-lg py-2 rounded-lg font-label-md text-label-md border border-outline text-on-background hover:bg-surface-container-high transition-colors flex justify-center items-center gap-sm"
                >
                  <span
                    class="material-symbols-outlined text-[18px]"
                    data-icon="key"
                    >key</span
                  >
                  Modifier le mot de passe
                </button>
              </div>
              <!-- 2FA Section -->
              <div
                class="bg-surface-container-lowest rounded-xl border border-outline-variant/50 shadow-sm p-lg flex flex-col"
              >
                <div class="flex items-center gap-sm mb-md">
                  <span
                    class="material-symbols-outlined text-primary"
                    data-icon="verified_user"
                    >verified_user</span
                  >
                  <h3
                    class="font-headline-sm text-headline-sm text-on-background"
                  >
                    Authentification 2FA
                  </h3>
                </div>
                <div
                  class="flex items-center justify-between bg-surface-container-low p-sm rounded-lg mb-md"
                >
                  <div class="flex flex-col">
                    <span class="font-label-md text-label-md text-on-background"
                      >Application Authenticator</span
                    >
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Activé (Recommandé)</span
                    >
                  </div>
                  <!-- Toggle Switch Visual -->
                  <div
                    class="w-10 h-6 bg-primary-container rounded-full relative cursor-pointer"
                  >
                    <div
                      class="w-4 h-4 bg-on-primary rounded-full absolute right-1 top-1 shadow-sm"
                    ></div>
                  </div>
                </div>
                <button
                  class="mt-auto w-full px-lg py-2 rounded-lg font-label-md text-label-md text-primary bg-primary/5 hover:bg-primary/10 transition-colors"
                >
                  Gérer les méthodes 2FA
                </button>
              </div>
            </div>
            <!-- Login History List -->
            <div
              class="bg-surface-container-lowest rounded-xl border border-outline-variant/50 shadow-sm overflow-hidden"
            >
              <div class="p-lg border-b border-outline-variant/50">
                <h3
                  class="font-headline-sm text-headline-sm text-on-background"
                >
                  Historique de connexion
                </h3>
              </div>
              <div class="flex flex-col">
                <!-- Row 1 -->
                <div
                  class="flex items-center justify-between p-md border-b border-outline-variant/30 hover:bg-surface-container-low transition-colors"
                >
                  <div class="flex items-center gap-md">
                    <div
                      class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant"
                    >
                      <span
                        class="material-symbols-outlined"
                        data-icon="computer"
                        >computer</span
                      >
                    </div>
                    <div class="flex flex-col">
                      <span
                        class="font-label-md text-label-md text-on-background"
                        >MacBook Pro - Chrome</span
                      >
                      <span
                        class="font-body-sm text-body-sm text-on-surface-variant"
                        >IP: 192.168.1.45 • Paris, FR</span
                      >
                    </div>
                  </div>
                  <div class="flex flex-col items-end">
                    <span
                      class="font-label-md text-label-md text-primary flex items-center gap-xs"
                    >
                      <span
                        class="w-2 h-2 rounded-full bg-primary inline-block"
                      ></span>
                      Actif
                    </span>
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Aujourd'hui, 08:45</span
                    >
                  </div>
                </div>
                <!-- Row 2 -->
                <div
                  class="flex items-center justify-between p-md border-b border-outline-variant/30 hover:bg-surface-container-low transition-colors"
                >
                  <div class="flex items-center gap-md">
                    <div
                      class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant"
                    >
                      <span
                        class="material-symbols-outlined"
                        data-icon="smartphone"
                        >smartphone</span
                      >
                    </div>
                    <div class="flex flex-col">
                      <span
                        class="font-label-md text-label-md text-on-background"
                        >iPhone 14 Pro - Safari</span
                      >
                      <span
                        class="font-body-sm text-body-sm text-on-surface-variant"
                        >IP: 10.0.0.12 • Lyon, FR</span
                      >
                    </div>
                  </div>
                  <div class="flex flex-col items-end">
                    <span
                      class="font-label-md text-label-md text-on-surface-variant"
                      >Déconnecté</span
                    >
                    <span
                      class="font-body-sm text-body-sm text-on-surface-variant"
                      >Hier, 19:20</span
                    >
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
