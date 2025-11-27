@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    @auth
        @if(auth()->user()->isAdmin())
            <!-- Admin Home Page -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold mb-4">Admin Control Panel</h1>
                <p class="text-gray-600 mb-6">Manage your library system efficiently</p>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Book::count() }}</div>
                        <div class="text-gray-600">Total Books</div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="text-2xl font-bold text-green-600">{{ \App\Models\User::where('is_admin', false)->count() }}</div>
                        <div class="text-gray-600">Registered Users</div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Loan::active()->count() }}</div>
                        <div class="text-gray-600">Active Loans</div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="text-2xl font-bold text-red-600">{{ \App\Models\Loan::overdue()->count() }}</div>
                        <div class="text-gray-600">Overdue Loans</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('admin.books.create') }}" class="text-center p-4 border rounded hover:bg-blue-50">
                            <div class="text-3xl mb-2">📚</div>
                            <div class="font-medium">Add Book</div>
                        </a>
                        <a href="{{ route('admin.books.index') }}" class="text-center p-4 border rounded hover:bg-green-50">
                            <div class="text-3xl mb-2">📖</div>
                            <div class="font-medium">Manage Books</div>
                        </a>
                        <a href="{{ route('admin.loans.index') }}" class="text-center p-4 border rounded hover:bg-yellow-50">
                            <div class="text-3xl mb-2">📋</div>
                            <div class="font-medium">Loan Reports</div>
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="text-center p-4 border rounded hover:bg-purple-50">
                            <div class="text-3xl mb-2">📊</div>
                            <div class="font-medium">Dashboard</div>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="my-8">
        @endif
    @endauth

    <h1 class="text-3xl font-bold mb-8">{{ auth()->check() && auth()->user()->isAdmin() ? 'Browse Library Books' : 'E-Library' }}</h1>

    <!-- Search and Filter -->
    <form method="GET" class="mb-8 bg-white p-6 rounded-lg shadow relative">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700">Search Books</label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by title, author, or ISBN..."
                           id="search-input"
                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200"
                           autocomplete="off">

                    <!-- Search Suggestions Dropdown -->
                    <div id="search-suggestions" class="absolute z-50 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 hidden max-h-80 overflow-y-auto">
                        <!-- Suggestions will be populated by JavaScript -->
                    </div>
                </div>

                <!-- Popular Searches -->
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="text-xs text-gray-500">Popular:</span>
                    <button type="button" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors duration-200 suggestion-tag" data-query="Harry Potter">
                        Harry Potter
                    </button>
                    <button type="button" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors duration-200 suggestion-tag" data-query="Stephen King">
                        Stephen King
                    </button>
                    <button type="button" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors duration-200 suggestion-tag" data-query="Fiction">
                        Fiction
                    </button>
                    <button type="button" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors duration-200 suggestion-tag" data-query="Technology">
                        Technology
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Category</label>
                <select name="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-200 flex items-center font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('books.index') }}" class="bg-gray-500 text-white px-4 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Books Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($books as $book)
        <div class="group bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <!-- Book Cover -->
            <div class="relative h-72 overflow-hidden bg-gradient-to-br from-indigo-100 to-purple-100">
                @if($book->cover_image)
                    <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center text-gray-400">
                            <svg class="w-20 h-20 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <p class="text-sm font-medium">No Cover</p>
                        </div>
                    </div>
                @endif

                <!-- Availability Badge -->
                <div class="absolute top-3 right-3">
                    @if($book->available_copies > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3"/>
                            </svg>
                            Available
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3"/>
                            </svg>
                            Unavailable
                        </span>
                    @endif
                </div>

                <!-- Category Badge -->
                <div class="absolute top-3 left-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                        {{ $book->category->name }}
                    </span>
                </div>
            </div>

            <!-- Book Info -->
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition-colors duration-200">
                    {{ $book->title }}
                </h3>

                <p class="text-sm text-gray-600 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $book->author }}
                </p>

                <!-- Stock Info -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center text-sm">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-gray-600">{{ $book->available_copies }} of {{ $book->total_copies }}</span>
                    </div>

                    @if($book->available_copies <= 2 && $book->available_copies > 0)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Low Stock
                        </span>
                    @endif
                </div>

                <!-- Action Button -->
                <a href="{{ route('books.show', $book) }}"
                   class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-3 px-4 rounded-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-200 flex items-center justify-center font-medium group-hover:shadow-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    View Details
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $books->appends(request()->query())->links() }}
    </div>
</div>

<script>
// Search suggestions functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const suggestionsContainer = document.getElementById('search-suggestions');
    const suggestionTags = document.querySelectorAll('.suggestion-tag');

    // Book data for suggestions (passed from PHP)
    const booksData = @json($books->items());

    let selectedIndex = -1;
    let currentSuggestions = [];

    // Create suggestion item HTML
    function createSuggestionItem(book, query) {
        const title = highlightMatch(book.title, query);
        const author = highlightMatch(book.author, query);
        const category = book.category;

        return `
            <div class="suggestion-item p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0" data-book-id="${book.id}">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">${title}</div>
                        <div class="text-sm text-gray-600">by ${author}</div>
                        <div class="text-xs text-gray-500">${category}</div>
                    </div>
                    <div class="ml-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        `;
    }

    // Highlight matching text
    function highlightMatch(text, query) {
        if (!query) return text;
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<mark class="bg-yellow-200">$1</mark>');
    }

    // Filter and show suggestions
    function showSuggestions(query) {
        if (query.length < 2) {
            suggestionsContainer.classList.add('hidden');
            return;
        }

        const filteredBooks = booksData.filter(book =>
            book.title.toLowerCase().includes(query.toLowerCase()) ||
            book.author.toLowerCase().includes(query.toLowerCase()) ||
            book.isbn.toLowerCase().includes(query.toLowerCase()) ||
            book.category.toLowerCase().includes(query.toLowerCase())
        ).slice(0, 8); // Limit to 8 suggestions

        if (filteredBooks.length === 0) {
            suggestionsContainer.innerHTML = `
                <div class="p-4 text-center text-gray-500">
                    <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-.966-5.618-2.479M3 3l18 18"/>
                    </svg>
                    No books found matching "${query}"
                </div>
            `;
        } else {
            suggestionsContainer.innerHTML = filteredBooks.map(book =>
                createSuggestionItem(book, query)
            ).join('');

            // Add "View all results" option
            suggestionsContainer.innerHTML += `
                <div class="suggestion-item p-3 hover:bg-gray-50 cursor-pointer border-t border-gray-200 bg-indigo-50" data-action="search-all">
                    <div class="flex items-center justify-center text-indigo-600 font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        View all results for "${query}"
                    </div>
                </div>
            `;
        }

        suggestionsContainer.classList.remove('hidden');
        currentSuggestions = filteredBooks;
        selectedIndex = -1;
    }

    // Hide suggestions
    function hideSuggestions() {
        setTimeout(() => {
            suggestionsContainer.classList.add('hidden');
        }, 150);
    }

    // Handle input events
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        showSuggestions(query);
    });

    searchInput.addEventListener('focus', function(e) {
        const query = e.target.value.trim();
        if (query.length >= 2) {
            showSuggestions(query);
        }
    });

    searchInput.addEventListener('blur', hideSuggestions);

    // Keyboard navigation
    searchInput.addEventListener('keydown', function(e) {
        if (!suggestionsContainer.classList.contains('hidden')) {
            const items = suggestionsContainer.querySelectorAll('.suggestion-item');

            switch(e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
                    updateSelection(items);
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    selectedIndex = Math.max(selectedIndex - 1, -1);
                    updateSelection(items);
                    break;
                case 'Enter':
                    e.preventDefault();
                    if (selectedIndex >= 0 && items[selectedIndex]) {
                        items[selectedIndex].click();
                    } else {
                        // Submit form with current query
                        searchInput.form.submit();
                    }
                    break;
                case 'Escape':
                    hideSuggestions();
                    searchInput.blur();
                    break;
            }
        }
    });

    // Update visual selection
    function updateSelection(items) {
        items.forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('bg-indigo-50');
            } else {
                item.classList.remove('bg-indigo-50');
            }
        });
    }

    // Handle suggestion clicks
    suggestionsContainer.addEventListener('click', function(e) {
        const suggestionItem = e.target.closest('.suggestion-item');
        if (!suggestionItem) return;

        const bookId = suggestionItem.dataset.bookId;
        const action = suggestionItem.dataset.action;

        if (action === 'search-all') {
            // Submit form with current search query
            searchInput.form.submit();
        } else if (bookId) {
            // Redirect to book detail page
            window.location.href = `/books/${bookId}`;
        }
    });

    // Handle popular search tags
    suggestionTags.forEach(tag => {
        tag.addEventListener('click', function() {
            const query = this.dataset.query;
            searchInput.value = query;
            searchInput.form.submit();
        });
    });

    // Prevent form submission when clicking on suggestions
    suggestionsContainer.addEventListener('mousedown', function(e) {
        e.preventDefault();
    });

    // Recent searches functionality (using localStorage)
    function saveRecentSearch(query) {
        if (!query.trim()) return;

        let recentSearches = JSON.parse(localStorage.getItem('recentSearches') || '[]');
        // Remove if already exists
        recentSearches = recentSearches.filter(search => search !== query);
        // Add to beginning
        recentSearches.unshift(query);
        // Keep only last 5
        recentSearches = recentSearches.slice(0, 5);

        localStorage.setItem('recentSearches', JSON.stringify(recentSearches));
    }

    // Save search when form is submitted
    searchInput.form.addEventListener('submit', function() {
        const query = searchInput.value.trim();
        saveRecentSearch(query);
    });

    // Load and display recent searches on focus (optional enhancement)
    searchInput.addEventListener('focus', function() {
        // Could add recent searches dropdown here in the future
    });
});
</script>
@endsection
