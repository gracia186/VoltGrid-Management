<!doctype html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>GridAlert - Déclarer un incident</title>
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
      .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
      }
      .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #c2c6d4; /* outline-variant */
        border-radius: 4px;
      }

      /* Custom styles for radio priority buttons to look like segmented controls */
      .priority-radio:checked + label {
        background-color: var(--priority-bg, #0056b3);
        color: #ffffff;
        border-color: var(--priority-border, #0056b3);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
      }

      #priority-low:checked + label {
        --priority-bg: #575f67;
        --priority-border: #575f67;
      } /* secondary */
      #priority-med:checked + label {
        --priority-bg: #0056b3;
        --priority-border: #0056b3;
      } /* primary-container */
      #priority-high:checked + label {
        --priority-bg: #983c00;
        --priority-border: #983c00;
      } /* tertiary-container */
      #priority-crit:checked + label {
        --priority-bg: #ba1a1a;
        --priority-border: #ba1a1a;
      } /* error */
    </style>
  </head>
  <body
    class="bg-surface text-on-surface font-body-md text-body-md antialiased min-h-screen flex justify-center py-margin-desktop px-margin-mobile md:px-margin-desktop custom-scrollbar"
  >
  
    <!-- Main Container -->
    <main class="w-full max-w-3xl flex flex-col gap-lg">
      <!-- Contextual Header (Task focused, implies temporary departure from main app flow) -->
      <header class="flex items-center justify-between w-full">
        <button
          class="flex items-center gap-xs text-secondary hover:text-primary transition-colors group"
        >
          <span
            class="material-symbols-outlined text-[20px] group-hover:-translate-x-1 transition-transform"
            >arrow_back</span
          >
          <span class="font-label-md text-label-md"
            > <a href="/tableau-de-bord">Retour au tableau de bord</a> </span
          >
        </button>
        <div class="flex items-center gap-xs">
          <span
            class="material-symbols-outlined text-primary"
            data-weight="fill"
            style="font-variation-settings: &quot;FILL&quot; 1"
            >bolt</span
          >
          <span class="font-headline-sm text-headline-sm font-bold text-primary"
            >GridAlert</span
          >
        </div>
      </header>
          <!-- Form Card -->
          @if ($errors->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
              <ul class="list-disc list-inside">
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
        @endif
      <form action="/declarer-incident" method="POST"
        class="bg-surface-container-lowest border border-outline-variant rounded-lg shadow-sm flex flex-col overflow-hidden"
     enctype="multipart/form-data" >
      @csrf
      <input type="hidden" name="latitude" id="latitude">

      <input type="hidden" name="longitude" id="longitude">
      <input type="hidden" name="origine" value="admin">
        <!-- Card Header -->
        <div
          class="px-lg py-md border-b border-outline-variant bg-surface-container-lowest flex items-center gap-sm"
        >
          <div
            class="w-10 h-10 rounded-full bg-error-container flex items-center justify-center flex-shrink-0"
          >
            <span
              class="material-symbols-outlined text-on-error-container"
              data-weight="fill"
              style="font-variation-settings: &quot;FILL&quot; 1"
              >warning</span
            >
          </div>
          <div>
            <h1 class="font-headline-md text-headline-md text-on-surface">
              Déclarer un incident
            </h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
              Saisissez les détails de l'anomalie réseau pour intervention
              immédiate.
            </p>
          </div>
        </div>
        <!-- Card Body (Grid Layout) -->
        <div
          class="p-lg grid grid-cols-1 md:grid-cols-2 gap-lg bg-surface-container-lowest"
        >
          <!-- Titre (Full Width) -->
          <div class="col-span-1 md:col-span-2 flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant"
              for="incident-title"
              >Titre</label
            >
            <input
              class="w-full px-md py-[10px] bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 formocus:ring-primary/20 transition-all placeholder:text-on-surface-variant/50"
              id="incident-title"
              name="titre"
              placeholder="Ex: Chute de câble moyenne tension rue Pasteur"
              required=""
              type="text"
            />
          </div>
          <!-- Catégorie (Half Width) -->
          <div class="flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant"
              for="incident-category"
              >Catégorie</label
            >
            <div class="relative">
              <select
                class="w-full appearance-none px-md py-[10px] pr-10 bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer"
                id="incident-category"
                name="id_categorie" required
              >
           <option disabled selected value="">
        Sélectionner une catégorie
            </option>

            @foreach($categories as $categorie)

                <option value="{{ $categorie->id_categorie }}">
                    {{ $categorie->libelle_categorie }}
                </option>

            @endforeach
              </select>
              <span
                class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"
                >expand_more</span
              >
            </div>
          </div>
          <!-- Localisation (Half Width) -->
          <div class="flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant"
              for="incident-location"
              >Localisation</label
            >
            <div class="relative flex items-center">
              <span
                class="material-symbols-outlined absolute left-md text-on-surface-variant pointer-events-none"
                >location_on</span
              >
              <input
                class="w-full pl-10 pr-md py-[10px] bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-on-surface-variant/50"
                id="incident-location"
                name="localisation"
                placeholder="Adresse ou coordonnées GPS"
                required=""
                type="text"
              />
              <button
                class="absolute right-xs p-1 text-primary hover:bg-surface-container-high rounded"
                title="Utiliser ma position"
                type="button"
              >
                <span class="material-symbols-outlined text-[20px]"
                  >my_location</span
                >
              </button>
            </div>
          </div>
          <!-- Priorité (Full Width, Custom Segmented Control) -->
          <div class="col-span-1 md:col-span-2 flex flex-col gap-xs">
            <label class="font-label-md text-label-md text-on-surface-variant"
              >Priorité</label
            >
            <div
              class="flex flex-wrap sm:flex-nowrap gap-xs bg-surface-container-low p-xs rounded-lg border border-outline-variant/50"
            >
              <div class="flex-1 min-w-[100px]">
                <input
                  class="sr-only priority-radio"
                  id="priority-low"
                  name="priorite_incident"
                  type="radio"
                  value="low"
                />
                <label
                  class="flex items-center justify-center gap-xs w-full py-2 px-3 border border-transparent rounded bg-surface-container-lowest text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container-high transition-all"
                  for="priority-low"
                >
                  Basse
                </label>
              </div>
              <div class="flex-1 min-w-[100px]">
                <input
                  checked=""
                  class="sr-only priority-radio"
                  id="priority-med"
                  name="priorite_incident"
                  type="radio"
                  value="medium"
                />
                <label
                  class="flex items-center justify-center gap-xs w-full py-2 px-3 border border-transparent rounded bg-surface-container-lowest text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container-high transition-all"
                  for="priority-med"
                >
                  Moyenne
                </label>
              </div>
              <div class="flex-1 min-w-[100px]">
                <input
                  class="sr-only priority-radio"
                  id="priority-high"
                  name="priorite_incident"
                  type="radio"
                  value="high"
                />
                <label
                  class="flex items-center justify-center gap-xs w-full py-2 px-3 border border-transparent rounded bg-surface-container-lowest text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container-high transition-all"
                  for="priority-high"
                >
                  Haute
                </label>
              </div>
              <div class="flex-1 min-w-[100px]">
                <input
                  class="sr-only priority-radio"
                  id="priority-crit"
                  name="priorite_incident"
                  type="radio"
                  value="critical"
                />
                <label
                  class="flex items-center justify-center gap-xs w-full py-2 px-3 border border-transparent rounded bg-surface-container-lowest text-on-surface font-label-md text-label-md cursor-pointer hover:bg-surface-container-high transition-all"
                  for="priority-crit"
                >
                  <span class="material-symbols-outlined text-[16px]"
                    >local_fire_department</span
                  >
                  Critique
                </label>
              </div>
            </div>
          </div>
          <!-- Description (Full Width) -->
          <div class="col-span-1 md:col-span-2 flex flex-col gap-xs">
            <label
              class="font-label-md text-label-md text-on-surface-variant flex justify-between"
              for="incident-description"
            >
              Description
              <span class="font-body-sm text-body-sm text-outline font-normal"
                >Optionnel</span
              >
            </label>
            <textarea
              class="w-full px-md py-[10px] bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-on-surface-variant/50 resize-y custom-scrollbar"
              id="incident-description"
              name="description"
              placeholder="Décrivez les dégâts visibles, les risques potentiels, etc."
              rows="4"
            ></textarea>
          </div>
          <!-- Image Upload (Full Width) -->
          <div class="col-span-1 md:col-s pan-2 flex flex-col gap-xs">
            <label class="font-label-md text-label-md text-on-surface-variant"
              >Téléverser une image</label
            >
            <!-- Upload Dropzone -->
            <div
              class="relative flex flex-col items-center justify-center p-xl border-2 border-dashed border-outline-variant rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer group overflow-hidden"
              id="image-dropzone"
            >
              <input
                accept="image/*"
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                id="image-upload"
                name="image"
                onchange="previewImage(event)"
                type="file"
              />
              <!-- Initial State Content -->
              <div
                class="flex flex-col items-center gap-sm pointer-events-none"
                id="upload-prompt"
              >
                <div
                  class="w-12 h-12 rounded-full bg-surface-container-highest flex items-center justify-center group-hover:bg-primary/10 transition-colors"
                >
                  <span
                    class="material-symbols-outlined text-[28px] text-on-surface-variant group-hover:text-primary transition-colors"
                    >add_photo_alternate</span
                  >
                </div>
                <div class="text-center">
                  <p class="font-label-md text-label-md text-primary">
                    Cliquez ou glissez une image ici
                  </p>
                  <p
                    class="font-body-sm text-body-sm text-on-surface-variant mt-1"
                  >
                    PNG, JPG, GIF (Max 10MB)
                  </p>
                </div>
              </div>
              <!-- Preview State (Hidden initially) -->
              <div
                class="hidden absolute inset-0 w-full h-full bg-surface-container-lowest z-20 flex items-center justify-center p-2"
                id="image-preview-container"
              >
                <div
                  class="relative w-full h-full rounded flex items-center justify-center overflow-hidden border border-outline-variant/30"
                >
                  <img
                    alt="Aperçu de l'image"
                    class="max-h-full max-w-full object-contain"
                    id="image-preview"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVE0G0HVOmnPAe-VJ-mHektDtxiTWa3IEPfeDnzQVPEJC80V3dhmysZG_X3BMtIFz1w9XPntXwyLdSKyBDw1W-3rKaAN3VACIezSk1MP1hXNAQgHLz-th4pq1-BsK1HN2Fn8BMharlfZ2L4ZCfcrMVmQhxEwLRXvT9hCFGt0RWw5u3yQqxhycYVbzsqE6O1BhEMRHmH4-6viVjUrAlSGF1RTmeOcPSnSiOikqUbF9ysqrnjKEEEUBNwO7uwXOiXj35yXba6o4P9JK6"
                  />
                  <!-- Remove Image Button -->
                  <button
                    class="absolute top-sm right-sm w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur border border-outline-variant shadow-sm flex items-center justify-center text-on-surface hover:text-error hover:bg-error-container transition-colors z-30"
                    onclick="removeImage(event)"
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[18px]"
                      >close</span
                    >
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Card Footer (Actions) -->
        <div
          class="px-lg py-md border-t border-outline-variant bg-surface-container-lowest flex items-center justify-end gap-md rounded-b-lg"
        >
          <button
            class="px-lg py-[10px] rounded-lg font-label-md text-label-md text-on-surface-variant bg-transparent hover:bg-surface-container-high transition-colors"
            type="button"
          >
            Annuler
          </button>
          <button
            class="px-lg py-[10px] rounded-lg font-label-md text-label-md bg-primary text-on-primary hover:bg-primary/90 transition-colors shadow-sm flex items-center gap-xs"
            type="submit"
          >
            <span class="material-symbols-outlined text-[20px]">save</span>
            Enregistrer
          </button>
        </div>
      </form>
    </main>
    <script>
      // Simple script to handle image preview functionality
      function previewImage(event) {
        const input = event.target;
        const promptArea = document.getElementById("upload-prompt");
        const previewContainer = document.getElementById(
          "image-preview-container",
        );
        const previewImage = document.getElementById("image-preview");

        if (input.files && input.files[0]) {
          const reader = new FileReader();

          reader.onload = function (e) {
            previewImage.src = e.target.result;
            promptArea.classList.add("hidden");
            previewContainer.classList.remove("hidden");
            previewContainer.classList.add("flex");
          };

          reader.readAsDataURL(input.files[0]);
        }
      }

      function removeImage(event) {
        event.preventDefault(); // Prevent triggering the file input click
        event.stopPropagation();

        const input = document.getElementById("image-upload");
        const promptArea = document.getElementById("upload-prompt");
        const previewContainer = document.getElementById(
          "image-preview-container",
        );
        const previewImage = document.getElementById("image-preview");

        input.value = ""; // Clear the input
        previewImage.src = "#"; // Clear the image source

        previewContainer.classList.add("hidden");
        previewContainer.classList.remove("flex");
        promptArea.classList.remove("hidden");
        promptArea.classList.add("flex");
      }
    </script>
    <script>

navigator.geolocation.getCurrentPosition(
    function(position){

        document.getElementById('latitude').value =
            position.coords.latitude;

        document.getElementById('longitude').value =
            position.coords.longitude;

    },

    function(error){

        console.log("Localisation refusée");

    }
);

</script>
  </body>
</html>
