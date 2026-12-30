@extends('layouts.guest')

@section('content')
    <div class="max-w-3xl mx-auto py-12 px-6">
        <h1 class="text-2xl font-semibold mb-6">
            Need Help?
        </h1>

        <p class="text-gray-600 mb-8">
            Below are some common issues and how to resolve them.
        </p>

        <div class="space-y-6">
            <div>
                <h2 class="text-lg font-medium">
                    I can’t log in
                </h2>
                <p class="text-gray-600">
                    Make sure your email and password are correct. If you forgot your password,
                    use the password reset link on the login page.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-medium">
                    Google sign-in did not work
                </h2>
                <p class="text-gray-600">
                    If an account already exists with that email, sign in with your password.
                    Google login is only linked automatically for accounts that do not already have a password.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-medium">
                    The chat assistant is unavailable
                </h2>
                <p class="text-gray-600">
                    The assistant requires a local Ollama server and the configured model to be running.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-medium">
                    Something isn’t working as expected
                </h2>
                <p class="text-gray-600">
                    Try refreshing the page or logging out and back in.
                </p>
            </div>
        </div>
    </div>
@endsection
