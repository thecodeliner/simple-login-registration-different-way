<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
    <h2 id="formTitle" class="text-2xl font-bold text-center text-gray-700 mb-6">Register</h2>

    <div class="error" >
        @if ($errors->any)
        <ul>
        @foreach ($errors->all() as $error)
            <li class="text-red-500 rounded bg-yellow-100 px-3 py-1">&#10007; {{ $error }}</li>
        @endforeach
        </ul>
        @endif
    </div>

    <div class="success">
        @if (@session('success'))

            <p class="text-blue-500 rounded bg-green-100 px-3 py-1">&#10003; {{ session('success')}}</p>

        @endif

    </div>
    <!-- Register Form (hidden by default) -->
    <form id="registerForm" class="space-y-4 " method="POST" action="{{ route('auth.register') }}">
        @csrf

      <div>
        <label class="block text-gray-600 mb-1">Full Name</label>
        <input name="name" type="text" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-green-300" placeholder="Enter your name"  >
      </div>
      <div>
        <label class="block text-gray-600 mb-1">Email</label>
        <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-green-300" placeholder="Enter your email" >
      </div>
      <div>
        <label class="block text-gray-600 mb-1">Password</label>
        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-green-300" placeholder="Create a password" >
      </div><button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">Register</button>
    </form>

    <!-- Toggle Link -->
    <p class="text-center text-sm text-gray-600 mt-4">
      <span id="toggleText">Have an account?</span>
      <a href="{{ route('login') }}" id="toggleBtn" class="text-blue-600 hover:underline font-medium">Login</a>
    </p>
  </div>



</body>
</html>
