@extends('pages.templates.base')

@section('content')
    <section id="hero" class="hero" style="background-image: url('https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');">
        <div class="hero-overlay"></div>
        <div class="container text-center hero-content">
            <h1 class="display-3 fw-bold">SELAMAT DATANG DI TERIE BAKERY</h1>
            <p class="lead mb-4">Rasa Hangat dalam Setiap Kebersamaan.</p>
            <a href="#produk" class="btn btn-lg btn-outline-light">Lihat Produk Kami</a>
        </div>
    </section>

    <section id="produk" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Produk Terlaris Kami</h2>
                <p>Nikmati berbagai pilihan roti dan kue homemade yang dibuat dengan cinta.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://asset.kompas.com/crops/vNjM-PhsgggO4qLfzLMcJjl7HPw=/0x337:750x837/1200x800/data/photo/2021/01/02/5ff00adbed2ec.jpg"
                            class="card-img-top" alt="Roti Coklat Keju">
                        <div class="card-body">
                            <h5 class="card-title">Roti Coklat Keju</h5>
                            <p class="card-text">Perpaduan klasik antara coklat manis dan keju gurih yang meleleh di mulut.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://assets.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/kulinear/2021/09/122898127_174782034235740_8308943024643266588_n.jpg"
                            class="card-img-top" alt="Roti Pizza Mini">
                        <div class="card-body">
                            <h5 class="card-title">Roti Pizza Mini</h5>
                            <p class="card-text">Roti lembut dengan topping saus pizza, sosis, dan keju yang menggugah selera.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://foto.kontan.co.id/Lv9QrObUJhkotABlfQGZruSOJNw=/smart/2022/01/18/935269313p.jpg"
                            class="card-img-top" alt="Roti Daging">
                        <div class="card-body">
                            <h5 class="card-title">Roti Daging</h5>
                            <p class="card-text">Isian daging cincang yang kaya rempah, cocok untuk sarapan atau camilan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=1374&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid rounded shadow"
                        alt="Tentang Terie Bakery">
                </div>
                <div class="col-md-6">
                    <h2 class="section-title">Tentang Terie Bakery</h2>
                    <p>Terie Bakery adalah bisnis makanan homemade yang berdiri sejak 17 September 2023. Kami berdedikasi untuk menyajikan produk roti berkualitas tinggi yang dibuat dengan bahan-bahan pilihan.</p>
                    <p>Dari penjualan manual dengan jangkauan pasar yang kecil, kini kami bertransformasi ke digital untuk menjangkau lebih banyak pelanggan dan mempermudah proses pemesanan. Kami melayani pesanan untuk berbagai acara seperti pengajian, hajatan, hingga pabrik-pabrik.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Hubungi Kami</h2>
                <p>Pesan sekarang atau kunjungi langsung toko kami!</p>
            </div>

            <div class="row g-5 align-items-start">
                <div class="col-md-6">
                    <h4 class="mb-3">TERIE BAKERY</h4>
                    <p><i class="bi bi-geo-alt-fill me-2"></i>Perum Kutabumi 3 Blok C3 No 21, RT 07/RW 18, Kelurahan Kutajaya, Kecamatan Pasar Kemis, Kabupaten Tangerang. [cite: 117]</p>
                    <p><i class="bi bi-telephone-fill me-2"></i>+62 812-3456-7890 (Contoh)</p>
                    <p><i class="bi bi-envelope-fill me-2"></i>info@teriebakery.com (Contoh)</p>

                    <div class="mt-4">
                        <h5 class="mb-2">Sosial Media</h5>
                        <a href="#" target="_blank" class="me-3">
                            <i class="bi bi-instagram fs-4"></i>
                        </a>
                        <a href="#" target="_blank" class="me-3">
                            <i class="bi bi-whatsapp fs-4"></i>
                        </a>
                        <a href="#" target="_blank">
                            <i class="bi bi-facebook fs-4"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="ratio ratio-4x3 rounded shadow">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666427382287!2d106.5828056749897!3d-6.175392393807248!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fe0e1a12b631%3A0x67393e8e606a1473!2sJl.%20Kuta%20Bumi%203%20Blok%20C3%2C%20Kutajaya%2C%20Kec.%20Ps.%20Kemis%2C%20Kabupaten%20Tangerang%2C%20Banten%2015560%2C%20Indonesia!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection