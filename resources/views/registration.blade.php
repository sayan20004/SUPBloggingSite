<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <form id="registrationForm"
        method="POST"
        action="{{ route('submit.registration') }}"
        class="bg-white shadow-xl rounded-2xl px-8 py-6 w-full max-w-md">
    @csrf

    <h2 class="text-2xl font-semibold text-center mb-6 text-gray-800">
      Registration Form
    </h2>

    <!-- Name -->
    <div class="mb-4">
      <label for="name" class="block text-gray-700 font-medium mb-1">Name</label>
      <input type="text" id="name" name="name"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
             placeholder="Enter your name">
      <span id="nameError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Email -->
    <div class="mb-4">
      <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
      <input type="email" id="email" name="email"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
             placeholder="Enter your email">
      <span id="emailError" class="text-red-500 text-sm"></span>
      @error('email')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
      @enderror
    </div>

    <!-- Date of Birth -->
    <div class="mb-4">
      <label for="dob" class="block text-gray-700 font-medium mb-1">Date of Birth</label>
      <input type="date" id="dob" name="dob"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
      <span id="dobError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Mobile -->
    <div class="mb-4">
      <label for="mobile" class="block text-gray-700 font-medium mb-1">Mobile No</label>
      <input type="text" id="mobile" name="mobile" maxlength="10"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
             placeholder="Enter your mobile number">
      <span id="mobileError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Address -->
    <div class="mb-4">
      <label for="address" class="block text-gray-700 font-medium mb-1">Address</label>
      <textarea id="address" name="address" rows="3"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                placeholder="Enter your address"></textarea>
      <span id="addressError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Password -->
    <div class="mb-6">
      <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
      <input type="password" id="password" name="password"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
             placeholder="Enter your password">
      <span id="passwordError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Confirm Password -->
    <div class="mb-6">
      <label for="confirm_password" class="block text-gray-700 font-medium mb-1">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
             placeholder="Confirm your password">
      <span id="confirmPasswordError" class="text-red-500 text-sm"></span>
    </div>

    <!-- Submit -->
    <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg shadow-md transition duration-200">
      Register
    </button>
  </form>

</body>
</html>
