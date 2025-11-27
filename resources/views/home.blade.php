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


<x-layouts.app>
    <section class="grid gap-6 md:grid-cols-1 items-start py-8 pl-7 mt-25 md:mt-10 bg-white rounded-r-2xl container">
      <article class="flex flex-col md:flex-row items-center md:items-start gap-8 -translate-y-20 md:translate-y-0">
          <img src="/build/images/pug.jpeg" alt="Profiel foto" class="w-16 h-16 rounded-full object-cover"/>
          
          <div class="space-y-5">
            <h1 class="text-3xl md:text-4xl font-bold">
              Welkom in het portaal van V&VN, Puggy
            </h1>

            <p class="font-medium max-w-3xl">
              Hier kunt u eenvoudig en snel diverse zaken regelen en informatie vinden. 
              U kunt uw persoonlijke gegevens aanpassen, uw lidmaatschap bekijken en 
              beheren, en meer te weten komen over de bestuurseleden en hun 
              verantwoordelijkheden. Daarnaast kunt u door onze producten bladeren en uw 
              facturen en betalingsgeschiedenis inzien.</p>
              <x-partials.button href="{{ route('home') }}">Lees verder</x-button>
          </div>
        </article>
    </section>


    <section class="grid gap-6 py-8 pl-7 mt-15 bg-white rounded-lg container">
      <article class="flex flex-col gap-8 place-items-end">

          <div class="w-full md:w-5/6 translate-x-8">
            <h2 class="self-start text-3xl md:text-4xl font-bold m-0 mb-4">
              Nieuw bericht
            </h2>

            <x-partials.notification />

          <div class="w-full md:w-5/6 mt-6">
            <h2 class="text-3xl md:text-4xl font-bold m-0 mb-4">
              Mijn mogelijkheden
            </h2>

              
              <ul class="grid md:grid-cols-2 gap-x-5 gap-y-8 mb-5 rounded-l-2xl p-5 bg-[#328197]">
                @foreach($items as $item)
                    <li class="p-2">
                        <a href="{{ route($item['route']) }}" class="text-[#3b1e00] hover:text-[#e07700]">
                            <h3 class="mb-0 text-xl arrow-after font-bold text-white">{{ $item['title'] }}</h3>
                            <p class="font-medium text-white">
                                {{ $item['bodytext'] }}
                            </p>
                        </a>
                    </li>
                @endforeach
            </ul>
          </div> 
          </div>
        </article>
            
    </section>
</x-layouts.app>
