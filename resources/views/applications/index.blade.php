<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Pelamar
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Job selector / links --}}
            @if(!empty($jobs) && $jobs->count())
                <div class="mb-4 flex flex-wrap gap-2">
                    @foreach($jobs as $jobItem)
                        <a href="{{ url('admin/jobs/'.$jobItem->id.'/applicants') }}"
                           class="px-3 py-1 rounded {{ (isset($jobId) && $jobId == $jobItem->id) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                            {{ \Str::limit($jobItem->title, 40) }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">CV</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Ubah Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $list = $applications ?? collect(); @endphp

                        @forelse ($list as $app)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $app->user->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $app->user->email ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if(!empty($app->cv))
                                        <a href="{{ asset('storage/'.$app->cv) }}" target="_blank" class="text-blue-600 underline">Lihat CV</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ ucfirst($app->status ?? 'pending') }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.applications.updateStatus', $app->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1">
                                            <option value="Pending"  {{ strtolower($app->status ?? '') === 'pending'  ? 'selected' : '' }}>Pending</option>
                                            <option value="Accepted" {{ strtolower($app->status ?? '') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                            <option value="Rejected" {{ strtolower($app->status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pelamar untuk lowongan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>