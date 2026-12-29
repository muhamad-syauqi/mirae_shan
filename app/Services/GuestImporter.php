<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class GuestImporter
{
    /** Baca file CSV/XLSX dan buat tamu. Mengembalikan jumlah baris yang berhasil dan yang dilewati. */
    public function import(Invitation $invitation, UploadedFile $file, ?int $limit = null): array
    {
        $rows = $this->read($file);
        $created = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            if ($limit !== null && ($invitation->guests()->count()) >= $limit) {
                $skipped++;
                continue;
            }
            $name = trim($row['name'] ?? '');
            if ($name === '') {
                $skipped++;
                continue;
            }
            Guest::create([
                'invitation_id' => $invitation->id,
                'guest_code' => Guest::nextCode($invitation->id),
                'name' => Str::limit($name, 150, ''),
                'phone' => $this->phone($row['phone'] ?? null),
                'group' => $this->group($row['group'] ?? ''),
                'tier' => $this->tier($row['tier'] ?? ''),
                'table_number' => ($row['table'] ?? '') !== '' ? Str::limit((string) $row['table'], 10, '') : null,
            ]);
            $created++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    public function read(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $table = match ($ext) {
            'xlsx' => $this->readXlsx($file->getRealPath()),
            'csv', 'txt' => $this->readCsv($file->getRealPath()),
            default => throw new RuntimeException('Format file harus .xlsx atau .csv.'),
        };

        if (count($table) < 2) {
            return [];
        }

        $map = $this->headerMap(array_shift($table));
        if (! isset($map['name'])) {
            throw new RuntimeException('Kolom "Nama" tidak ditemukan pada baris pertama.');
        }

        return array_map(function ($cells) use ($map) {
            $row = [];
            foreach ($map as $field => $i) {
                $row[$field] = isset($cells[$i]) ? trim((string) $cells[$i]) : '';
            }

            return $row;
        }, $table);
    }

    private function headerMap(array $header): array
    {
        $aliases = [
            'name' => ['nama', 'name', 'nama tamu'],
            'phone' => ['telepon', 'phone', 'hp', 'no hp', 'no. hp', 'whatsapp', 'wa', 'nomor hp'],
            'group' => ['kategori', 'grup', 'group', 'kelompok'],
            'tier' => ['tier', 'level', 'tipe', 'jenis'],
            'table' => ['meja', 'table', 'no meja', 'nomor meja'],
        ];
        $map = [];
        foreach ($header as $i => $h) {
            $h = Str::lower(trim((string) $h));
            $h = ltrim($h, "\xEF\xBB\xBF");
            foreach ($aliases as $field => $names) {
                if (in_array($h, $names, true) && ! isset($map[$field])) {
                    $map[$field] = $i;
                }
            }
        }

        return $map;
    }

    private function group(string $v): string
    {
        $v = Str::slug(Str::lower($v), '_');

        return array_key_exists($v, config('mirae.groups')) ? $v : 'lainnya';
    }

    private function tier(string $v): string
    {
        $v = Str::lower(trim($v));

        return array_key_exists($v, config('mirae.tiers')) ? $v : 'reguler';
    }

    private function phone(?string $v): ?string
    {
        $v = preg_replace('/[^0-9+]/', '', (string) $v);

        return $v !== '' ? Str::limit($v, 20, '') : null;
    }

    private function readCsv(string $path): array
    {
        $raw = file_get_contents($path);
        $first = strtok($raw, "\n") ?: '';
        $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $rows = [];
        $h = fopen($path, 'r');
        while (($r = fgetcsv($h, 0, $delimiter, '"', '\\')) !== false) {
            if ($r === [null] || implode('', $r) === '') {
                continue;
            }
            $rows[] = $r;
        }
        fclose($h);

        return $rows;
    }

    /** Pembaca XLSX sederhana (sheet pertama) tanpa library tambahan. */
    private function readXlsx(string $path): array
    {
        if (! class_exists(\ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip belum aktif. Gunakan file .csv atau aktifkan ext-zip.');
        }
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File XLSX tidak dapat dibaca.');
        }

        $shared = [];
        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sx = simplexml_load_string($xml);
            foreach ($sx->si as $si) {
                $text = '';
                if (isset($si->t)) {
                    $text = (string) $si->t;
                } else {
                    foreach ($si->r as $r) {
                        $text .= (string) $r->t;
                    }
                }
                $shared[] = $text;
            }
        }

        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet === false) {
            throw new RuntimeException('Sheet pertama tidak ditemukan.');
        }

        $rows = [];
        foreach (simplexml_load_string($sheet)->sheetData->row ?? [] as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                $col = $this->colIndex((string) $c['r']);
                $type = (string) $c['t'];
                $val = match ($type) {
                    's' => $shared[(int) $c->v] ?? '',
                    'inlineStr' => (string) $c->is->t,
                    default => (string) $c->v,
                };
                $cells[$col] = $val;
            }
            if ($cells) {
                $max = max(array_keys($cells));
                $filled = [];
                for ($i = 0; $i <= $max; $i++) {
                    $filled[$i] = $cells[$i] ?? '';
                }
                $rows[] = $filled;
            }
        }

        return $rows;
    }

    private function colIndex(string $ref): int
    {
        preg_match('/^[A-Z]+/', $ref, $m);
        $n = 0;
        foreach (str_split($m[0] ?? 'A') as $ch) {
            $n = $n * 26 + (ord($ch) - 64);
        }

        return $n - 1;
    }
}
