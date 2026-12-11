<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #faf7f0;
            color: #2b2623;
            font-family: 'Inter', sans-serif;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .card-surface {
            background-color: #ffffff;
            border: 1px solid #ede6da;
            box-shadow: 0 4px 16px rgba(43, 38, 35, 0.05);
        }
        .btn-maroon {
            background-color: #7c1d1d;
            color: #ffffff;
        }
        .btn-maroon:hover {
            background-color: #631515;
        }
        .btn-green {
            background-color: #14532d;
            color: #ffffff;
        }
        .btn-green:hover {
            background-color: #0f3f22;
        }
    </style>
</head>
<body class="min-h-screen">

<div class="max-w-5xl mx-auto p-6 md:p-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h1 class="font-serif-title text-3xl md:text-4xl font-bold text-[#7c1d1d]">Archived Users</h1>
            <p class="text-sm text-[#6e655f] mt-1">View and restore archived user accounts</p>
        </div>

        <a href="{{ route('users.index') }}"
           class="btn-maroon text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition self-start sm:self-auto">
            Back to User Directory
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-[#14532d] px-4 py-3 rounded-lg mb-4 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Archived Users Table Card -->
    <div class="card-surface rounded-xl overflow-hidden">
        <div class="h-1.5 bg-[#14532d] w-full"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ece5d8] text-sm font-semibold text-[#7c1d1d]">
                        <th class="py-4 px-5">ID</th>
                        <th class="py-4 px-5">Name</th>
                        <th class="py-4 px-5">Last Name</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1ece2] text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#fdfbf7] transition">
                            <td class="py-4 px-5 text-[#4a433e]">{{ $loop->remaining + 1 }}</td>
                            <td class="py-4 px-5 text-[#2b2623] font-medium">{{ $user->name }}</td>
                            <td class="py-4 px-5 text-[#2b2623]">{{ $user->last_name }}</td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                    {{ $user->status === 'Active'
                                        ? 'bg-green-100 text-[#14532d]'
                                        : 'bg-red-100 text-[#7c1d1d]' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <form action="{{ route('users.restore', $user->id) }}"
                                      method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="btn-green text-xs font-medium px-3.5 py-2 rounded-md transition">
                                        Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-[#7a716b]">
                                No archived users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>