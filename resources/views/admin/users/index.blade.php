@extends('layouts.panel')

@section('title', __('ui.admin.users.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.users.index_heading') }}</h1>
                <p class="mt-1 text-[13px] tabular-nums text-[var(--text-muted)]">
                    @if ($search !== '')
                        {!! __('ui.admin.users.search_result_count', ['count' => $users->total(), 'q' => e($search)]) !!}
                    @else
                        {{ __('ui.admin.users.result_count', ['count' => $totalPengguna]) }}: {{ \App\Enums\UserRole::Admin->label() }} {{ app()->getLocale() === 'en' ? 'and' : 'dan' }} {{ \App\Enums\UserRole::Pengawas->label() }}.
                    @endif
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}" class="lf-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
            </svg>
                {{ __('ui.admin.users.create_title') }}
            </a>
        </header>

        @if (is_array(session('password_reset_info')))
            @php($resetInfo = session('password_reset_info'))
            <section class="lf-reset-banner" role="status" aria-live="polite">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-[var(--text-primary)]">
                        {{ __('ui.admin.users.reset_temp_title', ['nama' => $resetInfo['nama']]) }}
                    </h2>
                    <p class="mt-1 text-xs leading-relaxed text-[var(--text-secondary)]">
                        {{ __('ui.admin.users.reset_temp_body') }}
                    </p>
                </div>
                <div class="lf-reset-banner__code-wrap">
                    <code class="lf-reset-banner__code">{{ $resetInfo['password'] }}</code>
                    <button
                        type="button"
                        class="lf-btn lf-btn-secondary lf-btn-sm"
                        data-copy-text="{{ $resetInfo['password'] }}"
                        data-copy-label="{{ __('ui.admin.users.copy_temp_password') }}"
                        data-copied-label="{{ __('ui.admin.users.copied_temp_password') }}"
                    >
                        {{ __('ui.admin.users.copy_temp_password') }}
                    </button>
                </div>
            </section>
        @endif

        <form method="GET" action="{{ route('admin.users.index') }}" class="lf-toolbar">
            <div class="lf-search-wrap">
                <label for="q" class="sr-only">{{ __('ui.admin.users.search_label') }}</label>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path d="m10.5 10.5 3 3" />
            </svg>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="{{ __('ui.admin.users.search_placeholder') }}"
                    class="lf-input"
                >
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="lf-btn">
                    {{ __('ui.common.search') }}
                </button>

                @if ($search !== '')
                    <a href="{{ route('admin.users.index') }}" class="lf-btn lf-btn-secondary">
                        {{ __('ui.common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        <div class="lf-table-wrap">
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.table.name') }}</th>
                        <th scope="col">{{ __('ui.table.username') }}</th>
                        <th scope="col">{{ __('ui.table.email') }}</th>
                        <th scope="col">{{ __('ui.table.role') }}</th>
                        <th scope="col">{{ __('ui.table.status') }}</th>
                        <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $managedUser)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-user-avatar :user="$managedUser" size="md" />
                                    <span class="font-semibold">{{ $managedUser->name }}</span>
                                </div>
                            </td>
                            <td>{{ $managedUser->username ?? '—' }}</td>
                            <td>{{ $managedUser->email }}</td>
                            <td>{{ $managedUser->role->label() }}</td>
                            <td>
                                @if ($managedUser->is_active)
                                    <x-badge variant="success">{{ __('ui.common.active') }}</x-badge>
                                @else
                                    <x-badge variant="danger">{{ __('ui.common.inactive') }}</x-badge>
                                @endif
                            </td>
                            <td class="lf-col-actions">
                                <div>
                                    <a href="{{ route('admin.users.edit', $managedUser) }}" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                        {{ __('ui.common.edit') }}
                                    </a>

                                    @if ($managedUser->is_active)
                                        @if ($managedUser->is(auth()->user()))
                                            <span class="text-xs text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Your account' : 'Akun Anda' }}</span>
                                        @else
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.reset-password', $managedUser) }}"
                                                data-confirm="{{ __('ui.admin.users.reset_confirm', ['nama' => $managedUser->username ? $managedUser->name.' (@'.$managedUser->username.')' : $managedUser->name]) }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                                    {{ __('ui.admin.users.reset_password') }}
                                                </button>
                                            </form>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.toggle-status', $managedUser) }}"
                                                data-confirm="{{ __('ui.admin.users.deactivate_confirm') }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="lf-btn-danger !min-h-8 !px-3 !text-xs">
                                                    {{ __('ui.admin.users.deactivate') }}
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.toggle-status', $managedUser) }}"
                                            data-confirm="{{ __('ui.admin.users.activate_confirm') }}"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="lf-btn !min-h-8 !border-[var(--status-success-border)] !bg-[var(--status-success-bg)] !px-3 !text-xs !text-[var(--status-success-text)] hover:opacity-90">
                                                {{ __('ui.admin.users.activate') }}
                                            </button>
                                        </form>

                                        @if ($managedUser->is(auth()->user()))
                                            <span class="text-xs text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Your account' : 'Akun Anda' }}</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.admin.users.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="lf-hint-inline">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8" r="6.25" />
                <path d="M8 7.25v3.5" />
                <path d="M8 5.25h.01" />
            </svg>
            <span>{{ __('ui.admin.users.password_note') }}</span>
        </p>

        @if ($users->hasPages())
            <div>{{ $users->links() }}</div>
        @endif

    </div>
@endsection
