<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Data contoh fiktif untuk mencoba di komputer. Tidak berjalan di production. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production') || Transaction::query()->exists()) {
            $this->command?->warn('Data contoh dilewati: production atau sudah ada transaksi.');
            return;
        }

        $sandi = (string) config('buku.admin_password');
        if (strlen($sandi) < 8) {
            throw new \RuntimeException('Isi ADMIN_PASSWORD (minimal 8 karakter) di .env lebih dulu.');
        }
        foreach (['admin' => 'Administrator', 'bendahara' => 'Bendahara Contoh', 'ketua' => 'Ketua Contoh'] as $peran => $nama) {
            $users[$peran] = User::firstOrCreate(['username' => $peran], [
                'name' => $nama, 'email' => $peran . '@contoh.test', 'password' => Hash::make($sandi), 'role' => $peran,
            ]);
        }

        $rutin = [
            [2, 'pemasukan', 'Iuran', 'Iuran bulanan anggota', 4200000],
            [4, 'pengeluaran', 'Listrik dan internet', 'Tagihan listrik dan internet', 1150000],
            [5, 'pengeluaran', 'Honor', 'Honor petugas kebersihan', 1800000],
            [8, 'pemasukan', 'Donasi', 'Donasi anggota', 2350000],
            [12, 'pengeluaran', 'Perlengkapan', 'Alat tulis dan kebersihan', 480000],
            [19, 'pengeluaran', 'Kegiatan', 'Konsumsi pertemuan', 950000],
            [22, 'pemasukan', 'Usaha', 'Hasil sewa aula', 1500000],
        ];
        $faktor = [92, 104, 97, 110, 100, 115];
        for ($i = 13; $i >= 0; $i--) {
            foreach ($rutin as [$hari, $jenis, $kategori, $ket, $dasar]) {
                $tanggal = now()->startOfMonth()->subMonths($i)->addDays($hari - 1);
                if ($tanggal->isFuture()) {
                    continue;
                }
                $kat = Category::firstOrCreate(['name' => $kategori, 'type' => $jenis]);
                Transaction::create([
                    'user_id' => $users['bendahara']->id, 'category_id' => $kat->id, 'type' => $jenis,
                    'amount' => round($dasar * $faktor[($i + $hari) % 6] / 100, -3),
                    'transaction_date' => $tanggal->toDateString(), 'description' => $ket,
                ]);
            }
        }
        foreach (['Listrik dan internet' => 15000000, 'Honor' => 24000000, 'Kegiatan' => 14000000] as $nama => $pagu) {
            $kat = Category::where('name', $nama)->first();
            if ($kat) {
                Budget::create(['category_id' => $kat->id, 'year' => now()->year, 'allocated_amount' => $pagu]);
            }
        }
    }
}
