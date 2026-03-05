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
    <body class="bg-[#F0F6FF]  min-h-screen w-full h-full">

    <div class="flex w-full flex-grow">
        

        <div class="w-3/5 h-full">
            <a href="{{ route('welcome') }}">
            <div class="flex ml-[80px]">

                    <img src="{{ asset('assets/users.svg') }}"  alt="icone connectin" class="w-[70px] h-[60px] mt-[30px]">
                    <p class="pt-[45px] text-[30px]" >Connect'in</p>
                </div>
            </a>

            <h4 class="text-[50px] w-[700px] mt-[280px] ml-[180px] justify-center font-bold text-blue-900">Connectez vous et rejoignez vos collègues.</h4>
        </div>  

        <div class="w-[1px] bg-black self-stretch"></div>


        <div class="w-[730px] h-full">


        <div>

            <form class="flex flex-col mt-[280px] mr-[px] align-middle justify-center ml-[170px]">
                <label for="email" class="mb-[20px] font-medium">Se connecter à Connect'in</label>
                <input type="text" id="email" name="email" class="w-[430px] h-[50px] rounded-[13px] mb-[20px]" placeholder="Entrez votre email">
                <input type="text"  id="password " class="w-[430px] rounded-[13px] h-[50px]" name="password" placeholder="Entrez votre mot de passe">
                <button class="w-[430px] h-[36px] bg-[#145CFB] justify-center text-white mt-[30px] rounded-[10px]   border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A]" type="submit">Se connecter</button>
                <a href="{{ route('register') }}" class="w-[430px] h-[36px] flex align-middle bg-[#F0F6FF] justify-center  text-[#145CFB] border-[#145CFB] border-[2px] mt-[100px] rounded-[10px]  hover:bg-[#145CFB] hover:text-white" type="submit">Créer un compte </a>
            </form>
        </div>    
            
        </div>
        
    </div>
    <footer class="w-full mt-[170px]">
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