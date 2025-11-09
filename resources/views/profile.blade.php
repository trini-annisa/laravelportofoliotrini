<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trini Annisa Pratiwi - Portfolio</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    .float-animation {
      animation: float 6s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-gray-900 text-gray-100">

  <!-- headernya -->
  <header class="fixed inset-x-0 top-0 z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-800">
    <nav class="flex items-center justify-between p-6 lg:px-8 max-w-7xl mx-auto">
      <div class="flex lg:flex-1">
        <a href="#" class="-m-1.5 p-1.5">
          <span class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">TA</span>
        </a>
      </div>
      <div class="hidden lg:flex lg:gap-x-12">
        <a href="#home" class="text-sm/6 font-semibold text-gray-300 hover:text-indigo-400 transition">Home</a>
        <a href="#about" class="text-sm/6 font-semibold text-gray-300 hover:text-indigo-400 transition">About</a>
        <a href="#education" class="text-sm/6 font-semibold text-gray-300 hover:text-indigo-400 transition">Education</a>
        <a href="#skills" class="text-sm/6 font-semibold text-gray-300 hover:text-indigo-400 transition">Skills</a>
        <a href="#contact" class="text-sm/6 font-semibold text-gray-300 hover:text-indigo-400 transition">Contact</a>
      </div>
      <div class="hidden lg:flex lg:flex-1 lg:justify-end">
        <a href="#contact" class="text-sm/6 font-semibold text-indigo-400 hover:text-indigo-300 transition">Get in touch <span aria-hidden="true">→</span></a>
      </div>
    </nav>
  </header>

  <!-- Hhero sectionnya -->
  <div id="home" class="relative isolate px-6 pt-14 lg:px-8 bg-gray-900">
    <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
      <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-indigo-600 to-purple-600 opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"></div>
    </div>
    
    <div class="mx-auto max-w-2xl py-32 sm:py-48 lg:py-56">
      <div class="hidden sm:mb-8 sm:flex sm:justify-center">
        <div class="relative rounded-full px-3 py-1 text-sm/6 text-gray-400 ring-1 ring-gray-700 hover:ring-gray-600 transition">
          Mahasiswa Teknik Elektro - Software Engineering 
          <a href="#about" class="font-semibold text-indigo-400 ml-1">
            <span aria-hidden="true" class="absolute inset-0"></span>
            Lihat selengkapnya <span aria-hidden="true">→</span>
          </a>
        </div>
      </div>
      
      <div class="text-center">
        <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl">
          Hai, Saya <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">Trini Annisa Pratiwi</span>
        </h1>
        <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:text-xl/8">
          Mahasiswa Semester 3 di Universitas Negeri Makassar dengan passion dalam pemrograman dan pengembangan perangkat lunak. Alumni SMAN 1 Pangkep dengan IPK 3.89.
        </p>
        <div class="mt-10 flex items-center justify-center gap-x-6">
          <a href="#contact" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Hubungi Saya
          </a>
          <a href="#about" class="text-sm/6 font-semibold text-gray-300 hover:text-white transition">
            Lebih Lanjut <span aria-hidden="true">→</span>
          </a>
        </div>
        
        <!-- Sosmed Icons -->
        <div class="mt-12 flex justify-center gap-x-6 text-2xl">
          <a href="https://www.instagram.com/trianisaax/?hl=en" target="_blank" class="text-gray-400 hover:text-pink-400 transition">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://web.facebook.com/triniannisa.pratiwi" target="_blank" class="text-gray-400 hover:text-blue-400 transition">
            <i class="fab fa-facebook"></i>
          </a>
          <a href="https://www.youtube.com/@triniannisa03" target="_blank" class="text-gray-400 hover:text-red-400 transition">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>
    </div>
    
    <div aria-hidden="true" class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]">
      <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%+3rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 bg-gradient-to-tr from-purple-600 to-indigo-600 opacity-20 sm:left-[calc(50%+36rem)] sm:w-[72.1875rem]"></div>
    </div>
  </div>

  <!-- stats section -->
  <div class="bg-gray-800 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-3">
        <div class="mx-auto flex max-w-xs flex-col gap-y-4 hover:scale-105 transition">
          <dt class="text-base/7 text-gray-400">IPK Semester 1 & 2</dt>
          <dd class="order-first text-3xl font-semibold tracking-tight text-white sm:text-5xl">3.89</dd>
        </div>
        <div class="mx-auto flex max-w-xs flex-col gap-y-4 hover:scale-105 transition">
          <dt class="text-base/7 text-gray-400">Lomba Kepaskibraan</dt>
          <dd class="order-first text-3xl font-semibold tracking-tight text-white sm:text-5xl">Juara 3</dd>
        </div>
        <div class="mx-auto flex max-w-xs flex-col gap-y-4 hover:scale-105 transition">
          <dt class="text-base/7 text-gray-400">Lomba Inovasi OPD</dt>
          <dd class="order-first text-3xl font-semibold tracking-tight text-white sm:text-5xl">Juara 1</dd>
        </div>
      </dl>
    </div>
  </div>

  <!-- tentang saya (Feature Section) -->
  <div id="about" class="overflow-hidden bg-gray-900 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2">
        <div class="lg:pt-4 lg:pr-8">
          <div class="lg:max-w-lg">
            <h2 class="text-base/7 font-semibold text-indigo-400">Tentang Saya</h2>
            <p class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Siapa Saya?</p>
            <p class="mt-6 text-lg/8 text-gray-300">
              Saya adalah mahasiswa semester 3 Jurusan Teknik Elektro konsentrasi Software Engineering GSC Singapura di Universitas Negeri Makassar. Memiliki passion yang besar dalam dunia pemrograman dan teknologi.
            </p>
            <dl class="mt-10 max-w-xl space-y-8 text-base/7 text-gray-400 lg:max-w-none">
              <div class="relative pl-9">
                <dt class="inline font-semibold text-white">
                  <svg viewBox="0 0 20 20" fill="currentColor" class="absolute top-1 left-1 size-5 text-indigo-400">
                    <path d="M10.75 10.818v2.614A3.13 3.13 0 0011.888 13c.482-.315.612-.648.612-.875 0-.227-.13-.56-.612-.875a3.13 3.13 0 00-1.138-.432zM8.33 8.62c.053.055.115.11.184.164.208.16.46.284.736.363V6.603a2.45 2.45 0 00-.35.13c-.14.065-.27.143-.386.233-.377.292-.514.627-.514.909 0 .184.058.39.202.592.037.051.08.102.128.152z" />
                    <path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-6a.75.75 0 01.75.75v.316a3.78 3.78 0 011.653.713c.426.33.744.74.925 1.2a.75.75 0 01-1.395.55 1.35 1.35 0 00-.447-.563 2.187 2.187 0 00-.736-.363V9.3c.698.093 1.383.32 1.959.696.787.514 1.29 1.27 1.29 2.13 0 .86-.504 1.616-1.29 2.13-.576.377-1.261.603-1.96.696v.299a.75.75 0 11-1.5 0v-.3c-.697-.092-1.382-.318-1.958-.695-.482-.315-.857-.717-1.078-1.188a.75.75 0 111.359-.636c.08.173.245.376.54.569.313.205.706.353 1.138.432v-2.748a3.782 3.782 0 01-1.653-.713C6.9 9.433 6.5 8.681 6.5 7.875c0-.805.4-1.558 1.097-2.096a3.78 3.78 0 011.653-.713V4.75A.75.75 0 0110 4z" clip-rule="evenodd" fill-rule="evenodd" />
                  </svg>
                  Alumni SMAN 1 Pangkep.
                </dt>
                <dd class="inline">Top 3 Murid dengan prestasi Juara 3 Umum Lomba Kepaskibraan Vol 2 se-Sulawesi Selatan. Aktif di ekstrakurikuler Paskibra, Basket, English Lover, dan Matematika.</dd>
              </div>
              <div class="relative pl-9">
                <dt class="inline font-semibold text-white">
                  <svg viewBox="0 0 20 20" fill="currentColor" class="absolute top-1 left-1 size-5 text-indigo-400">
                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zM6 8a2 2 0 11-4 0 2 2 0 014 0zM1.49 15.326a.78.78 0 01-.358-.442 3 3 0 014.308-3.516 6.484 6.484 0 00-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 01-2.07-.655zM16.44 15.98a4.97 4.97 0 002.07-.654.78.78 0 00.357-.442 3 3 0 00-4.308-3.517 6.484 6.484 0 011.907 3.96 2.32 2.32 0 01-.026.654zM18 8a2 2 0 11-4 0 2 2 0 014 0zM5.304 16.19a.844.844 0 01-.277-.71 5 5 0 019.947 0 .843.843 0 01-.277.71A6.975 6.975 0 0110 18a6.974 6.974 0 01-4.696-1.81z" clip-rule="evenodd" fill-rule="evenodd" />
                  </svg>
                  Aktif di Organisasi.
                </dt>
                <dd class="inline">Menjabat sebagai Humas & Sekretaris di Paskibra, serta aktif mengikuti kegiatan GDG Makassar, seminar CPI, UMI, Hack4ID, dan IndigoHub.</dd>
              </div>
              <div class="relative pl-9">
                <dt class="inline font-semibold text-white">
                  <svg viewBox="0 0 20 20" fill="currentColor" class="absolute top-1 left-1 size-5 text-indigo-400">
                    <path d="M15.98 1.804a1 1 0 00-1.96 0l-.24 1.192a1 1 0 01-.784.785l-1.192.238a1 1 0 000 1.962l1.192.238a1 1 0 01.785.785l.238 1.192a1 1 0 001.962 0l.238-1.192a1 1 0 01.785-.785l1.192-.238a1 1 0 000-1.962l-1.192-.238a1 1 0 01-.785-.785l-.238-1.192zM6.949 5.684a1 1 0 00-1.898 0l-.683 2.051a1 1 0 01-.633.633l-2.051.683a1 1 0 000 1.898l2.051.684a1 1 0 01.633.632l.683 2.051a1 1 0 001.898 0l.683-2.051a1 1 0 01.633-.633l2.051-.683a1 1 0 000-1.898l-2.051-.683a1 1 0 01-.633-.633L6.95 5.684zM13.949 13.684a1 1 0 00-1.898 0l-.184.551a1 1 0 01-.632.633l-.551.183a1 1 0 000 1.898l.551.183a1 1 0 01.633.633l.183.551a1 1 0 001.898 0l.184-.551a1 1 0 01.632-.633l.551-.183a1 1 0 000-1.898l-.551-.184a1 1 0 01-.633-.632l-.183-.551z" clip-rule="evenodd" fill-rule="evenodd" />
                  </svg>
                  Pengalaman Profesional.
                </dt>
                <dd class="inline">Berpengalaman dalam editing video untuk Lomba Inovasi OPD di UPT PLB3 Prov. Sulsel yang meraih Juara 1 se-Sulawesi Selatan.</dd>
              </div>
            </dl>
          </div>
        </div>
        <div class="flex items-center justify-center">
          <img src="{{ asset('image/fotoku.JPG') }}" alt="Trini Annisa Pratiwi" class="w-96 max-w-none rounded-xl shadow-2xl ring-1 ring-gray-700 float-animation" />
        </div>
      </div>
    </div>
  </div>

  <!-- Eedukasi eksperience (Team Section Adapted) -->
  <div id="education" class="bg-gray-800 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-3xl font-semibold tracking-tight text-pretty text-white sm:text-4xl">Education & Experience</h2>
        <p class="mt-6 text-lg/8 text-gray-400">Perjalanan pendidikan dan pengalaman saya dalam mengembangkan skill dan kompetensi di bidang teknologi dan organisasi.</p>
      </div>
      
      <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-8 lg:mx-0 lg:max-w-none lg:grid-cols-2">
        <!-- Edukasi Card -->
        <div class="bg-gray-900 rounded-2xl p-8 ring-1 ring-gray-700 hover:ring-indigo-500 transition">
          <h3 class="text-2xl font-semibold text-indigo-400 mb-6">
            <i class="fas fa-graduation-cap mr-2"></i> Pendidikan
          </h3>
          <div class="space-y-6">
            <div class="border-l-2 border-indigo-500 pl-4">
              <h4 class="text-lg font-semibold text-white">SMAN 1 Pangkep</h4>
              <p class="text-sm text-gray-400">2019 - 2022</p>
              <p class="mt-2 text-gray-300">Top 3 Murid. Aktif di Paskibra, Basket, English Lover, Matematika. Juara 3 Umum Lomba Kepaskibraan Vol 2 se-Sulsel.</p>
            </div>
            <div class="border-l-2 border-purple-500 pl-4">
              <h4 class="text-lg font-semibold text-white">Universitas Negeri Makassar</h4>
              <p class="text-sm text-gray-400">2023 - Sekarang</p>
              <p class="mt-2 text-gray-300">Teknik Elektro - Software Engineering GCS. IPK 3.89 (Semester 1 & 2). Aktif dalam kegiatan GDG Makassar, seminar CPI, UMI, Hack4ID, dan IndigoHub.</p>
            </div>
          </div>
        </div>

        <!-- Experiens Card -->
        <div class="bg-gray-900 rounded-2xl p-8 ring-1 ring-gray-700 hover:ring-indigo-500 transition">
          <h3 class="text-2xl font-semibold text-indigo-400 mb-6">
            <i class="fas fa-briefcase mr-2"></i> Pengalaman
          </h3>
          <div class="space-y-6">
            <div class="border-l-2 border-indigo-500 pl-4">
              <h4 class="text-lg font-semibold text-white">Paskibra - Humas & Sekretaris</h4>
              <p class="text-sm text-gray-400">2019 - 2022</p>
              <p class="mt-2 text-gray-300">Menulis konten, mengelola surat, dan membuat laporan kegiatan organisasi.</p>
            </div>
            <div class="border-l-2 border-purple-500 pl-4">
              <h4 class="text-lg font-semibold text-white">UPT PLB3 Prov. Sulsel</h4>
              <p class="text-sm text-gray-400">Video Editor</p>
              <p class="mt-2 text-gray-300">Editing Video untuk Lomba Inovasi OPD, meraih Juara 1 se-Sulawesi Selatan.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- bagian skill -->
  <div id="skills" class="bg-gray-900 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-3xl font-semibold tracking-tight text-pretty text-white sm:text-4xl">Skills & Expertise</h2>
        <p class="mt-6 text-lg/8 text-gray-400">Keahlian teknis yang saya kuasai dalam pengembangan perangkat lunak dan desain.</p>
      </div>
      
      <div class="mx-auto mt-16 grid max-w-2xl grid-cols-2 gap-6 sm:grid-cols-3 lg:mx-0 lg:max-w-none lg:grid-cols-5">
        <div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 hover:scale-105 transition">
          <i class="fab fa-html5 text-4xl text-orange-400 mb-3"></i>
          <h3 class="text-lg font-semibold text-white">HTML</h3>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 hover:scale-105 transition">
          <i class="fab fa-css3-alt text-4xl text-blue-400 mb-3"></i>
          <h3 class="text-lg font-semibold text-white">CSS</h3>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 hover:scale-105 transition">
          <i class="fas fa-file-word text-4xl text-blue-500 mb-3"></i>
          <h3 class="text-lg font-semibold text-white">MS Office</h3>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 hover:scale-105 transition">
          <i class="fas fa-palette text-4xl text-purple-400 mb-3"></i>
          <h3 class="text-lg font-semibold text-white">Design</h3>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 hover:scale-105 transition">
          <i class="fas fa-pen-nib text-4xl text-indigo-400 mb-3"></i>
          <h3 class="text-lg font-semibold text-white">Canva</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- kontak sections -->
  <div id="contact" class="isolate bg-gray-900 px-6 py-24 sm:py-32 lg:px-8">
    <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
      <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-1/2 -z-10 aspect-[1155/678] w-[36.125rem] max-w-none -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-indigo-600 to-purple-600 opacity-20 sm:left-[calc(50%-40rem)] sm:w-[72.1875rem]"></div>
    </div>
    
    <div class="mx-auto max-w-2xl text-center">
      <h2 class="text-4xl font-semibold tracking-tight text-balance text-white sm:text-5xl">Hubungi Saya</h2>
      <p class="mt-2 text-lg/8 text-gray-400">Tertarik untuk berkolaborasi atau hanya ingin berbincang? Jangan ragu untuk menghubungi saya!</p>
    </div>
    
    <form action="#" method="POST" class="mx-auto mt-16 max-w-xl sm:mt-20">
      <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
        <div>
          <label for="first-name" class="block text-sm/6 font-semibold text-gray-300">First name</label>
          <div class="mt-2.5">
            <input id="first-name" type="text" name="first-name" autocomplete="given-name" class="block w-full rounded-md bg-gray-800 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-gray-700 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
          </div>
        </div>
        <div>
          <label for="last-name" class="block text-sm/6 font-semibold text-gray-300">Last name</label>
          <div class="mt-2.5">
            <input id="last-name" type="text" name="last-name" autocomplete="family-name" class="block w-full rounded-md bg-gray-800 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-gray-700 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
          </div>
        </div>
        <div class="sm:col-span-2">
          <label for="email" class="block text-sm/6 font-semibold text-gray-300">Email</label>
          <div class="mt-2.5">
            <input id="email" type="email" name="email" autocomplete="email" class="block w-full rounded-md bg-gray-800 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-gray-700 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
          </div>
        </div>
        <div class="sm:col-span-2">
          <label for="phone-number" class="block text-sm/6 font-semibold text-gray-300">Phone number</label>
          <div class="mt-2.5">
            <input id="phone-number" type="text" name="phone-number" placeholder="+62 123 456 789" class="block w-full rounded-md bg-gray-800 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-gray-700 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
          </div>
        </div>
        <div class="sm:col-span-2">
          <label for="message" class="block text-sm/6 font-semibold text-gray-300">Message</label>
          <div class="mt-2.5">
            <textarea id="message" name="message" rows="4" class="block w-full rounded-md bg-gray-800 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-gray-700 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600"></textarea>
          </div>
        </div>
      </div>
      <div class="mt-10">
        <button type="submit" class="block w-full rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
          Kirim Pesan
        </button>
      </div>
    </form>
  </div>

  <!-- FOOTER -->
  <footer class="bg-gray-950 border-t border-gray-800 py-12">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
        
        <div>
          <h3 class="text-lg font-semibold text-white mb-4">Trini Annisa Pratiwi</h3>
          <p class="text-gray-400 text-sm">Mahasiswa Teknik Elektro - Software Engineering di Universitas Negeri Makassar dengan passion dalam pemrograman dan teknologi.</p>
        </div>
        
        <!-- Quick Links -->
        <div>
          <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
          <ul class="space-y-2 text-sm">
            <li><a href="#home" class="text-gray-400 hover:text-indigo-400 transition">Home</a></li>
            <li><a href="#about" class="text-gray-400 hover:text-indigo-400 transition">About</a></li>
            <li><a href="#education" class="text-gray-400 hover:text-indigo-400 transition">Education</a></li>
            <li><a href="#skills" class="text-gray-400 hover:text-indigo-400 transition">Skills</a></li>
            <li><a href="#contact" class="text-gray-400 hover:text-indigo-400 transition">Contact</a></li>
          </ul>
        </div>
        
        <!-- kontak Info -->
        <div>
          <h3 class="text-lg font-semibold text-white mb-4">Contact Info</h3>
          <ul class="space-y-2 text-sm text-gray-400">
            <li><i class="fas fa-envelope mr-2 text-indigo-400"></i> triniannisapratiwi03@gmail.com</li>
            <li><i class="fas fa-phone mr-2 text-indigo-400"></i> +62 123 456 789</li>
            <li><i class="fas fa-map-marker-alt mr-2 text-indigo-400"></i> Makassar, Indonesia</li>
          </ul>
          <div class="flex justify-center md:justify-start gap-4 mt-4 text-xl">
            <a href="https://www.instagram.com/trianisaax/?hl=en" target="_blank" class="text-gray-400 hover:text-pink-400 transition">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="https://web.facebook.com/triniannisa.pratiwi" target="_blank" class="text-gray-400 hover:text-blue-400 transition">
              <i class="fab fa-facebook"></i>
            </a>
            <a href="https://www.youtube.com/@triniannisa03" target="_blank" class="text-gray-400 hover:text-red-400 transition">
              <i class="fab fa-youtube"></i>
            </a>
          </div>
        </div>
      </div>
      
      <div class="mt-12 pt-8 border-t border-gray-800 text-center">
        <p class="text-sm text-gray-400">&copy; 2024 Trini Annisa Pratiwi. All rights reserved. Made with <span class="text-red-500">❤</span>  Tailwind CSS</p>
      </div>
    </div>
  </footer>

  <script>
    // kode untuk tautan navigasi
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    //  efek untuk header
    let lastScroll = 0;
    const header = document.querySelector('header');
    
    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;
      
      if (currentScroll <= 0) {
        header.classList.remove('scroll-up');
        return;
      }
      
      if (currentScroll > lastScroll && !header.classList.contains('scroll-down')) {
        header.classList.remove('scroll-up');
        header.classList.add('scroll-down');
      } else if (currentScroll < lastScroll && header.classList.contains('scroll-down')) {
        header.classList.remove('scroll-down');
        header.classList.add('scroll-up');
      }
      lastScroll = currentScroll;
    });
  </script>
</body>
</html>