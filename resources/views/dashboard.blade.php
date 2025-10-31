<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <h2 class="text-2xl font-semibold mb-4">Welcome to the Dashboard!</h2>
        <p class="text-gray-700">You have successfully logged in.</p>
        <p class="text-gray-700">User Name: {{ Session::get('user_name') }}</p>
        <a href="{{ route('logout') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
            Logout
        </a>

        <a href="{{ route('blogs.create') }}" class="inline-block align-baseline font-bold text-sm text-green-500 hover:text-green-800 ml-4">
            Create New Blog
        </a>

        <h3 class="text-xl font-semibold mt-6 mb-2">Your Blogs:</h3>
        @if(isset($blogs) && count($blogs) > 0)
            <ul>
                @foreach($blogs as $blog)
                    <li class="mb-4">
                        <div class="font-semibold">{{ $blog->blog_name }}</div>
                        <div class="text-sm text-gray-700">{{ $blog->description }}</div>
                        @if($blog->file_path)
                          <img src="{{ asset('storage/' . $blog->file_path) }}" alt="{{ $blog->blog_name }}" class="mt-2 rounded shadow-md max-h-40">
                        @endif

                        @if(Session::get('user_id') == $blog->user_id)
                          <div class="mt-3 flex items-center gap-3">
                            <button type="button" class="text-sm text-green-600 hover:underline open-edit" data-id="{{ $blog->id }}">Edit</button>
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="text-sm text-gray-600">Open edit page</a>

                            <!-- Delete form -->
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this blog? This action cannot be undone.');">
                              @csrf
                              <button type="submit" class="text-sm text-red-600 hover:underline ml-3">Delete</button>
                            </form>
                          </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p>No blogs found.</p>
        @endif
    </div>
</body>
</html>
