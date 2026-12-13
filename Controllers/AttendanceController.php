<?php
declare(strict_types=1);

/*
 * ABSENSI PEGAWAI (owner dan karyawan).
 * Pegawai yang absen = pegawai yang sedang login (Auth::id()). ID tidak pernah diterima dari form,
 * sehingga mustahil mengubah absensi orang lain.
 */

class AttendanceController extends BaseController
{
    private Absensi $m;
    public function __construct() { $this->m = new Absensi(); }

    // Tampilkan status hari ini. Owner juga melihat riwayat seluruh pegawai.
    public function index(): void
    {
        $row = $this->m->hariIni(Auth::id());
        $this->render('absensi', [
            'row'      => $row,
            'status'   => Absensi::status($row),
            'riwayat'  => Auth::isOwner() ? $this->m->withPegawai(60) : [],
        ], 'Absensi', 'staff');
    }

    // Absen masuk. DomainException dari Model = pelanggaran aturan (mis. sudah absen), ditampilkan sebagai pesan error.
    public function masuk(): void
    {
        $this->requirePost();
        try { flash('ok', 'Absensi masuk berhasil dicatat pada ' . $this->m->masuk(Auth::id()) . '.'); }
        catch (DomainException $e) { flash('error', $e->getMessage()); }
        catch (PDOException $e) { flash('error', $this->dbMessage($e)); }
        redirect('absensi');
    }

    // Absen pulang pada baris absensi yang sama.
    public function pulang(): void
    {
        $this->requirePost();
        try { flash('ok', 'Absensi pulang berhasil dicatat pada ' . $this->m->pulang(Auth::id()) . '.'); }
        catch (DomainException $e) { flash('error', $e->getMessage()); }
        catch (PDOException $e) { flash('error', $this->dbMessage($e)); }
        redirect('absensi');
    }
}
