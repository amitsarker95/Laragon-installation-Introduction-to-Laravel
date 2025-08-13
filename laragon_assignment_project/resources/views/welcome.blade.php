<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

        <title>Laravel</title>
    </head>
    <body class="font-sans bg-gray-100">

    <div class="h-[75vh] bg-cover bg-center bg-[url('{{ asset('images/image.jpg') }}')]">

    <!-- Navbar -->
    <div class="relative z-10 flex justify-between items-center p-6 text-white">
      <div class="text-2xl font-bold">A<strong class="text-[#E8786C]">ssi</strong>gnment</div>
      <ul class="flex space-x-6 uppercase text-sm font-medium">
        <li class="text-pink-400 border-b-2 border-pink-400 pb-1">Home</li>
        <li><a href="#">Pages</a></li>
        <li><a href="#">Portfolios</a></li>
        <li><a href="#">Headers</a></li>
        <li><a href="#">Elements</a></li>
        <li><a href="#">Blog</a></li>
      </ul>
      <div class="space-x-4 text-white">
        <a href="#"><i class="fas fa-search"></i></a>
        <a href="#"><i class="fas fa-shopping-cart"></i></a>
        <a href="#"><i class="fa-solid fa-bars"></i></a>
      </div>
    </div>

    <!--Hero Section-->

    <div class="main-cointainer m-[3%] flex justify-between">
        <div class="button-left text-white mt-[7%]">
            <i class="fa-solid fa-arrow-left p-[15px] border rounded-full pointer hover:bg-[#E8786C]"></i>
        </div>
        <div class="middile">
            <div class="text-content text-center text-white">
                <h1 class="text-5xl font-bold">Create Amazing Websites</h1>
                <h1 class="text-5xl font-bold">With Amazing Graphics</h1>
                <p class="mt-4">Proin laoreet scelerisque sagittis. Aliquam molestie faucibus semper.</p>
                <p>Mauris pretium, urna quis venenatis condimentum.</p>
            </div>
            <div class="buttons text-content text-center mt-8 space-x-4">
                <button class="bg-[#E8786C] text-white px-6 py-3 rounded-full font-bold cursor-pointer">EXPLORE MORE</button>
                <button class="border text-white px-6 py-3 rounded-full font-bold cursor-pointer">BUY NOW</button>
            </div>
            
        </div> 

        <div class="button-right text-white mt-[7%]">
            <i class="fa-solid fa-arrow-right p-[15px] border rounded-full pointer hover:bg-[#E8786C]"></i>
        </div>
    </div>

    <!--Design Section-->

    <div class="Design flex justify-between pt-[5%] mt-[2.5%] px-[8%] py-[2%]">

            <div class="main-container-one  flex p-[20px] space-x-3 bg-[#eff2f4]">
            <div class="icon text-[#E8786C]">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
            <div class="text-content">
                <h1 class="font-semibold mb-1">Responsive Design</h1>
                <p>Lorem ipsum dolor sit amet, ipsum dolor<br>consectetur adipisicing elit one</p>
            </div>
        </div>

        <div class="main-container-two flex p-[20px] space-x-3 bg-[#eff2f4]">
            <div class="icon text-[#E8786C]">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div class="text-content">
                <h1 class="font-semibold mb-1">Visual Builder</h1>
                <p>Lorem ipsum dolor sit amet, ipsum dolor<br>consectetur adipisicing elit two.</p>
            </div>
        </div>

        <div class="main-container-three flex p-[20px] space-x-3 bg-[#eff2f4]">
            <div class="icon text-[#E8786C]">
                <i class="fa-solid fa-gears"></i>
            </div>
            <div class="text-content">
                <h1 class="font-semibold mb-1">Strong Admin Pannel</h1>
                <p>Lorem ipsum dolor sit amet, ipsum dolor.<br>consectetur adipisicing elit three.</p>
            </div>
        </div>

    </div>

        
    </body>
</html>
