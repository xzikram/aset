<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Calibration;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CalibrationController extends Controller
{
    /**
     * Display a listing of calibrations.
     */
    public function index()
    {
        $this->authorize('view-calibration');
        $calibrations = Calibration::with('asset')
            ->orderByRaw("FIELD(status, 'overdue', 'due_soon', 'failed', 'valid')")
            ->latest('next_calibration_date')
            ->paginate(10);

        return view('calibrations.index', compact('calibrations'));
    }

    /**
     * Show form for new calibration record.
     */
    public function create(Request $request)
    {
        $this->authorize('input-calibration');
        $asset = null;
        if ($request->has('asset_code')) {
            $asset = Asset::where('asset_code', $request->asset_code)->first();
        }

        return view('calibrations.create', compact('asset'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('input-calibration');
        $request->validate([
            'asset_code' => 'required|exists:assets,asset_code',
            'calibration_date' => 'required|date',
            'calibration_interval_months' => 'required|integer|min:1',
            'calibrated_by' => 'required|string|max:255',
            'certificate_number' => 'nullable|string|max:255',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'status' => 'required|in:valid,failed',
        ]);

        $certificatePath = null;
        if ($request->hasFile('certificate_file')) {
            $certificatePath = $request->file('certificate_file')->store('calibration_certificates', 'public');
        }

        $asset = Asset::where('asset_code', $request->asset_code)->first();

        // Calculate next calibration date
        $nextDate = \Carbon\Carbon::parse($request->calibration_date)
            ->addMonths((int) $request->calibration_interval_months);

        DB::transaction(function () use ($request, $asset, $nextDate, $certificatePath) {
            Calibration::create([
                'asset_id' => $asset->id,
                'calibration_date' => $request->calibration_date,
                'next_calibration_date' => $nextDate,
                'calibration_interval_months' => $request->calibration_interval_months,
                'calibrated_by' => $request->calibrated_by,
                'certificate_number' => $request->certificate_number,
                'certificate_path' => $certificatePath,
                'description' => $request->description,
                'result' => $request->result,
                'cost' => $request->cost,
                'status' => $request->status == 'valid' ? 'valid' : 'failed',
                'recorded_by' => auth()->id(),
            ]);

            // If failed, maybe mark asset as quarantine?
            if ($request->status == 'failed') {
                $oldStatus = $asset->status;
                $asset->update(['status' => 'quarantine']);
                AuditService::log('status_change', $asset, ['status' => $oldStatus], ['status' => 'quarantine']);
            }
        });

        return redirect()->route('calibrations.index')->with('success', 'Calibration record added successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Calibration $calibration)
    {
        $this->authorize('input-calibration');
        return view('calibrations.edit', compact('calibration'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Calibration $calibration)
    {
        $this->authorize('input-calibration');
        $request->validate([
            'status' => 'required|in:valid,due_soon,overdue,failed',
            'result' => 'nullable|string',
            'next_calibration_date' => 'required|date',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();

        if ($request->hasFile('certificate_file')) {
            // Delete old file
            if ($calibration->certificate_path && Storage::disk('public')->exists($calibration->certificate_path)) {
                Storage::disk('public')->delete($calibration->certificate_path);
            }
            $data['certificate_path'] = $request->file('certificate_file')->store('calibration_certificates', 'public');
        }

        $calibration->update($data);

        return redirect()->route('calibrations.index')->with('success', 'Calibration record updated.');
    }

    public function viewCertificate(Calibration $calibration)
    {
        if ($calibration->certificate_path && Storage::disk('public')->exists($calibration->certificate_path)) {
            return response()->file(storage_path('app/public/' . $calibration->certificate_path));
        }
        return back()->with('error', 'Certificate file not found.');
    }

    public function downloadCertificate(Calibration $calibration)
    {
        if ($calibration->certificate_path && Storage::disk('public')->exists($calibration->certificate_path)) {
            return response()->download(storage_path('app/public/' . $calibration->certificate_path));
        }
        return back()->with('error', 'Certificate file not found.');
    }
}
