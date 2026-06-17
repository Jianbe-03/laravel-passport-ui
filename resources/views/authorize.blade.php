<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Authorize Application</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        :root {
            color-scheme: light;
            font-family: Figtree, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #f9fafb;
            color: #111827;
            font-family: inherit;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .authorize-page {
            display: grid;
            min-height: 100vh;
            min-height: 100dvh;
            place-items: center;
            padding: 1.5rem;
        }

        .authorize-card {
            width: 100%;
            max-width: 28rem;
            overflow: hidden;
            border-radius: 0.5rem;
            background: #ffffff;
            padding: 1.5rem;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        .authorize-header {
            margin-bottom: 1rem;
        }

        .authorize-title {
            margin: 0;
            color: #1f2937;
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.4;
        }

        .authorize-copy {
            margin: 0.5rem 0 0;
            color: #4b5563;
        }

        .authorize-scopes {
            margin-bottom: 1rem;
        }

        .authorize-scopes-label {
            margin: 0 0 0.5rem;
            color: #4b5563;
            font-size: 0.875rem;
        }

        .authorize-scopes-list {
            margin: 0;
            padding-left: 1.25rem;
            color: #374151;
            font-size: 0.875rem;
        }

        .authorize-prompt {
            margin: 0 0 1rem;
            color: #4b5563;
            text-align: center;
        }

        .authorize-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .authorize-button {
            appearance: none;
            border: 0;
            border-radius: 0.375rem;
            cursor: pointer;
            font: inherit;
            font-weight: 500;
            line-height: 1.25;
            padding: 0.75rem 1.5rem;
            transition: background-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
        }

        .authorize-button:hover {
            transform: translateY(-1px);
        }

        .authorize-button:focus-visible {
            outline: 3px solid rgb(59 130 246 / 0.35);
            outline-offset: 2px;
        }

        .authorize-button--secondary {
            background: #d1d5db;
            color: #374151;
        }

        .authorize-button--secondary:hover {
            background: #c4c9d1;
        }

        .authorize-button--primary {
            background: #3b82f6;
            color: #ffffff;
        }

        .authorize-button--primary:hover {
            background: #2563eb;
        }

        @media (max-width: 420px) {
            .authorize-page {
                padding: 1rem;
            }

            .authorize-card {
                padding: 1.25rem;
            }

            .authorize-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .authorize-actions form,
            .authorize-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="authorize-page">
        <section class="authorize-card" aria-labelledby="authorize-title">
            <div class="authorize-header">
                <h2 id="authorize-title" class="authorize-title">Authorize Application</h2>
                <p class="authorize-copy">
                    <strong>{{ $client->name }}</strong> is requesting access to your account.
                </p>
            </div>

            @if (count($scopes) > 0)
                <div class="authorize-scopes">
                    <p class="authorize-scopes-label">This application will be able to:</p>
                    <ul class="authorize-scopes-list">
                        @foreach ($scopes as $scope)
                            <li>
                                @if (is_object($scope))
                                    {{ $scope->description ?? $scope->id ?? $scope }}
                                @else
                                    {{ $scope }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="authorize-prompt">Please click Authorize to continue.</p>

            <div class="authorize-actions">
                <form method="post" action="{{ route('passport.authorizations.deny') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <input class="authorize-button authorize-button--secondary" type="submit" value="Cancel">
                </form>

                <form method="post" action="{{ route('passport.authorizations.approve') }}">
                    @csrf
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    @foreach ($scopes as $scope)
                        <input type="hidden" name="scopes[]" value="@if (is_object($scope)){{ $scope->id ?? $scope }}@else{{ $scope }}@endif">
                    @endforeach
                    <input class="authorize-button authorize-button--primary" type="submit" value="Authorize">
                </form>
            </div>
        </section>
    </main>
</body>
</html>
