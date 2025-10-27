@forelse ($brands as $brand)
    <div class="relative bg-white rounded-lg shadow-sm hover:shadow-xl transition duration-500 overflow-hidden group">
        <div class="p-3 md:p-6 text-center">
            <div class="h-20 md:h-32 w-full flex items-center justify-center mb-2 md:mb-4 bg-gray-50 rounded-lg">
                <img src="{{ $brand->image_url }}" class="max-h-16 md:max-h-24 max-w-full object-contain group-hover:scale-105 transition duration-500" alt="{{ $brand->name }}">
            </div>
            <div class="hidden md:block">
                <h4 class="text-lg font-semibold text-slate-700 mb-2">{{ $brand->name }}</h4>
                <p class="text-slate-400 text-sm">{{ $brand->category }}</p>
                @if($brand->description)
                    <p class="text-slate-500 text-xs mt-2">{{ Str::limit($brand->description, 50) }}</p>
                @endif
            </div>
        </div>
        <div class="absolute inset-0 bg-orange-600/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
        @if($brand->website_url)
            <a href="{{ $brand->website_url }}" target="_blank" class="absolute inset-0 z-10"></a>
        @endif
    </div>
@empty
    <div class="col-span-full text-center py-12">
        <div class="size-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="uil uil-store text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Brands Yet</h3>
        <p class="text-gray-500">Add some partner brands to showcase here!</p>
    </div>
@endforelse