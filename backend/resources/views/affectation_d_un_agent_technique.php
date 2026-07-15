<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Affectation d'un agent technique</title>
    <!-- Material Symbols -->
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Tailwind Theme Configuration -->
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
              "headline-lg-mobile": ["Inter", "sans-serif"],
              "headline-md": ["Inter", "sans-serif"],
              "headline-lg": ["Inter", "sans-serif"],
              "headline-sm": ["Inter", "sans-serif"],
              "label-md": ["Inter", "sans-serif"],
              "display-lg": ["Inter", "sans-serif"],
              "body-md": ["Inter", "sans-serif"],
              "body-lg": ["Inter", "sans-serif"],
              "body-sm": ["Inter", "sans-serif"],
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
  <body
    class="bg-surface-dim min-h-screen flex items-center justify-center p-md"
  >
    <!-- Modal Backdrop -->
    <div
      class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-40 transition-opacity"
    ></div>
    <!-- Modal Container -->
    <main
      class="relative z-50 bg-surface-container-lowest w-full max-w-2xl rounded-lg shadow-xl flex flex-col overflow-hidden animate-[fade-in_0.2s_ease-out]"
    >
      <!-- Header -->
      <header
        class="flex items-center justify-between px-lg py-md border-b border-outline-variant bg-surface-container-lowest"
      >
        <h1 class="font-headline-sm text-headline-sm text-on-surface">
          Affectation d'un agent technique
        </h1>
        <button
          class="p-sm text-on-surface-variant hover:bg-surface-container-highest rounded-full transition-colors flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-primary"
        >
          <span
            class="material-symbols-outlined"
            style="font-variation-settings: &quot;FILL&quot; 0"
            >close</span
          >
        </button>
      </header>
      <!-- Scrollable Content -->
      <div class="p-lg flex flex-col gap-xl overflow-y-auto max-h-[716px]">
        <!-- Incident Summary Card -->
        <section
          aria-labelledby="summary-title"
          class="bg-surface-container-low rounded-lg p-md border border-outline-variant shadow-sm flex flex-col gap-sm"
        >
          <div class="flex items-center gap-sm mb-xs">
            <span
              class="material-symbols-outlined text-error"
              style="font-variation-settings: &quot;FILL&quot; 1"
              >warning</span
            >
            <h2
              class="font-label-md text-label-md text-on-surface uppercase tracking-wider"
              id="summary-title"
            >
              Résumé de l'incident
            </h2>
          </div>
          <div class="flex justify-between items-start">
            <div>
              <div class="font-headline-sm text-headline-sm text-on-surface">
                Panne de Transformateur Haute Tension
              </div>
              <div
                class="font-body-sm text-body-sm text-on-surface-variant mt-xs"
              >
                ID: INC-2023-892 • Secteur Nord, Sous-station Alpha
              </div>
            </div>
            <span
              class="inline-flex items-center px-2 py-1 rounded-full bg-error-container text-on-error-container font-label-md text-label-md"
              >Critique</span
            >
          </div>
        </section>
        <!-- Agent Selection Form Group -->
        <section aria-labelledby="agents-title" class="flex flex-col gap-md">
          <div class="flex items-center justify-between">
            <h3
              class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider"
              id="agents-title"
            >
              Agents disponibles
            </h3>
            <button
              class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors flex items-center gap-xs"
            >
              <span class="material-symbols-outlined text-[16px]"
                >filter_list</span
              >
              Filtrer
            </button>
          </div>
          <!-- Custom Radio List for Agents -->
          <div
            aria-labelledby="agents-title"
            class="flex flex-col gap-sm"
            role="radiogroup"
          >
            <!-- Agent Option 1 (Selected) -->
            <label
              class="relative flex items-center p-md rounded-lg border-2 border-primary bg-primary-fixed/20 cursor-pointer transition-all hover:bg-primary-fixed/30 focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2 focus-within:ring-offset-surface-container-lowest"
            >
              <input
                checked=""
                class="sr-only"
                name="agent"
                type="radio"
                value="1"
              />
              <div class="flex-shrink-0 mr-md">
                <div
                  class="w-10 h-10 rounded-full bg-surface-container-high overflow-hidden border border-outline-variant"
                >
                  <img
                    alt="Avatar"
                    class="w-full h-full object-cover"
                    data-alt="Portrait of a male technical field agent in his 30s wearing a high-visibility utility vest and hard hat. He has a serious, professional expression. The background is a blurred industrial setting. Bright, clear daylight."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqT1PzWq5OSuRMFZXG4duPGP0jUeaaF0PKfbBBoG7Ohn-SyjwXlmPMCO3_Xo_8jrmIxYBd9uJgQ3dCxMbmpHp0ClzAx-ZEwR81kFSCimuGMP_9mkyw8Nit6TLcmuw4Cs3EzyJV4CGcpgT1Op3gisWDaFhG4sy_vCOtpChb29yF0qvnJLCUWBloN7vzDv2OY2ZGB_uendFeZiJcMShF9YaqW2BrqCTgXSggXFDsTfthNrImC06ODpTXvbMeoJrNM1i_GS316xHdjh2F"
                  />
                </div>
              </div>
              <div class="flex-grow flex justify-between items-center">
                <div>
                  <div
                    class="font-headline-sm text-headline-sm text-on-surface"
                  >
                    Jean Dupont
                  </div>
                  <div
                    class="font-body-sm text-body-sm text-on-surface-variant"
                  >
                    Technicien Électromécanicien
                  </div>
                </div>
                <div class="flex flex-col items-end gap-xs w-32">
                  <div class="font-label-md text-label-md text-primary">
                    Charge: 20%
                  </div>
                  <div
                    class="w-full bg-surface-container-highest rounded-full h-1.5 overflow-hidden"
                  >
                    <div
                      class="bg-primary h-1.5 rounded-full"
                      style="width: 20%"
                    ></div>
                  </div>
                </div>
              </div>
              <span
                class="material-symbols-outlined absolute right-md text-primary"
                style="font-variation-settings: &quot;FILL&quot; 1"
                >check_circle</span
              >
            </label>
            <!-- Agent Option 2 -->
            <label
              class="relative flex items-center p-md rounded-lg border border-outline-variant bg-surface-container-lowest cursor-pointer transition-all hover:bg-surface-container-high focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2 focus-within:ring-offset-surface-container-lowest"
            >
              <input class="sr-only" name="agent" type="radio" value="2" />
              <div class="flex-shrink-0 mr-md">
                <div
                  class="w-10 h-10 rounded-full bg-surface-container-high overflow-hidden border border-outline-variant flex items-center justify-center text-primary-container font-headline-sm text-headline-sm"
                >
                  MC
                </div>
              </div>
              <div class="flex-grow flex justify-between items-center">
                <div>
                  <div
                    class="font-headline-sm text-headline-sm text-on-surface"
                  >
                    Marie Curie
                  </div>
                  <div
                    class="font-body-sm text-body-sm text-on-surface-variant"
                  >
                    Ingénieur Réseau
                  </div>
                </div>
                <div class="flex flex-col items-end gap-xs w-32">
                  <div class="font-label-md text-label-md text-tertiary">
                    Charge: 85%
                  </div>
                  <div
                    class="w-full bg-surface-container-highest rounded-full h-1.5 overflow-hidden"
                  >
                    <div
                      class="bg-tertiary h-1.5 rounded-full"
                      style="width: 85%"
                    ></div>
                  </div>
                </div>
              </div>
            </label>
            <!-- Agent Option 3 -->
            <label
              class="relative flex items-center p-md rounded-lg border border-outline-variant bg-surface-container-lowest cursor-pointer transition-all hover:bg-surface-container-high focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2 focus-within:ring-offset-surface-container-lowest"
            >
              <input class="sr-only" name="agent" type="radio" value="3" />
              <div class="flex-shrink-0 mr-md">
                <div
                  class="w-10 h-10 rounded-full bg-surface-container-high overflow-hidden border border-outline-variant"
                >
                  <img
                    alt="Avatar"
                    class="w-full h-full object-cover"
                    data-alt="Portrait of a female technical field agent in her 40s wearing standard utility company uniform with a blue collar. Professional and calm demeanor. The background is a plain light grey office wall to maintain focus on the subject. Soft, even studio lighting."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB3iOqVcqWqtWxmHq2onTZYk9CyEdf11tT88MgKT3skGrVgYdFRzUSa2R-_AvNZ2z5c1xErf4JwTt6Zb_veKrr2DsId-o7ly88bNRnRfdf_HCXaizcAXXOOj2cZakEXjOFX9AeSM9bHQMpicoQ_WG1D3ACTMd6k_riEw-I0Uhr_ds1a59ngJ-xEp2vsxUymgCaQdDogBWVpjPf0qu8qT5CXu51j_3Za_FLGjRyhu2v0Fl35Jpr5TrMlX--_pjeX6_xd4q6MJdR5NoXy"
                  />
                </div>
              </div>
              <div class="flex-grow flex justify-between items-center">
                <div>
                  <div
                    class="font-headline-sm text-headline-sm text-on-surface"
                  >
                    Claire Martin
                  </div>
                  <div
                    class="font-body-sm text-body-sm text-on-surface-variant"
                  >
                    Spécialiste Haute Tension
                  </div>
                </div>
                <div class="flex flex-col items-end gap-xs w-32">
                  <div class="font-label-md text-label-md text-secondary">
                    Charge: 50%
                  </div>
                  <div
                    class="w-full bg-surface-container-highest rounded-full h-1.5 overflow-hidden"
                  >
                    <div
                      class="bg-secondary h-1.5 rounded-full"
                      style="width: 50%"
                    ></div>
                  </div>
                </div>
              </div>
            </label>
          </div>
        </section>
        <!-- Configuration Row (Date & Priority) -->
        <div class="flex flex-col md:flex-row gap-lg">
          <!-- Date Selector -->
          <div class="flex-1 flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant"
              for="assignment-date"
              >Date d'affectation</label
            >
            <div class="relative">
              <div
                class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none"
              >
                <span
                  class="material-symbols-outlined text-on-surface-variant text-[20px]"
                  >calendar_today</span
                >
              </div>
              <input
                class="block w-full pl-xl pr-md py-sm font-body-md text-body-md text-on-surface bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-shadow"
                id="assignment-date"
                name="assignment-date"
                type="datetime-local"
                value="2023-10-27T08:00"
              />
            </div>
          </div>
          <!-- Priority Selector -->
          <div class="flex-1 flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant"
              for="priority-select"
              >Priorité de l'intervention</label
            >
            <div class="relative">
              <div
                class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none"
              >
                <span
                  class="material-symbols-outlined text-on-surface-variant text-[20px]"
                  >flag</span
                >
              </div>
              <select
                class="block w-full pl-xl pr-md py-sm font-body-md text-body-md text-on-surface bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary appearance-none transition-shadow"
                id="priority-select"
                name="priority"
              >
                <option value="low">Basse</option>
                <option value="medium">Moyenne</option>
                <option selected="" value="high">Haute (Recommandé)</option>
                <option value="critical">Critique</option>
              </select>
              <div
                class="absolute inset-y-0 right-0 pr-sm flex items-center pointer-events-none"
              >
                <span
                  class="material-symbols-outlined text-on-surface-variant text-[20px]"
                  >expand_more</span
                >
              </div>
            </div>
          </div>
        </div>
        <!-- Optional Note -->
        <div class="flex flex-col gap-xs">
          <label
            class="font-label-md text-label-md text-on-surface-variant"
            for="assignment-note"
            >Notes pour l'agent (Optionnel)</label
          >
          <textarea
            class="block w-full p-sm font-body-md text-body-md text-on-surface bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-shadow resize-none"
            id="assignment-note"
            placeholder="Ajouter des instructions spécifiques..."
            rows="2"
          ></textarea>
        </div>
      </div>
      <!-- Footer Actions -->
      <footer
        class="flex items-center justify-end gap-md px-lg py-md border-t border-outline-variant bg-surface-container-low"
      >
        <button
          class="px-md py-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary transition-colors border border-transparent"
        >
          Annuler
        </button>
        <button
          class="px-md py-sm rounded-lg font-label-md text-label-md bg-primary text-on-primary hover:bg-primary-container hover:text-on-primary-container focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-surface-container-low transition-colors shadow-sm flex items-center gap-xs"
        >
          <span class="material-symbols-outlined text-[18px]"
            >assignment_ind</span
          >
          Confirmer l'affectation
        </button>
      </footer>
    </main>
    <style>
      @keyframes fade-in {
        from {
          opacity: 0;
          transform: scale(0.98) translateY(10px);
        }
        to {
          opacity: 1;
          transform: scale(1) translateY(0);
        }
      }
    </style>
    <script>
      // Simple script to handle radio button visual state updates
      document.querySelectorAll('input[name="agent"]').forEach((radio) => {
        radio.addEventListener("change", (e) => {
          // Reset all
          document.querySelectorAll('input[name="agent"]').forEach((r) => {
            const label = r.closest("label");
            label.classList.remove(
              "border-primary",
              "bg-primary-fixed/20",
              "border-2",
            );
            label.classList.add(
              "border-outline-variant",
              "bg-surface-container-lowest",
              "border",
            );

            const icon = label.querySelector(
              ".material-symbols-outlined.right-md",
            );
            if (icon) icon.remove();
          });

          // Set active
          if (e.target.checked) {
            const label = e.target.closest("label");
            label.classList.remove(
              "border-outline-variant",
              "bg-surface-container-lowest",
              "border",
            );
            label.classList.add(
              "border-primary",
              "bg-primary-fixed/20",
              "border-2",
            );

            // Add check icon
            const checkIcon = document.createElement("span");
            checkIcon.className =
              "material-symbols-outlined absolute right-md text-primary";
            checkIcon.style.fontVariationSettings = "'FILL' 1";
            checkIcon.textContent = "check_circle";
            label.appendChild(checkIcon);
          }
        });
      });
    </script>
  </body>
</html>
