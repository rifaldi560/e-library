@extends('layouts.app')

@section('title', $book->title . ' - E-Library')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('books.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-medium">Back to Books</span>
            </a>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Hero Section with Book Cover -->
            @if($book->cover_image)
                <div class="relative h-80 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500">
                    <div class="absolute inset-0 - bg-opacity-20"></div>
                    <div class="relative h-full flex items-center">
                        <div class="flex-1 flex justify-center">
                            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}"
                                 class="h-64 w-auto object-cover rounded-xl shadow-2xl border-4 border-white">
                        </div>
                        <div class="flex-1 text-white px-8">
                            <h1 class="text-4xl font-bold mb-3 leading-tight">{{ $book->title }}</h1>
                            <p class="text-xl opacity-90 mb-4">By {{ $book->author }}</p>

                            @if($averageRating > 0)
                                <div class="flex items-center mb-4">
                                    <div class="flex text-yellow-300 mr-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= round($averageRating) ? 'fill-current' : 'text-white opacity-50' }}" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-lg font-semibold">{{ number_format($averageRating, 1) }} / 5.0</span>
                                </div>
                            @endif

                            <!-- Quick Stats -->
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="bg-black bg-opacity-20 rounded-lg p-3">
                                    <div class="font-semibold">{{ $book->available_copies }}</div>
                                    <div class="opacity-80">Available Copies</div>
                                </div>
                                <div class="bg-black bg-opacity-20 rounded-lg p-3">
                                    <div class="font-semibold">{{ $book->total_copies }}</div>
                                    <div class="opacity-80">Total Copies</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Fallback for books without cover -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-12 text-center text-white">
                    <div class="flex justify-center mb-6">
                        <div class="bg-white bg-opacity-20 rounded-full p-8">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                    <h1 class="text-4xl font-bold mb-4">{{ $book->title }}</h1>
                    <p class="text-xl opacity-90">By {{ $book->author }}</p>
                </div>
            @endif

            <!-- Content Section -->
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Book Details -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Book Information
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">Author</span>
                                        <span class="text-gray-900">{{ $book->author }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">Category</span>
                                        <span class="text-gray-900">{{ $book->category->name }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">ISBN</span>
                                        <span class="text-gray-900 font-mono">{{ $book->isbn }}</span>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">Published</span>
                                        <span class="text-gray-900">{{ $book->publication_year }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">Total Copies</span>
                                        <span class="text-gray-900">{{ $book->total_copies }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-600">Available</span>
                                        <span class="text-gray-900">{{ $book->available_copies }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reviews Section -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                Reviews & Ratings
                            </h2>

                            @if($book->reviews->count() > 0)
                                <div class="space-y-6">
                                    @foreach($book->reviews as $review)
                                    <div class="bg-white rounded-lg p-6 shadow-sm">
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                                    {{ substr($review->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                                                    <div class="flex items-center mt-1">
                                                        <div class="flex text-yellow-400 mr-3">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 24 24">
                                                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                                </svg>
                                                            @endfor
                                                        </div>
                                                        <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($review->review)
                                            <p class="text-gray-700 leading-relaxed">{{ $review->review }}</p>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No reviews yet</h3>
                                    <p class="text-gray-500">Be the first to review this book after borrowing it.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Sidebar Actions -->
                    <div class="space-y-6">
                        @auth
                            @if(auth()->user()->isAdmin())
                                <!-- Admin Actions -->
                                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-200">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Admin Actions
                                    </h3>
                                    <div class="space-y-3">
                                        <a href="{{ route('admin.books.edit', $book) }}"
                                           class="w-full bg-yellow-500 text-white px-4 py-3 rounded-lg hover:bg-yellow-600 flex items-center justify-center font-medium transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit Book
                                        </a>
                                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-500 text-white px-4 py-3 rounded-lg hover:bg-red-600 flex items-center justify-center font-medium transition-colors duration-200">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Delete Book
                                            </button>
                                        </form>
                                    </div>
                                    <div class="mt-6 pt-4 border-t border-yellow-300">
                                        <div class="text-sm text-gray-700">
                                            <div class="font-medium">Stock Status</div>
                                            <div class="mt-1">{{ $book->available_copies }}/{{ $book->total_copies }} copies available</div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- User Borrow Actions -->
                                @if($book->available_copies > 0)
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-6 text-white">
                                        <h3 class="text-xl font-bold mb-4 flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Borrow This Book
                                        </h3>
                                        <form method="POST" action="{{ route('books.borrow', $book) }}">
                                            @csrf
                                            <div class="mb-4">
                                                <label for="return_date" class="block text-sm font-medium mb-2">
                                                    Choose Return Date
                                                </label>
                                                <input type="date"
                                                       name="return_date"
                                                       id="return_date"
                                                       required
                                                       min="{{ now()->addDay()->format('Y-m-d') }}"
                                                       max="{{ now()->addDays(30)->format('Y-m-d') }}"
                                                       value="{{ now()->addDays(14)->format('Y-m-d') }}"
                                                       class="w-full px-3 py-2 border border-white border-opacity-30 rounded-lg bg-white bg-opacity-20 text-black placeholder-white placeholder-opacity-70 focus:ring-2 focus:ring-white focus:border-white">
                                                <p class="text-xs opacity-90 mt-2">📅 You can borrow for 1-30 days from today</p>
                                            </div>
                                            <button type="submit" class="w-full bg-white text-indigo-600 px-6 py-3 rounded-lg hover:bg-gray-100 font-semibold flex items-center justify-center transition-colors duration-200">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Confirm Borrow
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="bg-gray-100 rounded-xl p-6 border-2 border-dashed border-gray-300">
                                        <div class="flex items-center">
                                            <svg class="w-10 h-10 text-gray-400 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                            </svg>
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900">Currently Unavailable</h3>
                                                <p class="text-gray-600">This book is currently being borrowed by other users.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @else
                            <!-- Guest User -->
                            <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-xl p-6 text-white">
                                <h3 class="text-xl font-bold mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    Want to Borrow?
                                </h3>
                                <p class="mb-6 opacity-90">Join our library to borrow books and access all features.</p>
                                <div class="space-y-3">
                                    <a href="{{ route('login') }}" class="w-full bg-white text-green-600 px-4 py-3 rounded-lg hover:bg-gray-100 font-semibold flex items-center justify-center transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                        </svg>
                                        Login
                                    </a>
                                    <a href="{{ route('register') }}" class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-semibold flex items-center justify-center border border-white border-opacity-30 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                        </svg>
                                        Register
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
