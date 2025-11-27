<?php
$items = [
    [
        'title' => 'Mijn overeenkomsten',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
    [
        'title' => 'Mijn bestanden',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
    [
        'title' => 'Mijn nieuwsbrieven',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
    [
        'title' => 'Mijn productoverzicht',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
    [
        'title' => 'Mijn ontwerpen',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
    [
        'title' => 'Mijn facturen',
        'bodytext' => 'Lorem ipsum dolor sit amet...',
        'route' => 'home',
    ],
];
?>


<header {{ $attributes }}>

    <div class="flex justify-between items-center py-7 px-0 bg-white w-full">
        <div class="flex items-center gap-2">
            <a class="w-32" href="{{ route('home') }}">
                <img src="/build/images/dolphiq-logo-full.svg" alt="Dolphiq Logo" class="h-full">
            </a>
        </div>

        <button id="hamburger" class="flex items-center gap-4" aria-expanded="false" aria-controls="dropdown">
            <span class="text-[#3b1e00] cursor-pointer">Menu</span>

            <div id="menu" class="w-8 h-6 flex flex-col justify-between leading-none">
                <span class="h-[3px] w-full bg-[#3b1e00] rounded transition-all duration-300 origin-left"></span>
                <span class="h-[3px] w-full bg-[#3b1e00] rounded transition-all duration-300 origin-left"></span>
                <span class="h-[3px] w-full bg-[#3b1e00] rounded transition-all duration-300 origin-left"></span>
            </div>
        </button>
    </div>

    <nav id="dropdown" role="navigation" class="grid gap-x-5 gap-y-8 invisible max-h-0 opacity-0 overflow-hidden bg-white absolute top-full left-0 right-0 px-12 py-6 shadow-lg duration-300 transition-[max-height,opacity,transform]">

        <form class="col-span-full">
            <label for="header-search" class="sr-only">Zoeken</label>
            <input id="header-search" class="w-full h-12 border border-black rounded-md px-3" placeholder="Zoeken binnen het mijn dolpiq portaal">
        </form>

        <ul class="grid md:grid-cols-2 gap-x-5 gap-y-8 mb-5">
              @foreach($items as $item)
                  <li class="mt-4">
                      <a href="{{ route($item['route']) }}" class="text-[#3b1e00] hover:text-[#e07700]">
                          <h3 class="mb-0 text-xl arrow-after font-bold">{{ $item['title'] }}</h3>
                          <p class="font-medium">
                              {{ $item['bodytext'] }}
                          </p>
                      </a>
                  </li>
              @endforeach
          </ul>

    </nav>

</header>
