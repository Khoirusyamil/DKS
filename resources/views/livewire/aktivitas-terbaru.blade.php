<div class="relative">

    <button 
        type="button" 
        wire:click="toggleDropdown"
        class="relative group transition-transform duration-200 hover:scale-110"
    >
        <i class="fas fa-bell text-xl text-gray-700"></i>

        @if($this->unreadCount > 0)
        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px]
                     w-5 h-5 rounded-full flex items-center justify-center">
            {{ $this->unreadCount }}
        </span>
        @endif
    </button>

    @if($showDropdown)
    <div class="absolute right-0 mt-3 w-80 bg-white shadow-lg rounded-xl p-4 z-50 border">

        <h4 class="font-semibold text-sm mb-2">Aktivitas Terbaru</h4>

        <ul class="divide-y max-h-80 overflow-y-auto">

            @forelse($this->aktivitas as $item)
            <li
                wire:click="markAsRead({{ $item->id }})"
                class="py-3 flex items-start px-2 rounded-lg cursor-pointer transition
                       {{ $item->pivot->is_read ? 'bg-white' : 'bg-blue-50' }}"
            >
                <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-user"></i>
                </div>

                <div class="ml-3 flex-1">
                    <p class="text-sm {{ $item->pivot->is_read ? '' : 'font-semibold' }}">
                        <span class="font-semibold">{{ $item->actor_name }}</span>
                        {{ $item->aksi }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ $item->created_at->diffForHumans() }}
                    </p>
                </div>
            </li>
            @empty
            <li class="py-3 text-sm text-gray-500 text-center">
                Belum ada aktivitas
            </li>
            @endforelse

        </ul>
    </div>
    @endif
</div>
