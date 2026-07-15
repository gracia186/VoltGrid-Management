<!DOCTYPE html><html class="light" lang="fr">
    @if ($errors->any())
    <div>
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


@if(session('erreur'))
    <div>
        {{ session('erreur') }}
    </div>
@endif
    <head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>VoltGrid Management - Connexion</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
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
                        "background": "#f9f9ff",
                        "tertiary": "#722b00",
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
                        "outline": "#727784",
                        "on-tertiary-fixed-variant": "#7b2f00",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "on-secondary-container": "#5b646b",
                        "secondary": "#575f67",
                        "inverse-on-surface": "#f0f0f9",
                        "error": "#ba1a1a",
                        "primary-fixed": "#d7e2ff",
                        "inverse-primary": "#acc7ff",
                        "inverse-surface": "#2e3037",
                        "primary-fixed-dim": "#acc7ff",
                        "surface": "#f9f9ff",
                        "on-surface": "#191c21",
                        "primary": "#003f87",
                        "surface-container": "#ededf6"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "8px",
                        "xs": "4px",
                        "base": "8px",
                        "margin-desktop": "32px",
                        "lg": "24px",
                        "xl": "32px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "md": "16px"
                    },
                    "fontFamily": {
                        "code-sm": ["monospace"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "code-sm": ["13px", { "lineHeight": "18px", "fontWeight": "400" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "display-lg": ["48px", { "lineHeight": "60px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }]
                    }
                }
            }
        }
    </script>
<style>
        .input-glow:focus-within {
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.25);
            border-color: #0056b3;
        }
        .illustration-bg {
            background: linear-gradient(135deg, #f2f3fc 0%, #e7e8f0 100%);
            position: relative;
            overflow: hidden;
        }
        .illustration-bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at 50% 50%, rgba(0, 86, 179, 0.05) 0%, transparent 70%);
        }
        /* Grid Pattern */
        .grid-pattern {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgba(114, 119, 132, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(114, 119, 132, 0.05) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-surface-container-lowest text-on-surface min-h-screen flex items-center justify-center p-md lg:p-0">
<div class="w-full max-w-6xl mx-auto flex flex-col lg:flex-row bg-surface-container-lowest lg:shadow-sm lg:border lg:border-outline-variant rounded-lg overflow-hidden lg:h-[800px] max-h-screen">
<!-- Left Side: Login Form -->
<div class="w-full lg:w-1/2 flex flex-col justify-center p-lg lg:p-margin-desktop bg-surface-container-lowest relative z-10">
<div class="max-w-md w-full mx-auto">
<!-- Logo & Branding -->
<div class="mb-xl flex flex-col items-center lg:items-start">
<img alt="VoltGrid Management Logo" class="w-24 h-24 mb-lg object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDmZiSqu0qHMIHaz0aw5845_Vmil5BTJ4EaoMVfmgS9tg4RnwyUFUkTzEmeGr7YzZ6ztdtZvXrvGaIDV-kaOrgoIjZXvShlGYO6ew2BpFZ8yHvQab-4HzzViDmcVC7vG0MKXjyEDcZ-dCPDmQCHrNrbtnaZYL9S15uD13b4oH4eAFwUvprNDoq_EQZt8XPXEbVt5yjrPWYGB4RZi98Wf-CKUinAGnhAPG7flJoE0USNJASO7lmnZZ-46xU9gwCaSk5OKqYyZeTAR0b2">
<h1 class="font-headline-lg text-headline-lg text-primary text-center lg:text-left mb-sm">VoltGrid Management</h1>
<p class="font-body-md text-body-md text-on-surface-variant text-center lg:text-left">Gestion d'infrastructure électrique d'entreprise</p>
</div>
<!-- Form -->
<form class="space-y-lg" action="/connexion" method="POST">
@csrf


<h2 class="font-headline-md text-headline-md text-on-surface mb-lg">Page de connexion</h2>
<!-- Email -->
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="email">Email</label>
<div class="relative rounded-DEFAULT border border-outline-variant bg-surface-container-lowest input-glow transition-shadow duration-200">
<div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline">mail</span>
</div>
<input class="block w-full pl-[48px] pr-md py-sm border-0 bg-transparent text-on-surface font-body-md text-body-md focus:ring-0 placeholder:text-outline/50" id="email" name="email" placeholder="admin@voltgrid.com" required="" type="email">
</div>
</div>
<!-- Password -->
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="password">Mot de passe</label>
<div class="relative rounded-DEFAULT border border-outline-variant bg-surface-container-lowest input-glow transition-shadow duration-200">
<div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline">lock</span>
</div>
<input class="block w-full pl-[48px] pr-md py-sm border-0 bg-transparent text-on-surface font-body-md text-body-md focus:ring-0 placeholder:text-outline/50" id="password" name="mot_de_passe" placeholder="••••••••" required="" type="password">
<button class="absolute inset-y-0 right-0 pr-md flex items-center text-outline hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
</div>
<!-- Remember Me & Forgot Password -->
<div class="flex items-center justify-between">
<div class="flex items-center">
<input class="h-4 w-4 text-primary-container focus:ring-primary-container border-outline-variant rounded-sm bg-surface-container-lowest" id="remember-me" name="remember-me" type="checkbox">
<label class="ml-sm block font-body-sm text-body-sm text-on-surface-variant" for="remember-me">
                                Se souvenir de moi
                            </label>
</div>
<div class="text-sm">
<a class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors" href="#">Mot de passe oublié ?</a>
</div>
</div>
<!-- Submit Button -->
<div class="pt-sm">
<button class="w-full flex justify-center py-[12px] px-md border border-transparent rounded-DEFAULT shadow-sm font-label-md text-label-md text-on-primary bg-primary-container hover:bg-primary-container/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-container transition-colors active:scale-[0.98]" type="submit">
                            Se connecter
                        </button>
</div><div class="text-center mt-sm">
    <p class="font-body-sm text-body-sm text-on-surface-variant">
        Pas encore de compte ? <a class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors" href="/inscription">S'inscrire</a>
    </p>
</div>
</form>
<!-- Help Link -->
<div class="mt-xl text-center lg:text-left">
<p class="font-body-sm text-body-sm text-on-surface-variant">
                        Besoin d'aide ? <a class="font-label-md text-label-md text-primary hover:underline" href="#">Contacter le support technique</a>
</p>
</div>
</div>
</div>
<!-- Right Side: Illustration -->
<div class="hidden lg:flex lg:w-1/2 illustration-bg grid-pattern border-l border-outline-variant items-center justify-center p-xl relative">
<!-- Abstract Grid Graphic -->
<div class="relative w-full max-w-lg h-96 flex items-center justify-center">
<!-- Decorative Circle -->
<div class="absolute w-64 h-64 rounded-full bg-primary-container/10 blur-xl"></div>
<!-- 3D/Flat Illustration Placeholder using placeholder + data-alt -->
<div class="w-full h-full bg-contain bg-center bg-no-repeat relative z-10 drop-shadow-lg" data-alt="A modern, high-tech isometric 3D illustration of an electrical power grid substation. The scene features clean, sharp geometric structures resembling transformers and transmission towers, rendered in a crisp corporate style. The palette is predominantly pristine whites, light greys, and deep primary blues, set against a bright, professional light-mode background. Glowing energy lines pulse through the infrastructure, conveying stability and advanced utility management." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCiZbXlMNserFJOHBfVadCUjfydy6PZoCTK1HjCpAktHAXw3kfiiViJDQPfJYWDSyrrUhTwU7yz2dI6_G_6ocmwXq20O8IEYEPWXhVh-NKGE29cwALap6swQHzIEevp5vfqUhH9k2Me9Gyrn5iijsrxckhI2jPfGGkOhWtxbPuRpLVeKixPsTlJ69EavChLmZnjAh30UQFWhYKCQ7u6T1DpawubjkEUmHA4N2D8ZKaguERO-0MDrgdoOt7JoWtKpxx0OJiWnNCkGk_b')"></div>
<!-- Floating Data Chips -->
<div class="absolute top-10 right-10 bg-surface-container-lowest border border-outline-variant rounded-DEFAULT shadow-sm p-sm flex items-center gap-xs z-20 animate-bounce" style="animation-duration: 3s;">
<div class="w-2 h-2 rounded-full bg-[#198754]"></div>
<span class="font-code-sm text-code-sm text-on-surface">GRID_STATUS: STABLE</span>
</div>
<div class="absolute bottom-10 left-10 bg-surface-container-lowest border border-outline-variant rounded-DEFAULT shadow-sm p-sm flex items-center gap-xs z-20 animate-bounce" style="animation-duration: 4s; animation-delay: 1s;">
<span class="material-symbols-outlined text-primary text-sm">bolt</span>
<span class="font-code-sm text-code-sm text-on-surface">LOAD: 42.5 MW</span>
</div>
</div>
<!-- Overlay Text -->
<div class="absolute bottom-xl left-xl right-xl text-center">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Surveillance Réseau en Temps Réel</h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto">Interface de gestion centralisée pour une visibilité totale sur vos infrastructures électriques critiques.</p>
</div>
</div>
</div>


</body></html>