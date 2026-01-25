{{-- resources/views/support.blade.php --}}

@extends('layouts.guest')

@section('content')
    <div class="max-w-3xl mx-auto py-12 px-6">
        <h1 class="text-2xl font-semibold mb-6">
            Need Help?
        </h1>

        <p class="text-gray-600 mb-8">
            Below are some common issues and how to resolve them.
        </p>

        {{-- Common Issues --}}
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
                    I didn’t receive a confirmation email
                </h2>
                <p class="text-gray-600">
                    Check your spam or junk folder. If it’s not there, try resending the email
                    or contact support below.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-medium">
                    Something isn’t working as expected
                </h2>
                <p class="text-gray-600">
                    Try refreshing the page or logging out and back in. If the issue persists,
                    please reach out to our support team.
                </p>
            </div>
        </div>

        {{-- Support Email --}}
        <div class="border-t mt-10 pt-6 text-gray-600">
            <p>
                Still need help?
                <br>
                Email us at
                <a href="mailto:support@example.com" class="text-blue-600 hover:underline">
                    support@example.com
                </a>
            </p>
        </div>
    </div>
@endsection