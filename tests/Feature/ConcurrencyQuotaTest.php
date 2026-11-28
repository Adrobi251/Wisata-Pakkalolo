<?php

namespace Tests\Feature;

use PDO;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/**
 * Uji kunci anti double-booking dengan proses PHP paralel sungguhan
 * terhadap MySQL (test DB terpisah, dibuat & dibuang dalam test ini).
 *
 * @group concurrency
 */
class ConcurrencyQuotaTest extends TestCase
{
    private const DB = 'wisata_pakkalolo_conc';

    private const WORKERS = 4;

    private ?PDO $pdo = null;

    protected function setUp(): void
    {
        parent::setUp();

        try {
            $this->pdo = new PDO('mysql:host=127.0.0.1', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } catch (PDOException) {
            $this->markTestSkipped('MySQL tidak tersedia; test konkurensi dilewati.');
        }

        // Guard: pastikan override env benar-benar bekerja pada proses anak
        // SEBELUM perintah destruktif apa pun dijalankan.
        $guard = $this->runArtisan('echo config("database.connections.mysql.database");');

        if (! str_contains($guard, self::DB)) {
            $this->markTestSkipped('Override env tidak bekerja pada proses anak; test konkurensi dilewati.');
        }

        $this->pdo->exec('CREATE DATABASE IF NOT EXISTS '.self::DB.' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $this->pdo->exec('USE '.self::DB);

        $migrate = new Process(
            ['php', 'artisan', 'migrate:fresh', '--seed', '--force'],
            base_path(),
            ['DB_CONNECTION' => 'mysql', 'DB_DATABASE' => self::DB],
        );
        $migrate->setTimeout(180);
        $migrate->run();

        $this->assertSame(0, $migrate->getExitCode(), 'migrate:fresh gagal: '.$migrate->getErrorOutput());

        // Kuota perlombaan: 1 tiket untuk tanggal kunjungan.
        $date = $this->raceDate();
        $this->pdo->exec(
            "INSERT INTO daily_quotas (date, ticket_quota, is_closed, close_note, created_at, updated_at)
             VALUES ('{$date}', 1, 0, NULL, NOW(), NOW())",
        );
    }

    protected function tearDown(): void
    {
        $this->pdo?->exec('DROP DATABASE IF EXISTS '.self::DB);

        parent::tearDown();
    }

    /**
     * Empat worker paralel memperebutkan kuota 1 tiket: tepat satu menang,
     * sisanya gagal bersih dengan ValidationException (bukan error SQL).
     */
    public function test_parallel_bookings_cannot_exceed_quota(): void
    {
        $date = $this->raceDate();
        $startAt = (int) ((microtime(true) + 6) * 1000); // titik start bersama (ms)

        $processes = [];

        for ($rank = 1; $rank <= self::WORKERS; $rank++) {
            $worker = $this->workerCode($rank, $date, $startAt);
            $process = new Process(
                ['php', 'artisan', 'tinker', '--execute', "eval(base64_decode('{$worker}'));"],
                base_path(),
                ['DB_CONNECTION' => 'mysql', 'DB_DATABASE' => self::DB],
            );
            $process->setTimeout(120);
            $process->start();

            $processes[$rank] = $process;
        }

        foreach ($processes as $process) {
            $process->wait();
        }

        $outputs = [];

        foreach ($processes as $rank => $process) {
            $this->assertSame(0, $process->getExitCode(), "Worker {$rank} gagal boot: ".$process->getErrorOutput());
            $outputs[$rank] = trim($process->getOutput());
        }

        $winners = array_filter($outputs, fn (string $output) => str_starts_with($output, 'OK'));
        $errors = array_filter($outputs, fn (string $output) => str_starts_with($output, 'ERR'));

        $this->assertCount(1, $winners, 'Tepat satu worker harus menang: '.implode(' | ', $outputs));
        $this->assertCount(self::WORKERS - 1, $errors, 'Worker kalah harus gagal, bukan sukses: '.implode(' | ', $outputs));

        foreach ($errors as $output) {
            $this->assertStringContainsString('ValidationException', $output, 'Kegagalan harus bersih: '.$output);
        }

        // Invariant database: hanya 1 booking, total kuantitas tiket 1.
        $bookings = (int) $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE DATE(visit_date) = '{$date}'")->fetchColumn();
        $this->assertSame(1, $bookings);

        $total = (int) $this->pdo->query("SELECT COALESCE(SUM(quantity), 0) FROM booking_items WHERE item_type = 'ticket'")->fetchColumn();
        $this->assertSame(1, $total);
    }

    /**
     * Jalankan potongan kode via tinker dengan env override; kembalikan stdout.
     */
    private function runArtisan(string $code): string
    {
        $process = new Process(
            ['php', 'artisan', 'tinker', '--execute', $code],
            base_path(),
            ['DB_CONNECTION' => 'mysql', 'DB_DATABASE' => self::DB],
        );
        $process->setTimeout(60);
        $process->run();

        return trim($process->getOutput());
    }

    private function raceDate(): string
    {
        return now()->addDays(5)->toDateString();
    }

    /**
     * Kode worker (base64 agar aman dikutip): tunggu titik start bersama,
     * lalu coba memesan 1 tiket; laporkan OK/ERR + waktu.
     */
    private function workerCode(int $rank, string $date, int $startAt): string
    {
        $code = <<<PHP
        \$startAt = {$startAt};
        while (microtime(true) * 1000 < \$startAt) { usleep(5000); }
        \$t0 = microtime(true);
        try {
            \$typeId = \App\Models\TicketType::query()->where('name', 'Dewasa')->value('id');
            app(\App\Services\BookingService::class)->create([
                'visit_date' => '{$date}',
                'customer_name' => 'Worker {$rank}',
                'customer_phone' => '081234567890',
                'tickets' => [\$typeId => 1],
                'facilities' => [],
            ]);
            echo 'OK rank={$rank} ms='.round((microtime(true) - \$t0) * 1000);
        } catch (\Throwable \$e) {
            echo 'ERR rank={$rank} '.get_class(\$e).' ms='.round((microtime(true) - \$t0) * 1000);
        }
        PHP;

        return base64_encode($code);
    }
}
