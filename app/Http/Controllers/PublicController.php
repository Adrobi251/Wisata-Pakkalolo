<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\TicketType;
use App\Services\AvailabilityService;
use Illuminate\Contracts\View\View;

class PublicController extends Controller
{
    /**
     * Halaman utama: profil destinasi, status hari ini, pengumuman.
     */
    public function home(): View
    {
        return view('home', [
            'settings' => $this->settings(['destination_name', 'destination_description', 'destination_address', 'opening_time', 'closing_time']),
            'status' => app(AvailabilityService::class)->forDate(now()->toDateString()),
            'announcements' => Announcement::query()->where('is_active', true)->latest()->take(3)->get(),
            'ticketTypes' => TicketType::query()->where('is_active', true)->orderBy('id')->get(),
            'galleries' => Gallery::query()->orderBy('sort_order')->orderBy('id')->take(3)->get(),
        ]);
    }

    /**
     * Informasi destinasi: deskripsi, alamat, jam buka, status.
     */
    public function informasi(): View
    {
        return view('informasi', [
            'settings' => $this->settings(['destination_name', 'destination_description', 'destination_address', 'opening_time', 'closing_time']),
            'status' => app(AvailabilityService::class)->forDate(now()->toDateString()),
        ]);
    }

    /**
     * Daftar harga tiket dan fasilitas aktif.
     */
    public function tarif(): View
    {
        return view('tarif', [
            'ticketTypes' => TicketType::query()->where('is_active', true)->orderBy('id')->get(),
            'facilities' => Facility::query()->where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    /**
     * Galeri spot wisata.
     */
    public function galeri(): View
    {
        return view('galeri', [
            'galleries' => Gallery::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Halaman e-ticket tersimpan (dari IndexedDB perangkat pengunjung).
     */
    public function tiketSaya(): View
    {
        return view('tiket-saya');
    }

    /**
     * Ambil beberapa pengaturan dalam satu query.
     *
     * @param  list<string>  $keys
     * @return array<string, string>
     */
    private function settings(array $keys): array
    {
        return Setting::query()->whereIn('key', $keys)->pluck('value', 'key')->all();
    }
}
