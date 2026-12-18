@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950">Newsletter Subscribers</h1>
            <p class="text-sm text-stone-500">Readers signed up for the ScoraNews daily briefing.</p>
        </div>
        <a href="{{ route('admin.subscribers.export') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-stone-950 hover:bg-stone-800 text-white text-sm font-semibold">
            Export CSV
        </a>
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                <tr>
                    <th class="px-5 py-3.5">Email</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Subscribed</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($subscribers as $subscriber)
                    <tr>
                        <td class="px-5 py-3.5 font-medium text-stone-900">{{ $subscriber->email }}</td>
                        <td class="px-5 py-3.5">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $subscriber->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                {{ $subscriber->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-stone-500">{{ $subscriber->subscribed_at?->format('M j, Y H:i') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST"
                                  onsubmit="return confirm('Remove this subscriber?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-stone-500">No subscribers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $subscribers->links() }}</div>
</div>
@endsection
