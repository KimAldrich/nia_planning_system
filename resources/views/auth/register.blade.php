<!DOCTYPE html>
<html>

<head>
    <title>Register | NIA Encoder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-zinc-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-zinc-200">
        <h1 class="text-2xl font-bold text-blue-900 text-center mb-6">Create Account</h1>

        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div><input type="text" name="name" placeholder="Full Name"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl" required></div>
            <div><input type="email" name="email" placeholder="Email Address"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl" required></div>
            <div>
                <select name="role" class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl" required>
                    <option value="" disabled selected>Select Your Team</option>
                    <option value="fs">Feasibility Study Team</option>
                    <option value="rp_wsis">R&P WSIS Team</option>
                    <option value="row">Right Of Way Team</option>
                    <option value="programming">Programming Team</option>
                    <option value="contracts">Contract Management Team</option>
                    <option value="pcr">Project Completion Report Team</option>
                </select>
            </div>
            <div><input type="password" name="password" placeholder="Password (Min 8 characters)"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl" required></div>
            <div><input type="password" name="password_confirmation" placeholder="Confirm Password"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl" required></div>

            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl mt-2">Register</button>
        </form>
        <p class="text-center text-sm text-zinc-500 mt-6"><a href="{{ route('login') }}"
                class="text-blue-600 font-bold hover:underline">Back to Login</a></p>
    </div>
</body>

</html>