@extends('layout.user')

@section('title', 'Kontak Kami - Kost MACALIE')

@push('styles')
<style>
    .contact-hero-macalie {
        background: radial-gradient(circle at 88% 20%, rgba(255, 243, 168, 0.55) 0%, transparent 45%),
                    linear-gradient(130deg, #fff2f8 0%, #ffe0ee 58%, #ffd4e8 100%);
        border: 1.5px solid #f4bdd8;
        border-radius: 26px;
        box-shadow: 0 12px 28px rgba(152, 21, 97, 0.07);
    }

    .info-row-macalie {
        background-color: #fff8fb;
        border: 1px solid #f6cde0;
        border-radius: 16px;
        padding: 14px 18px;
    }

    .info-row-cream {
        background-color: #fffbe6;
        border-color: #f3d66b;
    }
</style>
@endpush

@section('content')
		<!-- START CONTACT HEADER -->
		<section class="contact-hero-macalie p-4 p-md-5 mb-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<span class="badge-macalie mb-2">CONTACT &amp; CUSTOMER SERVICE</span>
						<h2 class="mb-1 fw-bold" style="color: #d92b79; font-size: 34px;">We're Here for You</h2>
						<p class="mb-0" style="color: #5c3b4c; font-size: 15px; line-height: 1.65;">
							Memiliki pertanyaan seputar ketersediaan kamar, fasilitas, atau jadwal survei? Hubungi kami melalui informasi kontak resmi di bawah ini.
						</p>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CONTACT HEADER -->

		<!-- START CONTACT CONTENT -->
		<section class="contact_area py-1">
			<div class="container">
				<div class="card-macalie">
					<div class="card-body p-4 p-md-5">
						<div class="row g-4 g-lg-5 align-items-center">
							<!-- Cerita Singkat Kost MACALIE -->
							<div class="col-lg-5 col-md-12">
								<span class="badge-macalie mb-2">ABOUT KOST MACALIE</span>
								<h4 class="fw-bold mb-3" style="color: #801b44;">Hunian Nyaman &amp; Penuh Kehangatan</h4>
								<p class="mb-3" style="color: #5c3b4c; font-size: 14.5px; line-height: 1.75;">
									Kost MACALIE menghadirkan pengalaman tinggal yang tenang, bersih, dan tertata di kawasan Dago, Bandung. Dirancang dengan nuansa hangat untuk menunjang aktivitas harian maupun waktu istirahatmu.
								</p>
								<p class="mb-0" style="color: #7a5668; font-size: 13.5px; line-height: 1.7;">
									Untuk info unit kosong, detail fasilitas, atau janji temu survei lokasi, silakan hubungi pengelola pada kontak resmi di samping.
								</p>
							</div>

							<!-- Daftar Kontak -->
							<div class="col-lg-7 col-md-12">
								<span class="badge-macalie mb-2">RESIDENCE INFORMATION</span>
								<h4 class="fw-bold mb-3" style="color: #801b44;">Contact Details</h4>

								<div class="info-row-macalie mb-3">
									<div class="small fw-bold mb-1" style="color: #d92b79;">Address</div>
									<div class="small" style="color: #5c3b4c;">Jl. Ir. H. Juanda, Kawasan Dago, Kecamatan Coblong, Kota Bandung, Jawa Barat, Indonesia.</div>
								</div>

								<div class="info-row-macalie info-row-cream mb-3">
									<div class="small fw-bold mb-1" style="color: #801b44;">Phone &amp; WhatsApp</div>
									<div class="small fw-semibold" style="color: #5c3b4c;">0831-1002-6176</div>
								</div>

								<div class="info-row-macalie mb-3">
									<div class="small fw-bold mb-1" style="color: #d92b79;">Email Address</div>
									<div class="small" style="color: #5c3b4c;">halo@kostmacalie.id</div>
								</div>

								<div class="info-row-macalie info-row-cream">
									<div class="small fw-bold mb-1" style="color: #801b44;">Service Hours</div>
									<div class="small" style="color: #5c3b4c;">Senin – Minggu, 08.00 – 20.00 WIB</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CONTACT CONTENT -->
@endsection