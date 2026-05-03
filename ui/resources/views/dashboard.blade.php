<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative whitespace-pre-line">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('dashboard.bulk-update') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">1. Списък с домейни</h3>
                            
                            <div class="max-h-96 overflow-y-auto border rounded p-2">
                                <table class="min-w-full text-left text-sm">
                                    <thead class="border-b font-medium">
                                        <tr>
                                            <th scope="col" class="px-2 py-2">Избери</th>
                                            <th scope="col" class="px-2 py-2">Домейн</th>
                                            <th scope="col" class="px-2 py-2">Мрежа</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($allDomains as $domain)
                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="px-2 py-2">
                                                    <input type="checkbox" name="domains[]" value="{{ $domain['id'] }}_{{ $domain['network'] }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                                </td>
                                                <td class="px-2 py-2">{{ $domain['domain'] }}</td>
                                                <td class="px-2 py-2">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $domain['network'] == 1 ? 'blue' : 'green' }}-100 text-{{ $domain['network'] == 1 ? 'blue' : 'green' }}-800">
                                                        Network {{ $domain['network'] }}
                                                    </span>
                                                </td>
                                            </tr>   
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-2 py-2 text-center text-gray-500">Няма намерени домейни.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @error('domains')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-fit">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">2. Създаване на съдържание към домейни</h3>
                            
                            <div class="mb-4">
                                <label for="content_text" class="block text-sm font-medium text-gray-700">Съдържание за избраните домейни</label>
                                <textarea id="content_text" name="content_text" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Въведете съдържание тук..." required></textarea>
                                @error('content_text')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-400 border border-transparent rounded-md font-semibold text-xs text-black uppercase tracking-widest hover:bg-green-300 focus:bg-green-400 active:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Създай съдържание
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">3. Домейни с добавено съдържание</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @php
                                    $domainsWithContent = array_filter($allDomains, function($domain) {
                                        return isset($domain['contents']) && count($domain['contents']) > 0;
                                    });
                                @endphp

                                @forelse ($domainsWithContent as $domain)
                                    <div class="border rounded-lg p-4 bg-gray-50 shadow-sm relative overflow-hidden">
                                        <div class="absolute top-0 left-0 w-full h-1 bg-{{ $domain['network'] == 1 ? 'blue' : 'green' }}-500"></div>
                                        
                                        <div class="flex justify-between items-center mb-3 mt-1">
                                            <h4 class="font-bold text-gray-800">{{ $domain['domain'] }}</h4>
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $domain['network'] == 1 ? 'blue' : 'green' }}-100 text-{{ $domain['network'] == 1 ? 'blue' : 'green' }}-800">
                                                Network {{ $domain['network'] }}
                                            </span>
                                        </div>
                                        
                                        <div class="text-sm text-gray-600 space-y-2">
                                            @foreach ($domain['contents'] as $content)
                                                <div class="bg-white p-3 border rounded shadow-sm">
                                                    <p class="italic">"{{ $content['content_text'] }}"</p>
                                                    <p class="text-xs text-gray-400 mt-2 text-right">Добавено на: {{ \Carbon\Carbon::parse($content['created_at'])->format('d.m.Y H:i') }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full bg-gray-50 border border-dashed border-gray-300 rounded-lg p-6 text-center text-gray-500">
                                        Все още няма домейни със създадено съдържание.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
            
        </div>
    </div>
</x-app-layout>