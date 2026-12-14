    <div class="flex flex-col">


        <div class=" bg-gray-100 border-b border-gray-300 w-full h-20 flex justify-between items-center  ">

            <h2 class="p-4 text-3xl text-gray-700 font-bold max-md:pl-10"> {{ $title }} </h2>


            <div id="user" class="flex items-center gap-3 pr-8 cursor-pointer">
                <p>{{ $name }}</p>

                <div class="w-10 h-10 flex justify-center items-center bg-white rounded-full relative">
                    <i class="fa-solid fa-user-gear text-cyan-600"></i>


                    <div id="users" class="hidden absolute bg-gray-50 w-40 top-12 right-0 rounded shadow">

                        <a href="#" class="flex items-center gap-2 px-3 py-2 text-mauve-600 hover:bg-gray-200 border-b">
                            <i class="fa-solid fa-house-chimney "></i>
                            Home
                        </a>

                        <a href="#" class="flex items-center gap-2 px-3 py-2 text-red-500 hover:bg-gray-200">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </a>

                    </div>
                </div>
            </div>


        </div>
