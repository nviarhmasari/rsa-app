<x-filament-panels::page>
    <form wire:submit.prevent="enkripsi">
        {{ $this->form }}
        
        <div class="mt-4">
            <x-filament::button type="submit" size="lg">
                Proses Enkripsi Sekarang
            </x-filament::button>
        </div>
    </form>

    @if ($hasil)
        <x-filament::section class="mt-6">
            <x-slot name="heading">
                Hasil Enkripsi (Ciphertext)
            </x-slot>
            
            <div class="p-4 bg-gray-100 rounded-lg dark:bg-gray-800">
                <code class="text-xl font-bold text-primary-600">
                    {{ $hasil }}
                </code>
            </div>
            
            <p class="mt-2 text-sm text-gray-500">
                Angka-angka di atas adalah representasi ASCII dari pesan kamu yang telah diolah dengan rumus $C = M^e \pmod{n}$.
            </p>
        </x-filament::section>
    @endif
</x-filament-panels::page>