@extends('layouts.app')

@section('title', 'Loan Reports - Admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Loan Reports</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.loans.index') }}?status=active" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 {{ request('status') == 'active' ? 'bg-blue-700' : '' }}">
                Active Loans
            </a>
            <a href="{{ route('admin.loans.index') }}?status=returned" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 {{ request('status') == 'returned' ? 'bg-green-700' : '' }}">
                Returned Loans
            </a>
            <a href="{{ route('admin.loans.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 {{ !request('status') ? 'bg-gray-700' : '' }}">
                All Loans
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">User Email</label>
                <input type="text" name="user" value="{{ request('user') }}" placeholder="Search by user email"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Book Title</label>
                <input type="text" name="book" value="{{ request('book') }}" placeholder="Search by book title"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Filter
                </button>
                <a href="{{ route('admin.loans.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Loans Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($loans as $loan)
                <tr class="{{ $loan->isOverdue() && !$loan->return_date ? 'bg-red-50' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ $loan->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $loan->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ $loan->book->title }}</div>
                        <div class="text-sm text-gray-500">by {{ $loan->book->author }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $loan->borrow_date->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium {{ $loan->isOverdue() && !$loan->return_date ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $loan->due_date->format('M d, Y') }}
                        </span>
                        @if($loan->isOverdue() && !$loan->return_date)
                            <br><span class="text-xs text-red-500">{{ $loan->getDaysOverdue() }} days overdue</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $loan->return_date ? $loan->return_date->format('M d, Y') : '-' }}
                        @if($loan->return_date)
                            <br><span class="text-xs text-green-600">{{ $loan->getDaysBorrowed() }} days borrowed</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($loan->return_date)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Returned
                            </span>
                        @elseif($loan->isOverdue())
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Overdue
                            </span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                Active
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if(!$loan->return_date)
                            <form method="POST" action="{{ route('loans.return', $loan) }}" class="inline" onsubmit="return confirm('Mark this book as returned?')">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900">Mark Returned</button>
                            </form>
                        @else
                            <span class="text-gray-500">Completed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $loans->appends(request()->query())->links() }}
    </div>

    <!-- Summary Stats -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Loan::count() }}</div>
            <div class="text-gray-600">Total Loans</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Loan::active()->count() }}</div>
            <div class="text-gray-600">Active Loans</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-2xl font-bold text-green-600">{{ \App\Models\Loan::whereNotNull('return_date')->count() }}</div>
            <div class="text-gray-600">Completed Loans</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-2xl font-bold text-red-600">{{ \App\Models\Loan::overdue()->count() }}</div>
            <div class="text-gray-600">Overdue Loans</div>
        </div>
    </div>
</div>
@endsection
