
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barangay Tanod | Barangay Guindacpan</title>

    <!-- TAILWIND CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- TAILWIND CONFIG -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        green900: '#0B3D2E',
                        green800: '#0E4A37',
                        green700: '#14532D',
                        gold: '#B9972F',
                        gold2: '#C9A227',
                        cream: '#EAF2E9'
                    },
                    fontFamily: {
                        inter: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .tanod-card {
            transition: all 0.3s ease;
        }

        .tanod-card:hover {
            transform: translateY(-8px);
        }

        .nav-link {
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #B9972F;
        }
    </style>

</head>

<body class="bg-white text-gray-800">


<!-- ================================================= -->
<!-- NAVIGATION BAR -->
<!-- ================================================= -->

<header class="bg-white sticky top-0 z-50 shadow-sm border-b border-gray-100">

    <div class="max-w-7xl mx-auto px-5 sm:px-6">

        <div class="flex justify-between items-center h-20">

            <!-- LOGO AND BRAND -->
            <a href="index.php" class="flex items-center gap-3">

                <img
                    src="asset/logo.jpg"
                    alt="Barangay Guindacpan Logo"
                    class="w-12 h-12 object-contain"
                >

                <div>
                    <h1 class="text-sm sm:text-base font-extrabold text-green900">
                        BARANGAY GUINDACPAN
                    </h1>

                    <p class="text-[10px] sm:text-xs text-gray-500 tracking-wide">
                        Talibon, Bohol • Philippines
                    </p>
                </div>

            </a>


            <!-- DESKTOP NAVIGATION -->
            <nav class="hidden lg:flex items-center gap-8">

                <a href="index.php" class="nav-link text-sm font-semibold text-gray-600">
                    Home
                </a>

                <a href="services.php" class="nav-link text-sm font-semibold text-gray-600">
                    Services
                </a>

                <a href="officials.php" class="nav-link text-sm font-semibold text-gray-600">
                    Officials
                </a>

                <a href="tanods.php" class="text-sm font-bold text-gold border-b-2 border-gold pb-1">
                    Barangay Tanod
                </a>

                <a href="announcements.php" class="nav-link text-sm font-semibold text-gray-600">
                    Announcements
                </a>

            </nav>


            <!-- ACCOUNT BUTTON -->
            <div class="hidden lg:block">

                <a href="LogIn.php"
                   class="inline-flex items-center gap-2 bg-green900 text-white px-5 py-3 rounded-xl text-sm font-bold hover:bg-green800 transition shadow-md">

                    <span>👤</span>
                    Resident Login

                </a>

            </div>


            <!-- MOBILE MENU BUTTON -->
            <button
                id="menuBtn"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false"
                class="lg:hidden w-11 h-11 rounded-xl bg-cream text-green900 flex items-center justify-center text-2xl">

                ☰

            </button>

        </div>


        <!-- MOBILE NAVIGATION -->
        <div id="mobileMenu" class="hidden lg:hidden pb-5 border-t border-gray-100">

            <nav class="flex flex-col gap-1 pt-4">

                <a href="index.php" class="px-4 py-3 rounded-lg text-sm font-semibold hover:bg-cream">
                    Home
                </a>

                <a href="services.php" class="px-4 py-3 rounded-lg text-sm font-semibold hover:bg-cream">
                    Services
                </a>

                <a href="officials.php" class="px-4 py-3 rounded-lg text-sm font-semibold hover:bg-cream">
                    Officials
                </a>

                <a href="tanods.php" class="px-4 py-3 rounded-lg text-sm font-bold text-green900 bg-cream">
                    Barangay Tanod
                </a>

                <a href="announcements.php" class="px-4 py-3 rounded-lg text-sm font-semibold hover:bg-cream">
                    Announcements
                </a>

                <a href="LogIn.php" class="mt-2 bg-green900 text-white text-center px-4 py-3 rounded-xl text-sm font-bold">
                    👤 Resident Login
                </a>

            </nav>

        </div>

    </div>

</header>



<!-- ================================================= -->
<!-- PAGE HERO -->
<!-- ================================================= -->

<section class="relative bg-green900 overflow-hidden">

    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 25px 25px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 py-16 sm:py-20">

        <div class="max-w-3xl">

            <div class="flex items-center gap-2 text-cream text-xs font-bold tracking-widest uppercase">

                <a href="index.php" class="hover:text-gold">
                    Home
                </a>

                <span>/</span>

                <span class="text-gold">
                    Barangay Tanod
                </span>

            </div>

            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white mt-7 leading-tight">
                Protecting Our
                <span class="text-gold">Community.</span>
            </h2>

            <p class="text-green-100 text-sm sm:text-base leading-relaxed mt-6 max-w-2xl">
                Meet the Barangay Tanod personnel of Barangay Guindacpan.
                Dedicated individuals committed to maintaining peace,
                order, security, and public safety in our community.
            </p>

            <a href="#tanodTeam"
               class="inline-flex items-center gap-3 mt-8 bg-gold text-green900 px-7 py-4 rounded-xl font-bold text-sm hover:bg-yellow-400 transition">

                Meet Our Tanod Team

                <span>↓</span>

            </a>

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- BARANGAY TANOD SECTION -->
<!-- ================================================= -->

<section class="py-20 bg-gradient-to-b from-[#F4F8F3] to-white">

    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">


        <!-- SECTION HEADER -->

        <div class="text-center max-w-3xl mx-auto mb-14">

            <span class="inline-flex items-center gap-2 bg-cream text-green900 text-xs font-extrabold tracking-widest px-5 py-2.5 rounded-full">

                <span class="w-2 h-2 bg-gold rounded-full"></span>

                BARANGAY PUBLIC SAFETY

            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-green900 mt-6 tracking-tight">

                Barangay <span class="text-gold">Tanod</span>

            </h2>

            <p class="text-gray-500 text-sm sm:text-base leading-relaxed mt-5">

                Meet the dedicated Barangay Tanod personnel responsible
                for maintaining peace, order, and public safety in our community.

            </p>

            <div class="w-20 h-1 bg-gold rounded-full mx-auto mt-7"></div>

        </div>



        <!-- CHIEF TANOD FEATURED PROFILE -->

        <div class="relative max-w-5xl mx-auto mb-20">

            <div class="absolute -inset-2 bg-gradient-to-r from-green900 to-gold rounded-[2rem] opacity-10 blur-lg"></div>

            <div class="relative bg-white rounded-3xl overflow-hidden shadow-xl border border-gray-100">

                <div class="grid md:grid-cols-5">


                    <!-- CHIEF IMAGE -->

                    <div class="md:col-span-2 relative min-h-[300px]">

                        <img
                            src="asset/tanod-chief.jpg"
                            alt="Chief Barangay Tanod"
                            class="absolute inset-0 w-full h-full object-cover"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-green900/50 to-transparent md:bg-gradient-to-r"></div>

                        <div class="absolute bottom-5 left-5">

                            <span class="bg-white/95 text-green900 text-xs font-bold px-4 py-2 rounded-full shadow-lg">

                                ★ Chief Personnel

                            </span>

                        </div>

                    </div>



                    <!-- PROFILE DETAILS -->

                    <div class="md:col-span-3 p-7 sm:p-10 lg:p-12 flex flex-col justify-center">

                        <span class="inline-block w-fit bg-green900 text-white text-[10px] sm:text-xs font-extrabold tracking-wider px-4 py-2 rounded-full">

                            CHIEF BARANGAY TANOD

                        </span>

                        <h3 class="text-3xl sm:text-4xl font-extrabold text-green900 mt-5">

                            Juan Dela Cruz

                        </h3>

                        <p class="text-gold font-bold text-sm mt-2">

                            Chief Tanod / Team Leader

                        </p>


                        <div class="w-full h-px bg-gray-100 my-7"></div>


                        <!-- CONTACT INFORMATION -->

                        <div class="grid sm:grid-cols-2 gap-5">


                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-cream flex items-center justify-center">

                                    <span>☎</span>

                                </div>

                                <div>

                                    <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">
                                        Contact Number
                                    </p>

                                    <p class="text-sm font-semibold text-gray-700">
                                        +63 917 555 1234
                                    </p>

                                </div>

                            </div>



                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-cream flex items-center justify-center">

                                    <span>🛡️</span>

                                </div>

                                <div>

                                    <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">
                                        Department
                                    </p>

                                    <p class="text-sm font-semibold text-gray-700">
                                        Peace and Order Division
                                    </p>

                                </div>

                            </div>



                            <div class="flex items-center gap-3 sm:col-span-2">

                                <div class="w-11 h-11 rounded-xl bg-cream flex items-center justify-center">

                                    <span>📍</span>

                                </div>

                                <div>

                                    <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">
                                        Assigned Location
                                    </p>

                                    <p class="text-sm font-semibold text-gray-700">
                                        Barangay Guindacpan
                                    </p>

                                </div>

                            </div>


                        </div>


                        <p class="text-gray-500 text-sm leading-7 mt-7">

                            Leads the Barangay Tanod team in maintaining
                            peace and order, conducting community patrols,
                            responding to incidents, and ensuring public safety.

                        </p>


                        <div class="mt-7 flex items-center gap-2">

                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>

                            <span class="text-green-700 text-xs font-extrabold uppercase tracking-wider">

                                Active Personnel

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- TANOD PERSONNEL -->

        <div id="tanodTeam">


            <!-- HEADER -->

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-9">

                <div>

                    <span class="text-gold text-xs font-extrabold tracking-widest uppercase">

                        OUR SECURITY TEAM

                    </span>

                    <h3 class="text-2xl sm:text-3xl font-extrabold text-green900 mt-2">

                        Tanod Personnel

                    </h3>

                    <p class="text-gray-500 text-sm mt-2">

                        Barangay Tanod Members and Their Assigned Responsibilities

                    </p>

                </div>


                <a href="tanods.php"
                   class="inline-flex items-center justify-center gap-2 bg-green900 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-green800 hover:shadow-lg transition duration-300">

                    View All Tanods

                    <span>→</span>

                </a>

            </div>



            <!-- TANOD GRID -->

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">


                <!-- TANOD 1 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod1.jpg"
                            alt="Pedro Santos"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Pedro Santos
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            PATROL OFFICER
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Community Patrol and Public Safety
                        </p>

                    </div>

                </div>



                <!-- TANOD 2 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod2.jpg"
                            alt="Roberto Reyes"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Roberto Reyes
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            NIGHT PATROL
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Night Watch and Curfew Monitoring
                        </p>

                    </div>

                </div>



                <!-- TANOD 3 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod3.jpg"
                            alt="Miguel Ramos"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Miguel Ramos
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            TRAFFIC OFFICER
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Traffic Assistance and Road Safety
                        </p>

                    </div>

                </div>



                <!-- TANOD 4 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod4.jpg"
                            alt="Carlos Mendoza"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Carlos Mendoza
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            COMMUNITY WATCH
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Neighborhood Monitoring
                        </p>

                    </div>

                </div>



                <!-- TANOD 5 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod5.jpg"
                            alt="Antonio Garcia"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Antonio Garcia
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            EMERGENCY RESPONSE
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Incident Response and Assistance
                        </p>

                    </div>

                </div>



                <!-- TANOD 6 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod6.jpg"
                            alt="Manuel Cruz"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Manuel Cruz
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            PUBLIC SAFETY
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Community Security and Assistance
                        </p>

                    </div>

                </div>



                <!-- TANOD 7 -->

                <div class="tanod-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <div class="bg-cream pt-7 pb-5 flex justify-center">

                        <img
                            src="asset/tanod7.jpg"
                            alt="Jose Bautista"
                            class="w-28 h-28 rounded-full object-cover border-[5px] border-white shadow-md"
                        >

                    </div>

                    <div class="p-6 text-center">

                        <h4 class="font-extrabold text-green900 text-lg">
                            Jose Bautista
                        </h4>

                        <span class="inline-block bg-cream text-green900 text-[10px] font-extrabold tracking-wide px-4 py-2 rounded-full mt-3">
                            PATROL OFFICER
                        </span>

                        <p class="text-gray-500 text-xs leading-relaxed mt-4">
                            Daytime Patrol and Monitoring
                        </p>

                    </div>

                </div>


            </div>

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- CALL TO ACTION -->
<!-- ================================================= -->

<section class="bg-green900 py-16">

    <div class="max-w-5xl mx-auto px-6 text-center">

        <span class="text-gold text-xs font-extrabold tracking-widest uppercase">
            BARANGAY GUINDACPAN
        </span>

        <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-4">
            Together for a Safer Community
        </h2>

        <p class="text-green-100 text-sm sm:text-base max-w-2xl mx-auto mt-5 leading-relaxed">

            Our Barangay Tanod personnel are committed to protecting
            residents and helping maintain peace and order throughout
            Barangay Guindacpan.

        </p>

        <a href="index.php"
           class="inline-block mt-8 bg-gold text-green900 px-8 py-4 rounded-xl font-bold text-sm hover:bg-yellow-400 transition">

            Back to Homepage

        </a>

    </div>

</section>



<!-- ================================================= -->
<!-- FOOTER -->
<!-- ================================================= -->

<footer class="bg-[#082C22] text-white">

    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">


            <!-- BRAND -->

            <div>

                <div class="flex items-center gap-3">

                    <img
                        src="asset/logo.jpg"
                        alt="Barangay Logo"
                        class="w-14 h-14 object-contain bg-white rounded-full p-1"
                    >

                    <div>

                        <h3 class="font-extrabold text-base">
                            BARANGAY GUINDACPAN
                        </h3>

                        <p class="text-xs text-green-200">
                            Official Barangay Website
                        </p>

                    </div>

                </div>

                <p class="text-green-200 text-sm leading-relaxed mt-5 max-w-sm">

                    Serving our community with transparency,
                    responsibility, and commitment to public service.

                </p>

            </div>



            <!-- QUICK LINKS -->

            <div>

                <h4 class="text-gold font-extrabold text-sm uppercase tracking-wider mb-5">
                    Quick Links
                </h4>

                <ul class="space-y-3 text-sm text-green-100">

                    <li>
                        <a href="index.php" class="hover:text-gold transition">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="services.php" class="hover:text-gold transition">
                            Barangay Services
                        </a>
                    </li>

                    <li>
                        <a href="officials.php" class="hover:text-gold transition">
                            Barangay Officials
                        </a>
                    </li>

                    <li>
                        <a href="tanods.php" class="hover:text-gold transition">
                            Barangay Tanod
                        </a>
                    </li>

                </ul>

            </div>



            <!-- CONTACT -->

            <div>

                <h4 class="text-gold font-extrabold text-sm uppercase tracking-wider mb-5">
                    Contact Information
                </h4>

                <ul class="space-y-4 text-sm text-green-100">

                    <li class="flex gap-3">
                        <span>📍</span>
                        <span>Barangay Guindacpan, Talibon, Bohol, Philippines</span>
                    </li>

                    <li class="flex gap-3">
                        <span>☎</span>
                        <span>Barangay Office</span>
                    </li>

                    <li class="flex gap-3">
                        <span>✉</span>
                        <span>Official Barangay Office</span>
                    </li>

                </ul>

            </div>


        </div>


        <div class="border-t border-white/10 mt-10 pt-7 flex flex-col sm:flex-row justify-between items-center gap-4">

            <p class="text-xs text-green-200 text-center">
                © 2026 Barangay Guindacpan. All Rights Reserved.
            </p>

            <p class="text-xs text-green-200">
                Talibon, Bohol • Philippines
            </p>

        </div>

    </div>

</footer>



<!-- ================================================= -->
<!-- MOBILE MENU JAVASCRIPT -->
<!-- ================================================= -->

<script>

    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    menuBtn.addEventListener('click', function () {

        mobileMenu.classList.toggle('hidden');

        const isOpen = !mobileMenu.classList.contains('hidden');

        menuBtn.innerHTML = isOpen ? '✕' : '☰';

        menuBtn.setAttribute('aria-expanded', isOpen);

        menuBtn.setAttribute(
            'aria-label',
            isOpen ? 'Close navigation menu' : 'Open navigation menu'
        );

    });


    // CLOSE MENU WHEN LINK IS CLICKED

    document.querySelectorAll('#mobileMenu a').forEach(function(link) {

        link.addEventListener('click', function() {

            mobileMenu.classList.add('hidden');

            menuBtn.innerHTML = '☰';

            menuBtn.setAttribute('aria-expanded', 'false');

        });

    });

</script>


</body>
</html>
