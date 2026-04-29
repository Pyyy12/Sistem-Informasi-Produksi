<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Tags System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-5 md:p-10">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Production Tags List</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-3 border">Item Code</th>
                        <th class="p-3 border">Item Name</th>
                        <th class="p-3 border">Batch</th>
                        <th class="p-3 border">Qty</th>
                        <th class="p-3 border text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $tag->item_code }}</td>
                        <td class="p-3">{{ $tag->item_name }}</td>
                        <td class="p-3">{{ $tag->batch_number }}</td>
                        <td class="p-3">{{ $tag->quantity }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('production.print', $tag->id) }}" target="_blank" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition">
                               Print View
                            </a>
                            <a href="{{ route('production.download', $tag->id) }}" 
                               class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm ml-2 transition">
                               Download PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-5 text-center text-gray-500">No production data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>