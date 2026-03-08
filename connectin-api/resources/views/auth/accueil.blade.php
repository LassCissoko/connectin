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
          <header class="block w-full ">    
            @if (Route::has('login'))
                <nav class=" items-center  gap-4 h-[90px] bg-white ">
                    @auth
                    
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal" >
                            Dashboard
                        </a>
                    @else
                    <div class="justify-between flex">
                    <div class="flex ml-[80px] -mt-4">
                        <img src="{{ asset('assets/users.svg') }}" alt="icone connectin" class="w-[70px] h-[60px] mt-[30px]">
                        <p class="pt-[45px] text-[30px]">Connect'in</p>
                    </div>
                        <div class="pt-[45px] mr-[80px] -mt-4">
                            
                            <a href="{{ route('login') }}" class="inline-flex  w-[180px] h-[45px] text-[19px] justify-center align-center  px-5 py-1.5 dark:text-[#000000] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                                Profil
                            </a>
                            
                            @if (Route::has('register'))
                            <a href="{{ route('register') }}" class=" w-[180px] h-[45px] text-[19px] align-center justify-center inline-flex px-5 py-1.5 dark:text-[#ffffff] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal bg-[#145CFB] hover:bg-[#0a43bd]">
                                Se déconnecter
                            </a>
                        </div>
                    </div>
                        @endif
                    @endauth
                </nav>
            @endif
            @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
            @endif
        </header>

        <div class="flex justify-center">

            <div class="w-2/5 h-[300px] mt-9 bg-[#FFFFFF] flex rounded-3xl items-center">
                
                <form class="flex flex-col mt-10 mr-[px] ml-[170px]">
                    <input type="text" id="post" name="post" class="w-[520px] h-[180px] text-start outline-none ring-0 border-transparent focus:outline-none focus:ring-0 focus:border-transparent  rounded-[13px] bg-[#F9FAFB]" placeholder="Discutez avec vos collègues...">
                    <button class="w-40 h-[36px] bg-[#145CFB] justify-center ml-[280px] flex text-white  border-[#145CFB] border-[2px] mt-6 rounded-[100px]  hover:bg-[#] hover:bg-[#0064E0]  hover:text-white" type="submit">Publier</button>
                </form>
                
            </div>
        </div>

        <div class="flex justify-center">

            <div class="w-2/5 h-[230hpx] mt-9 bg-[#FFFFFF] flex rounded-3xl items-center">
                
                </div>
            </div>
            
    </body>