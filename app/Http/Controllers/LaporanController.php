<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function categories()
    {
        return collect([
            (object) [
                'id' => 1,
                'name' => 'Infrastruktur & Jalan',
                'icon' => 'construction',
                'department' => (object) ['name' => 'Dinas PUPR'],
            ],
            (object) [
                'id' => 2,
                'name' => 'Kebersihan & Lingkungan',
                'icon' => 'delete_sweep',
                'department' => (object) ['name' => 'Dinas Lingkungan Hidup'],
            ],
            (object) [
                'id' => 3,
                'name' => 'Pariwisata',
                'icon' => 'travel_explore',
                'department' => (object) ['name' => 'Dinas Pariwisata'],
            ],
            (object) [
                'id' => 4,
                'name' => 'Pelayanan Publik',
                'icon' => 'support_agent',
                'department' => (object) ['name' => 'Diskominfo'],
            ],
            (object) [
                'id' => 5,
                'name' => 'Fasilitas Umum',
                'icon' => 'domain',
                'department' => (object) ['name' => 'Dinas PUPR'],
            ],
            (object) [
                'id' => 6,
                'name' => 'Keamanan & Ketertiban',
                'icon' => 'security',
                'department' => (object) ['name' => 'Satpol PP'],
            ],
            (object) [
                'id' => 7,
                'name' => 'Transportasi',
                'icon' => 'directions_bus',
                'department' => (object) ['name' => 'Dishub'],
            ],
            (object) [
                'id' => 8,
                'name' => 'Lainnya',
                'icon' => 'report',
                'department' => (object) ['name' => 'Sekretariat Daerah'],
            ],
        ]);
    }

    private function districts()
    {
        return collect([
            (object) ['id' => 1, 'name' => 'Padang Barat'],
            (object) ['id' => 2, 'name' => 'Padang Timur'],
            (object) ['id' => 3, 'name' => 'Padang Selatan'],
            (object) ['id' => 4, 'name' => 'Padang Utara'],
            (object) ['id' => 5, 'name' => 'Nanggalo'],
            (object) ['id' => 6, 'name' => 'Kuranji'],
            (object) ['id' => 7, 'name' => 'Pauh'],
            (object) ['id' => 8, 'name' => 'Koto Tangah'],
            (object) ['id' => 9, 'name' => 'Lubuk Begalung'],
            (object) ['id' => 10, 'name' => 'Lubuk Kilangan'],
            (object) ['id' => 11, 'name' => 'Bungus Teluk Kabung'],
        ]);
    }

    private function generateTicketCode(): string
    {
        do {
            $code = 'RP-ADU-' . now()->format('Y') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Laporan::where('ticket_code', $code)->exists());

        return $code;
    }

    public function index()
    {
        $categories = $this->categories();
        $districts = $this->districts();

        $total = Laporan::count();
        $resolved = Laporan::whereIn('status', ['resolved', 'closed'])->count();

        $stats = [
            'resolved_count' => $resolved,
            'resolved_percentage' => $total > 0 ? round(($resolved / $total) * 100, 1) : 0,
            'avg_response_time' => '—',
        ];

        $publicReports = Laporan::query()
            ->whereNotNull('ticket_code')
            ->where('ticket_code', '!=', '')
            ->latest()
            ->limit(6)
            ->get();

        return view('pages.laporan.index', compact(
            'categories',
            'districts',
            'stats',
            'publicReports'
        ));
    }

    public function store(Request $request)
    {
        $categoryIds = $this->categories()->pluck('id')->implode(',');

        $validated = $request->validate([
            'category_id'   => ['required', 'integer', 'in:' . $categoryIds],
            'district_id'   => ['required', 'integer'],
            'title'         => ['required', 'string', 'max:150'],
            'description'   => ['required', 'string', 'max:5000'],
            'sub_district'  => ['nullable', 'string', 'max:100'],
            'address_note'  => ['nullable', 'string', 'max:255'],
            'latitude'      => ['nullable', 'numeric'],
            'longitude'     => ['nullable', 'numeric'],
            'reporter_name' => ['nullable', 'string', 'max:100'],
            'phone_number'  => ['nullable', 'string', 'max:20'],
            'is_anonymous'  => ['nullable'],
            'photos'        => ['nullable', 'array', 'max:5'],
            'photos.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $districtExists = $this->districts()
            ->contains('id', (int) $validated['district_id']);

        if (! $districtExists) {
            return back()
                ->withInput()
                ->withErrors(['district_id' => 'Kecamatan yang dipilih tidak valid.']);
        }

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photoPaths[] = $file->store('laporan', 'public');
            }
        }

        $ticketCode = $this->generateTicketCode();

        $laporan = new Laporan();
        $laporan->ticket_code   = $ticketCode;
        $laporan->category_id   = $validated['category_id'];
        $laporan->district_id   = $validated['district_id'];
        $laporan->title         = $validated['title'];
        $laporan->description   = $validated['description'];
        $laporan->sub_district  = $validated['sub_district'] ?? null;
        $laporan->address_note  = $validated['address_note'] ?? null;
        $laporan->latitude      = $validated['latitude'] ?? null;
        $laporan->longitude     = $validated['longitude'] ?? null;
        $laporan->reporter_name = $validated['reporter_name'] ?? null;
        $laporan->phone_number  = $validated['phone_number'] ?? null;
        $laporan->is_anonymous  = $request->boolean('is_anonymous');
        $laporan->photo         = $photoPaths[0] ?? null;
        $laporan->photos        = $photoPaths ?: null;
        $laporan->status        = 'submitted';
        $laporan->save();

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim. Simpan kode tiket Anda untuk melacak status.')
            ->with('ticket_code', $laporan->ticket_code);
    }

    public function lacak(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $kode = preg_replace('/\s+/', '', $kode);

        $report = null;
        $logs = collect();

        if ($kode !== '') {
            $report = Laporan::query()
                ->where(function ($q) use ($kode) {
                    $q->whereRaw('UPPER(TRIM(ticket_code)) = ?', [$kode]);

                    $digits = preg_replace('/\D/', '', $kode);
                    if ($digits !== '' && strlen($digits) >= 8) {
                        $q->orWhereRaw(
                            "REPLACE(REPLACE(REPLACE(IFNULL(phone_number,''), '+', ''), '-', ''), ' ', '') LIKE ?",
                            ['%' . $digits . '%']
                        );
                    }
                })
                ->first();
        }

        if ($report) {
            $report->district   = $this->districts()->firstWhere('id', (int) $report->district_id);
            $report->category   = $this->categories()->firstWhere('id', (int) $report->category_id);
            $report->department = $report->category->department ?? null;
        }

        return view('pages.laporan.lacak', compact('report', 'logs'));
    }
}
