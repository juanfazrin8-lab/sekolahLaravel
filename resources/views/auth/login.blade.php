<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="relative">
        <img src="{{ asset('img/murid.jpg') }}" alt="sdn" class="w-full h-200 ">
        <div class="absolute inset-0 flex justify-center items-center">
            <div class="bg-gray-300 w-200 h-100  opacity-70">
                <div class="flex justify-center ">
                    <h2 class="text-2xl font-bold pt-4">Selamat Datang di SDN 04 Pagi</h2>

                </div>
                <form method="POST" action="{{ route('proses_login') }}" class="flex flex-col items-center pt-10">
                     @csrf
                    <label for="" class="font-bold text-2xl">Email</label>
                    <input type="email" name="email" placeholder="masukan email" class="bg-gray-50 w-full h-15 text-center border-2"> 
                    
                    <label for="" class="font-bold text-2xl mt-5">password</label>
                    <input type="password" name="password" placeholder="password" class="bg-gray-50 w-full h-15 text-center border-2"> 
                    
                    <button type="submit" class="bg-green-800 text-white px-4 py-2 mt-4 w-full hover:bg-green-500">
                        Login
                    </button>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
