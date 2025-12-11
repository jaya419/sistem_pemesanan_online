<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::latest()->paginate(12);
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:tables,table_number'
        ]);

        $table = Table::create($validated);
        $this->generateQrCode($table);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan dan QR Code telah di-generate!');
    }

    public function generateQrCode(Table $table)
    {
        try {
            $url = route('customer.order', ['table' => $table->id]);
            $qrCode = QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->errorCorrection('H')
                ->generate($url);

            $filename = 'qrcodes/table-' . $table->table_number . '-' . Str::random(10) . '.png';
            Storage::disk('public')->put($filename, $qrCode);

            $table->update(['qr_code' => $filename]);

            return $filename;
        } catch (\Exception $e) {
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->margin(2)
                ->generate($url);

            $filename = 'qrcodes/table-' . $table->table_number . '-' . Str::random(10) . '.svg';
            Storage::disk('public')->put($filename, $qrCode);

            $table->update(['qr_code' => $filename]);

            return $filename;
        }
    }

    public function regenerate(Table $table)
    {
        if ($table->qr_code) {
            Storage::disk('public')->delete($table->qr_code);
        }

        $this->generateQrCode($table);

        return redirect()->route('admin.tables.index')
            ->with('success', 'QR Code berhasil di-generate ulang!');
    }

    public function downloadQr(Table $table)
    {
        if (!$table->qr_code) {
            $this->generateQrCode($table);
        }

        $extension = pathinfo($table->qr_code, PATHINFO_EXTENSION);
        return Storage::disk('public')->download(
            $table->qr_code, 
            'QR-Code-Meja-' . $table->table_number . '.' . $extension
        );
    }

    public function downloadAllQr()
    {
        try {
            $tables = Table::all();
            
            if ($tables->isEmpty()) {
                return redirect()->route('admin.tables.index')
                    ->with('error', 'Tidak ada meja yang tersedia untuk didownload!');
            }

            $zipFileName = 'all-qr-codes-' . now()->format('Y-m-d-H-i-s') . '.zip';
            $zipPath = storage_path('app/public/temp/' . $zipFileName);

            Storage::disk('public')->makeDirectory('temp');
            $zip = new ZipArchive;
            
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                foreach ($tables as $table) {
                    if (!$table->qr_code) {
                        $this->generateQrCode($table);
                        $table->refresh();
                    }

                    if ($table->qr_code && Storage::disk('public')->exists($table->qr_code)) {
                        $fileContent = Storage::disk('public')->get($table->qr_code);
                        $extension = pathinfo($table->qr_code, PATHINFO_EXTENSION);
                        $fileName = 'Meja-' . $table->table_number . '.' . $extension;
                        
                        $zip->addFromString($fileName, $fileContent);
                    }
                }
                
                $zip->close();
            }

            return response()->download($zipPath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return redirect()->route('admin.tables.index')
                ->with('error', 'Terjadi kesalahan saat membuat file ZIP: ' . $e->getMessage());
        }
    }

    public function destroy(Table $table)
    {
        if ($table->qr_code) {
            Storage::disk('public')->delete($table->qr_code);
        }
        
        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus!');
    }

     public function resetStatus()
    {
        try {
            $affectedRows = Table::where('status', 'occupied')->update(['status' => 'available']);
            
            return redirect()->route('admin.tables.index')
                ->with('success', "Berhasil mereset status meja");
                
        } catch (\Exception $e) {
            return redirect()->route('admin.tables.index')
                ->with('error', 'Terjadi kesalahan saat mereset status meja: ' . $e->getMessage());
        }
    }
}