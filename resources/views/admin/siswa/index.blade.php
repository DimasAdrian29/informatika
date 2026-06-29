@extends('layouts.admin')

@section('title', 'Akun Siswa')
@section('page_heading', 'Akun Siswa')

@section('content')
    <section class="panel-card">
        <div class="panel-header">
            <div>
                <h2>Daftar Akun Siswa</h2>
                <p class="muted">Lihat akun siswa yang sudah mendaftar melalui halaman registrasi.</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NIS/NISN</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswaList as $siswa)
                        <tr>
                            <td>{{ $siswa->name }}</td>
                            <td>{{ $siswa->email }}</td>
                            <td>{{ $siswa->nis_nisn ?? '-' }}</td>
                            <td>{{ $siswa->kelas ?? '-' }}</td>
                            <td>{{ $siswa->jurusan ?? '-' }}</td>
                            <td>{{ $siswa->created_at->translatedFormat('d F Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada akun siswa yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
