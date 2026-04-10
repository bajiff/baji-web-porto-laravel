{{-- ? pages.home --}}
@extends('layouts.app')

@section('title', 'Home | Baji Portfolio')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12 relative">
        
        <div class="bg-neo-orange p-8 border-4 border-neo-dark1 shadow-neo flex flex-col justify-center">
            <div class="inline-block bg-white text-neo-dark1 border-2 border-neo-dark1 px-3 py-1 font-bold text-sm mb-6 shadow-neo-sm self-start uppercase">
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
                <a href="#projects" class="bg-neo-green text-neo-dark1 border-4 border-neo-dark1 px-6 py-3 font-black text-lg uppercase hover:-translate-y-1 hover:shadow-neo transition-all text-center">
                    Lihat Quest Log
                </a>
                <a href="#about" class="bg-white text-neo-dark1 border-4 border-neo-dark1 px-6 py-3 font-black text-lg uppercase hover:-translate-y-1 hover:shadow-neo transition-all text-center">
                    Identitas
                </a>
            </div>
        </div>

        <div class="bg-neo-gray border-4 border-neo-dark1 shadow-neo flex items-center justify-center min-h-[400px] relative overflow-hidden group">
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
        <div class="animate-marquee flex whitespace-nowrap text-3xl font-black uppercase text-neo-dark1 items-center cursor-default">
            <div class="flex space-x-12 px-6 items-center">
                <span><i class="fa-brands fa-react text-blue-800"></i></span>
                <span><i class="fa-brands fa-laravel text-red-500"></i></span>
                <span><i class="fa-brands fa-tailwind-css text-sky-600"></i></span>
                <span><i class="fa-brands fa-js text-yellow-400"></i></span>
                <span><i class="fa-brands fa-node-js"></i></span>
                <span><i class="fa-brands fa-github"></i></span>
                <span><i class="fa-brands fa-bootstrap text-purple-700"></i></span>
                <span><i class="fa-brands fa-html5 text-red-600"></i></span>
                <span><i class="fa-brands fa-css3-alt text-blue-500"></i></span>
                <span><i class="fa-brands fa-php text-purple-700"></i></span>
                <span><i class="fa-brands fa-git-alt"></i></span>
                <span><i class="fa-brands fa-linux"></i></span>
                <span><i class="fa-brands fa-windows text-sky-400"></i></span>
                <span><i class="fa-solid fa-terminal"></i></span>
                <span><i class="fa-brands fa-docker text-blue-400"></i></span>
                <span><i class="fa-solid fa-shield-halved text-red-500"></i></span>
                <span><i class="fa-solid fa-database"></i></span>
            </div>

            <div class="flex space-x-12 px-6 items-center">
                <span><i class="fa-brands fa-react text-blue-800"></i></span>
                <span><i class="fa-brands fa-laravel text-red-500"></i></span>
                <span><i class="fa-brands fa-tailwind-css text-sky-600"></i></span>
                <span><i class="fa-brands fa-js text-yellow-400"></i></span>
                <span><i class="fa-brands fa-node-js"></i></span>
                <span><i class="fa-brands fa-github"></i></span>
                <span><i class="fa-brands fa-bootstrap text-purple-700"></i></span>
                <span><i class="fa-brands fa-html5 text-red-600"></i></span>
                <span><i class="fa-brands fa-css3-alt text-blue-500"></i></span>
                <span><i class="fa-brands fa-php text-purple-700"></i></span>
                <span><i class="fa-brands fa-git-alt"></i></span>
                <span><i class="fa-brands fa-linux"></i></span>
                <span><i class="fa-brands fa-windows text-sky-400"></i></span>
                <span><i class="fa-solid fa-terminal"></i></span>
                <span><i class="fa-brands fa-docker text-blue-400"></i></span>
                <span><i class="fa-solid fa-shield-halved text-red-500"></i></span>
                <span><i class="fa-solid fa-database"></i></span>
            </div>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-4xl font-black uppercase mb-6 text-neo-dark1 flex items-center">
            <span class="bg-neo-orange border-4 border-neo-dark1 px-4 py-2 shadow-neo-sm mr-4">🔥</span>
            Recent Quests
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white border-4 border-neo-dark1 p-6 shadow-neo hover:-translate-y-2 transition-transform flex flex-col">
                <div class="bg-neo-dark1 text-white text-xs font-bold uppercase px-2 py-1 self-start mb-4">Web System</div>
                <h3 class="text-2xl font-black mb-2">Sistem Integrasi BaGYM</h3>
                <p class="font-bold text-sm mb-4 grow">Membangun infrastruktur website operasional untuk pusat kebugaran.</p>
                <div class="border-t-4 border-neo-dark1 pt-4 mt-auto">
                    <a href="/project" class="font-black uppercase hover:text-neo-orange">Detail &rarr;</a>
                </div>
            </div>

            <div class="bg-neo-gray border-4 border-neo-dark1 p-6 shadow-neo hover:-translate-y-2 transition-transform flex flex-col">
                <div class="bg-neo-dark1 text-white text-xs font-bold uppercase px-2 py-1 self-start mb-4">Automation</div>
                <h3 class="text-2xl font-black mb-2">Puskesmas Bot</h3>
                <p class="font-bold text-sm mb-4 grow">Pengembangan WhatsApp Chatbot untuk otomatisasi layanan informasi Puskesmas.</p>
                <div class="border-t-4 border-neo-dark1 pt-4 mt-auto">
                    <a href="/project" class="font-black uppercase hover:text-neo-orange">Detail &rarr;</a>
                </div>
            </div>

            <div class="bg-neo-green border-4 border-neo-dark1 p-6 shadow-neo hover:-translate-y-2 transition-transform flex flex-col">
                <div class="bg-neo-dark1 text-white text-xs font-bold uppercase px-2 py-1 self-start mb-4">Booking System</div>
                <h3 class="text-2xl font-black mb-2">Baji Barbershop</h3>
                <p class="font-bold text-sm mb-4 grow">Sistem informasi reservasi modern untuk manajemen antrean barbershop.</p>
                <div class="border-t-4 border-neo-dark1 pt-4 mt-auto">
                    <a href="/project" class="font-black uppercase hover:text-neo-orange">Detail &rarr;</a>
                </div>
            </div>
        </div>
    </div>
@endsection