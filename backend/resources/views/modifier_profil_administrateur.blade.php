<!DOCTYPE html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Modifier mon profil - GridAlert</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Hanken+Grotesk:wght@600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&family=Inter:wght@100..900&display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-tertiary-fixed-variant": "#564427",
              "secondary-container": "#2170e4",
              "on-primary": "#ffffff",
              "primary-fixed": "#d8e3fb",
              "on-tertiary-container": "#a38c6a",
              "error-container": "#ffdad6",
              background: "#f7f9fb",
              "surface-tint": "#545f73",
              "surface-bright": "#f7f9fb",
              outline: "#75777d",
              "on-secondary-fixed": "#001a42",
              "surface-container-lowest": "#ffffff",
              "on-secondary-container": "#fefcff",
              surface: "#f7f9fb",
              "inverse-surface": "#2d3133",
              primary: "#091426",
              "primary-container": "#1e293b",
              "surface-container-low": "#f2f4f6",
              "tertiary-fixed": "#fadfb8",
              "on-primary-fixed-variant": "#3c475a",
              "on-error": "#ffffff",
              "secondary-fixed": "#d8e2ff",
              secondary: "#0058be",
              "secondary-fixed-dim": "#adc6ff",
              "on-surface": "#191c1e",
              "tertiary-container": "#35260c",
              "on-secondary-fixed-variant": "#004395",
              "tertiary-fixed-dim": "#ddc39d",
              "inverse-primary": "#bcc7de",
              "on-secondary": "#ffffff",
              "outline-variant": "#c5c6cd",
              "on-error-container": "#93000a",
              "on-tertiary-fixed": "#271902",
              "on-background": "#191c1e",
              "surface-variant": "#e0e3e5",
              "surface-dim": "#d8dadc",
              error: "#ba1a1a",
              "primary-fixed-dim": "#bcc7de",
              "on-tertiary": "#ffffff",
              tertiary: "#1e1200",
              "on-primary-fixed": "#111c2d",
              "surface-container-highest": "#e0e3e5",
              "on-primary-container": "#8590a6",
              "surface-container-high": "#e6e8ea",
              "surface-container": "#eceef0",
              "on-surface-variant": "#45474c",
              "inverse-on-surface": "#eff1f3",
            },
            borderRadius: {
              DEFAULT: "0.125rem",
              lg: "0.25rem",
              xl: "0.5rem",
              full: "0.75rem",
            },
            spacing: {
              unit: "4px",
              "stack-sm": "8px",
              "margin-mobile": "16px",
              gutter: "24px",
              "stack-lg": "24px",
              "container-max": "1280px",
              "stack-md": "16px",
              "margin-desktop": "32px",
            },
            fontFamily: {
              "body-md": ["Inter"],
              "headline-sm": ["Hanken Grotesk"],
              "label-sm": ["Inter"],
              "body-lg": ["Inter"],
              "display-lg-mobile": ["Hanken Grotesk"],
              "body-sm": ["Inter"],
              "label-md": ["Inter"],
              "headline-md": ["Hanken Grotesk"],
              "display-lg": ["Hanken Grotesk"],
            },
            fontSize: {
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              "headline-sm": [
                "20px",
                { lineHeight: "28px", fontWeight: "600" },
              ],
              "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }],
              "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
              "display-lg-mobile": [
                "28px",
                {
                  lineHeight: "34px",
                  letterSpacing: "-0.01em",
                  fontWeight: "700",
                },
              ],
              "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
              "label-md": [
                "14px",
                {
                  lineHeight: "16px",
                  letterSpacing: "0.05em",
                  fontWeight: "600",
                },
              ],
              "headline-md": [
                "24px",
                { lineHeight: "32px", fontWeight: "600" },
              ],
              "display-lg": [
                "36px",
                {
                  lineHeight: "44px",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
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
        vertical-align: middle;
      }
      body {
        background-color: #f8fafc; /* Slate 50 from guidance */
      }
    </style>
  </head>
  <body
    class="min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop"
  >
    <!-- Main Container -->
    <main class="w-full max-w-[640px] animate-in fade-in duration-700">
      <!-- Profile Card -->
      <div
        class="bg-white border border-slate-200 rounded-lg overflow-hidden shadow-sm"
      >
        <!-- Card Header -->
        <div
          class="px-gutter py-stack-md border-b border-slate-100 flex items-center gap-stack-sm"
        >
          <span
            aria-hidden="true"
            class="material-symbols-outlined text-primary"
            >manage_accounts</span
          >
          <h1 class="font-headline-md text-headline-md text-primary">
            Modifier mon profil
          </h1>
        </div>
        <!-- Form Content -->
     <form action="{{ route('admin.update-profil') }}" method="POST" class="p-8 space-y-10">

@csrf
@method('PATCH')


<!-- Informations personnelles -->
<div class="space-y-6">


    <h2 class="font-headline-sm text-primary text-lg font-semibold">
        Informations personnelles
    </h2>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        <div class="flex flex-col gap-3">

            <label class="font-label-md text-on-surface">
                Prénom
            </label>

            <input
            class="w-full h-12 px-4 rounded-lg border border-outline-variant bg-white 
            focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition"
            type="text"
            name="prenom"
            value="{{ old('prenom', $admin->prenom) }}"
            required>

        </div>



        <div class="flex flex-col gap-3">

            <label class="font-label-md text-on-surface">
                Nom
            </label>

            <input
            class="w-full h-12 px-4 rounded-lg border border-outline-variant bg-white 
            focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition"
            type="text"
            name="nom"
            value="{{ old('nom', $admin->nom) }}"
            required>

        </div>



        <div class="flex flex-col gap-3 md:col-span-2">


            <label class="font-label-md text-on-surface">
                Email professionnel
            </label>


            <input
            class="w-full h-12 px-4 rounded-lg border border-outline-variant bg-white 
            focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition"
            type="email"
            name="email"
            value="{{ old('email', $admin->email) }}"
            required>


        </div>


    </div>


</div>




<!-- Sécurité -->

<div class="pt-8 border-t border-outline-variant space-y-6">


<h2 class="font-headline-sm text-primary text-lg font-semibold">
    Sécurité du compte
</h2>



<div class="grid grid-cols-1 md:grid-cols-2 gap-6">



<div class="flex flex-col gap-3">


<label class="font-label-md text-on-surface">

Nouveau mot de passe

<span class="text-on-surface-variant font-normal">
(facultatif)
</span>

</label>


<input
class="w-full h-12 px-4 rounded-lg border border-outline-variant bg-white
focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition"
type="password"
name="mot_de_passe"
placeholder="••••••••">


</div>





<div class="flex flex-col gap-3">


<label class="font-label-md text-on-surface">

Confirmer le mot de passe

</label>


<input
class="w-full h-12 px-4 rounded-lg border border-outline-variant bg-white
focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition"
type="password"
name="mot_de_passe_confirmation"
placeholder="••••••••">


</div>



</div>


</div>





<!-- Boutons -->

<div class="pt-8 border-t border-outline-variant flex justify-end gap-4">


<button
type="button"
onclick="window.history.back()"
class="h-12 px-8 rounded-lg border border-outline-variant 
text-on-surface hover:bg-surface-container transition">

Annuler

</button>




<button
type="submit"
class="h-12 px-8 rounded-lg bg-secondary text-white 
hover:bg-secondary-container transition shadow-sm">

Enregistrer les modifications

</button>


</div>



</form>
      </div>
      <!-- System Branding Footer -->
      <footer class="mt-stack-lg text-center">
        <div class="inline-flex items-center gap-2 opacity-40">
          <span
            class="font-headline-sm text-label-sm font-bold tracking-tighter text-primary"
            >GridAlert</span
          >
          <span class="w-1 h-1 rounded-full bg-primary"></span>
          <span
            class="font-label-sm text-label-sm uppercase tracking-widest text-on-surface-variant"
            >Infrastructure Intelligence</span
          >
        </div>
      </footer>
    </main>
    <script>
      // Simple micro-interaction for button feedback
      document
        .querySelector('button[type="submit"]')
        .addEventListener("click", function (e) {
          const btn = e.currentTarget;
          const originalContent = btn.innerHTML;

          // Temporary loading state simulation
          btn.classList.add("pointer-events-none", "opacity-80");
          btn.innerHTML = `<span class="material-symbols-outlined animate-spin text-[18px]">sync</span> Traitement...`;

          setTimeout(() => {
            btn.classList.remove("pointer-events-none", "opacity-80");
            btn.innerHTML = `<span class="material-symbols-outlined text-[18px]">check_circle</span> Enregistré`;
            btn.classList.replace("bg-slate-800", "bg-green-700");

            setTimeout(() => {
              btn.innerHTML = originalContent;
              btn.classList.replace("bg-green-700", "bg-slate-800");
            }, 2000);
          }, 800);
        });
    </script>
  </body>
</html>
