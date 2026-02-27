<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <title>Gestion d'événements</title>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<header class="bg-white shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between py-4">
      <!-- Brand -->
      <a href="{{ route('index') }}" class="flex items-center gap-3">
        <span class="text-3xl font-extrabold tracking-tight" style="font-family: 'Bebas Neue', sans-serif;">EVENTTTTT</span>
        <span class="hidden sm:inline text-sm text-gray-500">Gestion d'événements & billetterie</span>
      </a>

      <!-- Desktop nav -->
      <nav class="hidden md:flex items-center space-x-6">
        <a href="{{ route('index') }}" class="text-gray-700 hover:text-indigo-600 transition">Événements</a>

        <a href="{{ route('index') }}" class="text-gray-700 hover:text-indigo-600 transition">À propos</a>
      </nav>

      <!-- Auth / Actions -->
      <div class="hidden md:flex items-center gap-4">
        @auth
          <div class="relative" x-data="{ open:false }">
            <button onclick="document.getElementById('user-menu').classList.toggle('hidden')" class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-100">
              <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-semibold">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
              <span class="text-sm">{{ Auth::user()->name }}</span>
              <i class='bx bx-chevron-down text-lg'></i>
            </button>
            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-lg py-1">
                      <a href="{{ route('createEvent') }}" class="block px-4 py-2 text-sm text-grey-600 hover:bg-gray-50">
          <i class='bx bx-plus-circle'></i><span>Créer</span>
        </a>
          <a href="{{ route('dashboardEvent') }}" class="block px-4 py-2 text-sm text-grey-600 hover:bg-gray-50">Mes Évents</a>

              <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-50">
        Déconnexion
    </button>
</form>
            </div>
          </div>
        @else
          <a href="{{ route('form-login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Connexion</a>
        @endauth
      </div>

      <!-- Mobile menu button -->
      <div class="md:hidden">
        <button id="mobile-menu-button" class="p-2 rounded-md hover:bg-gray-100">
          <svg id="menu-open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" /></svg>
          <svg id="menu-close" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>

    <!-- Mobile nav -->
    <div id="mobile-menu" class="md:hidden hidden pb-4">
      <nav class="space-y-2">
        <a href="{{ route('index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Événements</a>
        <a href="{{ route('index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">À propos</a>
        @auth
        <a href="{{ route('index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 flex items-center gap-2"><i class='bx bx-plus-circle'></i> Créer</a>

          <a href="{{ route('dashboardEvent') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Tableau de bord</a>
          <a href="{{ route('logout') }}" class="block px-3 py-2 rounded-md text-red-600 hover:bg-gray-100">Déconnexion</a>
        @else
          <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-indigo-600 hover:bg-gray-100">Connexion</a>
        @endauth
      </nav>
    </div>
  </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  @yield('contenu')
</main>

<!-- Footer -->
<footer class="bg-white border-t">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <a href="{{ route('index') }}" class="flex items-center gap-3 mb-3">
          <span class="text-2xl font-extrabold" style="font-family: 'Bebas Neue', sans-serif;">EVENTTTTT</span>
        </a>
        <p class="text-gray-600 text-sm">Solution de gestion d'événements, billetterie et communication pour organisateurs.</p>
        <div class="flex items-center mt-4 space-x-3">
          <a href="{{ route('index') }}" class="text-gray-500 hover:text-indigo-600"><i class='bx bxl-facebook-square text-2xl'></i></a>
          <a href="{{ route('index') }}" class="text-gray-500 hover:text-indigo-600"><i class='bx bxl-instagram text-2xl'></i></a>
          <a href="{{ route('index') }}" class="text-gray-500 hover:text-indigo-600"><i class='bx bxl-twitter text-2xl'></i></a>
        </div>
      </div>

      <div class="flex justify-between md:col-span-2">
        <div>
          <h4 class="text-sm font-semibold text-gray-700 mb-3">Produits</h4>
          <ul class="space-y-2 text-sm text-gray-600">
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">Événements</a></li>
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">Billetterie</a></li>
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">Gestion participants</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-gray-700 mb-3">Aide</h4>
          <ul class="space-y-2 text-sm text-gray-600">
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">FAQ</a></li>
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">Contact</a></li>
            <li><a href="{{ route('index') }}" class="hover:text-indigo-600">CGU</a></li>
          </ul>
        </div>
        <div class="hidden md:block">
          <h4 class="text-sm font-semibold text-gray-700 mb-3">Newsletter</h4>
          <form action="#" method="POST" class="flex gap-2">
            <input type="email" placeholder="Votre email" class="px-3 py-2 border rounded-md text-sm w-full" />
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">S'abonner</button>
          </form>
        </div>
      </div>
    </div>

    <div class="mt-8 border-t pt-6 text-sm text-gray-500 text-center">
      &copy; {{ date('Y') }} EVENTTTTT — Site réalisé par Mike Candeago
    </div>
  </div>
</footer>

<!-- Optional modal for images (kept from original layout) -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-50">
  <img id="modal-image" class="max-h-[90vh] max-w-[90vw] rounded-md" alt="Expanded image">
</div>

<script>
  // Mobile menu toggle
  const btn = document.getElementById('mobile-menu-button');
  const menu = document.getElementById('mobile-menu');
  const openIcon = document.getElementById('menu-open');
  const closeIcon = document.getElementById('menu-close');
  btn?.addEventListener('click', () => {
    menu.classList.toggle('hidden');
    openIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
  });

  // Simple image modal behavior
  const modal = document.getElementById('modal');
  const modalImage = document.getElementById('modal-image');
  document.querySelectorAll('img').forEach(img=>{
    img.addEventListener('click', (e) => {
      if (img.closest('header') || img.closest('footer')) return;
      modalImage.src = img.src;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    });
  });
  modal?.addEventListener('click', ()=>{ modal.classList.add('hidden'); modal.classList.remove('flex'); });
</script>

</body>
</html>