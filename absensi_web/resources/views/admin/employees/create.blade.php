<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Pegawai Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium mb-2">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium mb-2">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="mb-4">
                            <label for="division" class="block text-sm font-medium mb-2">Divisi</label>
                            <select name="division" id="division" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Divisi</option>
                                <option value="IT" {{ old('division') == 'IT' ? 'selected' : '' }}>IT</option>
                                <option value="Marketing" {{ old('division') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="HRD" {{ old('division') == 'HRD' ? 'selected' : '' }}>HRD</option>
                                <option value="Finance" {{ old('division') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                <option value="Operations" {{ old('division') == 'Operations' ? 'selected' : '' }}>Operations</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="photo" class="block text-sm font-medium mb-2">Foto Wajah (untuk Face Recognition)</label>
                            <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/jpg" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white">
                            <p class="text-xs text-gray-500 mt-1">Pastikan wajah terlihat jelas, pencahayaan cukup, dan hanya 1 orang dalam foto</p>
                        </div>

                        <div class="mb-4 border-t border-gray-300 dark:border-gray-600 pt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="create_account" id="create_account" value="1" {{ old('create_account') ? 'checked' : '' }}
                                    class="rounded border-gray-300 dark:border-gray-600">
                                <span class="ml-2 text-sm">Buat akun login untuk pegawai ini</span>
                            </label>
                        </div>

                        <div id="password-field" class="mb-4 hidden">
                            <label for="password" class="block text-sm font-medium mb-2">Password Akun</label>
                            <input type="password" name="password" id="password" minlength="8"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white">
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Simpan Pegawai
                            </button>
                            <a href="{{ route('admin.employees.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('create_account').addEventListener('change', function() {
            const passwordField = document.getElementById('password-field');
            const passwordInput = document.getElementById('password');
            if (this.checked) {
                passwordField.classList.remove('hidden');
                passwordInput.required = true;
            } else {
                passwordField.classList.add('hidden');
                passwordInput.required = false;
            }
        });

        // Check on page load
        if (document.getElementById('create_account').checked) {
            document.getElementById('password-field').classList.remove('hidden');
            document.getElementById('password').required = true;
        }
    </script>
</x-app-layout>
