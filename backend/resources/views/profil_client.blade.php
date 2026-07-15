<!DOCTYPE html><html lang="fr" class="light" style=""><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">try{
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "primary-fixed": "#d7e2ff",
                    "on-error-container": "#93000a",
                    "on-surface": "#191c21",
                    "on-primary-fixed": "#001a40",
                    "primary": "#003f87",
                    "on-secondary-fixed": "#141d23",
                    "inverse-on-surface": "#f0f0f9",
                    "surface-container-high": "#e7e8f0",
                    "inverse-surface": "#2e3037",
                    "secondary": "#575f67",
                    "surface-container-highest": "#e1e2ea",
                    "on-secondary": "#ffffff",
                    "surface-variant": "#e1e2ea",
                    "on-secondary-container": "#5b646b",
                    "tertiary-fixed": "#ffdbcc",
                    "surface-bright": "#f9f9ff",
                    "on-secondary-fixed-variant": "#3f484f",
                    "on-error": "#ffffff",
                    "tertiary-container": "#983c00",
                    "on-surface-variant": "#424752",
                    "primary-fixed-dim": "#acc7ff",
                    "surface-container": "#ededf6",
                    "tertiary-fixed-dim": "#ffb694",
                    "secondary-fixed": "#dbe4ed",
                    "tertiary": "#722b00",
                    "inverse-primary": "#acc7ff",
                    "surface-tint": "#115cb9",
                    "outline": "#727784",
                    "error-container": "#ffdad6",
                    "secondary-fixed-dim": "#bfc8d0",
                    "outline-variant": "#c2c6d4",
                    "background": "#f9f9ff",
                    "surface-container-lowest": "#ffffff",
                    "primary-container": "#0056b3",
                    "on-tertiary-fixed-variant": "#7b2f00",
                    "on-primary": "#ffffff",
                    "secondary-container": "#d8e1ea",
                    "surface": "#f9f9ff",
                    "on-tertiary": "#ffffff",
                    "on-background": "#191c21",
                    "surface-dim": "#d9d9e2",
                    "surface-container-low": "#f2f3fc",
                    "on-primary-fixed-variant": "#004491",
                    "on-tertiary-fixed": "#351000",
                    "on-primary-container": "#bbd0ff",
                    "error": "#ba1a1a",
                    "on-tertiary-container": "#ffc2a7"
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
                    "body-md": ["Inter"],
                    "headline-lg-mobile": ["Inter"],
                    "headline-md": ["Inter"],
                    "label-md": ["Inter"],
                    "display-lg": ["Inter"],
                    "body-lg": ["Inter"],
                    "headline-lg": ["Inter"],
                    "headline-sm": ["Inter"],
                    "body-sm": ["Inter"]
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
<h1 class="font-headline-md text-headline-md font-black text-primary leading-none">VoltGrid</h1>
<p class="font-label-md text-label-md text-on-surface-variant">Utility Management</p>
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
<h2 class="font-headline-sm text-headline-sm font-bold text-primary">VoltGrid Management</h2>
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
<span class="font-body-sm text-on-surface font-semibold">Jean Dupont</span>
</div>
</div>
</div>
</header>
<!-- Page Content: User Profile -->
<div class="flex-grow flex items-center justify-center p-xl">
<!-- -->
<div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
<!-- Card Header with Avatar -->
<div class="relative bg-surface-container-low p-xl flex flex-col items-center border-b border-outline-variant">
<div class="relative group">
<img class="w-32 h-32 rounded-full border-4 border-surface-container-lowest object-cover shadow-md" data-alt="A close-up, high-quality professional portrait of a tech executive. The lighting is crisp and modern, featuring soft blue and white tones to match the corporate utility management brand. The subject has a confident expression, and the image is framed perfectly for a circular profile avatar, emphasizing reliability and clarity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZb4Sknaz0aoV8tubZnm5LQSUj9Hnv1ZoYrBWUpRFLWPAXAMS9RyJICJQ0Awz304awcEWvvY_M5w4hO5CSsnPnoXEUMne9dmt1fcpkce3jrlWOQn9EBR1r97yQYc1hI0b0YU24EHmlGrbtD9eiZf1d61cijUCF_YRnG5mlH0TP95kPDC54THmu4g69-r0N_uI0nfdyEr1yfSYpFT4v-rmY0pdXD70cNf_ml29ZM7Sy3ACFEH967UxvdkfhRS_cpqUDig-sf5Aus5qP">
<button class="absolute bottom-0 right-0 p-2 bg-primary text-on-primary rounded-full shadow-lg border-2 border-surface-container-lowest hover:bg-primary-container transition-colors active:scale-90">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
</div>
<h3 class="mt-md font-headline-sm text-headline-sm text-on-surface">Jean Dupont</h3>
<p class="font-body-sm text-on-surface-variant">Administrateur Réseau</p>
</div>
<!-- Form Fields Section -->
<div class="p-xl space-y-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
<!-- Nom et prénom -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">Nom et prénom</label>
<input type="text" value="Jean Dupont" class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface focus:ring-2 focus:ring-primary-fixed outline-none">
</div>
<!-- Nom d'utilisateur -->

<!-- Adresse e-mail -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">Adresse e-mail</label>
<input type="email" value="jean.dupont@voltgrid.com" class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface focus:ring-2 focus:ring-primary-fixed outline-none">
</div>
<!-- Date de création -->
<div class="space-y-xs"><label class="font-label-md text-label-md text-on-surface-variant">Mot de passe</label><input type="password" value="••••••••" class="w-full p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface focus:ring-2 focus:ring-primary-fixed outline-none"></div><div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">Date de création du compte</label>
<div class="p-md bg-surface-container border border-outline-variant rounded-lg font-body-md text-on-surface">
                                14 Mars 2023
                            </div>
</div>
</div>
<!-- Action Buttons Section -->
<div class="pt-xl border-t border-outline-variant flex flex-col md:flex-row items-center justify-between gap-md">
<div class="flex flex-col md:flex-row gap-md w-full md:w-auto">
<button class="px-lg py-md bg-primary-container text-on-primary font-label-md rounded-lg hover:bg-opacity-90 active:scale-95 transition-all flex items-center justify-center gap-xs">
<span class="material-symbols-outlined text-[18px]">edit</span>
                                Modifier mes informations
                            </button>
<button class="px-lg py-md border border-secondary text-secondary font-label-md rounded-lg hover:bg-surface-container-high active:scale-95 transition-all flex items-center justify-center gap-xs">
<span class="material-symbols-outlined text-[18px]" data-original-icon="lock_reset">circle</span>
                                Modifier mon mot de passe
                            </button>
</div>
<button class="w-full md:w-auto px-lg py-md bg-error text-on-error font-label-md rounded-lg hover:bg-opacity-90 active:scale-95 transition-all flex items-center justify-center gap-xs">
<span class="material-symbols-outlined text-[18px]">logout</span>
                            Se déconnecter
                        </button>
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