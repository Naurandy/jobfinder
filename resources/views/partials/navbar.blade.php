<a href="/dashboard" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
<a href="/lowongan" class="text-gray-600 hover:text-blue-600 font-medium">Lowongan</a>
<a href="/lamaran" class="text-gray-600 hover:text-blue-600 font-medium">Lamaran</a>
<a href="/profile" class="text-gray-600 hover:text-blue-600 font-medium">Profile</a>
<form action="{{ route('logout') }}" method="POST" class="inline">
    @csrf
    <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Logout</button>
</form>