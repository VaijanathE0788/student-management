<x-app-layout>

    <div class="bg-gray-100 min-h-screen py-8">

        <div class="max-w-7xl mx-auto px-6">
            <br/>

            <!-- HEADER -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Dashboard
                    </h1>
                    <p class="text-gray-500">
                        Student Management Overview
                    </p>
                </div>

                <a href="{{ route('students.create') }}"
                   class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                    + Add Student
                </a>
            </div>

            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
                    <p class="text-gray-500">Total Students</p>
                    <h2 class="text-3xl font-bold text-blue-600">
                        {{ \App\Models\Student::count() }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-500">
                    <p class="text-gray-500">My Students</p>
                    <h2 class="text-3xl font-bold text-green-600">
                        {{ \App\Models\Student::where('user_id', auth()->id())->count() }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-xl shadow border-l-4 border-purple-500">
                    <p class="text-gray-500">System Status</p>
                    <h2 class="text-2xl font-bold text-purple-600">
                        Active
                    </h2>
                </div>

            </div>

            <!-- RECENT TABLE -->
            <div class="mt-8 bg-white rounded-xl shadow">

                <div class="p-5 border-b">
                    <h2 class="text-lg font-semibold text-gray-700">
                        Recent Students
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead class="bg-gray-50 text-left">
                            <tr>
                                <th class="p-4">Name</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Course</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach(\App\Models\Student::where('user_id', auth()->id())->latest()->take(5)->get() as $student)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="p-4">{{ $student->name }}</td>
                                    <td class="p-4">{{ $student->email }}</td>
                                    <td class="p-4">{{ $student->course }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>