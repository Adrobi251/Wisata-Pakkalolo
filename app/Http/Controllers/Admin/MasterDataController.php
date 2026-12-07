<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\TicketType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterDataController extends Controller
{
    /**
     * Kunci pengaturan yang bisa diubah di halaman master.
     */
    private const SETTING_KEYS = ['bank_account', 'default_ticket_quota', 'booking_expiry_hours', 'booking_window_days'];

    /**
     * Halaman master data: tiket, fasilitas, galeri, pengumuman, pengaturan.
     */
    public function index(): View
    {
        return view('admin.master', [
            'ticketTypes' => TicketType::query()->orderBy('id')->get(),
            'facilities' => Facility::query()->orderBy('id')->get(),
            'galleries' => Gallery::query()->orderBy('sort_order')->orderBy('id')->get(),
            'announcements' => Announcement::query()->orderBy('id')->get(),
            'settings' => Setting::query()->whereIn('key', self::SETTING_KEYS)->pluck('value', 'key'),
        ]);
    }

    /**
     * Simpan jenis tiket baru.
     */
    public function storeTiket(Request $request): RedirectResponse
    {
        $validated = $this->validateTiket($request);

        TicketType::create($validated);

        return back()->with('status', 'Jenis tiket ditambahkan.');
    }

    /**
     * Perbarui satu jenis tiket.
     */
    public function updateTiket(Request $request, TicketType $tiket): RedirectResponse
    {
        $tiket->update($this->validateTiket($request));

        return back()->with('status', 'Jenis tiket diperbarui.');
    }

    /**
     * Hapus jenis tiket; histori booking memakai harga yang tersimpan.
     */
    public function destroyTiket(TicketType $tiket): RedirectResponse
    {
        $tiket->delete();

        return back()->with('status', 'Jenis tiket dihapus.');
    }

    /**
     * Simpan fasilitas baru.
     */
    public function storeFasilitas(Request $request): RedirectResponse
    {
        $validated = $this->validateFasilitas($request);

        Facility::create($validated);

        return back()->with('status', 'Fasilitas ditambahkan.');
    }

    /**
     * Perbarui satu fasilitas.
     */
    public function updateFasilitas(Request $request, Facility $fasilitas): RedirectResponse
    {
        $fasilitas->update($this->validateFasilitas($request));

        return back()->with('status', 'Fasilitas diperbarui.');
    }

    /**
     * Hapus fasilitas.
     */
    public function destroyFasilitas(Facility $fasilitas): RedirectResponse
    {
        $fasilitas->delete();

        return back()->with('status', 'Fasilitas dihapus.');
    }

    /**
     * Unggah foto galeri ke disk public.
     */
    public function storeGaleri(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $this->storeUpload(
            $validated['image'],
            'galleries',
            'image',
            'Gagal mengunggah foto galeri ke penyimpanan. Silakan coba lagi atau hubungi pengelola.',
        );

        Gallery::create([
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'image_path' => $path,
        ]);

        return back()->with('status', 'Foto galeri ditambahkan.');
    }

    /**
     * Hapus foto galeri beserta berkasnya.
     */
    public function destroyGaleri(Gallery $galeri): RedirectResponse
    {
        Storage::disk(config('filesystems.uploads'))->delete($galeri->image_path);
        $galeri->delete();

        return back()->with('status', 'Foto galeri dihapus.');
    }

    /**
     * Simpan pengumuman baru.
     */
    public function storePengumuman(Request $request): RedirectResponse
    {
        $validated = $this->validatePengumuman($request);

        Announcement::create($validated);

        return back()->with('status', 'Pengumuman ditambahkan.');
    }

    /**
     * Perbarui satu pengumuman.
     */
    public function updatePengumuman(Request $request, Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->update($this->validatePengumuman($request));

        return back()->with('status', 'Pengumuman diperbarui.');
    }

    /**
     * Hapus pengumuman.
     */
    public function destroyPengumuman(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return back()->with('status', 'Pengumuman dihapus.');
    }

    /**
     * Perbarui pengaturan umum yang diisi.
     */
    public function updatePengaturan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_account' => ['nullable', 'string', 'max:255'],
            'default_ticket_quota' => ['nullable', 'integer', 'min:0'],
            'booking_expiry_hours' => ['nullable', 'integer', 'min:1'],
            'booking_window_days' => ['nullable', 'integer', 'min:1'],
        ]);

        foreach ($validated as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
            }
        }

        return back()->with('status', 'Pengaturan disimpan.');
    }

    /**
     * Validasi bersama untuk jenis tiket.
     *
     * @return array<string, mixed>
     */
    private function validateTiket(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    /**
     * Validasi bersama untuk fasilitas.
     *
     * @return array<string, mixed>
     */
    private function validateFasilitas(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:gazebo,camping'],
            'price' => ['required', 'integer', 'min:0'],
            'total_units' => ['required', 'integer', 'min:1'],
            'units_maintenance' => ['nullable', 'integer', 'min:0', 'lte:total_units'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['units_maintenance'] = $validated['units_maintenance'] ?? 0;

        return $validated;
    }

    /**
     * Validasi bersama untuk pengumuman.
     *
     * @return array<string, mixed>
     */
    private function validatePengumuman(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
