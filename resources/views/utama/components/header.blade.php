
    <div class="bg-gray-700 w-full h-10 flex justify-between relative ">
        <div class="flex justify-center items-center gap-5 ml-30 max-md:hidden">
            <a href="" class="text-white hover:text-gray-300">08881693201</a>
            <a href="" class="text-white hover:text-gray-300">juan@gmail.com</a>
        </div>
        <div class="flex gap-10 mr-10 items-center max-md:hidden ">
            <a href=""> <i class="fa-brands fa-whatsapp text-white  hover:text-gray-300"></i></a>
            <a href=""> <i class="fa-brands fa-instagram text-white hover:text-gray-300"></i></a>
            <a href=""> <i class="fa-brands fa-youtube text-white hover:text-gray-300"></i></a>
        </div>

            <div class="hidden max-md:block">
            <i id="menuBtn"
                class="fa-solid fa-bars text-white text-2xl cursor-pointer absolute top-17 right-4"></i>

            <div id="mobileMenu" class=" absolute top-30 left-0 w-full bg-gray-800 text-white p-4 border-t  border-solid border-gray-600">
                <div class="flex flex-col items-start gap-3">
                    <a href="{{ route('home') }}" class="w-full text-white text-lg hover:text-gray-300 border-b border-gray-600 border-solid pb-2 ">Beranda</a>
                    <a href="#tentang" class="w-full text-white text-lg hover:text-gray-300 border-b border-gray-600 border-solid pb-2 ">Tentang Kami</a>
                    <a href="#kontak" class="w-full text-white text-lg hover:text-gray-300 border-b border-gray-600 border-solid pb-2">Kontak</a>
                    <a href="{{ route('login') }}"
                        class="bg-green-800 text-white text-lg text-center w-20 py-1 rounded hover:bg-green-500">Login</a>
                </div>
            </div>
        </div>

    </div>

    <div class="bg-gray-800  w-full h-20 grid grid-cols-2 flex items-center ">
        <div class="col-span-1 max-md:block max-md:whitespace-nowrap">
            <h2 class="text-white p-4 text-2xl ml-25 font-bold ">Sekolah SDN Cikini 04 </h2>
        </div>
        <div class="flex gap-10 max-md:hidden  ">
            <a href="{{ route('home') }}" class="text-white text-xl font-bold hover:text-gray-900">Beranda</a>
            <a href="#tentang" class="text-white text-xl font-bold hover:text-gray-900">Tentang Kami</a>
            <a href="#kontak" class="text-white text-xl font-bold hover:text-gray-900">Kontak</a>
            <a href="{{ route('login') }}"
                class=" bg-green-800 text-white text-xl font-bold w-20 text-center h-8 hover:bg-green-500">Login</a>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const btn = document.getElementById('menuBtn');
        const menu = document.getElementById('mobileMenu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        // optional: klik luar menu = close
        document.addEventListener('click', function(e) {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
