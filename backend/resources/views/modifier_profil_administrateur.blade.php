<!DOCTYPE html>

<html class="light" lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Modifier mon profil - GridAlert</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Hanken+Grotesk:wght@600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@100..900&family=Poppins:wght@100..900&display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
          "colors": {
    "primary": "#ed1f24",
    "primary-container": "#ed1f24",
    "on-primary": "#ffffff",

    "secondary": "#ed1f24",
    "secondary-container": "#ed1f24",
    "on-secondary": "#ffffff",

    "tertiary": "#00cc66",
    "tertiary-container": "#00cc66",
    "on-tertiary": "#ffffff",

    "info": "#3b5998",

    "background": "#ffffff",
    "surface": "#ffffff",
    "surface-container-lowest": "#ffffff",

    "surface-container-low": "#f5f5f5",
    "surface-container": "#c0c0c0",
    "surface-container-high": "#999999",

    "on-surface": "#000000",
    "on-surface-variant": "#555555",

    "outline": "#c0c0c0",
    "outline-variant": "#c0c0c0",

    "error": "#ed1f24",
    "on-error": "#ffffff"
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
              "body-md": ["Poppins"],
              "headline-sm": ["Hanken Grotesk"],
              "label-sm": ["Poppins"],
              "body-lg": ["Poppins"],
              "display-lg-mobile": ["Hanken Grotesk"],
              "body-sm": ["Poppins"],
              "label-md": ["Poppins"],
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
