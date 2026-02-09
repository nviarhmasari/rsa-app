<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class HitungRSA extends Page implements HasForms
{
    use InteractsWithForms;

    /**
     * Mengikuti aturan ketat Laravel 12 / PHP 8.2+
     */
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-shield-check';

    /**
     * Di Custom Page, $view tidak boleh static
     */
    protected string $view = 'filament.pages.hitung-r-s-a';

    protected static ?string $title = 'Kalkulator RSA';

    // Variabel untuk menampung input dan hasil
    public $p, $q, $e, $pesan, $hasil;

    public function mount(): void
    {
        $this->form->fill();
    }

    /**
     * Schema Form tanpa menggunakan Section untuk menghindari Error "Class Not Found"
     */
    protected function getFormSchema(): array
    {
        return [
            TextInput::make('p')
                ->label('Bilangan Prima P')
                ->numeric()
                ->required(),
                
            TextInput::make('q')
                ->label('Bilangan Prima Q')
                ->numeric()
                ->required(),
                
            TextInput::make('e')
                ->label('Kunci Publik E')
                ->numeric()
                ->required(),
                
            TextArea::make('pesan')
                ->label('Isi Pesan Teks')
                ->required(),
        ];
    }

    /**
     * Logika Enkripsi RSA
     */
    public function enkripsi()
    {
        $data = $this->form->getState();
        
        $p = (int) $data['p'];
        $q = (int) $data['q'];
        $e = (int) $data['e'];
        $n = $p * $q;
        $m = $data['pesan'];

        $hasilEnkripsi = [];
        
        // Loop setiap karakter dan ubah ke ASCII, lalu hitung Cipher
        foreach (str_split($m) as $char) {
            $ascii = ord($char);
            
            // Rumus: C = (M^e) mod n
            // Menggunakan fmod untuk menangani modulo angka besar
            $cipher = fmod(pow($ascii, $e), $n);
            
            $hasilEnkripsi[] = (int)$cipher;
        }

        $this->hasil = implode(' ', $hasilEnkripsi);
    }
}