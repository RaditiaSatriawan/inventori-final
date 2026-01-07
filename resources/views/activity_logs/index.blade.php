@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
<table class="w-full text-sm">
    <thead>
        <tr class="bg-gray-100">
            <th class="p-3">User</th>
            <th class="p-3">Aksi</th>
            <th class="p-3">Deskripsi</th>
            <th class="p-3">Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr class="border-b">
            <td class="p-3">{{ $log->user->name }}</td>
            <td class="p-3">{{ $log->action }}</td>
            <td class="p-3">{{ $log->description }}</td>
            <td class="p-3">{{ $log->created_at->diffForHumans() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection
