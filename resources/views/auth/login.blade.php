<!DOCTYPE html>
<html>

<head>
    <title>Login | NIA Planning Unit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-zinc-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-zinc-200">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-blue-900"><i class="fa-solid fa-droplet text-blue-500 mr-2"></i> NIA
                Planning Unit</h1>
            <p class="text-sm text-zinc-500 mt-1">Sign in to your team dashboard</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 text-rose-600 p-3 rounded-lg text-sm mb-4 border border-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-zinc-600 uppercase mb-1">Email Address</label>
                <input type="email" name="email"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl outline-none focus:border-blue-500"
                    required>
            </div>
            <div>
                <label class="block text-xs font-bold text-zinc-600 uppercase mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl outline-none focus:border-blue-500"
                    required>
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition mt-2">Login</button>
        </form>
        <p class="text-center text-sm text-zinc-500 mt-6">Don't have an account? <a href="{{ route('register') }}"
                class="text-blue-600 font-bold hover:underline">Register</a></p>
    </div>
</body>

</html>