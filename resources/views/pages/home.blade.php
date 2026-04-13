{{-- ? pages.home --}}
@extends('layouts.app')

@section('title', 'Home | Baji Portfolio')

@section('content')
    <x-sections.hero-home>

    </x-sections.hero-home>

    <div class="bg-neo-green border-4 border-neo-dark1 py-4 mb-12 overflow-hidden shadow-neo">
        <x-ui.tech-marquee 
            speed="15s"
            :icons="[
                ['class' => 'fa-brands fa-react', 'color' => 'text-blue-800'],
                ['class' => 'fa-brands fa-laravel', 'color' => 'text-red-500'],
                ['class' => 'fa-brands fa-js', 'color' => 'text-yellow-400'],
                ['class' => 'fa-brands fa-node-js'],
                ['class' => 'fa-brands fa-github'],
                ['class' => 'fa-brands fa-bootstrap', 'color' => 'text-purple-700'],
                ['class' => 'fa-brands fa-html5', 'color' => 'text-red-600'],
                ['class' => 'fa-brands fa-css3-alt', 'color' => 'text-blue-500'],
                ['class' => 'fa-brands fa-php', 'color' => 'text-purple-700'],
                ['class' => 'fa-brands fa-git-alt'],
                ['class' => 'fa-brands fa-linux'],
                ['class' => 'fa-brands fa-windows', 'color' => 'text-sky-400'],
                ['class' => 'fa-solid fa-terminal'],
                ['class' => 'fa-brands fa-docker', 'color' => 'text-blue-400'],
                ['class' => 'fa-solid fa-shield-halved', 'color' => 'text-red-500'],
                ['class' => 'fa-solid fa-database'],
            ]"
        />
    </div>

    <x-sections.about>
    </x-sections.about>

    <x-sections.education>
    </x-sections.education>
    
    <x-sections.projects>
    </x-sections.projects>
    <x-sections.certificates>
    </x-sections.certificates>
@endsection