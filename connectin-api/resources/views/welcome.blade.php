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
    <body class="bg-[#F0F6FF]  text-[#1b1b18] flex flex-col  min-h-screen ">
        <header class="block w-full ">    
            @if (Route::has('login'))
                <nav class=" items-center  gap-4 h-[90px] bg-red">
                    @auth
                    
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal" >
                            Dashboard
                        </a>
                    @else
                    <div class="justify-between flex">
                    <div class="flex ml-[80px]">
                        <img src="{{ asset('assets/users.svg') }}" alt="icone connectin" class="w-[70px] h-[60px] mt-[30px]">
                        <p class="pt-[45px] text-[30px]">Connect'in</p>
                    </div>
                        <div class="pt-[45px] mr-[80px]">
                            
                            <a href="{{ route('login') }}" class="inline-flex  w-[135px]  align-center  px-5 py-1.5 dark:text-[#000000] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                                Se connecter
                            </a>
                            
                            @if (Route::has('register'))
                            <a href="{{ route('register') }}" class=" w-[135px] align-center justify-center inline-flex px-5 py-1.5 dark:text-[#ffffff] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal bg-[#145CFB] hover:bg-[#0a43bd]">
                                S'inscrire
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
        
        <article class="flex flex-row justify-between flex-grow">
            <section class="w-[927px]  pt-[30px]     justify-center flex-col items-center align-middle items-center mt-[100px]">
                <h3 class="text-[65px] text-center justify-center align-middle font-bold flex">Connectez vous avec vos collègues</h3> 
                <a href="{{ route('register') }}" class=" ml-[264px] mt-[30px] w-[400px] mx-auto h-[50px] text-[25px] align-center justify-center inline-flex px-5 py-1.5 dark:text-[#ffffff] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal bg-[#145CFB] hover:bg-[#0a43bd]">
                                Nous rejoindre
                            </a>
            </section>
            <section class="w-[927px] flex flex-row justify-center mt-[100px]" >
                <section class="w-[700px] h-[350px] flex flex-col justify-center   border-solid-black border-2 rounded-[10px]">

                    <section class="flex-row flex justify-center">
                    <img src="{{ asset('assets/users.svg') }}" alt="icone connectin" class="w-[85px] h-[75px] ">
                    <p class="text-[60px]">Connect'in</p>
                </section>
                <section class="justify-center flex">

                    <p class="text-[40px]">Travaillez mieux, ensemble.</p>
                </section>
                </section>
            </section>
        </article>
        <footer class="w-full">
            <div class="flex justify-center">

                <div class="w-[1500px] h-[1px] bg-black mb-[60px]"></div>
            </div>
            <section class="flex flex-row">

                <img src="{{ asset('assets/copyright.svg') }}" alt="icone connectin" class="w-[20px] mb-[50px] ml-[180px]">
                <p class="ml-[10px]">2026 Connect'in. Tous droits réservés</p>
            </section>
        </footer>
    </body>
</html> 
