{{-- ? pages.home --}}
@extends('layouts.app')

@section('title', 'Home | Baji Portfolio')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12 relative">
        
        <div class="bg-neo-orange p-8 border-4 border-neo-dark1 shadow-neo flex flex-col justify-center">
            <div class="inline-block bg-white border-4 text-neo-dark1  border-neo-dark1 shadow-neo-dark1 px-6 py-3 font-bold text-sm mb-6 hover:-translate-y-1 hover:shadow-neo transition-all text-center  self-start uppercase">
                Newbie Tier
            </div>
            
            <h1 class="text-6xl font-black uppercase leading-tight mb-4 text-neo-dark1">
                Halo, Saya <br>
                <span class="bg-neo-dark1 text-white px-2">Baji</span>
            </h1>
            
            <p class="text-xl font-bold text-neo-dark1 mb-8 bg-white border-2 border-neo-dark1 p-4 shadow-neo-sm">
                Membangun arsitektur web tangguh, mengeksekusi logika backend yang presisi, dan siap menyelesaikan *quest* industri tingkat tinggi.
            </p>
            
            <div class="flex space-x-4">
                <a href="https://drive.google.com/file/d/1kLtqf1xFAP-_zzxDKj-e1S6dFtGnB_pR/view?usp=sharing" target="_blank" class="bg-neo-green text-neo-dark1 border-4 border-neo-dark1 px-6 py-3 font-black text-lg uppercase hover:-translate-y-1 hover:shadow-neo transition-all text-center">
                    Download CV
                </a>
                <a href="#about" class="bg-white text-neo-dark1 border-4 border-neo-dark1 px-6 py-3 font-black text-lg uppercase hover:-translate-y-1 hover:shadow-neo transition-all text-center">
                    Quest Log
                </a>
                <a href="#about" class="bg-white text-neo-dark1 border-4 border-neo-dark1 px-6 py-3 font-black text-lg uppercase hover:-translate-y-1 hover:shadow-neo transition-all text-center">
                    Identitas
                </a>
            </div>
        </div>

        <div class="bg-neo-gray border-4 border-neo-dark1 shadow-neo flex items-center justify-center min-h-avatar-card relative overflow-hidden group">
            <div class="absolute top-4 right-4 w-12 h-12 bg-neo-green border-4 border-neo-dark1 rounded-full"></div>
            <div class="absolute bottom-8 left-8 w-16 h-16 bg-neo-orange border-4 border-neo-dark1 rotate-12"></div>
            
            <div class="text-center z-10">
                <h2 class="text-3xl font-black text-neo-dark1 bg-white border-4 border-neo-dark1 p-4 shadow-neo-sm -rotate-2 group-hover:rotate-0 transition-transform">
                    [ INSERT AVATAR ]
                </h2>
            </div>
        </div>
    </div>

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