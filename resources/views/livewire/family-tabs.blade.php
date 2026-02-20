<div>
    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
            <li class="me-2">
                <button wire:click="setActiveTab('detail-keluarga')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'detail-keluarga' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Detail Keluarga
                </button>
            </li>
            <li class="me-2">
                <button wire:click="setActiveTab('anggota-keluarga')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'anggota-keluarga' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Anggota Keluarga
                </button>
            </li>
            <li class="me-2">
                <button wire:click="setActiveTab('bantuan')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'bantuan' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Bantuan
                </button>
            </li>
            <li class="me-2">
                <button wire:click="setActiveTab('dokumen')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'dokumen' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Dokumen
                </button>
            </li>
            <li class="me-2">
                <button wire:click="setActiveTab('riwayat-perubahan')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'riwayat-perubahan' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Riwayat Perubahan
                </button>
            </li>
            <li class="me-2">
                <button wire:click="setActiveTab('lokasi-keluarga')" class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'lokasi-keluarga' 
                        ? 'text-purple-600 border-purple-600' 
                        : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                    Lokasi Keluarga
                </button>
            </li>
        </ul>
    </div>

    <div class="rounded-lg ">
        <div wire:loading class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-purple-500 border-t-transparent">
            </div>
            <p class="mt-2 text-gray-500  font-medium">Loading...</p>
        </div>

        <div wire:loading.remove>
            @switch($activeTab)
            @case('detail-keluarga')
            @include('livewire.tabs.detail-keluarga')
            @break

            @case('anggota-keluarga')
            @include('livewire.tabs.anggota-keluarga')
            @break

            @case('bantuan')
            @include('livewire.tabs.bantuan')
            @break

            @case('dokumen')
            @include('livewire.tabs.dokumen')
            @break

            @case('riwayat-perubahan')
            @include('livewire.tabs.riwayat-perubahan')
            @break

            @case('lokasi-keluarga')
            @include('livewire.tabs.lokasi-keluarga')
            @break
            @endswitch
        </div>
    </div>
</div>