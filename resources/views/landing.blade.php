<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saka Bhayangkara - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
</head>

<body class="bg-white text-gray-800 leading-relaxed">

    <!-- Header -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo_saka.png') }}" alt="Logo Saka" class="h-10 w-auto">
                <span class="text-xl font-bold">Saka Bhayangkara</span>
            </div>
            <nav class="space-x-4 hidden md:block">
                <a href="#tentang" class="hover:underline">Tentang</a>
                <a href="#fitur" class="hover:underline">Fitur</a>
                <a href="#galeri" class="hover:underline">Galeri</a>
                <a href="#testimoni" class="hover:underline">Testimoni</a>
                <a href="#kontak" class="hover:underline">Kontak</a>
            </nav>
            <div class="space-x-4">
                <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded bg-white text-blue-900 hover:bg-gray-100">Login</a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 rounded border border-white hover:bg-white hover:text-blue-900">Daftar</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gray-100 py-20 text-center">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold mb-4">Selamat Datang di Sistem Informasi Saka Bhayangkara</h1>
            <p class="text-lg mb-6 max-w-2xl mx-auto">
                Platform manajemen internal untuk anggota Saka Bhayangkara. Kelola data, surat, keuangan, dan
                keanggotaan dengan mudah dan terstruktur.
            </p>
            <a href="{{ route('login') }}"
                class="inline-block px-6 py-3 bg-blue-700 text-white font-semibold rounded hover:bg-blue-800">
                Masuk Sekarang
            </a>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="py-16 bg-white text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4">Tentang Saka Bhayangkara</h2>
            <p class="text-gray-700 text-lg">
                Saka Bhayangkara adalah wadah kegiatan kepramukaan yang dibina oleh Kepolisian Republik Indonesia. Kami
                berkomitmen membentuk generasi muda yang disiplin, tangguh, dan siap menghadapi tantangan masa depan
                melalui kegiatan sosial, pendidikan, dan pengabdian masyarakat.
            </p>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="bg-gray-100 py-16 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-8">Fitur Utama</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded shadow p-6">
                    <h3 class="text-xl font-semibold mb-2">Manajemen Anggota</h3>
                    <p class="text-gray-600">Lihat dan kelola data pribadi seluruh anggota secara digital.</p>
                </div>
                <div class="bg-white rounded shadow p-6">
                    <h3 class="text-xl font-semibold mb-2">Pengajuan & Surat</h3>
                    <p class="text-gray-600">Ajukan dan kelola surat-menyurat dengan persetujuan otomatis.</p>
                </div>
                <div class="bg-white rounded shadow p-6">
                    <h3 class="text-xl font-semibold mb-2">Keuangan Organisasi</h3>
                    <p class="text-gray-600">Catat dan pantau transaksi kas masuk dan keluar secara transparan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section id="galeri" class="py-16 bg-white text-center">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-8">Galeri Kegiatan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach (range(1, 6) as $i)
                    <a href="{{ asset('images/galeri' . $i . '.jpg') }}" data-lightbox="galeri"
                        data-title="Kegiatan {{ $i }}">
                        <img src="{{ asset('images/galeri' . $i . '.jpg') }}" alt="Kegiatan {{ $i }}"
                            class="rounded-lg shadow w-full h-60 object-cover hover:opacity-90 transition-opacity duration-300">
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section id="testimoni" class="bg-gray-100 py-16 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">Testimoni</h2>
            <blockquote class="italic text-gray-700 mb-4">"Bersama Saka Bhayangkara, saya belajar banyak tentang
                kedisiplinan, keberanian, dan pengabdian untuk masyarakat."</blockquote>
            <p class="font-semibold text-blue-900">— Rahmat, Anggota Aktif</p>
        </div>
    </section>

    <!-- Kontak Kami -->
    <section id="kontak" class="py-16 bg-white text-center">
        <div class="max-w-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4">Kontak Kami</h2>
            <p class="mb-2">📍 Sekretariat Saka Bhayangkara, Jakarta Utara</p>
            <p class="mb-2">📞 WhatsApp: <a href="https://wa.me/6281234567890"
                    class="text-blue-700 hover:underline">+62 812-3456-7890</a></p>
            <p>📧 Email: <a href="mailto:info@sakabhayangkara.or.id"
                    class="text-blue-700 hover:underline">info@sakabhayangkara.or.id</a></p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white py-6">
        <div class="text-center text-sm">
            &copy; {{ date('Y') }} Saka Bhayangkara. Dibuat dengan ❤️ untuk pengabdian dan pelayanan.
        </div>
    </footer>

    <!-- Lightbox2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>

</html>
