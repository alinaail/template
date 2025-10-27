@forelse ($outlets as $outlet)
    <div class="relative bg-white rounded-lg shadow-sm hover:shadow-xl transition duration-500 overflow-hidden group">
        <div class="p-3 md:p-6">
            @if($outlet->image)
                <div class="h-32 md:h-40 w-full rounded-lg overflow-hidden mb-3 md:mb-4">
                    <img src="{{ asset('storage/' . $outlet->image) }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                         alt="{{ $outlet->name }}">
                </div>
            @else
                <div class="h-32 md:h-40 w-full flex items-center justify-center mb-3 md:mb-4 bg-gray-50 rounded-lg">
                    <i class="uil uil-store text-gray-400 text-4xl"></i>
                </div>
            @endif
            
            <div>
                <h4 class="text-lg md:text-xl font-semibold text-slate-700 mb-2">{{ $outlet->name }}</h4>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-start">
                        <i class="uil uil-map-marker text-red-600 mr-2 mt-0.5 flex-shrink-0"></i>
                        <p class="text-slate-500">{{ $outlet->address }}</p>
                    </div>
                    
                    @if($outlet->phone)
                        <div class="flex items-center">
                            <i class="uil uil-phone text-red-600 mr-2 flex-shrink-0"></i>
                            <a href="tel:{{ $outlet->phone }}" class="text-slate-500 hover:text-red-600 transition-colors">{{ $outlet->phone }}</a>
                        </div>
                    @endif
                    
                    <div class="flex items-center">
                        <i class="uil uil-clock text-red-600 mr-2 flex-shrink-0"></i>
                        <p class="text-slate-500">{{ $outlet->opening_hours }}</p>
                    </div>
                    
                    @if($outlet->description)
                        <p class="text-slate-400 text-xs mt-3">{{ Str::limit($outlet->description, 100) }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="absolute inset-0 bg-red-600/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
    </div>
@empty
    <div class="col-span-full text-center py-12">
        <div class="size-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="uil uil-store text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Outlets Yet</h3>
        <p class="text-gray-500">Our store locations will be displayed here soon!</p>
    </div>
@endforelse