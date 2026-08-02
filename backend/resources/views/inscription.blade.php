<!DOCTYPE html>
@if($errors->any())
    <div id="error-message">
        @foreach($errors->all() as $error)
            {{ $error }}
        @endforeach
    </div>
@endif

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Inscription | VoltGrid Management</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Use the provided Tailwind Config -->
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
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "md": "16px",
                    "margin-desktop": "32px",
                    "lg": "24px",
                    "xs": "4px",
                    "sm": "8px",
                    "xl": "32px",
                    "base": "8px",
                    "gutter": "24px",
                    "margin-mobile": "16px"
            },
            "fontFamily": {
                    "code-sm": ["monospace"],
                    "headline-lg": ["Poppins"],
                    "label-md": ["Poppins"],
                    "body-md": ["Poppins"],
                    "headline-sm": ["Poppins"],
                    "headline-lg-mobile": ["Poppins"],
                    "display-lg": ["Poppins"],
                    "body-sm": ["Poppins"],
                    "headline-md": ["Poppins"],
                    "body-lg": ["Poppins"]
            },
            "fontSize": {
                    "code-sm": ["13px", {"lineHeight": "18px", "fontWeight": "400"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "60px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.25) !important;
            border-color: #0056b3 !important;
        }
        .segmented-control input:checked + label {
            background-color: #0056b3;
            color: #ffffff;
        }
    </style>
    <style>
#error-message {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    background-color: #dc3545;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    min-width: 300px;
    text-align: center;
}
</style>
<script>
setTimeout(() => {
    let error = document.getElementById('error-message');
    if(error){
        error.style.display = "none";
    }
}, 3000);
</script>
</head>
<body class="bg-surface font-body-md text-on-surface min-h-screen">
<main class="flex flex-col md:flex-row min-h-screen">
<!-- Left Side: Registration Form -->
<section class="w-full md:w-1/2 lg:w-[45%] bg-surface flex flex-col justify-center items-center px-6 py-12 md:px-margin-desktop">
<div class="max-w-md w-full space-y-8">
<!-- Header & Logo -->
<div class="flex flex-col items-center md:items-start space-y-4">
<img
    src="{{ asset('images/Logo-sbee-transparent.png') }}"
    alt="Logo SBEE"
    class="h-25 w-25 object-contain">
<div class="text-center md:text-left">
<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">Créer un compte</h1>
<p class="font-body-md text-on-surface-variant mt-2">Rejoignez la plateforme de gestion d'énergie en tant que client.</p>
</div>
</div>
<!-- Form -->

<form action="/inscription" class="space-y-5 mt-8" action="/inscription" method="POST">
    @csrf
 
<div class="grid grid-cols-1 gap-5">
<!-- Full Name -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="space-y-1">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="first_name">Prénom</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">person</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-body-md transition-all" id="first_name" name="prenom" placeholder="Jean" required="" type="text"/>
</div>
</div>
<div class="space-y-1">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="last_name">Nom</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">person</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-body-md transition-all" id="last_name" name="nom" placeholder="Dupont" required="" type="text"/>
</div>
</div>
</div>
<!-- Email -->
<div class="space-y-1">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="">Email professionnel</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">email</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-body-md transition-all" id="email" name="email" placeholder="nom@entreprise.com" required="" type="email"/>
</div>
</div>
<!-- Phone -->
<!-- Role Selector -->
<!-- mot_de_passe -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="space-y-1">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="mot_de_passe">Mot de passe</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-body-md transition-all" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required="" type="password"/>
</div>
</div>
<div class="space-y-1">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="confirmation_mot_de_passe">confirmation</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock_reset</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-body-md transition-all" id="confirmation_mot_de_passe" name="mot_de_passe_confirmation" placeholder="••••••••" required="" type="password"/>
</div>
</div>
</div>
</div>
<!-- CTA -->
<div class="pt-4">
<button class="w-full py-4 px-6 bg-primary-container text-on-primary font-bold rounded-lg text-body-lg hover:opacity-90 active:scale-95 transition-all shadow-md" type="submit"> S'inscrire
                           
                        </button>
</div>
<!-- Footer Link -->
<div class="text-center mt-6">
<p class="font-body-sm text-on-surface-variant">
                            Vous avez déjà un compte ? 
                            <a class="text-primary font-bold hover:underline" href="/connexion"> >Se connecter</a>
</p>
</div>
</form>
</div>
</section>
<!-- Right Side: Marketing Visual -->
<section class="hidden md:block md:w-1/2 lg:w-[55%] relative overflow-hidden">
<div class="absolute inset-0 bg-cover bg-center" data-alt="A cinematic, wide-angle shot of a high-tech smart grid electrical substation at twilight. Glowing blue energy conduits weave between metallic towers and ceramic insulators under a deep indigo sky. The lighting is dramatic, with cool blue tones and sharp industrial highlights, conveying a mood of advanced predictive technology and reliable energy management. The style is professional and corporate with a clean, high-contrast finish." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuATpcmDH4je5uPfEnTfUyqMUy8Z-5NlahswVGBGMp2jg_Kdl1FbPgAjD5P0RjEVpMc4KIO6I1Nh4ylpmtHGWHaslwjAsAg8Vdho98mfN4bt2LyqoGTWCA-Gtxe_8nrPreymGtpP1XgdPs3jc8dm4gs47xXC5c8kSV4xNbxRt-JVFyFtTExaR8gsdsQjEWNFDL0yquYxojCK9Zj6v8DWWvtY2Yg_uPwDDovOLVc2A2PoIyzbh0HEVQDEWtNoQgYwNCL5SoADNJtXUgr4')">
<!-- Subtle Dark Overlay with Gradient -->
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/40 to-transparent"></div>
</div>
<!-- Content Overlay -->
<div class="absolute bottom-0 left-0 p-margin-desktop lg:p-16 text-on-primary max-w-2xl">
<div class="bg-white/10 backdrop-blur-md p-8 rounded-xl border border-white/20">
<h2 class="font-display-lg text-display-lg leading-tight mb-6">L'avenir de l'énergie</h2>
<p class="font-body-lg text-on-primary/90 mb-8">
                        GridAlert transforme la gestion des services publics grâce à l'analyse prédictive en temps réel. Anticipez les pannes, optimisez la distribution et gérez vos actifs avec une précision inégalée.
                    </p>
<div class="flex items-center space-x-4">
<div class="flex -space-x-2">
<div class="w-10 h-10 rounded-full border-2 border-primary bg-surface-container-high flex items-center justify-center overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Close-up portrait of a professional female electrical engineer wearing a white hard hat and safety glasses, smiling confidently against a blurred industrial background. High-key lighting, corporate photography style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDV_PbygESuAQ8MNKVBw95sJTJ_nesZe12zu35F0rXCj3qYzFvAUjMh1ZSGSivSba4nobl1zvVIh8OxqWN36_5FO1wQoPcLkDIrlkMMWfa8e8jg2it8oUmMY-wr4IrYJov2FlpA9_Jz0xpcFCPoCfi38lY9WA1yNrefYfK-kG8rZjGurO9DFO9PFEozFrCvtz0t3_3XEgvDmbmDg7dM68G2b153r4W6tAbMSuAVFGEDorrRGGc34cdmQMraYpUvRLWu7jfolLULqj0F"/>
</div>
<div class="w-10 h-10 rounded-full border-2 border-primary bg-surface-container-high flex items-center justify-center overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a senior utility manager in a professional office setting, looking at the camera with a reassuring expression. Soft, warm office lighting, professional attire, modern corporate aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDbr1Jg38Yq6vQeq7xSgfoBvBqwhGvPoNkynx41_BNHso6MM85HTH5wkvdABqJQaEnx5o9LuwojotunQywprTSjVRvoHDokEFyZUjSG6JzAt59WYgHHheMDSGr2ovONp7OHcW_fJzPjHXUQGQlLQmJNqaRWZImKd3F5sPW3KAZC4UwkbNfE0SiffyQJZscIGYuRMQ-uNoy62ybN-cGijxXEoD_MNOBjYfOq7_dJeidB17lbSb_fub1SfZjW-4RlgiCgG3CiFWAvZUah"/>
</div>
<div class="w-10 h-10 rounded-full border-2 border-primary bg-surface-container-high flex items-center justify-center overflow-hidden text-primary font-bold text-[12px] bg-white">
                                +4k
                            </div>
</div>
<p class="font-label-md text-white/80">Utilisé par plus de 4,000 gestionnaires de réseau à travers l'Afrique.</p>
</div>
</div>
</div>
<!-- Micro-interaction decoration -->
<div class="absolute top-10 right-10 flex space-x-2 opacity-50">
<div class="w-2 h-2 rounded-full bg-white animate-pulse"></div>
<div class="w-2 h-2 rounded-full bg-white animate-pulse delay-75"></div>
<div class="w-2 h-2 rounded-full bg-white animate-pulse delay-150"></div>
</div>
</section>
</main>
<script>
        // Toggle Active State for Role Selector
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const roleLabels = document.querySelectorAll('.segmented-control label');

        roleInputs.forEach(input => {
            input.addEventListener('change', () => {
                roleLabels.forEach(label => {
                    label.classList.remove('bg-primary-container', 'text-on-primary');
                    label.classList.add('text-on-surface-variant');
                });
                
                const activeLabel = document.querySelector(`label[for="${input.id}"]`);
                activeLabel.classList.add('bg-primary-container', 'text-on-primary');
                activeLabel.classList.remove('text-on-surface-variant');
            });
        });

        // Initialize state
        document.querySelector('input[name="role"]:checked').dispatchEvent(new Event('change'));

        // Form submission micro-interaction
        const form = document.querySelector('form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span>';
            btn.classList.add('opacity-80');
            
            setTimeout(() => {
                btn.innerHTML = 'Compte créé !';
                btn.classList.remove('bg-primary-container');
                btn.classList.add('bg-green-600');
            }, 1500);
        });
    </script>
</body></html>