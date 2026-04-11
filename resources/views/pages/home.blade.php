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

        <x-sections.recent-quests title="Recent Quests">

            <x-ui.card 
                title="Sistem Integrasi BaGYM"
                category="Web System"
                description="Membangun infrastruktur website operasional untuk pusat kebugaran."
                bg="bg-white"
            />

            <x-ui.card 
                title="Puskesmas Bot"
                category="Automation"
                description="Pengembangan WhatsApp Chatbot untuk otomatisasi layanan informasi Puskesmas."
                bg="bg-neo-gray"
            />

            <x-ui.card 
                title="Baji Barbershop"
                category="Booking System"
                description="Sistem informasi reservasi modern untuk manajemen antrean barbershop."
                bg="bg-neo-green"
            />

        </x-sections.recent-quests>
        <x-sections.about>
            
        </x-sections.about>
        <x-sections.education>
            
        </x-sections.education>
        <x-sections.projects>

        </x-sections.projects>
    </div>
@endsection