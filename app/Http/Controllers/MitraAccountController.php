<?php

namespace App\Http\Controllers;

use App\Models\MitraAccount;
use App\Models\Investor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MitraAccountController extends Controller
{
    /**
     * Scope query based on authenticated user's role
     */
    private function applyRoleScope($query, $user)
    {
        if (!$user) return $query;

        if ($user->role === 'investor') {
            $query->whereHas('placements.fundings.investor', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        } elseif ($user->role === 'user') {
            $query->where(function($q) use ($user) {
                $q->where('username', $user->username)
                  ->orWhere('owner_name', $user->name);
            });
        } elseif ($user->role === 'admin') {
            $userName = $user->name;
            $query->where(function($q) use ($userName) {
                $q->where('handler_name', $userName)
                  ->orWhereHas('group', function($gq) use ($userName) {
                      $gq->where('handler_name', $userName);
                  });
            });
        }

        return $query;
    }

    /**
     * Check if authenticated admin user has access to a specific account
     */
    private function checkAccountAccess(MitraAccount $mitraAccount)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if (!$user) return;

        if ($user->role === 'admin') {
            $userName = strtolower(trim($user->name));
            $isHandler = (strtolower(trim($mitraAccount->handler_name ?? '')) === $userName) || 
                         ($mitraAccount->group && strtolower(trim($mitraAccount->group->handler_name ?? '')) === $userName);
            if (!$isHandler) {
                abort(403, 'Akses ditolak. Anda hanya dapat mengelola akun yang Anda ampuh.');
            }
        }
    }

    public function index(Request $request)
    {
        $status = $request->input('status', 'semua');
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user && $user->role === 'user') {
            abort(403, 'Akses ditolak. Halaman Kelola Akun Mitra hanya untuk Admin dan Investor.');
        }

        $query = MitraAccount::with('user:id,username,sekuritas,password_sekuritas,pin_sekuritas,bank,no_rek,phone')
            ->orderBy('owner_name', 'asc');
        $this->applyRoleScope($query, $user);
        $accounts = $query->get();

        $counts = [
            'semua' => $accounts->count(),
            'aktif' => $accounts->where('status', 'aktif')->count(),
            'nonaktif' => $accounts->where('status', 'nonaktif')->count(),
        ];

        $isInvestor = $user && $user->role === 'investor';

        $accountsJson = $accounts->map(function($account) use ($isInvestor) {
            $linkedUser = $account->user;
            $platform = ($linkedUser && $linkedUser->sekuritas) ? $linkedUser->sekuritas : $account->platform;
            $rawPassword = ($linkedUser && $linkedUser->password_sekuritas) ? $linkedUser->password_sekuritas : null;
            $rawPin = ($linkedUser && $linkedUser->pin_sekuritas) ? $linkedUser->pin_sekuritas : null;
            $bankName = ($linkedUser && $linkedUser->bank) ? $linkedUser->bank : $account->bank_rdn;
            $noRek = ($linkedUser && $linkedUser->no_rek) ? $linkedUser->no_rek : $account->rdn_account;
            $phone = $account->getRawOriginal('phone') ?: ($linkedUser && $linkedUser->phone ? $linkedUser->phone : '');

            if ($rawPassword) {
                $decryptedPassword = $rawPassword;
            } else {
                try {
                    $decryptedPassword = $account->password ? Crypt::decryptString($account->password) : '';
                } catch (\Exception $e) {
                    $decryptedPassword = (string) $account->password;
                }
            }

            if ($rawPin) {
                $decryptedPin = $rawPin;
            } else {
                try {
                    $decryptedPin = $account->pin ? Crypt::decryptString($account->pin) : '';
                } catch (\Exception $e) {
                    $decryptedPin = (string) $account->pin;
                }
            }

            return [
                'id' => $account->id,
                'platform' => strtoupper((string) $platform),
                'owner_name' => strtoupper((string) $account->owner_name),
                'username' => (string) $account->username,
                'password' => (string) $decryptedPassword,
                'pin' => (string) $decryptedPin,
                'bank_rdn' => (string) ($bankName ?: ''),
                'rdn_account' => (string) ($noRek ?: ''),
                'device' => (string) ($account->device ?: ''),
                'phone' => (string) $phone,
                'status' => (string) $account->status,
                'show_url' => route('mitra-accounts.show', $account),
                'edit_url' => $isInvestor ? null : route('mitra-accounts.edit', $account),
                'destroy_url' => $isInvestor ? null : route('mitra-accounts.destroy', $account),
            ];
        })->values()->all();

        if ($request->expectsJson()) {
            return response()->json([
                'accounts' => $accountsJson,
                'counts' => $counts,
            ]);
        }

        $tenants = [];
        if ($user && $user->role === 'developer') {
            $tenants = \App\Models\Tenant::orderBy('name')->get(['id', 'name']);
        }

        return view('mitra-accounts.index', compact('status', 'counts', 'tenants', 'accountsJson', 'isInvestor'));
    }

    public function grid(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $search = $request->input('search');
        $query = MitraAccount::where('status', 'aktif');
        $this->applyRoleScope($query, $user);

        $query->when($search, function($q, $search) {
            return $q->where(function($subQ) use ($search) {
                $subQ->where('owner_name', 'like', "%{$search}%")
                     ->orWhere('username', 'like', "%{$search}%")
                     ->orWhere('platform', 'like', "%{$search}%")
                     ->orWhere('device', 'like', "%{$search}%");
            });
        });

        $mitraAccountsByDevice = $query->get()->groupBy(function($item) {
            return $item->device ? strtoupper($item->device) : 'TANPA DEVICE';
        })->sortBy(function($accounts, $device) {
            return $device === 'TANPA DEVICE' ? 1 : 0;
        });

        return view('mitra-accounts.grid', compact('mitraAccountsByDevice', 'search'));
    }

    public function create()
    {
        return view('mitra-accounts.create');
    }

    public function store(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'platform' => 'required|string',
            'username' => 'required|string|unique:mitra_accounts,username',
            'password' => 'required|string',
            'pin' => 'nullable|string',
            'nik' => 'nullable|string',
            'bank_rdn' => 'nullable|string',
            'rdn_account' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
            'device' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
        ]);

        if ($user && $user->role === 'admin') {
            $validated['handler_name'] = $user->name;
        }

        // Encrypt sensitive data
        $validated['password'] = Crypt::encryptString($request->password);
        if ($request->pin) {
            $validated['pin'] = Crypt::encryptString($request->pin);
        }

        $account = MitraAccount::create($validated);
        if (!empty($validated['phone']) && $account->user) {
            $account->user->update(['phone' => $validated['phone']]);
        }

        return redirect()->route('mitra-accounts.index')->with('success', 'Akun Mitra berhasil ditambahkan.');
    }

    public function show(MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        $mitraAccount->load(['placements.ipo', 'placements.allocation', 'placements.sale']);
        
        $chartDataRaw = [];
        
        $placements = $mitraAccount->placements->sortBy('id');
        
        foreach ($placements as $placement) {
            $allocation = $placement->allocation;
            $sale = $placement->sale;
            
            if ($allocation && $sale) {
                $mitraShare = $sale->net_profit * 0.5; // Mitra gets 50%
                
                $chartDataRaw[] = [
                    'label' => $placement->ipo->code,
                    'profit' => $mitraShare,
                    'date' => $sale->created_at->format('Y-m-d')
                ];
            }
        }
        
        return view('mitra-accounts.show', compact('mitraAccount', 'chartDataRaw'));
    }

    public function edit(MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        return view('mitra-accounts.edit', compact('mitraAccount'));
    }

    public function update(Request $request, MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'platform' => 'required|string',
            'username' => 'required|string|unique:mitra_accounts,username,' . $mitraAccount->id,
            'status' => 'required|in:aktif,nonaktif',
            'device' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
        ]);

        if ($request->password) {
            $validated['password'] = Crypt::encryptString($request->password);
        }
        if ($request->pin) {
            $validated['pin'] = Crypt::encryptString($request->pin);
        }

        $mitraAccount->update($validated);

        return redirect()->route('mitra-accounts.index')->with('success', 'Akun Mitra berhasil diperbarui.');
    }

    public function destroy(Request $request, MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        $mitraAccount->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun Mitra berhasil dihapus.'
            ]);
        }

        return redirect()->route('mitra-accounts.index')->with('success', 'Akun Mitra berhasil dihapus.');
    }

    /**
     * Bulk Import from CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
            'tenant_id' => 'nullable|exists:tenants,id'
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['csv', 'txt', 'xlsx', 'xls'])) {
            return redirect()->back()->with('error', 'Format file tidak didukung. Harap upload file CSV atau Excel.');
        }

        try {
            if (in_array($extension, ['csv', 'txt'])) {
                $rows = [];
                if (($handle = fopen($file->getRealPath(), "r")) !== FALSE) {
                    $firstLine = fgets($handle);
                    $delimiter = ',';
                    if ($firstLine !== false) {
                        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                            $delimiter = ';';
                        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
                            $delimiter = "\t";
                        }
                    }
                    rewind($handle);
                    while (($data = fgetcsv($handle, 4000, $delimiter)) !== FALSE) {
                        $rows[] = $data;
                    }
                    fclose($handle);
                }
            } else {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        if (count($rows) <= 1) {
            return redirect()->back()->with('error', 'File tidak memiliki data atau kosong.');
        }

        $user = auth()->user();
        $adminHandler = ($user && $user->role === 'admin') ? $user->name : null;
        $targetTenantId = ($user && $user->role === 'developer' && $request->tenant_id)
            ? $request->tenant_id
            : ($user?->tenant_id);

        $parsedRows = [];
        $usernames = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            $row = array_map(fn($val) => $val !== null ? trim((string) $val) : '', $row);
            $row = array_pad($row, 11, '');

            $ownerName = $row[2];
            $username = $row[3];
            if (empty($ownerName) || empty($username)) {
                continue;
            }

            $parsedRows[] = [
                'platform' => $row[1],
                'owner_name' => $ownerName,
                'username' => $username,
                'password' => $row[4],
                'pin' => $row[5],
                'bank_rdn' => $row[6],
                'rdn_account' => $row[7],
                'status' => $row[8],
                'device' => $row[9],
                'handler_name' => $row[10],
            ];
            $usernames[] = $username;
        }

        $count = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        if (!empty($parsedRows)) {
            DB::transaction(function() use ($parsedRows, $usernames, $user, $adminHandler, $targetTenantId, &$count, &$updatedCount, &$skippedCount) {
                $existingMap = MitraAccount::with('group:id,handler_name')
                    ->whereIn('username', array_values(array_unique($usernames)))
                    ->get()
                    ->keyBy('username');

                $now = now();
                $toInsert = [];
                $seenNewUsernames = [];

                foreach ($parsedRows as $item) {
                    $username = $item['username'];
                    $existingAccount = $existingMap->get($username);
                    $statusVal = (strtolower($item['status']) === 'nonaktif' || strtolower($item['status']) === 'non-aktif') ? 'nonaktif' : 'aktif';

                    if ($existingAccount) {
                        if ($user && $user->role === 'admin') {
                            $userName = strtolower(trim($user->name));
                            $isHandler = (strtolower(trim($existingAccount->handler_name ?? '')) === $userName) ||
                                         ($existingAccount->group && strtolower(trim($existingAccount->group->handler_name ?? '')) === $userName);
                            if (!$isHandler && $existingAccount->handler_name) {
                                $skippedCount++;
                                continue;
                            }
                        }

                        try {
                            $existingPassword = Crypt::decryptString($existingAccount->password);
                        } catch (\Exception $e) {
                            $existingPassword = $existingAccount->password;
                        }

                        if ($existingPassword === $item['password']) {
                            $skippedCount++;
                            continue;
                        }

                        $updateData = [
                            'owner_name' => $item['owner_name'],
                            'platform' => $item['platform'] ?: $existingAccount->platform,
                            'password' => Crypt::encryptString($item['password']),
                            'pin' => !empty($item['pin']) ? Crypt::encryptString($item['pin']) : null,
                            'bank_rdn' => $item['bank_rdn'] ?: null,
                            'rdn_account' => $item['rdn_account'] ?: null,
                            'status' => $statusVal,
                            'device' => $item['device'] ?: null,
                            'handler_name' => $item['handler_name'] ?: ($existingAccount->handler_name ?: $adminHandler),
                        ];

                        if ($user && $user->role === 'developer' && $targetTenantId) {
                            $updateData['tenant_id'] = $targetTenantId;
                        }

                        $existingAccount->update($updateData);
                        $updatedCount++;
                    } else {
                        if (isset($seenNewUsernames[$username])) {
                            continue;
                        }
                        $seenNewUsernames[$username] = true;

                        $rowInsert = [
                            'owner_name' => $item['owner_name'],
                            'platform' => $item['platform'] ?: 'Stockbit',
                            'username' => $username,
                            'password' => Crypt::encryptString($item['password']),
                            'pin' => !empty($item['pin']) ? Crypt::encryptString($item['pin']) : null,
                            'bank_rdn' => $item['bank_rdn'] ?: null,
                            'rdn_account' => $item['rdn_account'] ?: null,
                            'status' => $statusVal,
                            'device' => $item['device'] ?: null,
                            'handler_name' => $item['handler_name'] ?: $adminHandler,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        if ($targetTenantId) {
                            $rowInsert['tenant_id'] = $targetTenantId;
                        }

                        $toInsert[] = $rowInsert;
                        $count++;
                    }
                }

                if (!empty($toInsert)) {
                    foreach (array_chunk($toInsert, 300) as $chunk) {
                        MitraAccount::insert($chunk);
                    }
                }
            });
        }

        $message = "$count akun baru berhasil di-import dari file.";
        if ($updatedCount > 0 || $skippedCount > 0) {
            $parts = [];
            if ($count > 0) {
                $parts[] = "$count akun baru ditambahkan";
            }
            if ($updatedCount > 0) {
                $parts[] = "$updatedCount akun diperbarui";
            }
            if ($skippedCount > 0) {
                $parts[] = "$skippedCount akun dilewati (karena username & password sama)";
            }
            $message = implode(', ', $parts) . " dari file.";
        }

        return redirect()->route('mitra-accounts.index')->with('success', $message);
    }


    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $columns = [
            'PLATFORM', 'Nama Pemilik', 'Username', 'password', 'PIN',
            'BANK RDN', 'Rekening RDN', 'Status', 'Device', 'HANDLER'
        ];

        // Set Headers
        $col = 'A';
        foreach ($columns as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // Set Example Row
        $exampleRow = [
            'Stockbit', 'John Doe', 'johndoe_sb', 'P@ssw0rd123', '123456',
            'BCA', '1234567890', 'Aktif', 'iPhone 13', 'Budi Santoso'
        ];
        
        $col = 'A';
        foreach ($exampleRow as $value) {
            $sheet->setCellValue($col . '2', $value);
            $col++;
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="template_import_akun_mitra.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function export()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $query = MitraAccount::where('status', 'aktif')->orderBy('id', 'asc');
        $this->applyRoleScope($query, $user);
        $accounts = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'ID',
            'PLATFORM',
            'OWNER NAME',
            'USERNAME',
            'PASSWORD',
            'PIN',
            'BANK RDN',
            'REKENING RDN',
            'STATUS',
            'DEVICE',
            'HANDLER'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        $rowNum = 2;
        foreach ($accounts as $account) {
            try {
                $password = \Illuminate\Support\Facades\Crypt::decryptString($account->password);
            } catch (\Exception $e) {
                $password = $account->password;
            }

            try {
                $pin = $account->pin ? \Illuminate\Support\Facades\Crypt::decryptString($account->pin) : '';
            } catch (\Exception $e) {
                $pin = $account->pin;
            }

            $rowData = [
                $account->id,
                strtoupper($account->platform),
                $account->owner_name,
                $account->username,
                $password,
                $pin,
                $account->bank_rdn,
                $account->rdn_account,
                strtoupper($account->status),
                $account->device,
                $account->handler_name
            ];

            $col = 'A';
            foreach ($rowData as $val) {
                $sheet->setCellValueExplicit($col . $rowNum, (string)$val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $col++;
            }
            $rowNum++;
        }

        $fileName = 'Daftar_Mitra_' . date('Y-m-d') . '.xlsx';

        $callback = function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function updateField(Request $request, MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        $request->validate([
            'field' => 'required|string',
            'value' => 'nullable|string|max:255'
        ]);

        $field = $request->field;
        $value = $request->value;

        $allowedFields = ['owner_name', 'handler_name', 'username', 'bank_rdn', 'rdn_account', 'device', 'password', 'pin', 'phone', 'status'];
        if (!in_array($field, $allowedFields)) {
            return response()->json(['success' => false, 'message' => 'Field not allowed.'], 403);
        }

        // Encrypt password and pin if they are being updated
        if (in_array($field, ['password', 'pin'])) {
            $value = \Illuminate\Support\Facades\Crypt::encryptString($value);
        }

        $mitraAccount->update([$field => $value]);

        return response()->json(['success' => true]);
    }

    /**
     * Approve a pending / inactive mitra account.
     */
    public function approve(MitraAccount $mitraAccount)
    {
        $this->checkAccountAccess($mitraAccount);

        $mitraAccount->update(['status' => 'aktif']);

        return response()->json([
            'success' => true,
            'message' => 'Akun Mitra ' . $mitraAccount->owner_name . ' berhasil di-approve dan diaktifkan!'
        ]);
    }
}
