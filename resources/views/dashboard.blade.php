<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md flex flex-col">
    <div class="p-6 text-center border-b">
      <h1 class="text-2xl font-bold text-gray-700">My Dashboard</h1>
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="#" class="block px-4 py-2 rounded-lg hover:bg-blue-100 text-gray-700 font-medium">Home</a>
      <a href="#" class="block px-4 py-2 rounded-lg hover:bg-blue-100 text-gray-700 font-medium">Profile</a>
      <a href="#" class="block px-4 py-2 rounded-lg hover:bg-blue-100 text-gray-700 font-medium">Settings</a>
      <a href="#" class="block px-4 py-2 rounded-lg hover:bg-blue-100 text-gray-700 font-medium">Analytics</a>
      <a href="#" class="block px-4 py-2 rounded-lg hover:bg-blue-100 text-gray-700 font-medium">Logout</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
      <h2 class="text-xl font-bold text-gray-700">Dashboard</h2>
      <div class="flex items-center space-x-4">
        <span class="text-gray-600">Welcome, User!</span>
        <button class="bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition">Logout</button>
      </div>
    </header>
 <!-- success message -->
 <div class="success">
    @if (@session('success'))

        <p class="text-blue-500 rounded bg-green-100 px-3 py-1">&#10003; {{ session('success')}}</p>

    @endif

</div>
    <!-- Content -->
    <main class="flex-1 p-6 overflow-y-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">



        <!-- Card Example -->
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-semibold text-gray-700">Total Users</h3>
          <p class="mt-2 text-2xl font-bold text-blue-600">1,234</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-semibold text-gray-700">Revenue</h3>
          <p class="mt-2 text-2xl font-bold text-green-600">$12,345</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-semibold text-gray-700">New Signups</h3>
          <p class="mt-2 text-2xl font-bold text-purple-600">56</p>
        </div>
      </div>

      <!-- Table Example -->
      <div class="mt-8 bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Users</h3>
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Name</th>
              <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Email</th>
              <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Role</th>
              <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr>
              <td class="px-6 py-4">Alice Johnson</td>
              <td class="px-6 py-4">alice@example.com</td>
              <td class="px-6 py-4">Admin</td>
              <td class="px-6 py-4 text-green-600 font-medium">Active</td>
            </tr>
            <tr>
              <td class="px-6 py-4">Bob Smith</td>
              <td class="px-6 py-4">bob@example.com</td>
              <td class="px-6 py-4">User</td>
              <td class="px-6 py-4 text-yellow-600 font-medium">Pending</td>
            </tr>
            <tr>
              <td class="px-6 py-4">Charlie Brown</td>
              <td class="px-6 py-4">charlie@example.com</td>
              <td class="px-6 py-4">User</td>
              <td class="px-6 py-4 text-red-600 font-medium">Inactive</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

</body>
</html>

