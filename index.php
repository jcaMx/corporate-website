<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <nav class="fixed top-0 left-0 w-full  shadow z-50 text-[#FF9500] border-[#FF9500] bg-white">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">
        <!-- Logo -->
            <div class = "w-10 h-2 place-items-center " >
                <img src="images/logo.png" alt="">
            </div>
            <!-- Desktop Menu -->
            <ul class="hidden md:flex space-x-6  text-[#FF6200]">
                <li><a href="#" class="block hover:text-gray-400 transition">Home</a></li>
                <li><a href="#about" class="block hover:text-gray-400 transition">About</a></li>
                <li><a href="#services" class="block hover:text-gray-400 transition">Services</a></li>
                <li><a href="#careers" class="block hover:text-gray-400 transition">Careers</a></li>
                <li><a href="#contact" class="block hover:text-gray-400 transition">Contact Us</a></li>
            </ul>

        <!-- Contact Button -->
        <button class="bg-[#FF9500] text-black px-6 py-3 rounded-md hover:bg-yellow-400 transition">Get a Quote</button>

        <!-- Mobile Menu Button -->
        <button id="menuBtn" class="text-2xl md:hidden" aria-label="Toggle Menu">&#9776;</button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-[#1A1A1A] px-6 pb-4 transition-all duration-300">
        <ul class="space-y-2">
            <li><a href="#" class="block hover:text-gray-400 transition">Home</a></li>
            <li><a href="#" class="block hover:text-gray-400 transition">About</a></li>
            <li><a href="#" class="block hover:text-gray-400 transition">Services</a></li>
            <li><a href="#" class="block hover:text-gray-400 transition">Careers</a></li>
            <li><a href="#" class="block hover:text-gray-400 transition">Contact Us</a></li>
        </ul>
      <div>
            <button>
            <a href="" 
             target="_blank" 
             class="block border border-gray-300 px-4 py-2 transition">
             Apply now
            </a>
            </button>
      </div>
 
    </div>
    </nav>
</head>


<body class= " ml-20 mr-20">
    <section class="pt-24 max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center gap-10 mb-30">
        
        <div class="flex-1">
            <h1 class= "text-[#FF9500] text-5xl font-bold m-5">Your Trusted Partner in Financial Solutions</h1>
            <p class="mb-6">
            At JL Lending Corp, we understand that access to quick and reliable financing can make all the difference in achieving your personal and business goals. Whether you're planning a major purchase, expanding your business, or simply need extra cash flow, we're here to provide flexible loan options tailored just for you.
            </p>
            <button class="bg-[#FF9500] text-black px-6 py-3 rounded-md hover:bg-yellow-400 transition">Apply Now</button>
        </div>
        <div class="flex-1">
            <img src="images/hero1.png" alt="Financial Solutions" />
        </div>
    </section>
    <section class="mb-20">
        <div class= "mb-10">
            <h1 class="text-[#FF9500] text-5xl font-bold m-5">About</h1>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <img src="images/about.png" alt="about" class="md:w-1/3 w-48 mx-auto">  
                <p class= "w-2rem text-left">At Jamo Lending Corp, we are dedicated to providing accessible and reliable financial solutions that empower individuals and businesses to achieve their goals. With a focus on transparency, personalized service, and flexible lending options, we strive to be a trusted partner in your financial journey. Our mission is to make borrowing simple, efficient, and stress-free, backed by a team that cares about your success. Whether you need funding for personal projects or business growth, Jamo Lending Corp is here to support you every step of the way.</p>
                
            </div>

        </div>
        <div>
            <h1 class="text-[#FF9500] text-5xl font-bold m-5">Our History</h1>
            <p>JL Lending Corp was founded with a vision to revolutionize the lending industry by putting customers first. Starting as a small local lender, we quickly grew by prioritizing trust, integrity, and innovation in all that we do. Over the years, we have expanded our services and introduced cutting-edge technology to streamline loan approvals and enhance the borrowing experience. Today, Jamo Lending Corp serves thousands of satisfied clients nationwide, continually adapting to meet the evolving financial needs of the communities we serve. Our journey reflects a deep commitment to helping people unlock financial opportunities and build a brighter future.</p>
            <img src="images/history.png" alt="history">
        </div>
    </section>
    <section class="p-6">
  <h1 class="text-[#FF9500] text-5xl font-bold mb-8">Our Services</h1>

  <div class="flex flex-wrap gap-6 justify-center">

    <div class="bg-[#FFAF55] w-72 p-6 rounded-xl shadow-md text-center">
      <img src="" alt="Personal Loan" class="w-full h-32 bg-white rounded mb-4 object-cover" />
      <h2 class="text-xl font-bold mb-2">Personal Loan</h2>
      <p class="text-gray-800 text-sm">
        Get personal loans with low rates and flexible terms. Your dreams are just a step away with our support!
      </p>
    </div>

    <div class="bg-[#FFAF55] w-72 p-6 rounded-xl shadow-md text-center">
      <img src="" alt="Home Loans" class="w-full h-32 bg-white rounded mb-4 object-cover" />
      <h2 class="text-xl font-bold mb-2">Home Loans</h2>
      <p class="text-gray-800 text-sm">
        Unlock your dream home with our affordable home loans and easy application process!
      </p>
    </div>

    <div class="bg-[#FFAF55] w-72 p-6 rounded-xl shadow-md text-center">
      <img src="" alt="Business Loans" class="w-full h-32 bg-white rounded mb-4 object-cover" />
      <h2 class="text-xl font-bold mb-2">Business Loans</h2>
      <p class="text-gray-800 text-sm">
        Fuel your business growth with our low-rate business loans tailored just for you.
      </p>
    </div>

  </div>
</section>


</body>
</html>