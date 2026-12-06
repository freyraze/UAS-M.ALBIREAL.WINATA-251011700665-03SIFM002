@php $fp = \App\Models\Profil::utama(); @endphp
<footer>
    <div class="container">
        <div class="fitur">
            <div class="fitur-item">
                <span class="fitur-ikon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>
                <div><strong>Alat terawat</strong><span>Dicek sebelum disewakan.</span></div>
            </div>
            <div class="fitur-item">
                <span class="fitur-ikon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
                <div><strong>Harga transparan</strong><span>Tarif per hari yang jelas.</span></div>
            </div>
            <div class="fitur-item">
                <span class="fitur-ikon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                <div><strong>Sewa fleksibel</strong><span>Ambil dan kembali tepat waktu.</span></div>
            </div>
            <div class="fitur-item">
                <span class="fitur-ikon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                <div><strong>Respon cepat</strong><span>Tanya lewat WhatsApp.</span></div>
            </div>
        </div>
    </div>

    <div class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h6>{{ $fp->nama_perusahaan }}</h6>
                    <p class="mb-0">{{ $fp->tagline }}</p>
                </div>
                <div class="col-6 col-lg-2 mb-4">
                    <h6>Menu</h6>
                    <a href="{{ route('beranda') }}">Beranda</a>
                    <a href="{{ route('tentang') }}">Tentang</a>
                    <a href="{{ route('layanan') }}">Layanan</a>
                    <a href="{{ route('artikel') }}">Artikel</a>
                </div>
                <div class="col-6 col-lg-2 mb-4">
                    <h6>Lainnya</h6>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                    <a href="{{ route('login') }}">Login admin</a>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>Kontak</h6>
                    <p class="mb-1">{{ $fp->alamat }}</p>
                    <p class="mb-1">{{ $fp->telepon }}</p>
                    <p class="mb-0">{{ $fp->email }}</p>
                </div>
            </div>
            <div class="footer-bawah">&copy; {{ date('Y') }} {{ $fp->nama_perusahaan }}. Semua hak dilindungi.</div>
        </div>
    </div>
</footer>
