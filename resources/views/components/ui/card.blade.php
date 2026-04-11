@props([
    'title',
    'category',
    'description',
    'bg' => 'bg-neo-gray'
])

<div {{ $attributes->merge([
    'class' => "$bg border-4 border-neo-dark1 p-6 shadow-neo hover:-translate-y-2 transition-transform flex flex-col"
]) }}>
    
    <div class="bg-neo-dark1 text-white text-xs font-bold uppercase px-2 py-1 self-start mb-4">
        {{ $category }}
    </div>

    <h3 class="text-2xl font-black mb-2">
        {{ $title }}
    </h3>

    <p class="font-bold text-sm mb-4 grow">
        {{ $description }}
    </p>

    <div class="border-t-4 border-neo-dark1 pt-4 mt-auto">
        <a href="/project" class="font-black uppercase hover:text-neo-orange">
            Detail →
        </a>
    </div>

</div>