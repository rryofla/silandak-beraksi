<div>
    <table class="w-full text-sm text-left text-gray-500 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Tanggal</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Action</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Parameter</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Sebelum</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Sesudah</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                    Status</th>

            </tr>
        </thead>
        <tbody>
            @foreach($history as $change)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['created_at'] }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['action'] }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['field'] }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['old_value'] }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['new_value'] }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $change['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
</div>