<section class="relative max-w-[2000px] flex flex-col mx-auto">
    <img src="{{ asset('images/' . $hero_image) }}" alt="" class="w-full h-screen object-cover">
    <div class="bg-black opacity-40 w-full h-full absolute top-0 left-0"></div>
    <div class="absolute bottom-0 left-0 h-full w-full text-white px-5">
        <div class="md:w-1/2 max-w-[1800px] mx-auto flex flex-col justify-center h-full">
            <p class="font-bold mb-5"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="green"
                    class="bi bi-leaf-fill inline" viewBox="0 0 16 16">
                    <path
                        d="M1.4 1.7c.217.289.65.84 1.725 1.274 1.093.44 2.885.774 5.834.528 2.02-.168 3.431.51 4.326 1.556C14.161 6.082 14.5 7.41 14.5 8.5q0 .344-.027.734C13.387 8.252 11.877 7.76 10.39 7.5c-2.016-.288-4.188-.445-5.59-2.045-.142-.162-.402-.102-.379.112.108.985 1.104 1.82 1.844 2.308 2.37 1.566 5.772-.118 7.6 3.071.505.8 1.374 2.7 1.75 4.292.07.298-.066.611-.354.715a.7.7 0 0 1-.161.042 1 1 0 0 1-1.08-.794c-.13-.97-.396-1.913-.868-2.77C12.173 13.386 10.565 14 8 14c-1.854 0-3.32-.544-4.45-1.435-1.124-.887-1.889-2.095-2.39-3.383-1-2.562-1-5.536-.65-7.28L.73.806z" />
                </svg> {{ $sub_header }}</p>

            <h1 class="text-3xl md:text-5xl font-bold mb-3">{{ $main_header }}</h1>
            <hr class="mb-3" />
            <p class="mb-5 font-bold">{{ $sub_text }}</p>

            <div class="">
                <button class="bg-green-600 hover:bg-green-700 px-5 py-2 rounded">
                    Our Mission <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-right-short inline" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8" />
                    </svg>
                </button>

                <button class="bg-white hover:bg-gray-200 px-5 py-2 rounded text-black">
                    Follow Us <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-right-short inline" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8" />
                    </svg>
                </button>

            </div>
        </div>


    </div>

</section>

{{ $slot }}