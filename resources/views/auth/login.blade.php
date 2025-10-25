<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
    <h2 id="formTitle" class="text-2xl font-bold text-center text-gray-700 mb-6">Login</h2>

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
    <div class="errors">
        @if (@session('error'))

            <p class="text-blue-500 rounded bg-green-100 px-3 py-1">&#10003; {{ session('error')}}</p>

        @endif

    </div>
    <!-- Login Form -->
    <form id="loginForm" class="space-y-4" method="post" action="{{ route('auth.login') }}">
        @csrf
      <div>
        <label class="block text-gray-600 mb-1">Email</label>
        <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300" placeholder="Enter your email" >
      </div>
      <div>
        <label class="block text-gray-600 mb-1">Password</label>
        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300" placeholder="Enter your password" >
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Login</button>
    </form>


    <!-- Toggle Link -->
    <p class="text-center text-sm text-gray-600 mt-4">
      <span id="toggleText">Don't have an account?</span>
      <a href="{{ route('register') }}" id="toggleBtn" class="text-blue-600 hover:underline font-medium">Register</a>
    </p>
  </div>



</body>
</html>
