<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Blog</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded px-8 py-6 w-full max-w-lg">
    <h2 class="text-2xl font-semibold mb-4">Edit Blog</h2>

    @if(session('error'))
      <div class="text-red-600 mb-3">{{ session('error') }}</div>
    @endif

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Blog Name</label>
        <input type="text" name="blog_name" value="{{ old('blog_name', $blog->blog_name) }}" required
               class="w-full border rounded px-3 py-2">
        @error('blog_name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="5" required class="w-full border rounded px-3 py-2">{{ old('description', $blog->description) }}</textarea>
        @error('description') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 mb-1">File (replace)</label>
        <input type="file" name="file" class="w-full">
        @if($blog->file_path)
          <div class="mt-2">
            <span class="text-sm text-gray-600">Current file:</span>
            <div class="mt-1">
              <a href="{{ asset('storage/' . $blog->file_path) }}" target="_blank" class="text-blue-600 underline">{{ basename($blog->file_path) }}</a>
            </div>
          </div>
        @endif
        @error('file') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('dashboard') }}" class="text-gray-600">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>
