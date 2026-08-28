
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GreenEarth | Laravel Project</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.svg') }}">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-['Open_Sans',_sans-serif]">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-black text-white">

        <div class="flex justify-between items-center px-5 py-4 max-w-[1800px] mx-auto">

            <!-- Logo -->
            <a href="/" class="text-2xl font-bold">
                GreenEarth
            </a>


            <!-- Desktop Menu -->
            <ul class="hidden md:flex gap-8 items-center">

                <!-- Home -->
                <li>
                    <a href="/"
                        class="{{ request()->is('/') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('/') ? 'page' : 'false' }}">
                        Home
                    </a>
                </li>


                <!-- About -->
                <li>
                    <a href="/about"
                        class="{{ request()->is('about*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('about*') ? 'page' : 'false' }}">
                        About
                    </a>
                </li>


                <!-- Service -->
                <li>
                    <a href="/service"
                        class="{{ request()->is('service*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('service*') ? 'page' : 'false' }}">
                        Service
                    </a>
                </li>


                <!-- Project -->
                <li>
                    <a href="/project"
                        class="{{ request()->is('project*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('project*') ? 'page' : 'false' }}">
                        Project
                    </a>
                </li>


                <!-- Resources -->
                <li>
                    <a href="/resources"
                        class="{{ request()->is('resources*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('resources*') ? 'page' : 'false' }}">
                        Resources
                    </a>
                </li>


                <!-- Blog -->
                <li>
                    <a href="/blog"
                        class="{{ request()->is('blog*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('blog*') ? 'page' : 'false' }}">
                        Blog
                    </a>
                </li>


                <!-- Contact -->
                <li>
                    <a href="/contact"
                        class="{{ request()->is('contact*') ? 'bg-green-900 text-white py-2 px-5 rounded-xl' : 'hover:text-green-500' }} transition"
                        aria-current="{{ request()->is('contact*') ? 'page' : 'false' }}">
                        Contact
                    </a>
                </li>

            </ul>


            <!-- Desktop Donate Button -->
            <button class="hidden md:block bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md transition">
                Donate Now
            </button>


            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="md:hidden text-3xl">
                ☰
            </button>

        </div>


        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden bg-black border-t border-gray-800">

            <ul class="flex flex-col text-center">


                <!-- Home -->
                <li class="border-b border-gray-800">

                    <a href="/"
                        class="{{ request()->is('/') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('/') ? 'page' : 'false' }}">
                        Home
                    </a>

                </li>


                <!-- About -->
                <li class="border-b border-gray-800">

                    <a href="/about"
                        class="{{ request()->is('about*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('about*') ? 'page' : 'false' }}">
                        About
                    </a>

                </li>


                <!-- Service -->
                <li class="border-b border-gray-800">

                    <a href="/service"
                        class="{{ request()->is('service*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('service*') ? 'page' : 'false' }}">
                        Service
                    </a>

                </li>


                <!-- Project -->
                <li class="border-b border-gray-800">

                    <a href="/project"
                        class="{{ request()->is('project*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('project*') ? 'page' : 'false' }}">
                        Project
                    </a>

                </li>


                <!-- Resources -->
                <li class="border-b border-gray-800">

                    <a href="/resources"
                        class="{{ request()->is('resources*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('resources*') ? 'page' : 'false' }}">
                        Resources
                    </a>

                </li>


                <!-- Blog -->
                <li class="border-b border-gray-800">

                    <a href="/blog"
                        class="{{ request()->is('blog*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('blog*') ? 'page' : 'false' }}">
                        Blog
                    </a>

                </li>


                <!-- Contact -->
                <li class="border-b border-gray-800">

                    <a href="/contact"
                        class="{{ request()->is('contact*') ? 'bg-green-900 text-white rounded-xl' : 'hover:bg-gray-900' }} block py-4"
                        aria-current="{{ request()->is('contact*') ? 'page' : 'false' }}">
                        Contact
                    </a>

                </li>


                <!-- Donate -->
                <li class="py-5">

                    <button class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded-md transition">
                        Donate Now
                    </button>

                </li>

            </ul>

        </div>

    </nav>


    <!-- Mobile Menu JavaScript -->
    <script>

        const menuBtn = document.getElementById("menu-btn");

        const mobileMenu = document.getElementById("mobile-menu");

        const menuLinks = mobileMenu.querySelectorAll("a");


        // Open / Close mobile menu
        menuBtn.addEventListener("click", () => {

            mobileMenu.classList.toggle("hidden");

            if (mobileMenu.classList.contains("hidden")) {

                menuBtn.innerHTML = "☰";

            } else {

                menuBtn.innerHTML = "✕";

            }

        });


        // Close menu after clicking a link
        menuLinks.forEach(link => {

            link.addEventListener("click", () => {

                mobileMenu.classList.add("hidden");

                menuBtn.innerHTML = "☰";

            });

        });


        // Close mobile menu when screen becomes desktop size
        window.addEventListener("resize", () => {

            if (window.innerWidth >= 768) {

                mobileMenu.classList.add("hidden");

                menuBtn.innerHTML = "☰";

            }

        });

    </script>


    {{ $slot }}

</body>

</html>

