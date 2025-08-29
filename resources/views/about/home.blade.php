<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
    @vite('resources/css/app.css')
<body class="text-[12px] w-full text-[#e5e5e5] bg-[#e5e5e5]">

    {{-- navbar --}}
    <div class="bg-[#1c2b2d] w-full h-[65vh]">
       
        @include('template.nav')
        
       <div class="w-[90%] mx-auto relative pt-[80px]">
    <!-- Text Content -->
    <div class="absolute z-10 mt-[40px] sm:mt-[80px] md:mt-[100px] lg:mt-[130px] ml-4 sm:ml-[50px] md:ml-[70px] lg:ml-[100px] w-full sm:w-[90%] md:w-[500px]">
        <h1 class="bg-[#cd7f32] text-slate-100 w-fit px-3 py-[2px] text-[11px] rounded-[5px] rounded-br-[15px] mb-2">Mining WordPress Theme</h1>
        <h1 class="text-[22px] sm:text-[26px] md:text-[30px] font-bold ml-1 sm:ml-4 text-white">Provesional Team Delivering</h1>
        <h1 class="text-[22px] sm:text-[26px] md:text-[30px] font-bold ml-1 sm:ml-4 mt-[-5px] sm:mt-[-10px] text-white">
            High-Quality <span class="text-[#1c2b2d]">Mining Services</span>
        </h1>
        <p class="text-white pb-5 text-[13px] sm:text-[14px]">Lorem ipsum dolor sit amet consectetur adipisicing elit. Itaque ab nobis asperiores possimus numquam accusantium velit neque error?</p>
        <!-- Optional button -->
        <!-- <a href="" class="bg-slate-100 text-[#1c2b2d] py-[5px] px-[15px] rounded-md">Explore More</a> -->
    </div>

    <!-- Floating Image Group -->
    <div class="absolute z-10 flex gap-3 p-3 bg-[#1c2b2d]/[70%] rounded-xl items-center justify-center 
                bottom-5 sm:bottom-5 right-5 sm:right-8 md:right-10 lg:right-[50px] w-fit">
        <img src="data/back1.webp" alt="" class="w-[60px] h-[60px] sm:w-[70px] sm:h-[70px] md:w-[75px] md:h-[75px] rounded-full">
        <img src="data/back2.jpeg" alt="" class="w-[60px] h-[60px] sm:w-[75px] sm:h-[75px] md:w-[80px] md:h-[80px] rounded-full">
        <img src="data/download.jpeg" alt="" class="w-[60px] h-[60px] sm:w-[70px] sm:h-[70px] md:w-[75px] md:h-[75px] rounded-full">
    </div>

    <!-- About Us Button -->
    {{-- <div class="absolute z-10 left-4 bottom-[120px] sm:left-[50px] sm:bottom-[130px]">
        <a href="" class="bg-[#e5e5e5] text-black py-[5px] px-[20px] rounded-[10px] text-sm sm:text-base">About Us</a>
    </div> --}}

    <!-- Background Image -->
    <img src="data/download.jpeg" alt="" class="w-full h-[300px] sm:h-[400px] md:h-[450px] rounded-[20px] md:rounded-[30px] brightness-[70%] object-cover">
</div>

    </div>


    


    {{-- bagian visi misi --}}
   <div class="bg-[#e5e5e5] pt-[110px]">
    <div class="w-[90%] mx-auto flex flex-col lg:flex-row gap-5 h-auto lg:h-[700px]">
        
        <!-- Who We Are -->
        <div class="mt-[50px] lg:mt-[250px] w-full lg:w-[28%] bg-gray-300 p-5 rounded-[20px] shadow-xl">
            <h1 class="text-black font-bold text-[20px]">Who We Are?</h1>
            <p class="text-slate-800 mt-2 text-[13px]">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste tempore optio laudantium delectus nobis quibusdam consequuntur facilis unde quidem esse modi nesciunt qui, in ut fuga aliquam cum magnam neque.</p>
            <div class="flex gap-2 mt-[20px]">
                <img class="w-[25px] h-[25px] rounded-[7px]" src="data/facebook-icon-white-logo-svgrepo-com.svg" alt="">
                <img class="w-[25px] h-[25px]" src="data/instagram-svgrepo-com.svg" alt="">
                <img class="w-[25px] h-[25px]" src="data/tt.svg" alt="">
                <p class="text-black">wa</p>
            </div>
        </div>

        <!-- Middle Image -->
        <div class="w-full lg:w-[50%] mt-[30px] lg:mt-[50px]">
            <img src="data/back1.webp" alt="" class="w-full h-auto lg:h-[650px] rounded-[30px] lg:rounded-[100px]">
        </div>

        <!-- Visi & Misi -->
        <div class="w-full lg:w-[28%] mt-[30px] lg:mt-[250px]">
            <div class="bg-yellow-500 w-[100px] rounded-sm rounded-br-[10px] h-2"></div>
            
            <!-- Visi -->
            <div class="mt-[10px] pt-[20px] bg-gray-300 p-5 rounded-[20px] shadow-xl">
                <h3 class="text-[20px] font-bold text-black">Visi</h3>
                <p class="pt-[10px] text-slate-800 text-[13px]">Menjadi perusahaan penyedia jasa survei dan pemetaan yang terpercaya dan profesional dalam memberikan solusi teknis di bidang pertambangan dan konstruksi.</p>
            </div>
            
            <!-- Misi -->
            <div class="mt-[20px] bg-gray-300 p-5 rounded-[20px] shadow-xl">
                <h3 class="text-[20px] font-bold text-black">Misi</h3>
                <p class="pt-[10px] text-slate-800 text-[13px]">Memberikan layanan survei dan pemetaan yang akurat, efisien, dan sesuai dengan standar industri dengan mengedepankan kualitas kerja, ketepatan waktu, serta pemanfaatan teknologi terbaru demi tercapainya kepuasan pelanggan dan keberlanjutan kerja sama yang saling menguntungkan.</p>
            </div>
        </div>
    </div>
</div>


    {{-- about us --}}
  <section class="mt-[100px] w-full bg-gradient-to-r from-[#1c1c1e] to-[#2f2f30] text-white py-20 px-4 sm:px-10 lg:px-20">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
    
    <!-- Teks -->
    <div class="space-y-6 relative">
      <!-- Dekorasi bullet besar -->
      <div class="absolute -top-8 -left-8 bg-[#cd7f32] w-10 h-10 rounded-full blur-md opacity-60 hidden lg:block"></div>
      
      <h2 class="text-4xl sm:text-5xl font-extrabold leading-tight text-[#cd7f32]">• About Us</h2>
      <p class="text-lg leading-relaxed text-gray-200">
        <span class="font-semibold text-white">CV. Mahakara Geoindo</span> adalah perusahaan yang bergerak di bidang jasa survei dan pemetaan, berdiri sejak 2022. Kami hadir dengan semangat dan komitmen untuk menyediakan solusi geospasial terbaik untuk dunia pertambangan dan konstruksi.
      </p>
      <div class="border-l-4 border-[#cd7f32] pl-4 text-gray-300">
        <p class="text-sm sm:text-base italic">
          “Data spasial berkualitas adalah fondasi utama pengambilan keputusan yang akurat dan efisien.”
        </p>
      </div>
      <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 text-sm sm:text-base text-gray-200">
        <li class="flex gap-2 items-start">
          <span class="text-[#cd7f32] text-xl">✔</span> Survei Topografi & Drone
        </li>
        <li class="flex gap-2 items-start">
          <span class="text-[#cd7f32] text-xl">✔</span> Monitoring & Volume Galian
        </li>
        <li class="flex gap-2 items-start">
          <span class="text-[#cd7f32] text-xl">✔</span> Stake Out & Pickup Titik Bor
        </li>
        <li class="flex gap-2 items-start">
          <span class="text-[#cd7f32] text-xl">✔</span> Data GNSS Presisi Tinggi
        </li>
      </ul>
      <a href="#project" class="inline-block mt-6 bg-[#cd7f32] text-white px-6 py-3 rounded-lg shadow-lg hover:shadow-xl hover:bg-[#b16f2c] transition-all duration-300 font-semibold text-sm sm:text-base">
        Lihat Proyek Kami →
      </a>
    </div>

    <!-- Gambar -->
    <div class="relative flex justify-center">
      <div class="relative w-[300px] sm:w-[400px] h-[400px] sm:h-[500px] bg-[#cd7f32] rounded-full shadow-2xl overflow-hidden">
        <img src="data/back2.jpeg" alt="About CV Mahakara" class="object-cover w-full h-full brightness-90 hover:scale-105 transition-transform duration-500">
        <div class="absolute inset-0 bg-black opacity-20"></div>
      </div>
    </div>

  </div>
</section>





    
   <!-- Our Project Header -->
<div class="w-[90%] mt-[100px] mx-auto text-center lg:text-left">
    <h1 class="w-fit px-3 py-[2px] bg-[#1f1c2c] text-white rounded-[5px] rounded-br-[20px] mx-auto lg:mx-0 text-[12px] sm:text-[14px]">Our Project</h1>
    <h1 class="text-[28px] sm:text-[32px] lg:text-[36px] font-bold text-black mt-2">Jasa Kami</h1>
    <p class="text-slate-800 text-sm sm:text-base mt-1">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero voluptatibus atque vel?</p>
</div>

<!-- Cards Container -->
<div class="w-[95%] mx-auto mt-6">
    <!-- Desktop: Grid | Mobile: Horizontal Scroll -->
    <div class="flex lg:grid lg:grid-cols-3 xl:grid-cols-4 gap-2 overflow-x-auto lg:overflow-visible snap-x snap-mandatory px-2 sm:px-5 py-6">
        
        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-[#f5f5f5] p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Pemasangan dan Pengamatan BM</h3>
            <p class="text-slate-700 text-[14px] mt-1">Kami menyediakan layanan pemasangan dan pengamatan benchmark (BM) untuk memastikan titik kontrol survey yang presisi dan berkelanjutan sebagai dasar setiap pengukuran teknis.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Aerial Photogrammetry</h3>
            <p class="text-slate-700 text-[14px] mt-1">Layanan pengambilan dan pengolahan data udara menggunakan drone untuk menghasilkan peta topografi, kontur, dan citra resolusi tinggi secara efisien dan akurat.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Perhitungan Volume Galian & Timbunan</h3>
            <p class="text-slate-700 text-[14px] mt-1">Menghitung volume cut and fill secara akurat untuk monitoring kemajuan proyek dan pengendalian pekerjaan lapangan.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Pemetaan Geologi Regional</h3>
            <p class="text-slate-700 text-[14px] mt-1">Menyediakan peta geologi hasil pemetaan lapangan untuk eksplorasi, evaluasi potensi sumber daya, dan analisis struktur bawah permukaan.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Survey Terestris (Topografi)</h3>
            <p class="text-slate-700 text-[14px] mt-1">Melakukan pengukuran kontur permukaan tanah dan fitur penting lainnya sebagai dasar desain infrastruktur.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Stakeout dan Pickup Titik Bor</h3>
            <p class="text-slate-700 text-[14px] mt-1">Menentukan dan menandai titik pengeboran sesuai rencana serta dokumentasi posisi aktual.</p>
        </div>

        <!-- CARD -->
        <div class="min-w-[280px] max-w-[280px] flex-shrink-0 snap-center bg-white p-3 rounded-[10px] shadow-md">
            <img src="data/back1.webp" alt="" class="rounded-[10px] mb-2">
            <h3 class="text-black font-bold text-[16px]">Exploration Drilling</h3>
            <p class="text-slate-700 text-[14px] mt-1">Melayani pengeboran eksplorasi geologi, termasuk logging dan sampling sesuai prosedur teknis.</p>
        </div>

    </div>
</div>



    </div>
    </div>

     {{-- lokasi --}}
    <div class="mt-[50px]">
        <div class="w-[80%] mx-auto">
            <h2 class="text-black text-[24px] font-bold text-center">Lokasi kami</h2>
            <iframe class="w-[200px] h-[200px]     md:w-[250px] md:h-[250px]   lg:w-[300px] lg:h-[300px] mx-auto" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3980.0031936589266!2d122.51989837007811!3d-4.019741235755293!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d988dd19ca8bb25%3A0x6f0cf5948ba35e8a!2sKost%20mama%20jimar!5e0!3m2!1sid!2sid!4v1754970929193!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>


   <div class="mt-[100px] bg-[#f5f5f5] py-10 px-4 sm:px-8">
    <!-- Judul utama -->
    <div class="text-center mb-8">
        <h1 class="text-black text-[26px] sm:text-[30px] md:text-[35px] font-bold">Lampiran</h1>
    </div>

    <div class="w-full max-w-[1000px] mx-auto space-y-10">
        <!-- Tahun 2022 -->
        <div>
            <h2 class="text-black text-[20px] sm:text-[22px] md:text-[24px] font-bold mb-2">Tahun 2022</h2>
            <ul class="space-y-2 pl-4 list-disc">
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Sembilan Naga Mineral (Pemasangan dan pengamatan patok benchmark, Morowali Utara)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Sembilan Naga Mineral (Pickup titik bor kegiatan eksplorasi nikel, Morowali Utara)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Dempo Sumber Energi, Survey Topografi Dasar Sungai, Solok Selatan, Sumatera Barat (kolaborasi dengan CV. Citra Bumi Semesta)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemasangan dan Pengamatan Patok Benchmark, Solok Selatan, Sumatera Barat (kolaborasi dengan CV. Citra Bumi Semesta)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Survey Topografi Rencana Galangan Kapal, Konawe Selatan, Sulawesi Tenggara</li>
            </ul>
        </div>

        <!-- Tahun 2023 -->
        <div>
            <h2 class="text-black text-[20px] sm:text-[22px] md:text-[24px] font-bold mb-2">Tahun 2023</h2>
            <ul class="space-y-2 pl-4 list-disc">
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Bososi Pratama (Pemasangan Tapal Batas Izin Usaha Pertambangan, Konawe Utara, Sulawesi Tenggara)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Survey topografi dan foto udara Rencana Desa Wisata Konda, Konawe Selatan, Sulawesi Tenggara</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemetaan Geologi Lokal, Morowali Utara, Sulawesi Tengah</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemasangan dan Pengamatan Patok Benchmark di IUP PT. Manunggal Sarana Surya Pratama</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemetaan foto udara bekas jalur pipa, Karawang, Jawa Barat</li>
            </ul>
        </div>

        <!-- Tahun 2024 (bagian 1) -->
        <div>
            <h2 class="text-black text-[20px] sm:text-[22px] md:text-[24px] font-bold mb-2">Tahun 2024</h2>
            <ul class="space-y-2 pl-4 list-disc">
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Cocoman (Pemetaan Foto Udara untuk topografi bukaan lahan di tambang, Morowali Utara, Sulawesi Tengah)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemetaan Geologi Lokal di sebagian wilayah IUP PT. Tambang Indonesia Sejahtera, Konawe Selatan, Sulawesi Tenggara</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Pemetaan foto udara PTSL Konawe Utara bekerjasama dengan Kantor Pertanahan Kabupaten Konawe Utara</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Rekonstruksi dan penghitungan tata batas Perizinan Berusaha Pemanfaatan Hutan (PBPH) PT. Sele Raya Agri, Kabupaten Muna dan Kabupaten Muna Barat</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT Tribhakti Inspektama, Pemetaan foto udara untuk perhitungan volume tumpukan/dome di Jetty IUP PT. Riota Jaya Lestari, Kolaka Utara, Sulawesi Tenggara</li>
            </ul>
        </div>

        <!-- Tahun 2024 (bagian 2) -->
        <div>
            <h2 class="text-black text-[20px] sm:text-[22px] md:text-[24px] font-bold mb-2">Tahun 2024</h2>
            <ul class="space-y-2 pl-4 list-disc">
                <li class="text-black text-[15px] sm:text-[16px] font-medium">Penggantian tapal batas IUP PT. Manunggal Sarana Surya Pratama yang rusak, Konawe Utara, Sulawesi Tenggara</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">CV. Jaya Abadi Mineral (Pemetaan Foto Udara lokasi IUP CV. Tiga Dara, Morowali Utara, Sulawesi Tengah)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">CV. Suriame Pusaka (Survey stakeout dan pickup titik bor kegiatan eksplorasi di IUP PT. Gunung Wangi, Morowali Utara, Sulawesi Tengah)</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">CV. Geo Partner Service (Survey stakeout dan pickup titik bor kegiatan eksplorasi di IUP PT. Gunung Wangi, Morowali Utara, Sulawesi Tengah)</li>
            </ul>
        </div>

        <!-- Tahun 2025 -->
        <div class="pb-10">
            <h2 class="text-black text-[20px] sm:text-[22px] md:text-[24px] font-bold mb-2">Tahun 2025</h2>
            <ul class="space-y-2 pl-4 list-disc">
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Surveyor Indonesia, Pemetaan Foto Udara untuk perhitungan kubikasi dome di PT. Roshini Indonesia, Konawe Utara, Sulawesi Tenggara</li>
                <li class="text-black text-[15px] sm:text-[16px] font-medium">PT. Asiatrust Technovima Quality, Pemetaan Foto Udara untuk perhitungan kubikasi dome di PT. Kasmar Tiar Raya, Kolaka Utara, Sulawesi Tenggara</li>
            </ul>
        </div>
    </div>
</div>




</body>
<script>
  document.getElementById('nav-toggle').addEventListener('click', function(){
    document.getElementById('nav-mobile').classList.toggle('hidden');
  });
</script>
</html>