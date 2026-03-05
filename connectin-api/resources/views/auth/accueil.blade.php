<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        @endif
    </head>
    <body class="h-full w-full bg-[#F0F6FF]">
          <header class="block w-full bg-white ">    
            @if (Route::has('login'))
                <nav class=" items-center  gap-4 h-[90px] bg-red">
                    @auth
                    
                        
                    @else
                    <div class="justify-between flex">
                    <div class="flex ml-[80px]">
                        <img src="{{ asset('assets/users.svg') }}" alt="icone connectin" class="w-[70px] h-[60px] mt-[30px]">
                        <p class="pt-[45px] text-[30px]">Connect'in</p>
                    </div>
                            
                            
                        </div>
                    </div>
                       
                    @endauth
                </nav>
            @endif
            @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
            @endif
        </header>

        <div class="w-2/6 h-1/9 bg-red-800 mt-[300px] flex justify-center">
            
            <form class="flex flex-col mt-[280px] mr-[px] align-middle justify-center ml-[170px]">
            <input type="text" id="post" name="post" class="w-[430px] h-[50px] rounded-[13px] mb-[20px]" placeholder="Discutez avec vos collègues...">
            <a class="w-[430px] h-[36px] bg-[#F0F6FF] justify-center flex text-[#145CFB] border-[#145CFB] border-[2px] mt-[100px] rounded-[10px]  hover:bg-[#145CFB] hover:text-white" type="submit">Se connecter</a>
            </form>

        </div>

    </body>