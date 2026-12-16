<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\HRD\Contract;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Project\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\ContractsExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\ErrorCorrectionLevel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContractController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KONSTANTA
    |--------------------------------------------------------------------------
    */

    private const ALLOWANCE_FIELDS = [
        'project_allowance', 'cost_allowance', 'meal_allowance',
        'transport_allowance', 'functional_allowance', 'security_incentive',
        'night_shift_allowance', 'sea_allowance', 'pulse_allowance',
        'attendance_allowance', 'position_allowance', 'housing_allowance',
        'ewhc_allowance', 'daily_allowance', 'annual_leave_allowance',
        'severance_allowance',
    ];

    /*
    |--------------------------------------------------------------------------
    | CRUD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        if (!$user->hasPermissionTo('read-contracts')) {
            abort(403);
        }

        $data = Contract::with([
                'user',
                'project',
                'creator',
            ])
            ->withCount('notes')
            ->latest()
            ->get();

        $employees = User::whereNotNull('employee_number')
            ->orderBy('name')
            ->get();

        $projects = Project::where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('admin.hrd.contracts.index', compact(
            'data',
            'employees',
            'projects'
        ));
    }

    public function create(Request $request)
    {
        $type     = $request->get('type');
        $category = $request->get('category');

        $this->assertValidType($category, $type);

        $view = $category === 'harian'
            ? 'admin.hrd.contracts.create-harian'
            : 'admin.hrd.contracts.create';

        return view($view, $this->formData() + compact('type', 'category'));
    }

    public function store(Request $request)
    {
        try {
            // 1. Category & type
            $category = $request->input('category');
            $type     = $request->input('type');

            $this->assertValidType($category, $type);

            // 2. Validasi umum
            $request->validate($this->baseRules());

            // 3 + 4 + 4.5. Validasi tunjangan, ambil nilai, overwrite Sandmon
            $allowances = $this->collectAllowances($request, $type);

            // 5. Simpan
            Contract::create(
                $this->contractPayload($request, $allowances, null, $category) + [
                    'category'   => $category,
                    'type'       => $type,
                    'status'     => 'draft',
                    'created_by' => auth()->id(),
                ]
            );

            return redirect()
                ->route('contracts.index')
                ->with('OK', 'Contract Berhasil Dibuat');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('ERR', 'Gagal Membuat Contract: ' . $e->getMessage());
        }
    }

    public function show(Contract $contract)
    {
        // Guard Employee
        $this->authorizeEmployeeAccess($contract);

        // Load relations
        $contract->load([
            'user',
            'project',
            'creator',
            'headUser',
        ]);

        $viewData = [
            'contract' => $contract,
            'type'     => $contract->type,
            'category' => $contract->category,
        ];

        // Harian
        if ($contract->type === 'harian-biasa' || $contract->category === 'harian') {
            return view('admin.hrd.contracts.show-harian', $viewData);
        }

        // IPFMS-DOBU
        if ($contract->type === 'ipfms-dobu' || $contract->type === 'ipfms-dobu-2') {
            return view('admin.hrd.contracts.show-dobu', $viewData);
        }

        // Sand Monitoring
        if (in_array($contract->type, ['sandmon-teknisi-1', 'sandmon-teknisi-2'])) {
            return view('admin.hrd.contracts.show-project-sandmon', $viewData);
        }

        // Category PROJECT
        if ($contract->category === 'project') {
            return view('admin.hrd.contracts.show-project', $viewData);
        }

        // Managerial & Non-Managerial
        return view('admin.hrd.contracts.show', $viewData);
    }

    public function edit(Contract $contract)
    {
        $view = ($contract->type === 'harian-biasa' || $contract->category === 'harian')
            ? 'admin.hrd.contracts.edit-harian'
            : 'admin.hrd.contracts.edit';

        return view($view, $this->formData() + compact('contract'));
    }

    public function update(Request $request, Contract $contract)
    {
        try {
            // Validasi umum (type & category tidak boleh diubah)
            $request->validate($this->baseRules($contract) + [
                'has_bpjs_tk'  => 'nullable|boolean',
                'has_bpjs_kes' => 'nullable|boolean',
            ]);

            // Tunjangan sesuai type contract yang tersimpan
            $allowances = $this->collectAllowances($request, $contract->type);

            $contract->update($this->contractPayload($request, $allowances, $contract));

            return redirect()
                ->route('contracts.index')
                ->with('OK', 'Contract Berhasil Diupdate');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('ERR', 'Gagal Mengupdate Contract: ' . $e->getMessage());
        }
    }

    public function destroy(Contract $contract)
    {
        $contract->delete(); // soft delete

        return redirect()
            ->route('contracts.index')
            ->with('OK', 'Contract berhasil dihapus.');
    }

    public function createNewFromExisting($id)
    {
        $source = Contract::with(['user', 'project', 'headUser'])
            ->findOrFail($id);

        return view('admin.hrd.contracts.create-new-from-existing', $this->formData() + [
            'source'   => $source,
            'type'     => $source->type,
            'category' => $source->category,
        ]);
    }

    public function allowanceFields(Request $request)
    {
        $type = $request->query('type');

        // Semua type kecuali harian
        $allowanceTypes = collect($this->typesByCategory())
            ->except('harian')
            ->flatten()
            ->all();

        if (!in_array($type, $allowanceTypes)) {
            return response()->json(['html' => '']);
        }

        $html = view('admin.hrd.contracts.partials.create-pasal5', [
            'contract' => null,
            'type'     => $type,
        ])->render();

        return response()->json(['html' => $html]);
    }

    /*
    |--------------------------------------------------------------------------
    | WORKFLOW (send / approve / stop)
    |--------------------------------------------------------------------------
    */

    public function send(Contract $contract)
    {
        try {
            // Update status
            $contract->update([
                'status' => 'sent',
            ]);

            // Kirim WA ke employee
            // $this->sendWaContractSent($contract);

            return redirect()
                ->back()
                ->with('OK', 'Contract Berhasil Dikirim ke Employee');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('ERR', 'Gagal Mengirim Contract: ' . $e->getMessage());
        }
    }

    public function approveHRD(Contract $contract)
    {
        try {
            $this->signAs($contract, 'hrd', $contract->type === 'harian' ? 'complete' : 'signed-hrd');

            return back()->with('OK', 'Kontrak Berhasil Disetujui Head HRD');
        } catch (\Exception $e) {
            return back()->with('ERR', 'Gagal Menyetujui Kontrak: ' . $e->getMessage());
        }
    }

    public function approveHead(Contract $contract)
    {
        try {
            $this->signAs($contract, 'head', 'signed-head');

            return back()->with('OK', 'Kontrak Berhasil Diselesaikan');
        } catch (\Exception $e) {
            return back()->with('ERR', 'Gagal Menyelesaikan Kontrak: ' . $e->getMessage());
        }
    }

    public function stop(Request $request, Contract $contract)
    {
        try {
            $validated = $request->validate([
                'stop_reason' => 'required|in:meninggal_dunia,resign,phk,naik_pkwtt',
                'stopped_at'  => 'required|date',
            ]);

            $contract->update([
                'status'      => 'stop',
                'stop_reason' => $validated['stop_reason'],
                'stopped_at'  => $validated['stopped_at'],
            ]);

            return back()->with('OK', 'Kontrak Berhasil Di-stop / Diselesaikan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->with('ERR', 'Data tidak valid: ' . $e->validator->errors()->first());
        } catch (\Exception $e) {
            return back()->with('ERR', 'Gagal Menyelesaikan Kontrak: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | BULK ACTIONS
    |--------------------------------------------------------------------------
    */

    public function bulkSend(Request $request)
    {
        return $this->runBulk($request, 'Gagal mengirim contract: ', function ($ids) {
            $contracts = Contract::whereIn('id', $ids)->get();

            // Validasi: semua harus draft (atau signed-hrd)
            $invalid = $contracts->where('status', '!=', 'signed-hrd')->where('status', '!=', 'draft');
            if ($invalid->isNotEmpty()) {
                return ['ERR', 'Beberapa contract tidak berstatus Draft. Bulk send dibatalkan.'];
            }

            Contract::whereIn('id', $ids)->update(['status' => 'sent']);

            return ['OK', $contracts->count() . ' contract berhasil dikirim.'];
        });
    }

    public function bulkApproveHRD(Request $request)
    {
        return $this->runBulk($request, 'Gagal menyetujui contract: ', function ($ids) {
            $contracts = Contract::whereIn('id', $ids)->get();

            foreach ($contracts as $contract) {
                $this->signAs($contract, 'hrd', 'signed-hrd');
            }

            return ['OK', $contracts->count() . ' contract berhasil disetujui Head HRD.'];
        });
    }

    public function bulkApproveHead(Request $request)
    {
        return $this->runBulk($request, 'Gagal menyelesaikan contract: ', function ($ids) {
            $contracts = Contract::whereIn('id', $ids)->get();

            foreach ($contracts as $contract) {
                $this->signAs($contract, 'head', 'signed-head');
            }

            return ['OK', $contracts->count() . ' contract berhasil diselesaikan.'];
        });
    }

    public function bulkDelete(Request $request)
    {
        return $this->runBulk($request, 'Gagal menghapus contract: ', function ($ids) {
            $count = Contract::whereIn('id', $ids)->delete();

            return ['OK', $count . ' contract berhasil dihapus.'];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT, VERIFY, PDF
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        Carbon::setLocale('id');

        $filters = [
            'category'        => $request->query('category'),
            'type'            => $request->query('type'),
            'project'         => $request->query('project'),
            'status'          => $request->query('status'),
            'start_date_from' => $request->query('start_date_from'),
            'start_date_to'   => $request->query('start_date_to'),
            'end_date_only'   => $request->query('end_date_only'),
        ];

        $tanggal  = now()->translatedFormat('d-M-Y'); // 19-Sep-2026
        $filename = "Laporan-Contract_{$tanggal}.xlsx";

        return Excel::download(new ContractsExport($filters), $filename);
    }

    public function verify($token)
    {
        $contract = Contract::with(['user', 'project', 'headUser'])
            ->where('verify_token', $token)
            ->first();

        if (!$contract) {
            return response()
                ->view('admin.hrd.contracts.verify-invalid')
                ->setStatusCode(404);
        }

        return view('admin.hrd.contracts.verify', compact('contract'));
    }

    /**
     * Download PDF kontrak harian (server-side, DomPDF).
     * Output byte-identical di mobile/PC/iOS karena dibuat di server.
     */
    public function downloadPdfHarian(Contract $contract)
    {
        // Guard sama seperti show(): employee hanya boleh kontraknya sendiri
        $this->authorizeEmployeeAccess($contract);

        // Konsisten dengan view: PDF hanya untuk kontrak selesai
        if (!in_array($contract->status, ['signed-hrd', 'complete'])) {
            abort(403, 'PDF tersedia setelah kontrak selesai.');
        }

        if ($contract->type !== 'harian-biasa' && $contract->category !== 'harian') {
            abort(404);
        }

        // DomPDF: enable_remote=false → embed gambar sebagai data URI
        // $path boleh absolut (public_path) atau relatif terhadap disk 'public'
        $toDataUri = function (?string $path, string $mime = 'image/png'): ?string {
            if (!$path) {
                return null;
            }
            $full = is_file($path) ? $path : Storage::disk('public')->path($path);
            if (!is_file($full)) {
                return null;
            }
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
        };

        $images = [
            'logo'     => $toDataUri(public_path('images/bukakaDoc.png')),
            'algy'     => $toDataUri(public_path('images/algy.jpg'), 'image/jpeg'),
            'footer'   => $toDataUri(public_path('images/footer-1.png')),
            'employee' => $toDataUri($contract->employee_signature ? Storage::disk('public')->path($contract->employee_signature) : null),
            'qr'       => $toDataUri($contract->hrd_qr_path ? Storage::disk('public')->path($contract->hrd_qr_path) : null),
        ];

        $workHours = $contract->work_hours ?: 8;
        $startTime = $contract->work_start_time ? Carbon::parse($contract->work_start_time)->format('H:i') : '..:..';
        $endTime   = $contract->work_end_time   ? Carbon::parse($contract->work_end_time)->format('H:i')   : '..:..';

        $pdfName = 'Kontrak-Harian-' . \Illuminate\Support\Str::slug($contract->contract_number . '-' . $contract->employee_name) . '.pdf';

        return Pdf::loadView('admin.hrd.contracts.pdf-harian', compact('contract', 'images', 'workHours', 'startTime', 'endTime'))
            ->setPaper('a4', 'portrait')
            ->download($pdfName);
    }

    public function download(Contract $contract)
    {
        abort_unless(
            in_array($contract->status, ['signed-hrd', 'complete', 'signed-head']),
            403,
            'Kontrak belum selesai.'
        );

        $images = [
            'logo'     => $this->imageBase64(public_path('images/bukaka.png')),
            'algy'     => $this->imageBase64(public_path('images/algy.jpg')),
            'footer'   => $this->imageBase64(public_path('images/nqa.png')),
            'employee' => $this->imageBase64(
                $contract->employee_signature
                    ? storage_path('app/public/' . $contract->employee_signature)
                    : null
            ),
            'qr'       => $this->imageBase64(
                $contract->hrd_qr_path
                    ? storage_path('app/public/' . $contract->hrd_qr_path)
                    : null
            ),
            'headQr'   => $this->imageBase64(
                $contract->head_qr_path
                    ? storage_path('app/public/' . $contract->head_qr_path)
                    : null
            ),
        ];

        // View PDF project (isi konten sama persis, cuma CSS beda)
        $pdf = Pdf::loadView('admin.hrd.contracts.pdf.show-project', [
            'contract' => $contract,
            'type'     => $contract->contract_type ?? 'default', // sesuaikan field Anda
            'images'   => $images,
        ])->setPaper('a4', 'portrait');

        $filename = 'Kontrak-Project-'
            . \Illuminate\Support\Str::slug($contract->contract_number . '-' . $contract->employee_name)
            . '.pdf';

        return $pdf->download($filename);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER (DRY)
    |--------------------------------------------------------------------------
    */

    /**
     * Daftar type yang diizinkan per category.
     * Tambah type baru (PKWT/PKWTT) cukup di sini.
     */
    private function typesByCategory(): array
    {
        return [
            'harian' => [
                'harian-biasa',
            ],

            'managerial' => [
                // PKWT
                'gp-mahal-um-ut',
                'gp-mahal-um-ut-fungsi',
                'all-in',

                // PKWTT (all-in tidak ada PKWTT)
                'gp-um-ut-fungsi-pkwtt',
                'gp-mahal-um-ut-fungsi-pkwtt',
            ],

            'non-managerial' => [
                // PKWT (01. Draft NM-OFFWS 2026)
                'security',
                'ob',
                'gp-um-ut-laut',
                'gp-um-ut',
                'gp-mahal-um-ut-fungsi',
                'gp-mahal-um-ut',

                // PKWTT (03. PKWTT Draft NM-OFFWS 2026)
                'security-pkwtt',
                'gp-um-ut-laut-pkwtt',
                'gp-mahal-um-ut-pkwtt',
            ],
            'project' => [
                // ENI
                'eni-civil-all-in',
                'eni-civil-reguler',
                'eni-smallcapital-all-in',
                'eni-smallcapital-reguler',
                'eni-muara-bakau-lembur',
                'eni-muara-bakau-all-in',

                // WARLOK / MEDCO
                'warlok-all-in',
                'warlok-lembur',
                'warlok-security',

                // ELIS PHKT
                'elis-phkt-5-2',
                'elis-phkt-6-1',

                // PHSS MAJOR
                'phss-major-ai-1',
                'phss-major-ai-2',
                'phss-major-ai-3',
                'phss-driver',
                'phss-humas',
                'phss-reguler',
                'phss-security',

                // SAND MONITORING
                'sandmon-teknisi-1',
                'sandmon-teknisi-2',

                // LAIN-LAIN
                'pep-lokal-buny',
                'sched-5-2',
                'lawe-lawe-reguler',
                'lawe-lawe-all-in',
                'ipfms-dobu',
                'ipfms-dobu-2',
            ],
        ];
    }

    /** Cek category & type valid (abort 403 kalau tidak). */
    private function assertValidType(?string $category, ?string $type): void
    {
        $types = $this->typesByCategory();

        if (!array_key_exists($category, $types) || !in_array($type, $types[$category])) {
            abort(403);
        }
    }

    /** Data dropdown form (heads memakai query yang sama dengan employees). */
    private function formData(): array
    {
        $employees = User::whereNotNull('employee_number')
            ->orderBy('name')
            ->get();

        return [
            'employees' => $employees,
            'heads'     => $employees,
            'projects'  => Project::where('is_active', 1)
                ->orderBy('name')
                ->get(),
        ];
    }

    /** Guard Employee: dipakai show() dan downloadPdfHarian(). */
    private function authorizeEmployeeAccess(Contract $contract): void
    {
        if (!Auth::user()->hasRole('Employee')) {
            return;
        }

        // 1. Cek ownership
        if ($contract->user_id !== auth()->id()) {
            abort(403, 'Kontrak ini bukan milik Anda.');
        }

        // 2. Employee tidak boleh lihat draft & expired
        if (in_array($contract->status, ['draft', 'expired'])) {
            abort(403, 'Kontrak ini belum/tidak dapat diakses.');
        }
    }

    /** Rule validasi umum untuk store & update. */
    private function baseRules(?Contract $contract = null): array
    {
        return [
            // Contract
            'contract_number' => 'required|string|max:255|unique:contracts,contract_number'
                                 . ($contract ? ',' . $contract->id : ''),
            'contract_date'   => 'required|date',
            'title'           => 'required|string|max:255',

            // Employee
            'user_id'         => 'required|exists:users,id',
            'employee_name'   => 'required|string|max:255',
            'department'      => 'nullable|string|max:255',
            'nik'             => 'nullable|string|max:50',
            'ktp_number'      => 'nullable|string|max:50',
            'birth_place'     => 'nullable|string|max:255',
            'birth_date'      => 'nullable|date',
            'age_at_contract' => 'nullable|integer|min:0|max:100',
            'gender'          => 'nullable|string|max:50',
            'address'         => 'nullable|string',
            'grade'           => 'nullable|string|max:50',

            // Period
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after_or_equal:start_date',

            // Placement
            'project_id'      => 'nullable|exists:projects,id',
            'head_user_id'    => 'nullable|exists:users,id',
            'position'        => 'required|string|max:255',
            'work_location'   => 'required|string|max:255',
            'domicile'        => 'required|string|max:255',

            // Salary
            'basic_salary'    => 'required|numeric|min:0',
        ];
    }

    /** Validasi tunjangan per type, ambil nilainya, overwrite kalkulasi Sandmon. */
    private function collectAllowances(Request $request, string $type): array
    {
        $rules = $this->allowanceRulesByType($type);

        if (!empty($rules)) {
            $request->validate($rules);
        }

        $allowances = array_fill_keys(self::ALLOWANCE_FIELDS, null);

        foreach (array_keys($rules) as $field) {
            $allowances[$field] = $request->input($field, 0);
        }

        // Overwrite kalkulasi otomatis (Sandmon)
        if (in_array($type, ['sandmon-teknisi-1', 'sandmon-teknisi-2'])) {
            $basic     = (float) $request->basic_salary;
            $housing   = (float) $allowances['housing_allowance'];
            $transport = (float) $allowances['transport_allowance'];
            $thp       = $basic + $housing + $transport;

            $allowances['ewhc_allowance']         = round($thp * 0.65);
            $allowances['annual_leave_allowance'] = round($basic / 12);
        }

        return $allowances;
    }

    /**
     * Payload simpan contract.
     * $contract null   = create (default harian & BPJS = nilai default)
     * $contract terisi = update (default harian & BPJS = nilai lama)
     */
    private function contractPayload(Request $request, array $allowances, ?Contract $contract = null, ?string $category = null): array
    {
        $hasBPJSTK  = $request->boolean('has_bpjs_tk',  $contract ? (bool) ($contract->has_bpjs_tk  ?? true) : true);
        $hasBPJSKES = $request->boolean('has_bpjs_kes', $contract ? (bool) ($contract->has_bpjs_kes ?? true) : true);

        // Fallback 'Harian' hanya saat create
        $department = $contract
            ? $request->department
            : ($request->department ?? ($category === 'harian' ? 'Harian' : null));

        $payload = [
            // Contract information
            'contract_number' => $request->contract_number,
            'contract_date'   => $request->contract_date,
            'title'           => $request->title,

            // Relation
            'user_id'         => $request->user_id,
            'project_id'      => $request->project_id,
            'head_user_id'    => $request->head_user_id,

            // Employee snapshot
            'employee_name'   => $request->employee_name,
            'department'      => $department,
            'nik'             => $request->nik,
            'ktp_number'      => $request->ktp_number,
            'birth_place'     => $request->birth_place,
            'birth_date'      => $request->birth_date,
            'age_at_contract' => $request->age_at_contract,
            'gender'          => $request->gender,
            'address'         => $request->address,
            'grade'           => $request->grade,

            // Contract period
            'start_date'      => $request->start_date,
            'end_date'        => $request->end_date,

            // Placement
            'position'        => $request->position,
            'work_location'   => $request->work_location,
            'domicile'        => $request->domicile,

            // Salary
            'basic_salary'    => $request->basic_salary,

            // Khusus harian
            'work_hours'      => $request->input('work_hours',      $contract->work_hours      ?? '8'),
            'break_hours'     => $request->input('break_hours',     $contract->break_hours     ?? '1'),
            'work_days'       => $request->input('work_days',       $contract->work_days       ?? '6'),
            'off_days'        => $request->input('off_days',        $contract->off_days        ?? '1'),
            'payment_date'    => $request->input('payment_date',    $contract->payment_date    ?? '05'),
            'work_start_time' => $request->input('work_start_time', $contract->work_start_time ?? '08:00'),
            'work_end_time'   => $request->input('work_end_time',   $contract->work_end_time   ?? '17:00'),

            // kolom lama has_bpjs tetap diisi supaya halaman/PDF lama tidak rusak
            'has_bpjs'        => $hasBPJSTK || $hasBPJSKES,
            'has_bpjs_tk'     => $hasBPJSTK,
            'has_bpjs_kes'    => $hasBPJSKES,
        ];

        return $payload + $allowances;
    }

    /** Tanda tangan + QR (HRD / Head), dipakai approve single & bulk. */
    private function signAs(Contract $contract, string $role, string $status): void
    {
        $qrPath = $this->generateQrForContract($contract, $role);

        $contract->update([
            'status'            => $status,
            "{$role}_signature" => auth()->id(),
            "{$role}_signed_at" => now(),
            "{$role}_qr_path"   => $qrPath,
            'verify_token'      => $contract->verify_token,
        ]);
    }

    /**
     * Wrapper bulk: cek ids kosong + try/catch.
     * $fn menerima $ids dan mengembalikan [flashKey, pesan].
     */
    private function runBulk(Request $request, string $errPrefix, callable $fn)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return back()->with('ERR', 'Tidak ada data yang dipilih.');
        }

        try {
            [$key, $msg] = $fn($ids);

            return back()->with($key, $msg);
        } catch (\Exception $e) {
            return back()->with('ERR', $errPrefix . $e->getMessage());
        }
    }

    private function allowanceRulesByType(string $type): array
    {
         $type = str_replace('-pkwtt', '', $type);

    return match ($type) {

            // =====================================================
            // MANAGERIAL
            // =====================================================

            'all-in' => [
                'project_allowance' => 'nullable|numeric|min:0',
            ],

            'gp-mahal-um-ut-fungsi' => [
                'cost_allowance'       => 'nullable|numeric|min:0',
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
                'functional_allowance' => 'nullable|numeric|min:0',
            ],

            'gp-um-ut-fungsi' => [
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
                'functional_allowance' => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // NON-MANAGERIAL
            // =====================================================

            'security' => [
                'cost_allowance'        => 'nullable|numeric|min:0',
                'meal_allowance'        => 'nullable|numeric|min:0',
                'transport_allowance'   => 'nullable|numeric|min:0',
                'security_incentive'    => 'nullable|numeric|min:0',
                'night_shift_allowance' => 'nullable|numeric|min:0',
            ],

            'ob' => [
                'cost_allowance'      => 'nullable|numeric|min:0',
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
            ],

            'gp-um-ut-laut' => [
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
                'sea_allowance'       => 'nullable|numeric|min:0',
            ],

            'gp-um-ut' => [
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
            ],

            'gp-mahal-um-ut-fungsi-pls' => [
                'cost_allowance'       => 'nullable|numeric|min:0',
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
                'functional_allowance' => 'nullable|numeric|min:0',
                'pulse_allowance'      => 'nullable|numeric|min:0',
            ],

            'gp-mahal-um-ut' => [
                'cost_allowance'       => 'nullable|numeric|min:0',
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
                'functional_allowance' => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — EXISTING
            // =====================================================

            // PEP Lokal Bunyu — hanya Gaji Pokok
            'pep-lokal-buny' => [],

            // ELIS PHKT 5.2
            'elis-phkt-5-2' => [
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
                'sea_allowance'       => 'nullable|numeric|min:0',
            ],

            // ELIS PHKT 6.1 — hanya Gaji Pokok
            'elis-phkt-6-1' => [],

            // ENI Muara Bakau (Lembur)
            'eni-muara-bakau-lembur' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // ENI Muara Bakau (All-In)
            'eni-muara-bakau-all-in' => [
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
                'pulse_allowance'      => 'nullable|numeric|min:0',
                'functional_allowance' => 'nullable|numeric|min:0',
            ],

            // IPFMS-DOBU
            'ipfms-dobu' => [
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
                'sea_allowance'       => 'nullable|numeric|min:0',
            ],
            'ipfms-dobu-2' => [
                'meal_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance' => 'nullable|numeric|min:0',
                'sea_allowance'       => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — NEW: ENI
            // =====================================================

            // ENI Civil — All In (Gaji 25)
            // Gaji Pokok + Tunj. Fungsional
            'eni-civil-all-in' => [
                'functional_allowance' => 'nullable|numeric|min:0',
            ],

            // ENI Civil — Reguler (Gaji 09)
            // Gaji Pokok + Tunj. Kemahalan + UM + UT + Fungsi
            'eni-civil-reguler' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // ENI Small Capital — All In
            // Gaji Pokok + Tunj. Jabatan (keduanya All-In)
            'eni-smallcapital-all-in' => [
                'position_allowance' => 'nullable|numeric|min:0',
            ],

            // ENI Small Capital — Reguler
            // Gaji Pokok + Uang Kehadiran (Makan & Transport)
            'eni-smallcapital-reguler' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — NEW: WARLOK MEDCO
            // =====================================================

            // Warlok Medco — All In
            // Gaji Pokok + Tunj. Jabatan
            'warlok-all-in' => [
                'position_allowance' => 'nullable|numeric|min:0',
            ],

            // Warlok Medco — Lembur (Reguler)
            // Gaji Pokok + Uang Kehadiran
            'warlok-lembur' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // Warlok Medco — Security
            // Gaji Pokok + Tunj. Kehadiran + Insentif Khusus
            'warlok-security' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
                'security_incentive'   => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — NEW: PHSS MAJOR
            // =====================================================

            // PHSS Major — All In Type 1
            // Gaji Pokok + Tunj. Fungsional
            'phss-major-ai-1' => [
                'functional_allowance' => 'nullable|numeric|min:0',
            ],

            // PHSS Major — All In Type 2
            // Gaji Pokok + Tunj. Fungsional + Tunj. Makan & Transport
            'phss-major-ai-2' => [
                'functional_allowance' => 'nullable|numeric|min:0',
                'meal_allowance'       => 'nullable|numeric|min:0',
                'transport_allowance'  => 'nullable|numeric|min:0',
            ],

            // PHSS Major — All In Type 3 (On/Off Duty)
            // Hanya Gaji Pokok
            'phss-major-ai-3' => [],

            // PHSS Major — Driver BPN
            // Gaji Pokok + Uang Kehadiran
            'phss-driver' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // PHSS Major — Humas
            // Gaji Pokok + Tunj. Fungsional
            'phss-humas' => [
                'functional_allowance' => 'nullable|numeric|min:0',
            ],

            // PHSS Major — Reguler
            // Gaji Pokok + Uang Kehadiran
            'phss-reguler' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // PHSS Major — Security WS
            // Gaji Pokok + Tunj. Kehadiran + Insentif Khusus
            'phss-security' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
                'security_incentive'   => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — NEW: SAND MONITORING
            // =====================================================

            // Sand Monitoring — Teknisi 1
            // Skema kompleks: Basic + Housing + Transport + EWHC
            // + Daily + Annual Leave + Severance
            'sandmon-teknisi-1' => [
                'housing_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance'    => 'nullable|numeric|min:0',
                'ewhc_allowance'         => 'nullable|numeric|min:0',
                'daily_allowance'        => 'nullable|numeric|min:0',
                'annual_leave_allowance' => 'nullable|numeric|min:0',
                'severance_allowance'    => 'nullable|numeric|min:0',
            ],

            // Sand Monitoring — Teknisi 2
            // Sama dengan Teknisi 1, hanya beda nominal
            'sandmon-teknisi-2' => [
                'housing_allowance'      => 'nullable|numeric|min:0',
                'transport_allowance'    => 'nullable|numeric|min:0',
                'ewhc_allowance'         => 'nullable|numeric|min:0',
                'daily_allowance'        => 'nullable|numeric|min:0',
                'annual_leave_allowance' => 'nullable|numeric|min:0',
                'severance_allowance'    => 'nullable|numeric|min:0',
            ],


            // =====================================================
            // PROJECT — NEW: LAIN-LAIN
            // =====================================================

            // Schedule 5-2 Rev. 2026 (Gaji 09)
            // Hanya Gaji Pokok
            'sched-5-2' => [],

            // LAWE LAWE — Reguler
            // Gaji Pokok + Uang Kehadiran
            'lawe-lawe-reguler' => [
                'attendance_allowance' => 'nullable|numeric|min:0',
            ],

            // LAWE LAWE — All In
            // Gaji Pokok + Tunj. Jabatan
            'lawe-lawe-all-in' => [
                'position_allowance' => 'nullable|numeric|min:0',
            ],

            // Harian — tidak ada tunjangan
            'harian-biasa' => [],


            // =====================================================
            // DEFAULT
            // =====================================================

            default => [],
        };
    }

    private function generateQrForContract(Contract $contract, string $role): string
    {
        if (empty($contract->verify_token)) {
            $contract->verify_token = (string) \Illuminate\Support\Str::uuid();
        }

        $verifyUrl = route('contracts.verify', $contract->verify_token);

        $qrCode = new QrCode(
            data: $verifyUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // safe file name so the path won't break
        $safeNumber = str_replace(['/', '\\', ' ', ':', '*', '?', '"', '<', '>', '|'], '-', $contract->contract_number);

        $qrPath = 'contracts/qr/' . $role . '/' . $safeNumber . '.png';

        Storage::disk('public')->put($qrPath, $result->getString());

        return $qrPath;
    }

    /**
     * Kirim notifikasi WA ke employee setelah contract dikirim.
     */
    private function sendWaContractSent(Contract $contract)
    {
        $employee = $contract->user;

        // Skip kalau tidak ada nomor telepon
        if (!$employee || empty($employee->phone)) {
            Log::warning('WA tidak dikirim: employee tidak punya nomor telepon', [
                'contract_id' => $contract->id,
            ]);
            return;
        }

        // Susun pesan
        $message = "*Contract Management*\n\n"
            . "Halo {$employee->name},\n\n"
            . "Anda menerima contract baru:\n\n"
            . "No: *{$contract->contract_number}*\n"
            . "Judul: {$contract->title}\n"
            . "Periode: "
            . optional($contract->start_date)->format('d M Y')
            . " s/d "
            . optional($contract->end_date)->format('d M Y')
            . "\n\n"
            . "Silakan cek dan tanda tangani melalui link berikut:\n"
            . route('contracts.show', $contract->id);

        // Kirim
        $this->sendFonnte($employee->phone, $message);
    }

    /**
     * Helper generic untuk kirim WA via Fonnte.
     */
    private function sendFonnte(string $target, string $message): bool
    {
        try {

            $token = config('services.fonnte.token');

            if (empty($token)) {
                Log::warning('Fonnte token belum diset di .env');
                return false;
            }

            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->timeout(10)
                ->post('https://api.fonnte.com/send', [
                    'target'  => $target,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                Log::info('WA terkirim', [
                    'target'   => $target,
                    'response' => $response->json(),
                ]);
                return true;
            }

            Log::warning('Gagal kirim WA', [
                'target'   => $target,
                'response' => $response->json(),
            ]);
            return false;
        } catch (\Exception $e) {

            Log::error('Error kirim WA: ' . $e->getMessage(), [
                'target' => $target,
            ]);
            return false;
        }
    }

    private function imageBase64(?string $path): ?string
    {
        if (!$path || !file_exists($path)) return null;
        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;
        return "data:image/{$mime};base64," . base64_encode(file_get_contents($path));
    }
}