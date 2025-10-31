<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="bg-white shadow-xl rounded-2xl px-8 py-6 w-full max-w-md">
    <h2 class="text-2xl font-semibold text-center mb-6 text-gray-800">Login</h2>

    @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-center">
          {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login_form') }}">
      @csrf
      <div class="mb-4">
        <label class="block text-gray-700 mb-1 font-medium">Email</label>
        <input type="email" name="email" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 mb-1 font-medium">Password</label>
        <input type="password" name="password" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
      </div>

      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg shadow-md transition duration-200">
        Login
      </button>
    </form>
  </div>

</body>
</html>
