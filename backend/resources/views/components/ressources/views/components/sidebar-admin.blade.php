
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md text-primary font-bold">SBEE Alert</h1>
<p class="font-label-caps text-label-caps text-on-surface-variant">Electrical Systems</p>
</div>
<nav class="flex-1 space-y-1">
<!-- Tableau de bord -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/tableau-de-bord">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-caps text-label-caps">Tableau de bord</span>
</a>
<!-- Catégories (ACTIVE) -->
<a class="flex items-center gap-md px-md py-sm rounded-lg bg-secondary-fixed text-on-secondary-fixed-variant font-bold sidebar-active-accent transition-all cursor-pointer" href="">
<span class="material-symbols-outlined" data-icon="category">category</span>
<span class="font-label-caps text-label-caps">Catégories</span>
</a>
<!-- Agents -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/gestion-des-agents">
<span class="material-symbols-outlined" data-icon="engineering">engineering</span>
<span class="font-label-caps text-label-caps">Agents</span>
</a>
<!-- Utilisateurs -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/gestion-des-utilisateurs">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-label-caps text-label-caps">Utilisateurs</span>
</a>
<!-- Profil -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="/profil-administrateur">
<span class="material-symbols-outlined" data-icon="person">person</span>
<span class="font-label-caps text-label-caps">Profil</span>
</a>
</nav>
<div class="mt-auto border-t border-outline-variant pt-md">
<!-- Déconnexion -->
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all cursor-pointer" href="#">
<form action="{{ route('deconnexion') }}" method="POST">
@csrf
  <button 
      type="submit"
      class="w-full flex items-center gap-md px-md py-sm rounded-lg text-secondary font-body-md hover:bg-surface-container-high transition-colors"
  >
      <span class="material-symbols-outlined">logout</span>
      <span>Déconnexion</span>
  </button>