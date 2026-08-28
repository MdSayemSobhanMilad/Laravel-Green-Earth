
<x-navbar>

    <x-hero_section>

        <x-slot:hero_image>
            service-view.jpeg
        </x-slot:hero_image>

        <x-slot:sub_header>
            We provide environmental services
        </x-slot:sub_header>

        <x-slot:main_header>
            Know More About us
        </x-slot:main_header>

        <x-slot:sub_text>
            We protect the environment and build a sustainable future.
        </x-slot:sub_text>


        <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8 flex flex-col mx-auto">

            <!-- Form Heading -->
            <div class="mb-8">

                @if (isset($service))

                    <h1 class="text-3xl font-bold text-gray-800">
                        Edit Employee Information
                    </h1>

                    <p class="mt-2 text-gray-500">
                        Update the employee information below.
                    </p>

                @else

                    <h1 class="text-3xl font-bold text-gray-800">
                        Employee Information
                    </h1>

                    <p class="mt-2 text-gray-500">
                        Please provide Employee information.
                    </p>

                @endif

            </div>


            <!-- Form -->

            @if (isset($service))

                <!-- UPDATE FORM -->

                <form action="/service/{{ $service->id }}" method="POST" class="space-y-6">

                    @csrf
                    @method('PUT')

            @else

                <!-- CREATE FORM -->

                <form action="/service" method="POST" class="space-y-6">

                    @csrf

            @endif


                <!-- Full Name -->

                <div>

                    <label for="name"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Full Name

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $service->name ?? '') }}"
                        placeholder="Enter your full name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>

                </div>


                <!-- Email -->

                <div>

                    <label for="email"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Email Address

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $service->email ?? '') }}"
                        placeholder="example@email.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>

                </div>


                <!-- Phone -->

                <div>

                    <label for="phone"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Phone Number

                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $service->phone ?? '') }}"
                        placeholder="Enter your phone number"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>

                </div>


                <!-- Date of Birth -->

                <div>

                    <label for="dob"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Date of Birth

                    </label>

                    <input
                        type="date"
                        id="dob"
                        name="dob"
                        value="{{ old('dob', $service->dob ?? '') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>

                </div>


                <!-- Gender -->

                <div>

                    <label for="gender"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Gender

                    </label>

                    <select
                        id="gender"
                        name="gender"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>

                        <option value="">
                            Select your gender
                        </option>

                        <option
                            value="male"
                            {{ old('gender', $service->gender ?? '') == 'male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option
                            value="female"
                            {{ old('gender', $service->gender ?? '') == 'female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option
                            value="other"
                            {{ old('gender', $service->gender ?? '') == 'other' ? 'selected' : '' }}>
                            Other
                        </option>

                    </select>

                </div>


                <!-- Address -->

                <div>

                    <label for="address"
                        class="block mb-2 text-sm font-medium text-gray-700">

                        Address

                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        placeholder="Enter your address"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        required>{{ old('address', $service->address ?? '') }}</textarea>

                </div>


                <!-- Submit / Update Button -->

                @if (isset($service))

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">

                        Update Information

                    </button>

                @else

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">

                        Submit Information

                    </button>

                @endif


            </form>


            <!-- Success Message -->

            @if (session('success'))

                <div class="mt-6 p-4 bg-green-100 text-green-700 rounded-lg">

                    {{ session('success') }}

                </div>

            @endif


            <!-- Submitted Information -->

            @if (count($services) > 0)

                <div class="mt-10">

                    <h2 class="text-2xl font-bold mb-6">
                        Submitted Information
                    </h2>


                    @foreach ($services as $serviceItem)

                        <div class="mb-4 p-6 border rounded-lg shadow-sm">

                            <p>
                                <strong>Name:</strong>
                                {{ $serviceItem->name }}
                            </p>

                            <p>
                                <strong>Email:</strong>
                                {{ $serviceItem->email }}
                            </p>

                            <p>
                                <strong>Phone:</strong>
                                {{ $serviceItem->phone }}
                            </p>

                            <p>
                                <strong>Date of Birth:</strong>
                                {{ $serviceItem->dob }}
                            </p>

                            <p>
                                <strong>Gender:</strong>
                                {{ $serviceItem->gender }}
                            </p>

                            <p>
                                <strong>Address:</strong>
                                {{ $serviceItem->address }}
                            </p>


                            <!-- Edit Button -->

                            <a
                                href="/service/{{ $serviceItem->id }}/edit"
                                class="inline-block bg-green-800 font-bold py-3 px-5 rounded-xl text-white mt-5 hover:bg-green-900">

                                Edit

                            </a>

                        </div>

                    @endforeach

                </div>

            @endif


        </div>


    </x-hero_section>


    <x-footer>
    </x-footer>

</x-navbar>

