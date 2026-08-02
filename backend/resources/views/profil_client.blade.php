<!DOCTYPE html><html lang="fr" class="light" style=""><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">try{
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
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "margin-mobile": "16px",
                    "gutter": "24px",
                    "sm": "8px",
                    "xl": "32px",
                    "margin-desktop": "32px",
                    "md": "16px",
                    "xs": "4px",
                    "base": "8px",
                    "lg": "24px"
            },
            "fontFamily": {
                    "code-sm": ["monospace"],
                    "body-md": ["Poppins"],
                    "headline-lg-mobile": ["Poppins"],
                    "headline-md": ["Poppins"],
                    "label-md": ["Poppins"],
                    "display-lg": ["Poppins"],
                    "body-lg": ["Poppins"],
                    "headline-lg": ["Poppins"],
                    "headline-sm": ["Poppins"],
                    "body-sm": ["Poppins"]
            },
            "fontSize": {
                    "code-sm": ["13px", {"lineHeight": "18px", "fontWeight": "400"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "60px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
            }
          },
        },
      }
    }catch(_e){}</script><meta charset="utf-8"></head><body class="bg-background text-on-surface">
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0 h-full w-64 bg-surface-container-low border-r border-outline-variant z-50 flex flex-col py-md">
<!-- Brand Header -->
<div class="px-md mb-xl">
<div class="flex items-center gap-sm">
<div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined" data-original-icon="electrical_services">circle</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-black text-primary leading-none">GridAlert</h1>
<p class="font-label-md text-label-md text-on-surface-variant"></p>
</div>
</div>
</div>
<!-- Navigation Tabs -->

<!-- CTA -->

<!-- Footer Tabs -->

</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="w-full h-16 bg-surface-container-lowest border-b border-outline-variant shadow-sm flex justify-between items-center px-margin-desktop sticky top-0 z-40">
<div class="flex items-center">
<h2 class="font-headline-sm text-headline-sm font-bold text-primary">GridAlert</h2>
</div>
<div class="flex items-center gap-lg">
<div class="relative">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-outline">
<span class="material-symbols-outlined text-body-md">search</span>
</span>
<input type="text" placeholder="Rechercher..." class="bg-surface-container-low border-none rounded-full pl-10 pr-4 py-2 font-body-sm focus:ring-2 focus:ring-primary-fixed w-64 transition-all">
</div>
<div class="flex items-center gap-md">
<button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors relative">
<span class="material-symbols-outlined" data-original-icon="notifications">circle</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
</button>
<button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
<span class="material-symbols-outlined">settings</span>
</button>
<div class="h-8 w-[1px] bg-outline-variant mx-sm"></div>
<div class="flex items-center gap-sm cursor-pointer active:opacity-80 transition-opacity">
<img class="w-8 h-8 rounded-full border border-outline-variant object-cover" data-alt="A professional studio headshot of a middle-aged male executive in a corporate setting. He is wearing a clean, modern navy blue suit. The background is a soft-focus office environment with cool neutral tones and subtle glass reflections, echoing the professional and enterprise-grade aesthetic of the VoltGrid brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAM_4LLjGDrWSPbfhRXQ7a419uD8rKUiP3BOnW-OoVmL7C10PF5scOVckjTALHLl85m1_DHpxh_zu5nmFcOi-h9LstjVIRuUSRWznJfjjNHm9hQSn1vaY_XiTfxEGeQwqTw0hd7GuzYVMjbU_qxMd5FRJo4eHXs3d186hx1zLH0fcdAyc_JbvdWsLxpsNK1vNHxnJ4LP8xN9dMnfVh-SkJGPNfV3G-8xoXlSBXQSOuZmdMnFv1deB8ydWKhrOZQUMW03FCOjj0iX2XO">
<span class="font-body-sm text-on-surface font-semibold">
    {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
</span>
</div>
</div>
</div>
</header>

<!-- Page Content: User Profile -->
<div class="flex-grow flex items-center justify-center p-xl">

<div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">

<!-- Card Header with Avatar -->
<div class="relative bg-surface-container-low p-xl flex flex-col items-center border-b border-outline-variant">

<div class="relative group">

<img 
class="w-32 h-32 rounded-full border-4 border-surface-container-lowest object-cover shadow-md"
src="https://ui-avatars.com/api/?name={{ $utilisateur->prenom }}+{{ $utilisateur->nom }}&background=0056b3&color=fff"
alt="Photo de profil"
>

</div>


<h3 class="mt-md font-headline-sm text-headline-sm text-on-surface">
    {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
</h3>


<p class="font-body-sm text-on-surface-variant">
    {{ $utilisateur->role }}
</p>


</div>


<!-- Form Fields Section -->
<div class="p-xl space-y-lg">


<div class="grid grid-cols-1 md:grid-cols-2 gap-lg">


<!-- Nom et prénom -->
<div class="space-y-xs">

<label class="font-label-md text-label-md text-on-surface-variant">
Nom et prénom
</label>

<input 
type="text"
value="{{ $utilisateur->prenom }} {{ $utilisateur->nom }}"
readonly
class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface focus:ring-2 focus:ring-primary-fixed outline-none">

</div>



<!-- Adresse e-mail -->
<div class="space-y-xs">

<label class="font-label-md text-label-md text-on-surface-variant">
Adresse e-mail
</label>

<input 
type="email"
value="{{ $utilisateur->email }}"
readonly
class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface focus:ring-2 focus:ring-primary-fixed outline-none">

</div>



<!-- Mot de passe -->
<div class="space-y-xs">

<label class="font-label-md text-label-md text-on-surface-variant">
Mot de passe
</label>

<input 
type="password"
value="********"
readonly
class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface">

</div>



<!-- Date création -->
<div class="space-y-xs">

<label class="font-label-md text-label-md text-on-surface-variant">
Date de création du compte
</label>

<div class="p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface">

{{ $utilisateur->created_at->format('d/m/Y') }}

</div>

</div>


</div>



<!-- Action Buttons Section -->
<div class="pt-xl border-t border-outline-variant flex flex-col md:flex-row items-center justify-between gap-md">


<div class="flex flex-col md:flex-row gap-md w-full md:w-auto">

<a href="/modifier-profil-client"><button 
class="px-lg py-md bg-primary-container text-on-primary font-label-md rounded-lg hover:bg-opacity-90 active:scale-95 transition-all flex items-center justify-center gap-xs">

<span class="material-symbols-outlined text-[18px]">
edit
</span>

Modifier mes informations

</button></a>


<a href="/tableau-de-bord-client"> <button 
class="px-lg py-md border border-secondary text-secondary font-label-md rounded-lg hover:bg-surface-container-high active:scale-95 transition-all flex items-center justify-center gap-xs">

<span class="material-symbols-outlined text-[18px]">
lock_reset
</span>


Retour
</button></a>




</div>



<form action="{{ route('deconnexion') }}" method="POST">

@csrf

<button 
type="submit"
class="w-full md:w-auto px-lg py-md bg-error text-on-error font-label-md rounded-lg hover:bg-opacity-90 active:scale-95 transition-all flex items-center justify-center gap-xs">

<span class="material-symbols-outlined text-[18px]">
logout
</span>

Se déconnecter

</button>


</form>


</div>


</div>

</div>
</div>
</div>
</div>
<!-- Footer Information -->
<footer class="p-md text-center">
<p class="font-label-md text-label-md text-on-surface-variant">© 2024 VoltGrid Management. Système de Gestion d'Infrastructure Critique.</p>
</footer>
</main>
<script>
        // Simple micro-interaction for button feedback
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                // Future functionality can be injected here
                console.log('Action initiated: ' + btn.innerText);
            });
        });
    </script>

</body></html>