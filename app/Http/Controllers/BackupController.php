<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        $tables = collect($this->backupTables())
            ->filter(fn (string $table) => Schema::hasTable($table))
            ->mapWithKeys(fn (string $table) => [$table => DB::table($table)->count()]);

        return view('backups.index', compact('tables'));
    }

    public function download(): StreamedResponse
    {
        $fileName = 'ims-data-backup-'.now()->format('Y-m-d-His').'.json';

        return response()->streamDownload(function () {
            echo json_encode($this->backupPayload(), JSON_PRETTY_PRINT);
        }, $fileName, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function restore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'backup_file' => ['required', 'file', 'mimes:json,txt', 'max:51200'],
            'confirm_restore' => ['accepted'],
        ]);

        $payload = json_decode(file_get_contents($data['backup_file']->getRealPath()), true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($payload)) {
            return back()->withErrors(['backup_file' => 'The uploaded backup file is not valid JSON.']);
        }

        $error = $this->validatePayload($payload);
        if ($error !== null) {
            return back()->withErrors(['backup_file' => $error]);
        }

        DB::transaction(function () use ($payload) {
            Schema::disableForeignKeyConstraints();

            try {
                foreach (array_reverse($this->backupTables()) as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->delete();
                    }
                }

                foreach ($this->backupTables() as $table) {
                    if (! Schema::hasTable($table) || ! isset($payload['tables'][$table])) {
                        continue;
                    }

                    $columns = Schema::getColumnListing($table);
                    $rows = collect($payload['tables'][$table]['rows'])
                        ->map(fn (array $row) => collect($row)->only($columns)->all())
                        ->filter();

                    foreach ($rows->chunk(500) as $chunk) {
                        DB::table($table)->insert($chunk->values()->all());
                    }
                }
            } finally {
                Schema::enableForeignKeyConstraints();
            }
        });

        return redirect()->route('backups.index')->with('success', 'Backup restored successfully.');
    }

    private function backupPayload(): array
    {
        return [
            'backup_type' => 'ims-data-backup',
            'backup_version' => 1,
            'app_name' => config('app.name'),
            'created_at' => now()->toIso8601String(),
            'tables' => collect($this->backupTables())
                ->filter(fn (string $table) => Schema::hasTable($table))
                ->mapWithKeys(fn (string $table) => [
                    $table => [
                        'columns' => Schema::getColumnListing($table),
                        'rows' => DB::table($table)->get()->map(fn ($row) => (array) $row)->all(),
                    ],
                ])
                ->all(),
        ];
    }

    private function validatePayload(array $payload): ?string
    {
        if (($payload['backup_type'] ?? null) !== 'ims-data-backup') {
            return 'This file is not an IMS data backup.';
        }

        if (($payload['backup_version'] ?? null) !== 1) {
            return 'This backup version is not supported.';
        }

        if (! isset($payload['tables']) || ! is_array($payload['tables'])) {
            return 'The backup file does not contain table data.';
        }

        foreach ($payload['tables'] as $table => $tableData) {
            if (! in_array($table, $this->backupTables(), true)) {
                return 'The backup contains an unknown table: '.Str::limit((string) $table, 80);
            }

            if (! is_array($tableData) || ! isset($tableData['rows']) || ! is_array($tableData['rows'])) {
                return 'The backup table data is not valid.';
            }
        }

        return null;
    }

    private function backupTables(): array
    {
        return [
            'roles',
            'permissions',
            'permission_role',
            'users',
            'company_settings',
            'product_categories',
            'products',
            'product_images',
            'customers',
            'guarantors',
            'salesmen',
            'recovery_officers',
            'sales',
            'sale_items',
            'installment_plans',
            'installments',
            'recoveries',
            'invoices',
            'reminders',
            'notifications',
            'activity_logs',
            'login_histories',
        ];
    }
}
