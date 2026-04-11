@props([
    'icons' => [],
    'speed' => '20s'
])

<div class="overflow-hidden">
    
    <div 
        class="flex whitespace-nowrap items-center cursor-default animate-marquee"
        style="animation-duration: {{ $speed }}"
    >

        @foreach (range(1, 2) as $loop)
            <div class="flex space-x-12 px-6 items-center text-3xl font-black uppercase text-neo-dark1">
                
                @foreach ($icons as $icon)
                    <span>
                        <i class="{{ $icon['class'] }} {{ $icon['color'] ?? '' }}"></i>
                    </span>
                @endforeach

            </div>
        @endforeach

    </div>

</div>