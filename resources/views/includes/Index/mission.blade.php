@php
$mission = [
    [
        'icon' => 'uil uil-eye', 
        'title' => 'Our Vision', 
        'desc' => "To continuously provide quality products, most in demand for fair market price every day. We wish to be the first name to come to mind when you make your shopping list, and the most preferred supermarket in terms of quality, service, price, and convenience.", 
        'style' => "features p-6 shadow-sm shadow-slate-500 hover:shadow-xl hover:shadow-slate-800 transition duration-500 rounded-3xl mt-8", 
    ],
    [
        'icon' => 'uil uil-bullseye', 
        'title' => 'Our Mission', 
        'desc' => "For every household in Malé to be a regular RedWave customer. Our mission is to make sure that our customers are provided with the product lines that are most popular in demand, and to continuously update and introduce new improved products to the market at the best possible price. We aim to keep a steady stream of market research to keep track of fluctuating prices of commodities and target to import and distribute them at competitive prices.", 
        'style' => "features p-6 shadow-sm shadow-slate-500 hover:shadow-xl hover:shadow-slate-800 transition duration-500 rounded-3xl mt-8", 
    ],
    
    
];
@endphp

@foreach ($mission as $item)
    <div class="{{ $item['style'] }} text-center bg-white/2">
        <div class="size-20 text-white rounded-xl text-3xl flex justify-center items-center shadow-sm mx-auto bg-white/2 border border-slate-400 hover:border-orange-600 transition duration-500">
            <i class="{{ $item['icon'] }}"></i>
        </div>

        <div class="content mt-7">
            <h4 class="text-lg font-semibold text-slate-400 hover:text-slate-200 transition-all duration-500 ease-in-out">{{ $item['title'] }}</h4>
            <p class="text-slate-400 hover:text-slate-200 transition duration-500 mt-3">{{ $item['desc'] }}</p>
            
        </div>
    </div>
@endforeach