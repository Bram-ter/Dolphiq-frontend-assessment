<?php
$items = [
    [
        'date' => '10 sep',
        'title' => 'Netwerksessie: professionele werkomgeving',
        'event' => 'Webinar • Dolphiq Algemeen • 12:30 - 16:30',
    ],
    [
        'date' => '10 sep',
        'title' => 'Netwerksessie: professionele werkomgeving',
        'event' => 'Webinar • Dolphiq Algemeen • 12:30 - 16:30',
    ],
    [
        'date' => '10 sep',
        'title' => 'Netwerksessie: professionele werkomgeving',
        'event' => 'Webinar • Dolphiq Algemeen • 12:30 - 16:30',
    ],
];
?>

<x-layouts.app>
    <section class="grid gap-6 md:grid-cols-[auto_1fr] items-start py-8 pl-7 mt-25 bg-white rounded-r-2xl container">
      <article class="flex flex-col md:flex-row items-center md:items-start gap-8 -translate-y-20 md:translate-y-0">
          <img src="/build/images/pug.jpeg" alt="Profiel foto" class="w-16 h-16 rounded-full object-cover"/>
          
          <div class="space-y-5">
            <h1 class="text-3xl md:text-4xl font-bold">
              Mijn Dolphiq Agenda
            </h1>

            <x-partials.button class="font-medium text-l" href="{{ route('home') }}">Lees verder</x-button>

            <p class="font-medium max-w-3xl">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur sit amet lorem massa. Ut vitae volutpat diam, sit amet convallis elit. Proin risus odio, posuere at erat ac, malesuada venenatis diam.</p>
          </div>
        </article>
    </section>

    <section class="grid gap-6 py-8 pl-7 mt-15 bg-white rounded-lg container">
      <article class="flex flex-col gap-8 place-items-end">

          <div class="w-full md:w-5/6 translate-x-8 md:translate-0 mt-6">
            <h2 class="text-3xl md:text-4xl font-bold m-0 mb-4">
              September 2025
            </h2>

              
              <ul class="grid md:grid-cols-1 gap-x-5 gap-y-8 mb-5 rounded-l-2xl p-5">
                @foreach($items as $item)
                    <x-partials.notification>

                    </x-partials.notification>
                @endforeach
            </ul>
          </div>
        </article>
            
    </section>
</x-layouts.app>
